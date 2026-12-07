---
title: API Reference
description: Every public method of NepaliDatetimePicker, NepaliDatePicker, ClockTimePicker and the TextColumn/TextEntry formatters.
---

# API Reference

A list of every method the plugin adds. For examples, follow the links to the guides.

## `NepaliDatetimePicker`

`RohanAdhikari\FilamentNepaliDatetime\NepaliDatetimePicker` extends `Filament\Forms\Components\DateTimePicker`. All of Filament's field methods are available as well. → [Guide](date-time-picker.md)

| Method | Parameters | Default | Description |
| ------ | ---------- | ------- | ----------- |
| `locale()` | `string \| Closure \| null $locale` | `'en'` | `'en'` or `'np'`. Other values fall back to `'en'`. |
| `minDate()` | `CarbonInterface \| NepaliDate \| string \| Closure \| null $date` | `null` | Earliest selectable date. Adds an `after_or_equal` rule. |
| `maxDate()` | `CarbonInterface \| NepaliDate \| string \| Closure \| null $date` | `null` | Latest selectable date. Adds a `before_or_equal` rule. |
| `disabledDates()` | `array \| Closure $dates` | `[]` | Days that cannot be selected. Items can be `Carbon`, `NepaliDate` or BS strings. |
| `defaultFocusedDate()` | `CarbonInterface \| NepaliDate \| string \| Closure \| null $date` | today | Date shown when the calendar opens empty. |
| `disableNavWhenOutOfRange()` | `bool \| Closure $condition = true` | `true` | Stop month/year navigation at `minDate()` / `maxDate()`. |
| `dehydrateStateInNepali()` | `bool \| Closure $condition = true` | `false` | Save the value with Devanagari digits. |
| `use12Hour()` | `bool \| Closure $condition = true` | off | 12-hour time with AM/PM, and 12-hour default display formats. |
| `use24Hour()` | — | on | 24-hour time. |
| `weekStartsOnSunday()` | — | — | Sunday is the first column. |
| `weekStartsOnMonday()` | — | — | Monday is the first column. |
| `weekStartsOnSaturday()` | — | — | Saturday is the first column. |
| `format()` | `string \| Closure \| null $format` | Filament default | Format of the saved value. |
| `displayFormat()` | `string \| Closure \| null $format` | `M j, Y` (+ time) | Format shown in the input. |
| `seconds()` | `bool \| Closure $condition = true` | `true` | Show the seconds input. |
| `timezone()` | `string \| Closure \| null $timezone` | Filament timezone | Timezone for reading and saving. |

**Read-only helpers:** `getLocale()`, `getMinDate()`, `getMaxDate()`, `getDisabledDates()`, `getDefaultFocusedDate()`, `getDehydrateStateToNepali()`, `getDisableNavWhenOutOfRange()`, `getIs12HourFormat()`, `getInternalFormat()` (always `Y-m-d H:i:s`), `getNepaliFormatDate($date)`.

**Validation added automatically:** `NepaliDateRule` (a valid BS date), plus the min/max rules above.

## `NepaliDatePicker`

`RohanAdhikari\FilamentNepaliDatetime\NepaliDatePicker` extends `NepaliDatetimePicker` with the time selector turned off (`hasTime()` returns `false`). It has every method listed above.

## `ClockTimePicker`

`RohanAdhikari\FilamentNepaliDatetime\ClockTimePicker` extends `Filament\Forms\Components\Field`. It also has the affixes (prefix/suffix, icons and actions), placeholder, read-only, datalist and extra input/Alpine attribute methods. → [Guide](clock-time-picker.md)

| Method | Parameters | Default | Description |
| ------ | ---------- | ------- | ----------- |
| `locale()` | `string \| Closure \| null $locale` | `'en'` | `'en'` or `'np'`. |
| `seconds()` | `bool \| Closure $condition = true` | `true` | Include the second view. |
| `minutesStep()` | `int $step` | `1` | Minute increments (for example `5`, `15`). |
| `minTime()` | `CarbonInterface \| string \| Closure \| null $time` | `null` | Earliest selectable time. Adds an `after_or_equal` rule. |
| `maxTime()` | `CarbonInterface \| string \| Closure \| null $time` | `null` | Latest selectable time. Adds a `before_or_equal` rule. |
| `disabledTimes()` | `array \| Closure $times` | `[]` | Times that cannot be selected. |
| `defaultFocusedTime()` | `CarbonInterface \| string \| Closure \| null $time` | `null` | Time shown when the clock opens empty. |
| `closeOnTimeSelection()` | `bool \| Closure $condition = true` | `true` | Close the panel once the time is picked. |
| `format()` | `string \| Closure \| null $format` | `H:i:s` / `H:i` | Format of the saved value. |
| `displayFormat()` | `string \| Closure \| null $format` | same as `format()` | Format shown in the input. |
| `timezone()` | `string \| Closure \| null $timezone` | Filament timezone | Timezone used. |
| `extraTriggerAttributes()` | `array \| Closure $attributes, bool $merge = false` | `[]` | Extra HTML attributes. |

