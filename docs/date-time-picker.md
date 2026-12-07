---
title: Nepali Date & DateTime Picker
description: NepaliDatetimePicker and NepaliDatePicker, Bikram Sambat calendar pickers for Filament forms.
---

# Nepali Date & DateTime Picker

`NepaliDatetimePicker` extends Filament's [`DateTimePicker`](https://filamentphp.com/docs/5.x/forms/date-time-picker) and swaps the Gregorian calendar for the Nepali **Bikram Sambat (BS)** calendar. `NepaliDatePicker` is the same component without the time selector.

![Nepali DateTime Picker](../.github/screenshots/datepicker-3.png)

## Basic usage

```php
use RohanAdhikari\FilamentNepaliDatetime\NepaliDatetimePicker;
use RohanAdhikari\FilamentNepaliDatetime\NepaliDatePicker;
use RohanAdhikari\NepaliDate\NepaliDate;

// Date and time
NepaliDatetimePicker::make('appointment_at')
    ->label('Appointment (BS)');

// Date only
NepaliDatePicker::make('date_of_birth')
    ->label('Date of Birth (BS)');
```

A full example:

```php
NepaliDatetimePicker::make('dob')
    ->label('Date of Birth (BS)')
    ->locale('np')
    ->weekStartsOnSunday()
    ->minDate(now()->subYears(20))   // AD Carbon dates are converted to BS
    ->maxDate(NepaliDate::now())
    ->disabledDates(['2081-01-01', '2081-01-02'])
    ->defaultFocusedDate(NepaliDate::now())
    ->use12Hour()
    ->seconds(false)
    ->required();
```

> [!WARNING]
> The picker reads and writes **BS** dates. If your database column holds AD (Gregorian) `date`, `datetime` or `timestamp` values, add a cast to your model so the value is converted. See [Storing Dates & Casts](storing-dates.md).

## Locale

The picker can be shown in English (`en`, the default) or Nepali (`np`). In Nepali, month names, weekday labels and digits are in Devanagari.

```php
NepaliDatePicker::make('date')->locale('np');

// or with the NepaliDate constant
NepaliDatePicker::make('date')->locale(NepaliDate::NEPALI);
```

| Locale | Example display      |
| ------ | -------------------- |
| `en`   | `Bha 15, 2081`       |
| `np`   | `भा १५, २०८१`         |

Any other value falls back to `en`. A closure works too:

```php
->locale(fn () => auth()->user()->prefers_nepali ? 'np' : 'en')
```

## Date limits

### Minimum and maximum date

`minDate()` and `maxDate()` limit the days that can be picked, and add `after_or_equal` / `before_or_equal` validation rules on the server.

```php
NepaliDatePicker::make('joined_on')
    ->minDate('2070-01-01')
    ->maxDate(NepaliDate::now());
```

### Accepted date values

`minDate()`, `maxDate()`, `disabledDates()` and `defaultFocusedDate()` all accept:

| Type                         | Example                                  | How it is read                                         |
| ---------------------------- | ---------------------------------------- | ------------------------------------------------------ |
| `NepaliDate`                 | `NepaliDate::now()`                      | Used as is (BS).                                       |
| `Carbon` / `CarbonInterface` | `now()->addDays(7)`                      | Treated as **AD** and converted to BS.                 |
| `string`                     | `'2081-05-15'`                           | Treated as **BS**. Parsed with the field's `format()`, then with `NepaliDate::parse()`. |
| `Closure`                    | `fn (Get $get) => $get('start_date')`    | Evaluated, then read as above.                         |
| `null`                       | `null`                                   | No limit.                                              |

> [!NOTE]
> A string is always read as a **BS** date. `'2024-01-01'` means year 2024 BS, not 1 January 2024. To pass an AD date, pass a Carbon instance: `Carbon::parse('2024-01-01')`.

Dependent limits work with closures:

```php
use Filament\Schemas\Components\Utilities\Get;

NepaliDatePicker::make('start_date')->live(),

NepaliDatePicker::make('end_date')
    ->minDate(fn (Get $get) => $get('start_date')),
```

### Disabled dates

Make some days impossible to select:

```php
NepaliDatePicker::make('holiday_swap')
    ->disabledDates([
        NepaliDate::now(),
        now()->addDay(),   // AD → converted
        '2081-06-24',      // BS string
    ]);
```

### Navigating outside the range

By default, when a `minDate()` or `maxDate()` is set, the month/year navigation stops at those limits. To let users browse past them (out-of-range days are still disabled):

```php
NepaliDatePicker::make('date')
    ->maxDate(NepaliDate::now())
    ->disableNavWhenOutOfRange(false);
```

## Default focused date

The date shown when the calendar opens with no value selected:

```php
NepaliDatePicker::make('date')
    ->defaultFocusedDate(NepaliDate::now()->subYears(18));
```

Without it, the calendar opens on today (BS).

## First day of the week

The Nepali week usually starts on Sunday (आइतबार). Three helpers are available:

```php
->weekStartsOnSunday()
->weekStartsOnMonday()
->weekStartsOnSaturday()
```

Filament's `firstDayOfWeek()` also works.

## Time options (`NepaliDatetimePicker`)

### 12-hour or 24-hour clock

The time selector uses 24-hour format by default. Switch to 12-hour with AM/PM:

```php
NepaliDatetimePicker::make('meeting_at')->use12Hour();

// back to 24-hour
NepaliDatetimePicker::make('meeting_at')->use24Hour();

// conditionally
NepaliDatetimePicker::make('meeting_at')->use12Hour(fn () => config('app.use_12_hour'));
```

`use12Hour()` also changes the default display formats:

