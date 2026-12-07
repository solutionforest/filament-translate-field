<?php

use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Schema;
use Illuminate\Contracts\View\View;
use Livewire\Livewire;
use SolutionForest\FilamentTranslateField\Forms\Component\Translate;
use SolutionForest\FilamentTranslateField\Tests\Forms\Fixtures\Livewire as FormLivewireComponent;
use SolutionForest\FilamentTranslateField\Tests\TestCase;

uses(TestCase::class);

it('renders and saves a RichEditor whose name is not "content"', function () {
    Livewire::test(RichEditorNamedTextComponent::class)
        ->assertSuccessful()
        ->fillForm(['text' => ['en' => '<p>Hello</p>', 'fr' => '<p>Bonjour</p>']])
        ->call('save')
        ->assertSet('saved', ['text' => ['en' => '<p>Hello</p>', 'fr' => '<p>Bonjour</p>']]);
});

class RichEditorNamedTextComponent extends FormLivewireComponent
{
    public array $saved = [];

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Translate::make()->schema([RichEditor::make('text')])->locales(['en', 'fr']),
            ])
            ->statePath('data');
    }

    public function mount(): void
    {
        $this->form->fill();
    }

    public function save(): void
    {
        $this->saved = $this->form->getState();
    }

    public function render(): View
    {
        return view('forms.fixtures.form');
    }
}
