<?php

namespace SolutionForest\FilamentTranslateField\Forms\Component;

use Closure;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\Field;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Concerns\CanPersistTab;
use Filament\Schemas\Components\Concerns\HasLabel;
use Filament\Schemas\Contracts\HasRenderHookScopes;
use Filament\Schemas\Schema;
use Filament\Support\Concerns\CanBeContained;
use Filament\Support\Concerns\HasExtraAlpineAttributes;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Collection;
use SolutionForest\FilamentTranslateField\Facades\FilamentTranslateField;
use SolutionForest\FilamentTranslateField\Forms\Component\Translate\Tab;

class Translate extends Component
{
    use CanBeContained;
    use CanPersistTab;
    use HasExtraAlpineAttributes;
    use HasLabel;

    protected string $view = 'filament-translate-field::forms.components.translate';

    /**
     * @var array<string> | Collection<int, string> | Closure | null
     */
    protected array | Collection | Closure | null $locales = null;

    /**
     * @var array<string> | Collection<int, string> | Closure
     */
    protected array | Collection | Closure $exclude = [];

    /**
     * @var array<string, string> | Collection<string, string> | Closure | null
     */
    protected array | Collection | Closure | null $localeLabels = null;

    protected Closure | bool $hasPrefixLocaleLabel = false;

    protected Closure | bool $hasSuffixLocaleLabel = false;

    protected ?Closure $fieldTranslatableLabel = null;

    protected ?Closure $preformLocaleLabelUsing = null;

    protected int | Closure $activeTab = 1;

    protected string | Closure | null $tabQueryStringKey = null;

    protected string | Closure | null $livewireProperty = null;

    protected bool | Closure $isVertical = false;

    /**
     * @var array<string>
     */
    protected array $startRenderHooks = [];

    /**
     * @var array<string>
     */
    protected array $endRenderHooks = [];

    /**
     * @param  array<Component | Action | ActionGroup | string | Htmlable>  $schema
     */
    final public function __construct(array $schema = [])
    {
        $this->schema($schema);
    }

    /**
     * @param  array<Component | Action | ActionGroup | string | Htmlable>  $schema
     */
    public static function make(array $schema = []): static
    {
        $static = app(static::class, ['schema' => $schema]);

        if (! $static instanceof static) {
            throw new \RuntimeException(static::class . ' could not be resolved from the container.');
        }

        $static->configure();

        return $static;
    }

    /**
     * @param  array<string> | Collection<int, string> | Closure  $exclude
     */
    public function exclude(Closure | array | Collection $exclude): static
    {
        $this->exclude = $exclude;

        return $this;
    }

    /**
     * @param  Closure | array<string> | Collection<int, string>  $locales
     */
    public function locales(Closure | array | Collection $locales): static
    {
        $this->locales = $locales;

        return $this;
    }

    /**
     * @param  Closure | array<string, string> | Collection<string, string>  $labels
     */
    public function localeLabels(Closure | array | Collection $labels): static
    {
        $this->localeLabels = $labels;

        return $this;
    }

    public function prefixLocaleLabel(Closure | bool $condition = true): static
    {
        $this->hasPrefixLocaleLabel = $condition;

        return $this;
    }

    public function suffixLocaleLabel(Closure | bool $condition = true): static
    {
        $this->hasSuffixLocaleLabel = $condition;

        return $this;
    }

    public function fieldTranslatableLabel(?Closure $fieldTranslatableLabel = null): static
    {
        $this->fieldTranslatableLabel = $fieldTranslatableLabel;

        return $this;
    }

    public function preformLocaleLabelUsing(?Closure $preformLocaleLabelUsing = null): static
    {
        $this->preformLocaleLabelUsing = $preformLocaleLabelUsing;

        return $this;
    }

