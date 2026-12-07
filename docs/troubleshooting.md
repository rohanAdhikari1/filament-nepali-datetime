---
title: Troubleshooting & FAQ
description: Fixes for common problems with Filament Nepali DateTime.
---

# Troubleshooting & FAQ

## The picker opens a normal calendar, or does not open at all

The JavaScript assets are missing or out of date. Publish them and hard-reload the page:

```bash
php artisan filament:assets
```

Run this again after every plugin update. To do it automatically, add `@php artisan filament:assets` to `post-autoload-dump` in your `composer.json`.

## The Clock Time Picker has no styles

In Filament Panels the clock picker CSS must be compiled into a custom theme. Import it in your theme CSS and rebuild:

```css
@import '../../../../vendor/rohanadhikari/filament-nepali-datetime/resources/css/clock-time-picker.css';
```

```bash
npm run build
```

Check that the relative path reaches the `vendor` folder from your theme file. See [Installation](installation.md#3-set-up-the-clock-time-picker-styles-filament-panels).

## The date shown is wrong by about 57 years

You are mixing AD and BS. BS is about 56 years and 8 months ahead of AD.

- The column stores **AD** but you used `nepaliDate()` → use `toNepaliDate()`, or add an `ADAsNepaliDate` cast.
- The column stores **BS** but you used `toNepaliDate()` → use `nepaliDate()`.
- The picker saves BS into an AD `date` column → add an `ADAsNepaliDate` / `ADAsNepaliDateTime` cast to the model.

See [Storing Dates & Casts](storing-dates.md).

## "Invalid date" or the value is saved as `null`

- The value could not be read with the field's `format()`. Keep `format()` the same as the format in your database (and in your cast, if you use one).
- The database column is `date`/`datetime` but receives a BS date that is not a valid AD date, such as `2081-02-32`. Use a cast to store AD, or change the column to `string`.
- Nepali digits were saved into a `date`/`datetime` column. Remove `dehydrateStateInNepali()` or use a `string` column.

## `minDate()` / `maxDate()` limit the wrong days

Strings are always read as **BS**. `->maxDate('2025-01-01')` means year 2025 BS (in the future), not 1 January 2025. Pass a Carbon instance for AD dates:

```php
->maxDate(Carbon::parse('2025-01-01'))   // AD, converted to BS
->maxDate(NepaliDate::now())             // BS today
```

## The time is off by some hours

The timezone used for display is not the one the value was saved in. Set Filament's timezone for the app, or `timezone()` per field and column:

```php
FilamentTimezone::set('Asia/Kathmandu');
```

## `nepaliSince()` shows English text with `locale: 'np'`

`nepaliSince()` has no `locale` parameter. Its text comes from Carbon's `diffForHumans()`, which follows the Carbon locale of your app.

## `nepaliWord()` does not exist on `TextColumn`

`nepaliWord()` and `nepaliWordTooltip()` are only on infolist `TextEntry` components. In a table, build it with `formatStateUsing()`:

```php
use RohanAdhikari\NepaliDate\NepaliNumbers;

TextColumn::make('amount')
    ->formatStateUsing(fn ($state) => NepaliNumbers::getNepaliWord($state, true, 'np'));
```

## My IDE says the `nepali*` methods do not exist

They are added at runtime as macros, so static analysis does not see them. The code still runs. To silence warnings, add an IDE helper stub or a PHPStan ignore rule for these method names.

## Which Filament version do I need?

Version `2.x` of the plugin is for **Filament 5**. Use `1.x` for **Filament 4**. See [Installation](installation.md#version-compatibility).

## Where do I report a bug?

Open an issue on [GitHub](https://github.com/rohanadhikari1/filament-nepali-datetime/issues). For security problems, follow the [security policy](../.github/SECURITY.md) instead of opening a public issue.
