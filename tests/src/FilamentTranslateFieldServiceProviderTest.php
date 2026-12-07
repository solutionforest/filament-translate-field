<?php

use Filament\Support\Facades\FilamentAsset;
use SolutionForest\FilamentTranslateField\Tests\TestCase;

uses(TestCase::class);

it('merges the package configuration', function () {
    expect(config('filament-translate-field.locales'))->toBeArray();
});

it('registers the package views', function () {
    expect(view()->exists('filament-translate-field::forms.components.translate'))->toBeTrue()
        ->and(view()->exists('filament-translate-field::forms.components.translate-tab'))->toBeTrue();
});

it('registers the compiled stylesheet when it exists', function () {
    $styles = FilamentAsset::getStyles(['solution-forest/filament-translate-field']);

    expect($styles)->not->toBeEmpty();
});
