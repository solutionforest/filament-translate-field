# Changelog

All notable changes to `filament-translate-field` will be documented in this file.

## 2.2.1 - 2026-12-07

- fix: require Filament ^4.17.5 — fixes RichEditor dot-notation names (#26) and a fatal in the tabs component on 4.15.2–4.17.4
- test: RichEditor regression test; dev: allow orchestra/testbench ^10 (#48)

## 3.1.1 - 2026-12-07

- fix: align translate tabs with Filament schemas 5.10.2+ Alpine API (#45, #44)
- fix: pass locale to translate actions and space livewire-property panels (#41, #25, #31)

## 3.1.0 - 2026-10-29

### What's Changed

- Fix translated fields invisible on first load (no tab active) by aligning translate tabs with Filament schemas Alpine API (`hasTabPanels`, `schemaKey`, `tablist`, `selectTab`)
- Require `filament/filament` `^5.10.2`
- Document Filament ↔ plugin version matrix in README

* Bump ramsey/composer-install from 3 to 4 by @dependabot[bot] in https://github.com/solutionforest/filament-translate-field/pull/36
* Bump nick-fields/retry from 3 to 4 by @dependabot[bot] in https://github.com/solutionforest/filament-translate-field/pull/37
* Bump dependabot/fetch-metadata from 2.5.0 to 3.1.0 by @dependabot[bot] in https://github.com/solutionforest/filament-translate-field/pull/40
* Bump actions/cache from 5 to 6 by @dependabot[bot] in https://github.com/solutionforest/filament-translate-field/pull/43
* Bump actions/checkout from 6 to 7 by @dependabot[bot] in https://github.com/solutionforest/filament-translate-field/pull/42

### Compatibility

- Filament **v5.10.2+**
- For Filament ≤5.10.1, stay on **3.0.3**

**Full Changelog**: https://github.com/solutionforest/filament-translate-field/compare/3.0.3...3.1.0

## 2.2.0 - 2026-10-29

### What's Changed

- Fix translated fields invisible on first load (no tab active) by aligning translate tabs with Filament schemas Alpine API (`hasTabPanels`, `schemaKey`, `tablist`, `selectTab`)
- Require `filament/filament` `^4.15.2`
- Document Filament ↔ plugin version matrix in README

### Compatibility

- Filament **v4.15.2+**
- For Filament ≤4.15.1, stay on **2.1.3**

**Full Changelog**: https://github.com/solutionforest/filament-translate-field/compare/2.1.3...2.2.0

## 3.0.3 - 2026-04-30

### 🐛 Bug Fixes

- **fix: vertical layout not applied when `livewireProperty` is set** - When `livewireProperty` was configured, the `fi-vertical` class and `:vertical` prop were not correctly applied to the tabs container, causing vertical tab styling to be ignored.

**Full Changelog**: https://github.com/solutionforest/filament-translate-field/compare/3.0.2...3.0.3

## 3.0.2 - 2026-04-30

### 🐛 Bug Fixes

- **Fixed vertical layout rendering when `isVertical()` is `true`** — Tab panels and navigation were not displaying correctly in vertical orientation. The wrapper layout now properly supports side-by-side tab navigation and content when vertical mode is enabled.

**Full Changelog**: https://github.com/solutionforest/filament-translate-field/compare/3.0.1...3.0.2

## 2.1.2 - 2026-04-30

### 🐛 Bug Fixes

- **Fixed vertical layout rendering when `isVertical()` is `true`** — Tab panels and navigation were not displaying correctly in vertical orientation. The wrapper layout now properly supports side-by-side tab navigation and content when vertical mode is enabled.

**Full Changelog**: https://github.com/solutionforest/filament-translate-field/compare/2.1.1...2.1.2

## 3.0.1 - 2026-04-29

### What's Changed

* Bump aglipanci/laravel-pint-action from 2.5 to 2.6 by @dependabot[bot] in https://github.com/solutionforest/filament-translate-field/pull/19
* Fix TypeError in tabs.js for non-scrollable Translate tabs by @buzkall in https://github.com/solutionforest/filament-translate-field/pull/38

### New Contributors

* @buzkall made their first contribution in https://github.com/solutionforest/filament-translate-field/pull/38

**Full Changelog**: https://github.com/solutionforest/filament-translate-field/compare/3.0.0...3.0.1

## 2.1.1 - 2026-04-29

### What's Changed

* Bump aglipanci/laravel-pint-action from 2.5 to 2.6 by @dependabot[bot] in https://github.com/solutionforest/filament-translate-field/pull/19

**Full Changelog**: https://github.com/solutionforest/filament-translate-field/compare/3.0.0...2.1.1

## 3.0.0 - 2026-02-02

### v4.0.0 Release

This major release upgrades the Filament Translate Field Plugin to support Filament v5, bringing enhanced compatibility and new features aligned with the latest Filament framework.

#### What's New

- Full compatibility with Filament v5
- Improved performance and stability
- Updated dependencies to match Filament v5 requirements

#### Breaking Changes

- Minimum required Filament version is now v5.0

#### How to Upgrade

1. Update your `composer.json` to require `"solution-forest/filament-translate-field": "^4.0"`
2. Run `composer update`
3. Publish updated assets: `php artisan filament:assets`
4. If using custom themes, update your `tailwind.config.js` with the new asset paths
5. Test your tree widgets/pages for any custom overrides that may need adjustment

For full details, see the [commit changes](https://github.com/solutionforest/filament-translate-field/commit/15a896fd081e525afc66e241544268c1577ede2d). If you encounter issues, please check the [documentation](https://github.com/solutionforest/filament-translate-field#readme) or open an issue.

**Full Changelog**: https://github.com/solutionforest/filament-translate-field/compare/2.1.0...3.0.0

## 2.1.0 - 2026-01-15

### 🎉 What's New

This minor release includes several improvements, bug fixes, and dependency updates to enhance compatibility and stability with Filament v4.0.

### 🐛 Bug Fixes

- **Component Fixes**: Resolved issues with the translate component functionality.
- **Styling Corrections**: Fixed various styling inconsistencies.
- **Deprecated Methods**: Updated code to remove usage of deprecated methods.

### What's Changed

* Bump nick-fields/retry from 2 to 3 by @dependabot[bot] in https://github.com/solutionforest/filament-translate-field/pull/29
* Bump actions/checkout from 4 to 5 by @dependabot[bot] in https://github.com/solutionforest/filament-translate-field/pull/28
* Remove filament/upgrade requirement in composer.json by @ctoma in https://github.com/solutionforest/filament-translate-field/pull/30
* Bump dependabot/fetch-metadata from 2.4.0 to 2.5.0 by @dependabot[bot] in https://github.com/solutionforest/filament-translate-field/pull/35
* Bump actions/cache from 4 to 5 by @dependabot[bot] in https://github.com/solutionforest/filament-translate-field/pull/34
* Bump actions/checkout from 5 to 6 by @dependabot[bot] in https://github.com/solutionforest/filament-translate-field/pull/33
* Bump stefanzweifel/git-auto-commit-action from 6 to 7 by @dependabot[bot] in https://github.com/solutionforest/filament-translate-field/pull/32

### New Contributors

* @ctoma made their first contribution in https://github.com/solutionforest/filament-translate-field/pull/30

**Full Changelog**: https://github.com/solutionforest/filament-translate-field/compare/2.0.1...2.1.0

## 2.0.1 - 2025-09-05

### What's Changed

* Bump aglipanci/laravel-pint-action from 2.5 to 2.6 by @dependabot[bot] in https://github.com/solutionforest/filament-translate-field/pull/24
* fix: replace getChildComponentContainers with getChildSchemas by @webard in https://github.com/solutionforest/filament-translate-field/pull/21
* Bump actions/checkout from 4 to 5 by @dependabot[bot] in https://github.com/solutionforest/filament-translate-field/pull/22
* Feat: Fix translate component and introduce more tests by @repl6669 in https://github.com/solutionforest/filament-translate-field/pull/23

### New Contributors

* @webard made their first contribution in https://github.com/solutionforest/filament-translate-field/pull/21
* @repl6669 made their first contribution in https://github.com/solutionforest/filament-translate-field/pull/23

**Full Changelog**: https://github.com/solutionforest/filament-translate-field/compare/2.0.0...2.0.1

## 2.0.0 - 2025-07-22

### 🎉 Major Update: Filament v4.0 Support

This release brings full compatibility with **Filament ^4.0**.

### ⚠️ Breaking Changes

- **Minimum Requirements**: Filament 4.0+
- **For Filament v3.x users**: Please stay on Filament Newsletter v1.x.

### 📦 Version Compatibility

- **v2.0+**: Filament ^4.0 + Laravel ^11.0
- **v1.x**: Filament ^3.0 + Laravel ^10.0

### 📚 Upgrade Guide

Before the package assets can be used, you’ll need to run `php artisan filament:assets` and `php artisan optimize`.

## 1.4.1 - 2025-04-11

### What's Changed

* Adding missing `$locales` parameter to method definition in docblock by @rojtjo in https://github.com/solutionforest/filament-translate-field/pull/15

### New Contributors

* @rojtjo made their first contribution in https://github.com/solutionforest/filament-translate-field/pull/15

**Full Changelog**: https://github.com/solutionforest/filament-translate-field/compare/1.4.0...1.4.1

## 1.4.0 - 2025-02-27

### What's Changed

- Support for laravel 12
- Add test case
- Add github workflow

**Full Changelog**: https://github.com/solutionforest/filament-translate-field/compare/1.3.2...1.4.0

## 1.0.0 - 202X-XX-XX

- initial release
