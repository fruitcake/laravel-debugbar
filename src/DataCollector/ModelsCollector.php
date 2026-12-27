<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\DataCollector;

use DebugBar\DataCollector\AssetProvider;
use DebugBar\DataCollector\ObjectCountCollector;
use Fruitcake\LaravelDebugbar\Support\ModelStrictMode;

class ModelsCollector extends ObjectCountCollector implements AssetProvider
{
    /**
     * @param array<string, bool> $strictModeOverrides Settings overridden via the toggle cookie
     */
    public function __construct(
        protected bool $strictModeToggle = false,
        protected array $strictModeOverrides = [],
    ) {
        parent::__construct('models');
    }

    /**
     * @param array<string, bool> $overrides Settings overridden via the toggle cookie
     */
    public function setStrictModeOverrides(array $overrides): void
    {
        $this->strictModeOverrides = $overrides;
    }

    public function collect(): array
    {
        $data = parent::collect();

        if ($this->strictModeToggle) {
            $current = ModelStrictMode::current();
            $settings = [];
            foreach (ModelStrictMode::SETTINGS as $key => $label) {
                $settings[$key] = [
                    'label' => $label,
                    'enabled' => $current[$key],
                    'overridden' => array_key_exists($key, $this->strictModeOverrides),
                ];
            }

            $data['strict_mode'] = [
                'cookie' => ModelStrictMode::COOKIE,
                'settings' => $settings,
            ];
        }

        return $data;
    }

    public function getWidgets(): array
    {
        $widgets = parent::getWidgets();

        if ($this->strictModeToggle) {
            $widgets['models']['widget'] = 'PhpDebugBar.Widgets.LaravelModelsWidget';
        }

        return $widgets;
    }

    public function getAssets(): array
    {
        if (!$this->strictModeToggle) {
            return [];
        }

        return [
            'js' => __DIR__ . '/../../resources/models/widget.js',
        ];
    }
}
