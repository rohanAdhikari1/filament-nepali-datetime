---
title: Clock Time Picker
description: ClockTimePicker, an interactive clock face for picking hours, minutes and seconds in Filament forms.
---

# Clock Time Picker

`ClockTimePicker` is a Filament form field that lets users pick a time on an interactive clock face: choose the hour, then the minute, then (optionally) the second, by clicking or dragging the clock hand. It supports minute steps, minimum and maximum times, disabled times, Nepali digits and full keyboard control.

![Clock Time Picker in Nepali](../.github/screenshots/clockpicker-np.png)
![Clock Time Picker in English](../.github/screenshots/clockpicker-en.png)

> [!IMPORTANT]
> In Filament Panels the clock picker's CSS must be added to a custom theme. See [Installation → Clock Time Picker styles](installation.md#3-set-up-the-clock-time-picker-styles-filament-panels).

## Basic usage

```php
use RohanAdhikari\FilamentNepaliDatetime\ClockTimePicker;

ClockTimePicker::make('opens_at')
    ->label('Opening time');
```

A full example:

```php
use Filament\Actions\Action;
use Filament\Schemas\Components\Utilities\Set;
use RohanAdhikari\FilamentNepaliDatetime\ClockTimePicker;
use RohanAdhikari\NepaliDate\NepaliDate;

ClockTimePicker::make('nepali_time')
    ->label('Nepali Time')
    ->locale('np')
    ->seconds(false)
    ->minutesStep(5)
    ->minTime('09:00')
    ->maxTime('17:00')
    ->disabledTimes(['13:00', '13:30'])
    ->defaultFocusedTime(NepaliDate::now())
    ->closeOnTimeSelection()
    ->suffixAction(
        Action::make('now')
            ->icon('heroicon-m-clock')
            ->action(fn (Set $set) => $set('nepali_time', NepaliDate::now()))
    );
```

## How it works

1. Click the field to open the clock.
2. The **hour** view opens first. The clock face shows 1–12 with **AM / PM** buttons below it.
3. After you pick an hour, the **minute** view opens, then the **second** view (if seconds are on).
4. Click **hour**, **minute** or **second** in the panel header to jump to that view at any time.
5. **Drag** the clock hand to change the value continuously. **Double-click** the clock face to move to the next view, or to confirm the time on the last view.

The face always shows a 12-hour dial with AM/PM, but the saved value is in 24-hour format (`H:i:s` or `H:i`).

## Locale

```php
ClockTimePicker::make('time')->locale('np'); // Nepali digits: ०९:३०
ClockTimePicker::make('time')->locale('en'); // default:       09:30
```

Only `en` and `np` are accepted. Any other value falls back to `en`.

## Seconds

Seconds are on by default. To pick only hours and minutes:

```php
ClockTimePicker::make('time')->seconds(false);
```

With seconds off, the default format becomes `H:i`, and the clock skips the second view.

## Minute steps

Snap minutes to a step, for example every 5 or 15 minutes:

```php
ClockTimePicker::make('slot')->minutesStep(15); // 00, 15, 30, 45
```

Dragging the hand snaps to the nearest step, and the arrow keys move by one step. The default is `1`.

## Minimum and maximum time

```php
ClockTimePicker::make('time')
    ->minTime('09:00')
    ->maxTime('17:30');
```

Times outside the range are disabled on the clock and skipped by the keyboard. The server also checks them with the `after_or_equal` and `before_or_equal` validation rules.

`minTime()` and `maxTime()` accept:

- a time string in the field's `format()` (for example `'17:30'` or `'17:30:00'`), or any string `NepaliDate::parse()` understands, such as `'05:30 PM'`;
- a `Carbon` instance (its time is used);
- a `Closure` returning one of the above.

## Disabled times

Block single times:

```php
ClockTimePicker::make('time')
    ->disabledTimes(['12:00', '12:30', '13:00']);
```

Each value can be a string, a `Carbon`/`DateTime` or a `NepaliDate`, and you can pass a `Closure` that returns the array.

> [!TIP]
> Write `disabledTimes()`, `minTime()` and `maxTime()` in the same format as the field's `format()` so they are read the same way.

## Default focused time

The time shown when the clock opens with no value:

```php
ClockTimePicker::make('time')->defaultFocusedTime(NepaliDate::now());
ClockTimePicker::make('time')->defaultFocusedTime('09:00');
```

## Closing after selection

The panel closes by itself once the time is fully picked (`closeOnTimeSelection()` is on by default). To keep it open until the user clicks outside:

```php
ClockTimePicker::make('time')->closeOnTimeSelection(false);
```

## Formats

| Method            | Default                                  | Purpose                              |
| ----------------- | ---------------------------------------- | ------------------------------------ |
| `format()`        | `H:i:s` (`H:i` when `seconds(false)`)    | The format of the saved value.       |
| `displayFormat()` | Same as `format()`                       | What the user sees in the input.     |
| Internal format   | `H:i:s` (fixed)                          | Used between the server and browser. |

Show a 12-hour time but save 24-hour:

```php
ClockTimePicker::make('time')
    ->seconds(false)
    ->displayFormat('h:i A'); // shows "02:30 PM", saves "14:30"
```

## Timezone

The picker uses Filament's default timezone (`FilamentTimezone::get()`). Change it per field:

```php
ClockTimePicker::make('time')->timezone('Asia/Kathmandu');
```

## Storing the value

Use a `time` or `string` column:

```php
$table->time('opens_at')->nullable();
```

The field saves the time in its `format()` with English digits, even when `locale('np')` is used.

## Other field options

`ClockTimePicker` is a normal Filament field, so these work as usual: `label()`, `placeholder()`, `required()`, `disabled()`, `readOnly()`, `default()`, `live()`, `afterStateUpdated()`, `prefix()`/`suffix()`, `prefixIcon()`/`suffixIcon()`, `prefixAction()`/`suffixAction()`, `extraInputAttributes()`, `extraAlpineAttributes()`, `datalist()`, `hint()`, `helperText()` and `columnSpan()`.

## Keyboard

See [Keyboard Shortcuts → Clock Time Picker](keyboard-shortcuts.md#clock-time-picker).