    /**
     * @param  array<int | string, Action | Closure> | null  $actions
     */
    public function actions(?array $actions): static
    {
        $registered = [];

        foreach ($actions ?? [] as $name => $action) {
            if ($action instanceof Action) {
                $actionName = $action->getName();

                if (is_string($actionName)) {
                    $registered[$actionName] = $action;
                }

                continue;
            }

            $registered[is_string($name) ? $name : (string) $name] = $action;
        }

        $this->actions = $registered;

        return $this;
    }

    public function activeTab(int | Closure $activeTab): static
    {
        $this->activeTab = $activeTab;

        return $this;
    }

    public function persistTabInQueryString(string | Closure | null $key = 'tab'): static
    {
        $this->tabQueryStringKey = $key;

        return $this;
    }

    /**
     * @return array<string> | Collection<int, string>
     */
    public function getLocales(): array | Collection
    {
        $locales = $this->evaluate($this->locales) ?? FilamentTranslateField::getDefaultLocales();

        if ($locales instanceof Collection) {
            return $locales
                ->filter(fn (mixed $locale): bool => is_string($locale))
                ->values();
        }

        if (! is_array($locales)) {
            return [];
        }

        return array_values(array_filter($locales, 'is_string'));
    }

    /**
     * @return array<string, string>
     */
    public function getLocaleLabels(): array
    {
        $labels = $this->evaluate($this->localeLabels);

        if ($labels instanceof Collection) {
            $labels = $labels->all();
        }

        if (is_array($labels)) {
            $normalized = [];

            foreach ($labels as $locale => $label) {
                $key = is_string($locale) ? $locale : (string) $locale;

                if (is_string($label) && $label !== '') {
                    $normalized[$key] = $label;
                }
            }

            return $normalized;
        }

        $fallback = [];

        foreach ($this->getLocales() as $locale) {
            $fallback[$locale] = FilamentTranslateField::getLocaleLabel($locale, $locale) ?? $locale;
        }

        return $fallback;
    }

    public function getLocaleLabel(string $locale): string
    {
        $labels = $this->evaluate($this->localeLabels, [
            'locale' => $locale,
        ]) ?? FilamentTranslateField::getLocaleLabel($locale, $locale);

        $label = null;

        if (is_array($labels)) {
            $resolved = data_get($labels, $locale);
            $label = is_string($resolved) && $resolved !== '' ? $resolved : null;
        } elseif (is_string($labels) && $labels !== '') {
            $label = $labels;
        }

        return $label ?? $locale;
    }

    public function hasPrefixLocaleLabel(Component $component, string $locale): bool
    {
        return boolval($this->evaluate($this->hasPrefixLocaleLabel, [
            'field' => $component,
            'locale' => $locale,
        ]) ?? false);
    }

    public function hasSuffixLocaleLabel(Component $component, string $locale): bool
    {
        return boolval($this->evaluate($this->hasSuffixLocaleLabel, [
            'field' => $component,
            'locale' => $locale,
        ]) ?? false);
    }

    public function getFieldTranslatableLabel(Component $component, string $locale): ?string
    {
        $label = $this->evaluate($this->fieldTranslatableLabel, [
            'field' => $component,
            'locale' => $locale,
        ]);

        return is_string($label) ? $label : null;
    }

    /**
     * @return array<Component>
     */
    public function getChildComponentsByLocale(string $locale): array
    {
        $components = $this->evaluate($this->childComponents['default'] ?? [], [
            'locale' => $locale,
        ]) ?? [];

        if (! is_array($components)) {
            return [];
        }

        return array_values(array_filter($components, fn (mixed $component): bool => $component instanceof Component));
    }

    public function getActiveTab(): int
    {
        if ($this->isTabPersistedInQueryString()) {
            $queryStringTab = request()->query($this->getTabQueryStringKey());

            $tabs = collect($this->getChildSchemas())
                ->map(fn (Schema $schema) => collect($schema->getComponents())->first() ?? null)
                ->values();

            foreach ($tabs as $index => $tab) {
                if (! $tab instanceof Tab) {
                    continue;
                }

                if ($tab->getId() !== $queryStringTab) {
                    continue;
                }

                return $index + 1;
            }
        }

        $activeTab = $this->evaluate($this->activeTab, ['locales' => $this->getLocales()]);

        return is_int($activeTab) ? $activeTab : 1;
    }

