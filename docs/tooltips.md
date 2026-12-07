---
title: Tooltips
description: Show Nepali dates and numbers on hover in Filament tables and infolists.
---

# Tooltips

Each Nepali formatter has a **tooltip** version. The tooltip version leaves the cell's text as it is and shows the Nepali value when the user hovers over it. Use it to keep a short or plain value in the cell while still offering the full Nepali view.

```php
use Filament\Tables\Columns\TextColumn;

// appointment_at stores a BS date-time, e.g. "2081-05-15 14:30:05"
TextColumn::make('appointment_at')
    ->nepaliSince()            // "3 days ago" in the cell
    ->nepaliDateTimeTooltip(); // "Bha 15, 2081 14:30:05" on hover
```

You can also combine a formatter and a tooltip:

```php
use Filament\Infolists\Components\TextEntry;

TextEntry::make('amount')
    ->nepaliMoney()                        // रू 12,34,567 /-
    ->nepaliWordTooltip(currency: true);   // amount in words on hover
```

## Available tooltips

| Tooltip method              | Same parameters as                            | `TextColumn` | `TextEntry` |
| --------------------------- | --------------------------------------------- | :----------: | :---------: |
| `nepaliDateTooltip()`       | [`nepaliDate()`](date-formatting.md#nepalidate)         | ✅ | ✅ |
| `nepaliDateTimeTooltip()`   | [`nepaliDateTime()`](date-formatting.md#nepalidatetime) | ✅ | ✅ |
| `timeTooltip()`             | [`nepaliTime()`](date-formatting.md#nepalitime)         | ✅ | ✅ |
| `nepaliSinceTooltip()`      | [`nepaliSince()`](date-formatting.md#nepalisince)       | ✅ | ✅ |
| `nepaliNumericTooltip()`    | [`nepaliNumeric()`](number-formatting.md#nepalinumeric) | ✅ | ✅ |
| `nepaliNumberTooltip()`     | [`nepaliNumber()`](number-formatting.md#nepalinumber)   | ✅ | ✅ |
| `nepaliMoneyTooltip()`      | [`nepaliMoney()`](number-formatting.md#nepalimoney)     | ✅ | ✅ |
| `nepaliWordTooltip()`       | [`nepaliWord()`](number-formatting.md#nepaliword)       | —  | ✅ |

> [!NOTE]
> The time tooltip is named `timeTooltip()`, not `nepaliTimeTooltip()`.

> [!IMPORTANT]
> The date tooltips **do not convert** AD to BS: they read the value as a BS date, like `nepaliDate()`. There is no `toNepaliDateTooltip()`. For an AD column such as `created_at`, add an `ADAsNepaliDateTime` cast to the model (see [Storing Dates & Casts](storing-dates.md)) so the value is already a `NepaliDate`, or build the tooltip yourself:
>
> ```php
> use RohanAdhikari\NepaliDate\NepaliDate;
>
> TextColumn::make('created_at')
>     ->dateTime()
>     ->tooltip(fn ($state) => $state
>         ? NepaliDate::fromAd($state->toDateTime())->locale('np')->format('d F Y, H:i')
>         : null);
> ```

## Examples

```php
// BS string column: short date in the cell, long Nepali date on hover
TextColumn::make('dob')
    ->nepaliDate(format: 'Y-m-d')
    ->nepaliDateTooltip(format: 'l, d F Y', locale: 'np');

// Raw number in the cell, Nepali grouping on hover
TextColumn::make('population')
    ->numeric()
    ->nepaliNumericTooltip(locale: 'np');

// Money in English, Nepali on hover
TextEntry::make('total')
    ->nepaliMoney()
    ->nepaliMoneyTooltip(locale: 'np');
```
