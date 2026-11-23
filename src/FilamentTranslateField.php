<?php

namespace SolutionForest\FilamentTranslateField;

use Closure;

class FilamentTranslateField
{
    /**
     * @var array<string>|null
     */
    protected ?array $defaultLocales = null;

    protected ?Closure $getLocaleLabelUsing = null;

    /**
     * @param  array<string> | null  $defaultLocales
     */
    public function defaultLocales(?array $defaultLocales = null): static
    {
        $this->defaultLocales = $defaultLocales;

        return $this;
    }

    /**
     * @return array<string>
     */
    public function getDefaultLocales(): array
    {
        if ($this->defaultLocales !== null) {
            return $this->defaultLocales;
        }

        $locales = config('filament-translate-field.locales', []);

        if (! is_array($locales)) {
            return [];
        }

        return array_values(array_filter($locales, 'is_string'));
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

    public function getLocaleLabelUsing(?Closure $callback): static
    {
        $this->getLocaleLabelUsing = $callback;

        return $this;
    }
}
