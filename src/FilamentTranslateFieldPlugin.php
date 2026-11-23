<?php

namespace SolutionForest\FilamentTranslateField;

use Closure;
use Filament\Contracts\Plugin;
use Filament\Panel;
use RuntimeException;

class FilamentTranslateFieldPlugin implements Plugin
{
    /**
     * @var array<string>
     */
    protected array $defaultLocales = [];

    protected ?Closure $getLocaleLabelUsing = null;

    public function getId(): string
    {
        return 'filament-translate-field';
    }

    public function register(Panel $panel): void
    {
        //
    }

    public function boot(Panel $panel): void
    {
        //
    }

    public static function make(): static
    {
        $plugin = app(static::class);

        if (! $plugin instanceof static) {
            throw new RuntimeException(static::class . ' could not be resolved from the container.');
        }

        return $plugin;
    }

    public static function get(): static
    {
        $plugin = filament(static::make()->getId());

        if (! $plugin instanceof static) {
            throw new RuntimeException('The [filament-translate-field] plugin is not registered on the current panel.');
        }

        return $plugin;
    }

    /**
     * @param  array<string> | null  $defaultLocales
     */
    public function defaultLocales(?array $defaultLocales = null): static
    {
        $this->defaultLocales = $defaultLocales ?? [];

        return $this;
    }

    public function getLocaleLabelUsing(?Closure $callback): static
    {
        $this->getLocaleLabelUsing = $callback;

        return $this;
    }

    /**
     * @return array<string>
     */
    public function getDefaultLocales(): array
    {
        return $this->defaultLocales;
    }

    public function getLocaleLabel(string $locale, ?string $displayLocale = null): ?string
    {
        $displayLocale ??= app()->getLocale();

        $label = null;

        if ($callback = $this->getLocaleLabelUsing) {
            $resolved = $callback($locale, $displayLocale);
            $label = is_string($resolved) ? $resolved : null;
        }

        if ($label !== null) {
            return $label;
        }

        $fallback = locale_get_display_name($locale, $displayLocale);

        return $fallback !== false ? $fallback : null;
    }
}