| Mode    | Date + time          | Date + time + seconds  |
| ------- | -------------------- | ---------------------- |
| 24-hour | `M j, Y H:i`         | `M j, Y H:i:s`         |
| 12-hour | `M j, Y h:i A`       | `M j, Y h:i:s A`       |

### Seconds

```php
NepaliDatetimePicker::make('meeting_at')->seconds(false);
```

## Formats

There are three formats to know:

| Format              | Set with           | Purpose                                                        |
| ------------------- | ------------------ | -------------------------------------------------------------- |
| **Display format**  | `displayFormat()`  | What the user sees in the input.                               |
| **Format**          | `format()`         | The format of the value saved by the field.                    |
| **Internal format** | fixed              | `Y-m-d H:i:s`, used between the server and the browser picker. |

```php
NepaliDatePicker::make('date')
    ->format('Y-m-d')        // saved as "2081-05-15"
    ->displayFormat('d F, Y'); // shown as "15 Bhadra, 2081"
```

The format characters are the PHP ones, read by `NepaliDate`:

| Character | Meaning                         | Example (`en`) | Example (`np`) |
| --------- | ------------------------------- | -------------- | -------------- |
| `Y`       | 4-digit year                    | `2081`         | `२०८१`          |
| `y`       | 2-digit year                    | `81`           | `८१`            |
| `m`       | Month, with a leading zero      | `05`           | `०५`            |
| `n`       | Month, no leading zero          | `5`            | `५`             |
| `F`       | Full month name                 | `Bhadra`       | `भाद्र`          |
| `M`       | Short month name                | `Bha`          | `भा`            |
| `d`       | Day, with a leading zero        | `07`           | `०७`            |
| `j`       | Day, no leading zero            | `7`            | `७`             |
| `l`       | Full weekday name               | `Saturday`     | `शनिबार`        |
| `D`       | Short weekday name              | `Sat`          | `शनि`           |
| `H` / `G` | Hour, 24-hour (padded / not)    | `14`           | `१४`            |
| `h` / `g` | Hour, 12-hour (padded / not)    | `02`           | `०२`            |
| `i`       | Minutes                         | `30`           | `३०`            |
| `s`       | Seconds                         | `05`           | `०५`            |
| `A` / `a` | AM/PM (always Latin letters)    | `PM` / `pm`    | `PM` / `pm`    |

For example, `2081-05-15 14:30:05` (31 August 2024) formatted with `l, d F Y h:i A` gives `Saturday, 15 Bhadra 2081 02:30 PM` in `en` and `शनिबार, १५ भाद्र २०८१ ०२:३० PM` in `np`.

See the [NepaliDate formatting docs](https://github.com/rohanAdhikari1/NepalIDatePHP) for the full list.

## Saving the date in Nepali digits

By default the saved value uses **English digits**, even when the picker shows Nepali (`2081-05-15`, not `२०८१-०५-१५`). This keeps values sortable and readable by casts.

To save Nepali Unicode digits instead:

```php
NepaliDatetimePicker::make('dob')
    ->locale('np')
    ->dehydrateStateInNepali();
```

> [!WARNING]
> Columns of type `date`, `datetime` or `timestamp` cannot hold Devanagari digits. Use a `string` column for values saved in Nepali:
>
> ```php
> $table->string('dob')->nullable();
> ```

> [!NOTE]
> If your model uses a cast from the NepaliDate package, the value is converted back to English digits when saved anyway.

## Validation

Validation is added for you:

- **`NepaliDateRule`**: the value must be a valid BS date. It is applied when the field has a date part.
- **`after_or_equal:<minDate>`**: added by `minDate()`.
- **`before_or_equal:<maxDate>`**: added by `maxDate()`.

All of Filament's usual rules (`required()`, `rule()`, `rules()` and so on) work as normal.

## Other Filament options

As the picker extends Filament's `DateTimePicker`, the usual field methods work: `label()`, `placeholder()`, `required()`, `disabled()`, `readOnly()`, `default()`, `live()`, `afterStateUpdated()`, `prefix()`/`suffix()`, `prefixIcon()`/`suffixIcon()`, `prefixAction()`/`suffixAction()`, `closeOnDateSelection()`, `timezone()`, `hint()`, `helperText()`, `columnSpan()` and so on.

For example, a "Today" button:

```php
use Filament\Actions\Action;
use Filament\Schemas\Components\Utilities\Set;

NepaliDatePicker::make('date')
    ->suffixAction(
        Action::make('today')
            ->icon('heroicon-m-calendar')
            ->action(fn (Set $set) => $set('date', NepaliDate::now()->format('Y-m-d')))
    );
```

> [!NOTE]
> `native()` has no effect: the BS calendar is always a custom picker, because browsers have no native Nepali calendar.

## Keyboard

The picker can be used with the keyboard only. See [Keyboard Shortcuts](keyboard-shortcuts.md#date-picker).

## Using it as a table filter

Use the picker in a Filament filter's `schema()` like any other field:

```php
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

Filter::make('date_of_birth')
    ->schema([
        NepaliDatePicker::make('from')->format('Y-m-d'),
        NepaliDatePicker::make('until')->format('Y-m-d'),
    ])
    ->query(fn (Builder $query, array $data) => $query
        ->when($data['from'], fn ($q, $date) => $q->where('dob', '>=', $date))
        ->when($data['until'], fn ($q, $date) => $q->where('dob', '<=', $date)));
```

This compares BS strings, so it only works when the column stores BS dates in a sortable `Y-m-d` format. If the column stores AD dates, convert first, for example with `NepaliDate::parse($date)->toAd()`.
