---
title: Filament Nepali DateTime
description: Nepali (Bikram Sambat) date pickers, a clock time picker, and Nepali date, number and currency formatting for Filament forms, tables and infolists.
---

# Filament Nepali DateTime

**Filament Nepali DateTime** adds full support for the Nepali calendar (**Bikram Sambat**, BS) to [Filament](https://filamentphp.com). You get native-feeling Nepali date pickers for your forms, an interactive clock time picker, and Nepali date, number and currency formatting for your tables and infolists, in English or Nepali (Devanagari).

![Filament Nepali DateTime](../.github/screenshots/banner.jpg)

```php
use RohanAdhikari\FilamentNepaliDatetime\NepaliDatePicker;
use RohanAdhikari\NepaliDate\NepaliDate;

NepaliDatePicker::make('date_of_birth')
    ->label('Date of Birth (BS)')
    ->locale('np')
    ->weekStartsOnSunday()
    ->maxDate(NepaliDate::now());
```

## Features

### Form fields

- **[`NepaliDatetimePicker`](date-time-picker.md)**: a BS calendar with a time selector, built on Filament's `DateTimePicker`.
- **[`NepaliDatePicker`](date-time-picker.md)**: the same picker with the date only.
- **[`ClockTimePicker`](clock-time-picker.md)**: an interactive clock face for picking hours, minutes and seconds, with minute steps, limits and disabled times.
- English (`en`) or Nepali (`np`) display, with Nepali month names, weekday names and digits (०१२३…).
- `minDate()`, `maxDate()`, `disabledDates()` and `defaultFocusedDate()` take a `NepaliDate`, an AD `Carbon` date or a BS date string.
- Validation is added for you: a valid BS date, and the min/max limits.
- [Full keyboard navigation](keyboard-shortcuts.md).

### Table columns and infolist entries

- **[Date formatting](date-formatting.md)**: `nepaliDate()`, `nepaliDateTime()`, `nepaliTime()`, `toNepaliDate()`, `toNepaliDateTime()`, `toNepaliTime()`, `nepaliSince()`.
- **[Number formatting](number-formatting.md)**: `nepaliNumber()`, `nepaliNumeric()`, `nepaliMoney()`, `nepaliWord()`, using Nepali digit grouping (`१२,३४,५६७`) and the रू symbol.
- **[Tooltip versions](tooltips.md)** of these formatters, to show the Nepali value on hover.

## Screenshots

### Nepali DateTime Picker

![Nepali DateTime Picker](../.github/screenshots/datepicker-3.png)
![Nepali DateTime Picker](../.github/screenshots/datepicker-4.png)

### Nepali Date Picker

![Nepali Date Picker](../.github/screenshots/datepicker-1.png)
![Nepali Date Picker](../.github/screenshots/datepicker-2.png)

### Clock Time Picker

![Clock Time Picker in Nepali](../.github/screenshots/clockpicker-np.png)
![Clock Time Picker in English](../.github/screenshots/clockpicker-en.png)

### Nepali formatting in tables and infolists

![Nepali formatting](../.github/screenshots/textentry-1.png)
![Nepali formatting](../.github/screenshots/textentry-2.png)

## Built on NepaliDate PHP

All date conversion and formatting is done by [`rohanadhikari/nepali-date`](https://github.com/rohanAdhikari1/NepalIDatePHP), which is installed with this plugin. Use its `NepaliDate` class whenever you pass dates to the components:

```php
use RohanAdhikari\NepaliDate\NepaliDate;

NepaliDate::now();                         // today, in BS
NepaliDate::fromAd(now()->toDateTime());   // AD → BS
NepaliDate::parse('2081-05-15');           // BS string → NepaliDate
```

The package also has Laravel model casts and validation rules. See [Storing Dates & Casts](storing-dates.md).

## Next steps

1. [Install the plugin](installation.md).
2. Add a [Nepali date picker](date-time-picker.md) to a form.
3. Choose [how dates are stored](storing-dates.md) in your database.
4. Show dates in your [tables and infolists](date-formatting.md).

## License

Open source under the [MIT License](../LICENSE.md). Made by [Rohan Adhikari](https://github.com/rohanAdhikari1).
