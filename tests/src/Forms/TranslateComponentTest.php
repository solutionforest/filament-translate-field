<?php

use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component as SchemaComponent;
use Illuminate\Support\Collection;
use SolutionForest\FilamentTranslateField\Facades\FilamentTranslateField as FilamentTranslateFieldFacade;
use SolutionForest\FilamentTranslateField\Forms\Component\Translate;
use SolutionForest\FilamentTranslateField\Forms\Component\Translate\Tab;
use SolutionForest\FilamentTranslateField\Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    FilamentTranslateFieldFacade::clearResolvedInstances();
});

it('returns the configured locales and filters non strings', function () {
    $translate = Translate::make()->locales(['en', 1, 'fr']);

    expect($translate->getLocales())->toBe(['en', 'fr']);
});

it('returns a filtered collection when locales are a collection', function () {
    $translate = Translate::make()->locales(collect(['en', 'fr', 5]));

    expect($translate->getLocales())->toBeInstanceOf(Collection::class)
        ->and($translate->getLocales()->all())->toBe(['en', 'fr']);
});

it('falls back to the globally configured default locales', function () {
    config()->set('filament-translate-field.locales', ['en', 'fr']);

    expect(Translate::make()->getLocales())->toBe(['en', 'fr']);
});

it('returns an empty array when configured locales are not iterable', function () {
    config()->set('filament-translate-field.locales', 'en');

    expect(Translate::make()->getLocales())->toBe([]);
});

it('normalizes an array of locale labels and drops invalid entries', function () {
    $translate = Translate::make()
        ->locales(['en', 'fr'])
        ->localeLabels(['en' => 'English', 'fr' => '', 'de' => 5]);

    expect($translate->getLocaleLabels())->toBe(['en' => 'English']);
});

it('normalizes a collection of locale labels', function () {
    $translate = Translate::make()
        ->locales(['en', 'fr'])
        ->localeLabels(collect(['en' => 'English', 'fr' => 'French']));

    expect($translate->getLocaleLabels())->toBe(['en' => 'English', 'fr' => 'French']);
});

it('builds fallback labels for every locale', function () {
    $translate = Translate::make()->locales(['en', 'fr']);

    expect(array_keys($translate->getLocaleLabels()))->toBe(['en', 'fr']);
});

it('resolves a single locale label from an array of labels', function () {
    $translate = Translate::make()
        ->locales(['en', 'fr'])
        ->localeLabels(['en' => 'Ingles']);

    expect($translate->getLocaleLabel('en'))->toBe('Ingles')
        ->and($translate->getLocaleLabel('fr'))->toBe('fr');
});

it('resolves a single locale label from a closure', function () {
    $translate = Translate::make()
        ->locales(['en', 'fr'])
        ->localeLabels(fn (string $locale): string => strtoupper($locale));

    expect($translate->getLocaleLabel('en'))->toBe('EN');
});

it('resolves the default native locale label', function () {
    expect(Translate::make()->getLocaleLabel('en'))->toBe('English');
});

it('evaluates prefix and suffix label conditions per field and locale', function () {
    $field = TextInput::make('title');

    $translate = Translate::make()
        ->prefixLocaleLabel(fn (SchemaComponent $field, string $locale): bool => $locale === 'en')
        ->suffixLocaleLabel(fn (SchemaComponent $field, string $locale): bool => $locale === 'fr');

    expect($translate->hasPrefixLocaleLabel($field, 'en'))->toBeTrue()
        ->and($translate->hasPrefixLocaleLabel($field, 'fr'))->toBeFalse()
        ->and($translate->hasSuffixLocaleLabel($field, 'en'))->toBeFalse()
        ->and($translate->hasSuffixLocaleLabel($field, 'fr'))->toBeTrue();
});

it('resolves the field translatable label', function () {
    $field = TextInput::make('title');

    $translate = Translate::make()
        ->fieldTranslatableLabel(fn (SchemaComponent $field, string $locale): string => "{$locale} label");

    expect($translate->getFieldTranslatableLabel($field, 'en'))->toBe('en label')
        ->and(Translate::make()->getFieldTranslatableLabel($field, 'en'))->toBeNull();
});

it('exposes the start and end render hooks', function () {
    $translate = Translate::make()
        ->startRenderHooks(['start-one', 'start-two'])
        ->endRenderHooks(['end-one']);

    expect($translate->getStartRenderHooks())->toBe(['start-one', 'start-two'])
        ->and($translate->getEndRenderHooks())->toBe(['end-one']);
});

it('resolves the default active tab', function () {
    expect(Translate::make()->getActiveTab())->toBe(1);
});

it('evaluates an integer active tab', function () {
    expect(Translate::make()->activeTab(2)->getActiveTab())->toBe(2);
});

it('evaluates a closure active tab', function () {
    expect(Translate::make()->activeTab(fn (): int => 3)->getActiveTab())->toBe(3);
});

it('falls back to the first tab when the active tab is not an integer', function () {
    expect(Translate::make()->activeTab(fn (): string => 'two')->getActiveTab())->toBe(1);
});

it('resolves the tab query string key', function () {
    expect(Translate::make()->persistTabInQueryString()->getTabQueryStringKey())->toBe('tab')
        ->and(Translate::make()->persistTabInQueryString('section')->getTabQueryStringKey())->toBe('section')
        ->and(Translate::make()->persistTabInQueryString(null)->getTabQueryStringKey())->toBeNull();
});

it('reports whether the tab is persisted in the query string', function () {
    expect(Translate::make()->isTabPersistedInQueryString())->toBeFalse()
        ->and(Translate::make()->persistTabInQueryString('tab')->isTabPersistedInQueryString())->toBeTrue();
});

it('resolves the livewire property and vertical flag', function () {
    expect(Translate::make()->getLivewireProperty())->toBeNull()
        ->and(Translate::make()->livewireProperty('activeLocale')->getLivewireProperty())->toBe('activeLocale')
        ->and(Translate::make()->livewireProperty(fn () => 5)->getLivewireProperty())->toBeNull()
        ->and(Translate::make()->isVertical())->toBeFalse()
        ->and(Translate::make()->vertical()->isVertical())->toBeTrue()
        ->and(Translate::make()->vertical(false)->isVertical())->toBeFalse();
});

it('registers actions by their name and clears them with null', function () {
    $translate = Translate::make()->actions([
        Action::make('fill'),
        'custom' => Action::make('other'),
    ]);

    expect($translate->getActions())
        ->toHaveKey('fill')
        ->toHaveKey('other');

    $cleared = Translate::make()
        ->actions([Action::make('fill')])
        ->actions(null);

    expect($cleared->getActions())->toBe([]);
});

it('exposes the locale on a translate tab', function () {
    $tab = Tab::make('fr')->locale('fr');

    expect($tab->getLocale())->toBe('fr')
        ->and(Tab::make()->getLocale())->toBeNull();
});