    public function getTabQueryStringKey(): ?string
    {
        $key = $this->evaluate($this->tabQueryStringKey);

        return is_string($key) ? $key : null;
    }

    public function isTabPersistedInQueryString(): bool
    {
        return filled($this->getTabQueryStringKey());
    }

    /**
     * @return array<Schema>
     */
    public function getChildSchemas(bool $withHidden = false): array
    {
        $containers = [];

        $locales = $this->getLocales();

        foreach ($locales as $locale) {
            $containers[$locale] = Schema::make($this->getLivewire())
                ->parentComponent($this)
                ->components([
                    Tab::make($locale)
                        ->label($this->getLocaleLabel($locale))
                        ->locale($locale)
                        ->schema(function () use ($locale) {
                            // Prepare actions for locale
                            $actions = array_map(
                                fn (Action $action): Action => $this->prepareActionForLocale($action, $locale),
                                $this->getActions(),
                            );

                            $components = array_map(
                                fn (Component $component): Component => $this->prepareTranslateLocaleComponent($component, $locale),
                                $this->getChildComponentsByLocale($locale),
                            );

                            return collect($components)
                                ->when(
                                    count($actions) > 0,
                                    function (Collection $collection) use ($actions) {
                                        return $collection->prepend(
                                            Actions::make($actions)
                                                // Align to end
                                                ->alignEnd()
                                        );
                                    }
                                )
                                ->all();
                        }),
                ])
                ->getClone();
        }

        return $containers;
    }

    protected function prepareActionForLocale(Action $action, string $locale): Action
    {
        $cloned = clone $action;
        $cloned->name("{$action->getName()}_{$locale}");

        $arguments = $cloned->getArguments();
        $arguments['locale'] = $locale;

        // Invoking (rather than just calling `arguments()`) makes the locale part of the
        // `mountAction()` call rendered in the browser, so it is available when the action runs.
        return $cloned($arguments);
    }

    protected function prepareTranslateLocaleComponent(Component $component, string $locale): Component
    {
        $localeComponent = clone $component;

        $hasName = $localeComponent instanceof Field || method_exists($localeComponent, 'getName');

        if ($hasName) {
            $localeComponentName = $this->getComponentName($localeComponent);

            if (filled($localeComponentName) && ! in_array($localeComponentName, $this->getExclude(), true)) {
                if (method_exists($localeComponent, 'label')) {
                    $currentLabel = method_exists($component, 'getLabel') ? $component->getLabel() : null;
                    $localeComponent->label($this->getFieldTranslatableLabel($component, $locale) ?? $currentLabel);
                }

                $localeLabel = $this->getLocaleLabel($locale);
                $performedLocaleLabel = $this->resolvePerformedLocaleLabel($locale, $localeLabel);

                if (method_exists($localeComponent, 'label')) {
                    if ($this->hasPrefixLocaleLabel($component, $locale)) {
                        $existing = $this->stringifyLabel(
                            method_exists($localeComponent, 'getLabel') ? $localeComponent->getLabel() : ''
                        );
                        $localeComponent->label("{$performedLocaleLabel} {$existing}");
                    }
                    if ($this->hasSuffixLocaleLabel($component, $locale)) {
                        $existing = $this->stringifyLabel(
                            method_exists($localeComponent, 'getLabel') ? $localeComponent->getLabel() : ''
                        );
                        $localeComponent->label("{$existing} {$performedLocaleLabel}");
                    }
                }

                // Spatie translatable field format
                if (method_exists($localeComponent, 'name')) {
                    $localeComponent->name($localeComponentName . '.' . $locale);
                }

                $localeComponent->statePath($this->getComponentName($localeComponent) ?? ($localeComponentName . '.' . $locale));
                $localeComponent->flushCachedAbsoluteStatePath();
            }

            return $localeComponent;
        }

        $childComponents = $localeComponent->getDefaultChildComponents();

        if ($childComponents instanceof Schema) {
            $childComponents = $childComponents->getComponents();
        }

        if ($childComponents !== []) {
            $localeComponent->schema(
                array_map(
                    function (mixed $childComponent) use ($locale): mixed {
                        return $childComponent instanceof Component
                            ? $this->prepareTranslateLocaleComponent($childComponent, $locale)
                            : $childComponent;
                    },
                    $childComponents,
                )
            );
        }

        return $localeComponent;
    }

