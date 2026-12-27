<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\CollectorProviders;

use Fruitcake\LaravelDebugbar\DataCollector\ConfigCollector;

class ConfigCollectorProvider extends AbstractCollectorProvider
{
    public function __invoke(array $options): void
    {
        $configCollector = new ConfigCollector();
        $masked = [
            'app.previous_keys', '*.key', '*.*_key', '*.*apikey', '*.*privatekey', '*.*secret*', '*.*password*', '*.*passphrase*', '*.*token*',
            // These can contain credentials
            '*.dsn', 'database.*.url', 'mail.*.url', 'logging.*.url',
        ];
        $configCollector->addMaskedKeys(array_merge($masked, $options['masked'] ?? []));
        $this->addCollector($configCollector);
    }
}
