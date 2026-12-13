<?php

declare(strict_types=1);

namespace Fruitcake\LaravelDebugbar\Support;

use Illuminate\Database\Eloquent\Model;

/**
 * Runtime overrides for Eloquent strict mode (Model::shouldBeStrict()).
 *
 * The debugbar is rendered at the end of a request, so a checkbox toggle can
 * only affect subsequent requests. The widget therefore stores the chosen
 * settings in a cookie, and the overrides are applied after all service
 * providers have booted (so they win over Model::shouldBeStrict() calls in
 * e.g. AppServiceProvider::boot()), but before the request is handled.
 *
 * Only settings present in the cookie are overridden; absent settings keep
 * whatever the application configured. This is opt-in via the
 * debugbar.options.models.strict_mode_toggle config option and only runs
 * while the debugbar itself is enabled.
 */
class ModelStrictMode
{
    public const COOKIE = 'debugbar_model_strict';

    /**
     * Setting key => label. These are the three settings enabled together
     * by Model::shouldBeStrict().
     *
     * @var array<string, string>
     */
    public const SETTINGS = [
        'prevent_lazy_loading' => 'Model::preventLazyLoading',
        'prevent_accessing_missing_attributes' => 'Model::preventAccessingMissingAttributes',
        'prevent_silently_discarding_attributes' => 'Model::preventSilentlyDiscardingAttributes',
    ];

    /**
     * The application-configured state, captured before the first override.
     * Used to restore settings that are no longer overridden, which matters
     * in long-running workers (Octane) where Model's static state survives
     * across requests. In a classic per-request process this is simply the
     * state after the application providers booted.
     *
     * @var array<string, bool>|null
     */
    protected static ?array $baseline = null;

    /**
     * Parse and validate the override cookie. Unknown keys and non-boolean
     * values are ignored, so a malformed cookie can never change behaviour.
     *
     * @return array<string, bool>
     */
    public static function overridesFromCookie(mixed $cookie): array
    {
        if (!is_string($cookie) || $cookie === '') {
            return [];
        }

        $decoded = json_decode($cookie, true);
        if (!is_array($decoded)) {
            return [];
        }

        $overrides = [];
        foreach (array_keys(self::SETTINGS) as $key) {
            if (array_key_exists($key, $decoded) && is_bool($decoded[$key])) {
                $overrides[$key] = $decoded[$key];
            }
        }

        return $overrides;
    }

    /**
     * Apply cookie overrides on top of the application-configured state.
     * Settings without an override are restored to the baseline, so removing
     * the cookie returns the application to its configured behaviour.
     *
     * @param array<string, bool> $overrides
     */
    public static function apply(array $overrides): void
    {
        self::$baseline ??= self::current();

        Model::preventLazyLoading($overrides['prevent_lazy_loading'] ?? self::$baseline['prevent_lazy_loading']);
        Model::preventAccessingMissingAttributes($overrides['prevent_accessing_missing_attributes'] ?? self::$baseline['prevent_accessing_missing_attributes']);
        Model::preventSilentlyDiscardingAttributes($overrides['prevent_silently_discarding_attributes'] ?? self::$baseline['prevent_silently_discarding_attributes']);
    }

    /**
     * The currently effective state of each strict-mode setting.
     *
     * @return array<string, bool>
     */
    public static function current(): array
    {
        return [
            'prevent_lazy_loading' => Model::preventsLazyLoading(),
            'prevent_accessing_missing_attributes' => Model::preventsAccessingMissingAttributes(),
            'prevent_silently_discarding_attributes' => Model::preventsSilentlyDiscardingAttributes(),
        ];
    }

    /**
     * Forget the captured baseline. Mainly for tests and worker resets;
     * the next apply() call captures a fresh baseline.
     */
    public static function resetBaseline(): void
    {
        self::$baseline = null;
    }
}