    /**
     * @return array<mixed>
     */
    protected function resolveDefaultClosureDependencyForEvaluationByName(string $parameterName): array
    {
        if ($parameterName == 'locales') {
            return [$this->getLocales()];
        }

        return parent::resolveDefaultClosureDependencyForEvaluationByName($parameterName);
    }

    /**
     * @param  array<string>  $hooks
     */
    public function startRenderHooks(array $hooks): static
    {
        $this->startRenderHooks = $hooks;

        return $this;
    }

    /**
     * @param  array<string>  $hooks
     */
    public function endRenderHooks(array $hooks): static
    {
        $this->endRenderHooks = $hooks;

        return $this;
    }

    /**
     * @return array<string>
     */
    public function getStartRenderHooks(): array
    {
        return $this->startRenderHooks;
    }

    /**
     * @return array<string>
     */
    public function getEndRenderHooks(): array
    {
        return $this->endRenderHooks;
    }

    /**
     * @return array<string>
     */
    public function getRenderHookScopes(): array
    {
        $livewire = $this->getLivewire();

        if (! ($livewire instanceof HasRenderHookScopes)) {
            return [];
        }

        return $livewire->getRenderHookScopes();
    }

    public function livewireProperty(string | Closure | null $property): static
    {
        $this->livewireProperty = $property;

        return $this;
    }

    public function getLivewireProperty(): ?string
    {
        $property = $this->evaluate($this->livewireProperty);

        return is_string($property) ? $property : null;
    }

    public function vertical(bool | Closure $condition = true): static
    {
        $this->isVertical = $condition;

        return $this;
    }

    public function isVertical(): bool
    {
        return (bool) $this->evaluate($this->isVertical);
    }

    /**
     * @return array<string>
     */
    protected function getExclude(): array
    {
        $exclude = $this->evaluate($this->exclude) ?? [];

        if ($exclude instanceof Collection) {
            $exclude = $exclude->all();
        }

        if (! is_array($exclude)) {
            return [];
        }

        return array_values(array_filter($exclude, 'is_string'));
    }

    protected function getComponentName(Component $component): ?string
    {
        if ($component instanceof Field) {
            return $component->getName();
        }

        if (method_exists($component, 'getName')) {
            $name = $component->getName();

            return is_string($name) ? $name : null;
        }

        return null;
    }

    protected function resolvePerformedLocaleLabel(string $locale, string $localeLabel): string
    {
        $performedLocaleLabel = null;

        if ($this->preformLocaleLabelUsing) {
            $resolved = $this->evaluate($this->preformLocaleLabelUsing, [
                'locale' => $locale,
                'label' => $localeLabel,
            ]);
            $performedLocaleLabel = is_string($resolved) ? $resolved : null;
        }

        if (! $performedLocaleLabel) {
            return "({$localeLabel})";
        }

        return $performedLocaleLabel;
    }

    protected function stringifyLabel(mixed $label): string
    {
        if ($label instanceof Htmlable) {
            return $label->toHtml();
        }

        return is_string($label) ? $label : '';
    }
}
