<?php

use Filament\Panel;
use SolutionForest\FilamentTranslateField\FilamentTranslateFieldPlugin;
use SolutionForest\FilamentTranslateField\Tests\TestCase;

uses(TestCase::class);

it('returns its identifier', function () {
    expect(FilamentTranslateFieldPlugin::make()->getId())->toBe('filament-translate-field');
});

it('stores the default locales and treats null as empty', function () {
    $plugin = FilamentTranslateFieldPlugin::make()
        ->defaultLocales(['en', 'fr']);

    expect($plugin->getDefaultLocales())->toBe(['en', 'fr']);

    $plugin->defaultLocales(null);

    expect($plugin->getDefaultLocales())->toBe([]);
});

it('uses the custom locale label callback', function () {
    $plugin = FilamentTranslateFieldPlugin::make()
        ->getLocaleLabelUsing(fn (string $locale, string $displayLocale): string => "{$locale}:{$displayLocale}");

    expect($plugin->getLocaleLabel('en', 'fr'))->toBe('en:fr');
});

it('falls back to the native label when no callback is set', function () {
    expect(FilamentTranslateFieldPlugin::make()->getLocaleLabel('fr', 'en'))->toBe('French');
});

it('falls back to the native label when the callback returns a non string', function () {
    $plugin = FilamentTranslateFieldPlugin::make()
        ->getLocaleLabelUsing(fn () => null);

    expect($plugin->getLocaleLabel('fr', 'en'))->toBe('French');
});

it('registers and boots without side effects', function () {
    $panel = Panel::make()->id('test-plugin');
    $plugin = FilamentTranslateFieldPlugin::make();

    $plugin->register($panel);
    $plugin->boot($panel);

    expect($plugin->getId())->toBe('filament-translate-field');
});

it('throws when resolved from a panel that does not register it', function () {
    FilamentTranslateFieldPlugin::get();
})->throws(LogicException::class);
