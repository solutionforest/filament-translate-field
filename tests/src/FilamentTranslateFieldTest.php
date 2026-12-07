<?php

use SolutionForest\FilamentTranslateField\Facades\FilamentTranslateField as FilamentTranslateFieldFacade;
use SolutionForest\FilamentTranslateField\FilamentTranslateField;
use SolutionForest\FilamentTranslateField\Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    FilamentTranslateFieldFacade::clearResolvedInstances();
});

it('stores explicitly configured default locales', function () {
    $translateField = new FilamentTranslateField;

    expect($translateField->defaultLocales(['en', 'fr']))
        ->toBe($translateField)
        ->and($translateField->getDefaultLocales())
        ->toBe(['en', 'fr']);
});

it('falls back to the configured locales when none are set explicitly', function () {
    config()->set('filament-translate-field.locales', ['en', 'fr']);

    expect((new FilamentTranslateField)->getDefaultLocales())->toBe(['en', 'fr']);
});

it('filters non string locales coming from the configuration', function () {
    config()->set('filament-translate-field.locales', ['en', 123, null, true, 'fr']);

    expect((new FilamentTranslateField)->getDefaultLocales())->toBe(['en', 'fr']);
});

it('returns an empty array when the configured locales are not an array', function () {
    config()->set('filament-translate-field.locales', 'en');

    expect((new FilamentTranslateField)->getDefaultLocales())->toBe([]);
});

it('returns an empty array when no locales are configured', function () {
    config()->set('filament-translate-field.locales', []);

    expect((new FilamentTranslateField)->getDefaultLocales())->toBe([]);
});

it('uses the custom locale label callback', function () {
    $translateField = (new FilamentTranslateField)
        ->getLocaleLabelUsing(fn (string $locale, string $displayLocale): string => "{$locale}:{$displayLocale}");

    expect($translateField->getLocaleLabel('en', 'fr'))->toBe('en:fr');
});

it('falls back to the native label when the callback returns a non string', function () {
    $translateField = (new FilamentTranslateField)
        ->getLocaleLabelUsing(fn () => null);

    expect($translateField->getLocaleLabel('en', 'en'))->toBe('English');
});

it('returns the native display name for a locale', function () {
    expect((new FilamentTranslateField)->getLocaleLabel('fr', 'en'))->toBe('French');
});

it('uses the application locale as the display locale by default', function () {
    app()->setLocale('fr');

    expect((new FilamentTranslateField)->getLocaleLabel('en'))->toBe('anglais');
});

it('resolves a shared instance through the facade', function () {
    FilamentTranslateFieldFacade::defaultLocales(['de']);

    expect(FilamentTranslateFieldFacade::getDefaultLocales())->toBe(['de'])
        ->and(FilamentTranslateFieldFacade::getLocaleLabel('en', 'en'))->toBe('English');
});