**Read-only helpers:** `getLocale()`, `hasSeconds()`, `getMinutesStep()`, `getMinTime()`, `getMaxTime()`, `getDisabledTimes()`, `getDefaultFocusedTime()`, `shouldCloseOnTimeSelection()`, `getFormat()`, `getDisplayFormat()`, `getTimezone()`, `getInternalFormat()` (always `H:i:s`).

## `TextColumn` and `TextEntry` methods

Added to `Filament\Tables\Columns\TextColumn` and `Filament\Infolists\Components\TextEntry` as macros.

### Dates → [Guide](date-formatting.md)

| Method | Parameters | Reads value as | Column | Entry |
| ------ | ---------- | -------------- | :----: | :---: |
| `nepaliDate()` | `$format = null, $timezone = null, $locale = null` | BS | ✅ | ✅ |
| `nepaliDateTime()` | `$format = null, $timezone = null, $locale = null` | BS | ✅ | ✅ |
| `nepaliTime()` | `$format = null, $timezone = null, $locale = null` | BS | ✅ | ✅ |
| `toNepaliDate()` | `$format = null, $timezone = null, $locale = null` | AD → BS | ✅ | ✅ |
| `toNepaliDateTime()` | `$format = null, $timezone = null, $locale = null` | AD → BS | ✅ | ✅ |
| `toNepaliTime()` | `$format = null, $timezone = null, $locale = null` | AD → BS | ✅ | ✅ |
| `nepaliSince()` | `$timezone = null` | BS | ✅ | ✅ |

All parameters accept a `string`, a `Closure` or `null`. `$locale` is `'en'` (default) or `'np'`.

### Numbers → [Guide](number-formatting.md)

| Method | Parameters | Column | Entry |
| ------ | ---------- | :----: | :---: |
| `nepaliNumeric()` | `$locale = null` | ✅ | ✅ |
| `nepaliNumber()` | `$currencySymbol = false, $only = false, $locale = 'en', $format = true` | ✅ | ✅ |
| `nepaliMoney()` | `$currencySymbol = true, $divideBy = 0, $locale = null, $only = true` | ✅ | ✅ |
| `nepaliWord()` | `$currency = false, $only = false, $locale = 'en'` | — | ✅ |

### Tooltips → [Guide](tooltips.md)

| Method | Same parameters as | Column | Entry |
| ------ | ------------------ | :----: | :---: |
| `nepaliDateTooltip()` | `nepaliDate()` | ✅ | ✅ |
| `nepaliDateTimeTooltip()` | `nepaliDateTime()` | ✅ | ✅ |
| `timeTooltip()` | `nepaliTime()` | ✅ | ✅ |
| `nepaliSinceTooltip()` | `nepaliSince()` | ✅ | ✅ |
| `nepaliNumericTooltip()` | `nepaliNumeric()` | ✅ | ✅ |
| `nepaliNumberTooltip()` | `nepaliNumber()` | ✅ | ✅ |
| `nepaliMoneyTooltip()` | `nepaliMoney()` | ✅ | ✅ |
| `nepaliWordTooltip()` | `nepaliWord()` | — | ✅ |

## Registered assets

| Asset | Type | Name |
| ----- | ---- | ---- |
| `resources/dist/filament-nepali-datetime.js` | Alpine component | `filament-nepali-datetime-picker` |
| `resources/dist/clock-time-picker.js` | Alpine component | `filament-nepali-clock-time-picker` |
| `resources/css/clock-time-picker.css` | CSS | `clock-time-picker` |

All are registered under the package name `rohanadhikari/filament-nepali-datetime`. Views use the `filament-nepali-datetime::` namespace.
