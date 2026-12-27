<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Support;

use DebugBar\DataCollector\DataCollector;
use Exception;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class Explain
{
    public function isReadOnlyQuery(string $query): bool
    {
        $isSelect = (bool) preg_match('/^(SELECT|WITH)\b/i', ltrim(preg_replace(
            '/\A(?:\s+|\/\*.*?\*\/|--[^\r\n]*(?:\R|$)|#[^\r\n]*(?:\R|$))+/s',
            '',
            $query
        )));

        return $isSelect && !$this->containsDataModification($query);
    }

    /**
     * Check for SELECT ... INTO and data-modifying statements in or after a CTE
     */
    private function containsDataModification(string $query): bool
    {
        // Skip the parsing for most queries
        if (!preg_match('/\b(?:INTO|INSERT|UPDATE|DELETE|MERGE)\b/i', $query)) {
            return false;
        }

        // Backslashes only escape quotes in some databases, so the query has to be read-only both ways
        foreach (["'(?:[^']|'')*+'", "'(?:[^'\\\\]|\\\\.|'')*+'"] as $string) {
            $stripped = preg_replace(
                '~' . $string . '|"(?:[^"]|"")*+"|`[^`]*+`|/\*(?!!).*?\*/|--[^\r\n]*+~s',
                ' ',
                $query
            );

            if ($stripped === null || preg_match('/\bINTO\b|[()]\s*(?:INSERT|UPDATE|DELETE|MERGE)\b/i', $stripped)) {
                return true;
            }
        }

        return false;
    }

    public function isRawExplainSupported(string $driver, ?array $bindings): bool
    {
        return in_array($driver, ['mariadb', 'mysql', 'pgsql'], true) && $bindings !== null;
    }

    public function isVisualExplainSupported(string $connection): bool
    {
        $driver = DB::connection($connection)->getDriverName();
        if ($driver === 'pgsql') {
            return true;
        }
        if ($driver === 'mysql') {
            // Laravel 11 added a new MariaDB database driver but older Laravel versions handle MySQL and MariaDB with
            // the same driver - and even with new versions you can use the MySQL driver while connection to a MariaDB
            // database. This query uses a feature implemented only in MariaDB to differentiate them.
            try {
                DB::connection($connection)->select('SELECT * FROM seq_1_to_1');

                return false;
            } catch (QueryException) {
                // This exception is expected when using MySQL as sequence tables are only available with MariaDB. So
                // the exception gets silenced as the check for MySQL has succeeded.
                return true;
            }
        }

        return false;
    }

    public function confirmVisualExplain(string $connection): ?string
    {
        return match (DB::connection($connection)->getDriverName()) {
            'mysql' => 'The query and EXPLAIN output is sent to mysqlexplain.com. Do you want to continue?',
            'pgsql' => 'The query and EXPLAIN output is sent to explain.dalibo.com. Do you want to continue?',
            default => null,
        };
    }

    public function hash(string $connection, string $sql, ?array $bindings): string
    {
        $bindings = json_encode($bindings);

        return hash_hmac('sha256', "{$connection}::{$sql}::{$bindings}", config('app.key'));
    }

    private function verify(string $connection, string $sql, array $bindings, string $hash): void
    {
        $computedHash = $this->hash($connection, $sql, $bindings);

        if (!hash_equals($computedHash, $hash)) {
            throw new Exception('Query to execute could not be verified.');
        }
    }

    public function generateSelectResult(string $connection, string $sql, array $bindings, string $hash, ?string $format): array
    {
        $this->verify($connection, $sql, $bindings, $hash);
        $this->validateReadOnlyQuery($sql);

        $result = DB::connection($connection)->select($sql, $bindings);

        if ($format === 'dump') {
            $result = DataCollector::getDefaultDataFormatter()->formatVar($result);
        }

        return ['result' => $result];
    }

    public function generateRawExplain(string $connection, string $sql, array $bindings, string $hash): array
    {
        $this->verify($connection, $sql, $bindings, $hash);
        $this->validateReadOnlyQuery($sql);

        $connection = DB::connection($connection);

        return match ($driver = $connection->getDriverName()) {
            'mariadb', 'mysql' => $connection->select("EXPLAIN {$sql}", $bindings),
            'pgsql' => array_column($connection->select("EXPLAIN {$sql}", $bindings), 'QUERY PLAN'),
            default => throw new Exception("Visual explain not available for driver '{$driver}'."),
        };
    }

    public function generateVisualExplain(string $connection, string $sql, array $bindings, string $hash): string
    {
        $this->verify($connection, $sql, $bindings, $hash);
        $this->validateReadOnlyQuery($sql);

        if (!$this->isVisualExplainSupported($connection)) {
            throw new Exception('Visual explain not available for this connection.');
        }

        $connection = DB::connection($connection);

        return match ($connection->getDriverName()) {
            'mysql' => $this->generateVisualExplainMysql($connection, $sql, $bindings),
            'pgsql' => $this->generateVisualExplainPgsql($connection, $sql, $bindings),
            default => throw new Exception("Visual explain not available for driver '{$connection->getDriverName()}'."),
        };
    }

    private function validateReadOnlyQuery(string $sql): void
    {
        $normalized = ltrim($sql);

        if (!$this->isReadOnlyQuery($normalized)) {
            throw new Exception('Only SELECT queries can be explained or executed.');
        }
    }

    private static function redactBindings(array $bindings): array
    {
        return array_map(fn() => '?', $bindings);
    }

    private function generateVisualExplainMysql(ConnectionInterface $connection, string $query, array $bindings): string
    {
        return Http::withHeaders([
            'User-Agent' => 'fruitcake/laravel-debugbar',
        ])->post('https://api.mysqlexplain.com/v2/explains', [
            'query' => $query,
            'bindings' => self::redactBindings($bindings),
            'version' => $connection->selectOne("SELECT VERSION()")->{'VERSION()'},
            'explain_json' => $connection->selectOne("EXPLAIN FORMAT=JSON {$query}", $bindings)->EXPLAIN,
            'explain_tree' => rescue(fn() => $connection->selectOne("EXPLAIN FORMAT=TREE {$query}", $bindings)->EXPLAIN, report: false),
        ])->throw()->json('url');
    }

    private function generateVisualExplainPgsql(ConnectionInterface $connection, string $query, array $bindings): string
    {
        return (string) Http::asForm()->post('https://explain.dalibo.com/new', [
            'query' => $query,
            'plan' => $connection->selectOne("EXPLAIN (FORMAT JSON) {$query}", $bindings)->{'QUERY PLAN'},
            'title' => '',
        ])->effectiveUri();
    }
}
