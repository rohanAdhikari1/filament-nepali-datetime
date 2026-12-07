---
title: Date Formatting
description: Show BS dates in Filament table columns and infolist entries with nepaliDate(), toNepaliDate(), nepaliSince() and more.
---

# Date Formatting

The plugin adds Nepali date methods to Filament's `TextColumn` (tables) and `TextEntry` (infolists). They work like Filament's own `date()` and `dateTime()` methods, but show dates in BS.

![Nepali formatting in an infolist](../.github/screenshots/textentry-1.png)

```php
use Filament\Tables\Columns\TextColumn;
use Filament\Infolists\Components\TextEntry;

TextColumn::make('created_at')->toNepaliDateTime(locale: 'np');

TextEntry::make('date_of_birth')->nepaliDate(format: 'd F Y');
```

No import or setup is needed: the methods are added when the plugin boots.

## `nepali*` or `toNepali*`?

There are two families. The only difference is what the stored value is.

| The value is…                                | Use                                                     | What happens                   |
| -------------------------------------------- | ------------------------------------------------------- | ------------------------------ |
| Already a **BS** date (string or `NepaliDate`) | `nepaliDate()`, `nepaliDateTime()`, `nepaliTime()`      | Formatted only. No conversion. |
| An **AD** date (string or `Carbon`)          | `toNepaliDate()`, `toNepaliDateTime()`, `toNepaliTime()` | Converted AD → BS, then formatted. |

> [!WARNING]
> `nepaliDate()` does **not** convert. Using it on an AD column such as `created_at` shows the AD numbers as if they were BS, which gives the wrong date. Use `toNepaliDate()` for AD values.

Example: the same day stored both ways.

```php
// dob_bs = '2081-05-15'  (BS string)
TextColumn::make('dob_bs')->nepaliDate();   // Bha 15, 2081

// dob_ad = '2024-08-31'  (AD date)
TextColumn::make('dob_ad')->toNepaliDate(); // Bha 15, 2081
```

If the model attribute uses an `ADAsNepaliDate` / `AsNepaliDate` cast, the value is already a `NepaliDate`, so use the `nepali*` methods. See [Storing Dates & Casts](storing-dates.md#which-cast-for-which-column).

## Parameters

Every date method below (except `nepaliSince()`) takes the same three optional named parameters:

| Parameter  | Type                       | Default                                  | Description                                     |
| ---------- | -------------------------- | ---------------------------------------- | ----------------------------------------------- |
| `format`   | `string \| Closure \| null` | The table's or infolist's default format | Output format, using [BS format characters](date-time-picker.md#formats). |
| `timezone` | `string \| Closure \| null` | The column's or entry's `timezone()`     | Timezone used for display.                      |
| `locale`   | `string \| Closure \| null` | `'en'`                                   | `'en'` for English, `'np'` for Nepali.          |

Default formats (from Filament):

| Method                              | Default format    | Example (`en`)          | Example (`np`)            |
| ----------------------------------- | ----------------- | ----------------------- | ------------------------- |
| `nepaliDate()` / `toNepaliDate()`   | `M j, Y`          | `Bha 15, 2081`          | `भा १५, २०८१`              |
| `nepaliDateTime()` / `toNepaliDateTime()` | `M j, Y H:i:s` | `Bha 15, 2081 14:30:05` | `भा १५, २०८१ १४:३०:०५`     |
| `nepaliTime()` / `toNepaliTime()`   | `H:i:s`           | `14:30:05`              | `१४:३०:०५`                 |

You can change these defaults for a whole table or schema with Filament's `defaultDateDisplayFormat()`, `defaultDateTimeDisplayFormat()` and `defaultTimeDisplayFormat()`.

## `nepaliDate()`

Formats a BS value as a date.

```php
TextColumn::make('dob')->nepaliDate();
TextColumn::make('dob')->nepaliDate(format: 'd F Y', locale: 'np'); // १५ भाद्र २०८१
TextEntry::make('dob')->nepaliDate(locale: fn () => app()->getLocale() === 'ne' ? 'np' : 'en');
```

## `nepaliDateTime()`

Formats a BS value as a date and time.

```php
TextColumn::make('appointment_at')->nepaliDateTime();
TextColumn::make('appointment_at')->nepaliDateTime(format: 'd F Y, h:i A', locale: 'np');
```

## `nepaliTime()`

Shows only the time of a BS value.

```php
TextColumn::make('appointment_at')->nepaliTime(format: 'h:i A');
```

## `toNepaliDate()`

Converts an AD value to BS and formats it as a date.

```php
TextColumn::make('created_at')->toNepaliDate();
TextEntry::make('dob')->toNepaliDate(format: 'd M, Y', locale: 'np');
```

## `toNepaliDateTime()`

Converts an AD value to BS and formats it as a date and time.

```php
TextColumn::make('created_at')->toNepaliDateTime(locale: 'np');
```

## `toNepaliTime()`

Converts an AD value and shows only the time.

```php
TextEntry::make('created_at')->toNepaliTime(format: 'h:i A');
```

## `nepaliSince()`

Shows how long ago a **BS** date-time was, for example `3 days ago`.

```php
TextColumn::make('published_at')->nepaliSince();
TextColumn::make('published_at')->nepaliSince(timezone: 'Asia/Kathmandu');
```

| Parameter  | Type                       | Default                    | Description                  |
| ---------- | -------------------------- | -------------------------- | ---------------------------- |
| `timezone` | `string \| Closure \| null` | The column's `timezone()`  | Timezone for the comparison. |

> [!NOTE]
> `nepaliSince()` expects a BS value. The text comes from Carbon's `diffForHumans()`, so its language follows your app's Carbon locale, not a `locale` parameter. For an AD column such as `created_at`, Filament's own `since()` gives the same result.

## Empty values

All methods return an empty cell when the value is `null` or blank, so Filament's `placeholder()` and `default()` work as usual:

```php
TextColumn::make('approved_at')->toNepaliDate()->placeholder('Not approved');
```

## Using with other column features

The methods set Filament's `date()` / `dateTime()` / `time()` mode and a `formatStateUsing()` callback. You can still chain `sortable()`, `searchable()`, `toggleable()`, `badge()`, `color()`, `icon()` and so on.

> [!NOTE]
> Sorting and searching run on the **stored** value, not the formatted BS text. For AD columns this is what you want. For BS string columns it only sorts correctly when the strings are in `Y-m-d` order with English digits.

Because these methods use `formatStateUsing()`, calling `formatStateUsing()` again after them replaces the Nepali formatting.

## Show the Nepali date on hover

Every date method has a tooltip version that leaves the cell as it is and shows the Nepali value on hover:

```php
TextColumn::make('created_at')
    ->dateTime()                    // AD in the cell
    ->nepaliDateTimeTooltip();      // BS on hover
```

See [Tooltips](tooltips.md).
