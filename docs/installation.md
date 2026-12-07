---
title: Installation
description: Install Filament Nepali DateTime with Composer and set up the Clock Time Picker styles.
---

# Installation

## Requirements

| Requirement | Version                                  |
| ----------- | ---------------------------------------- |
| PHP         | `^8.2`                                   |
| Filament    | `5.x` (forms, tables and infolists)      |
| Laravel     | Any version supported by Filament 5      |

### Version compatibility

| Plugin version  | Filament version |
| --------------- | ---------------- |
| `2.x` (`main`)  | Filament 5       |
| `1.x`           | Filament 4       |

If you are still on Filament 4, install the `1.x` line:

```bash
composer require rohanadhikari/filament-nepali-datetime:"^1.0"
```

## 1. Install the package

```bash
composer require rohanadhikari/filament-nepali-datetime
```

This also installs [`rohanadhikari/nepali-date`](https://github.com/rohanAdhikari1/NepalIDatePHP), the library that does the BS ↔ AD conversion.

Laravel finds the service provider by itself (package auto-discovery). There is nothing to register and no config file to publish.

When the service provider boots, it:

- registers the Alpine.js components for the date picker and the clock picker, which are loaded on demand only on pages that use them;
- registers the Clock Time Picker stylesheet;
- adds the [Nepali formatting methods](date-formatting.md) to `Filament\Tables\Columns\TextColumn` and `Filament\Infolists\Components\TextEntry`.

## 2. Publish the assets

Filament serves plugin JavaScript and CSS from `public/`. Publish them after installing, and again after every update of the plugin:

```bash
php artisan filament:assets
```

> [!TIP]
> Add `@php artisan filament:assets` to the `post-autoload-dump` scripts in your `composer.json` so the assets are refreshed on every `composer install` and `composer update`.

## 3. Set up the Clock Time Picker styles (Filament Panels)

You only need this step if you use the [`ClockTimePicker`](clock-time-picker.md).

> [!IMPORTANT]
> The clock picker stylesheet uses Tailwind CSS classes, so in Filament Panels it must be compiled into a **custom theme**. If your panel does not have one yet, follow the [Filament custom theme guide](https://filamentphp.com/docs/5.x/styling/overview#creating-a-custom-theme) first.

Then import the plugin's CSS in your theme file (for example `resources/css/filament/admin/theme.css`):

```css
@import '../../../../vendor/rohanadhikari/filament-nepali-datetime/resources/css/clock-time-picker.css';
```

The relative path depends on where your theme file is. It must point to `vendor/rohanadhikari/filament-nepali-datetime/resources/css/clock-time-picker.css`.

Rebuild your theme:

```bash
npm run build
```

The `NepaliDatetimePicker` and `NepaliDatePicker` reuse Filament's own date picker styles, so they need no extra CSS.

## 4. Check that it works

Add a field to any form:

```php
use RohanAdhikari\FilamentNepaliDatetime\NepaliDatePicker;

NepaliDatePicker::make('date')->locale('np');
```

Open the form and click the field. You should see a BS calendar with Nepali month names and digits.

## Updating

```bash
composer update rohanadhikari/filament-nepali-datetime
php artisan filament:assets
npm run build   # only if you use a custom theme with the ClockTimePicker CSS
```

Then clear your browser cache, or hard-reload, so the new JavaScript is loaded.

## Namespaces at a glance

```php
use RohanAdhikari\FilamentNepaliDatetime\NepaliDatetimePicker;
use RohanAdhikari\FilamentNepaliDatetime\NepaliDatePicker;
use RohanAdhikari\FilamentNepaliDatetime\ClockTimePicker;

use RohanAdhikari\NepaliDate\NepaliDate; // from the nepali-date package
```

The table and infolist formatters need no import: they are methods on Filament's own `TextColumn` and `TextEntry`.
