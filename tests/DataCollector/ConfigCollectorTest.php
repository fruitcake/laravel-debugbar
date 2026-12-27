<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Tests\DataCollector;

use Fruitcake\LaravelDebugbar\Tests\TestCase;

class ConfigCollectorTest extends TestCase
{
    public function testItMasksCredentials(): void
    {
        config([
            'debugbar.collectors.config' => true,
            'services.resend.key' => 'credential-1',
            'database.connections.mysql.url' => 'mysql://user:credential-2@localhost/db',
            'logging.channels.slack.url' => 'https://hooks.slack.com/credential-3',
            'sentry.dsn' => 'https://credential-4@sentry.io/1',
            'filesystems.disks.sftp.privateKey' => 'credential-5',
            'filesystems.disks.sftp.passphrase' => 'credential-6',
            'app.url' => 'https://example.com/visible',
        ]);
        debugbar()->boot();

        $data = json_encode(debugbar()->getCollector('config')->collect(), JSON_UNESCAPED_SLASHES);

        static::assertStringNotContainsString('credential-', $data);
        static::assertStringContainsString('https://example.com/visible', $data);
    }
}
