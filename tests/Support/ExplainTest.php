<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Tests\Support;

use Fruitcake\LaravelDebugbar\Support\Explain;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class ExplainTest extends TestCase
{
    private Explain $explain;

    protected function setUp(): void
    {
        parent::setUp();

        $this->explain = new Explain();
    }

    public function testSelectQueryIsReadOnly(): void
    {
        static::assertTrue($this->explain->isReadOnlyQuery('SELECT * FROM users'));
    }

    public function testSelectQueryWithLeadingWhitespaceIsReadOnly(): void
    {
        static::assertTrue($this->explain->isReadOnlyQuery('  SELECT * FROM users'));
    }

    public function testSelectQueryCaseInsensitiveIsReadOnly(): void
    {
        static::assertTrue($this->explain->isReadOnlyQuery('select * FROM users'));
    }

    public function testWithQueryIsReadOnly(): void
    {
        static::assertTrue($this->explain->isReadOnlyQuery('WITH cte AS (SELECT 1) SELECT * FROM cte'));
    }

    public function testWithQueryCaseInsensitiveIsReadOnly(): void
    {
        static::assertTrue($this->explain->isReadOnlyQuery('with cte AS (SELECT 1) SELECT * FROM cte'));
    }

    public function testInsertQueryIsNotReadOnly(): void
    {
        static::assertFalse($this->explain->isReadOnlyQuery('INSERT INTO users (name) VALUES (?)'));
    }

    public function testUpdateQueryIsNotReadOnly(): void
    {
        static::assertFalse($this->explain->isReadOnlyQuery('UPDATE users SET name = ? WHERE id = ?'));
    }

    public function testDeleteQueryIsNotReadOnly(): void
    {
        static::assertFalse($this->explain->isReadOnlyQuery('DELETE FROM users WHERE id = ?'));
    }

    public function testDropQueryIsNotReadOnly(): void
    {
        static::assertFalse($this->explain->isReadOnlyQuery('DROP TABLE users'));
    }

    public function testSelectAsSubstringIsNotReadOnly(): void
    {
        static::assertFalse($this->explain->isReadOnlyQuery('SELECTFOO'));
    }

    public function testWithAsSubstringIsNotReadOnly(): void
    {
        static::assertFalse($this->explain->isReadOnlyQuery('WITHFOO'));
    }

    public function testRawExplainSupportedForMysql(): void
    {
        static::assertTrue($this->explain->isRawExplainSupported('mysql', []));
    }

    public function testRawExplainSupportedForMariadb(): void
    {
        static::assertTrue($this->explain->isRawExplainSupported('mariadb', []));
    }

    public function testRawExplainSupportedForPgsql(): void
    {
        static::assertTrue($this->explain->isRawExplainSupported('pgsql', []));
    }

    public function testRawExplainNotSupportedForSqlite(): void
    {
        static::assertFalse($this->explain->isRawExplainSupported('sqlite', []));
    }

    public function testRawExplainNotSupportedForSqlsrv(): void
    {
        static::assertFalse($this->explain->isRawExplainSupported('sqlsrv', []));
    }

    public function testRawExplainNotSupportedWhenBindingsNull(): void
    {
        static::assertFalse($this->explain->isRawExplainSupported('mysql', null));
    }

    public function testRawExplainSupportedWithEmptyBindings(): void
    {
        static::assertTrue($this->explain->isRawExplainSupported('mysql', []));
    }

    public static function dataModificationProvider(): array
    {
        return [
            'delete in cte' => ['WITH d AS (DELETE FROM users RETURNING *) SELECT * FROM d', false],
            'materialized cte' => ['WITH d AS MATERIALIZED ( UPDATE users SET a = 1 RETURNING *) SELECT * FROM d', false],
            'delete after cte' => ['WITH d AS (SELECT 1) DELETE FROM users', false],
            'comment before delete' => ['WITH d AS (/* x */ DELETE FROM users RETURNING *) SELECT * FROM d', false],
            'select into' => ['SELECT * INTO copy FROM users', false],
            'into outfile' => ["SELECT * FROM users INTO OUTFILE '/tmp/x'", false],
            'executable comment' => ["SELECT * FROM users /*!INTO OUTFILE '/tmp/x' */", false],
            'backslash in string' => ["SELECT '\\' INTO copy, 'x'", false],
            'word in string' => ["SELECT * FROM logs WHERE message = 'insert into (delete'", true],
            'escaped quote' => ["SELECT * FROM logs WHERE message = 'it''s into'", true],
            'quoted column' => ['SELECT "into", `delete` FROM logs', true],
            'word in comment' => ["SELECT 1 /* into */ -- (delete\nFROM logs", true],
            'for update' => ['SELECT * FROM (SELECT 1) AS t FOR UPDATE', true],
            'column name' => ['SELECT deleted_at, updated_at FROM users', true],
        ];
    }

    #[DataProvider('dataModificationProvider')]
    public function testDataModifyingQueriesAreNotReadOnly(string $query, bool $readOnly): void
    {
        static::assertSame($readOnly, $this->explain->isReadOnlyQuery($query));
    }
}
