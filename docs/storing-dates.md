---
title: Storing Dates & Casts
description: How to store Nepali dates in the database, and which model cast to use with the Nepali pickers.
---

# Storing Dates & Casts

The Nepali pickers read and write **BS (Bikram Sambat)** dates. Before you add one to a form, decide how the date is stored in your database. There are two common choices.

| Approach                         | Column type           | Stored value (example)  | Model cast                    |
| -------------------------------- | --------------------- | ----------------------- | ----------------------------- |
| **A. Store AD, show BS** (most common) | `date` / `datetime` / `timestamp` | `2024-08-31`            | `ADAsNepaliDate` / `ADAsNepaliDateTime` |
| **B. Store BS**                  | `string`              | `2081-05-15`            | `AsNepaliDate` / `AsNepaliDateTime` (optional) |

The casts come from the [`rohanadhikari/nepali-date`](https://github.com/rohanAdhikari1/NepalIDatePHP/blob/main/docs/LARAVEL.md) package, which is installed with this plugin.

## A. Store AD dates, show BS in Filament

This is the best choice for most apps. The database keeps normal Gregorian dates, so SQL date functions, sorting, other systems and Laravel's own `date` validation keep working. Users only ever see BS.

**Migration:**

```php
$table->date('date_of_birth')->nullable();
$table->dateTime('appointment_at')->nullable();
```

**Model:**

```php
use Illuminate\Database\Eloquent\Model;
use RohanAdhikari\NepaliDate\Laravel\Casts\ADAsNepaliDate;
use RohanAdhikari\NepaliDate\Laravel\Casts\ADAsNepaliDateTime;

class Patient extends Model
{
    protected function casts(): array
    {
        return [
            'date_of_birth'  => ADAsNepaliDate::class,          // saved as Y-m-d (AD)
            'appointment_at' => ADAsNepaliDateTime::class,      // saved as ISO 8601 (AD)
        ];
    }
}
```

- **Reading:** the AD value from the database becomes a `NepaliDate` (BS), which the picker shows.
- **Saving:** the BS `NepaliDate` is converted back to AD in the format you give the cast.

Set the saved format with a cast parameter:

```php
'appointment_at' => ADAsNepaliDateTime::class.':Y-m-d H:i:s',
```

**Form:**

```php
NepaliDatePicker::make('date_of_birth');
NepaliDatetimePicker::make('appointment_at');
```

**Table:** the cast already gives a `NepaliDate`, so use `nepaliDate()`:

```php
TextColumn::make('date_of_birth')->nepaliDate(locale: 'np');
```

Without a cast, use `toNepaliDate()`, which converts the raw AD value itself. See [Date Formatting](date-formatting.md).

## B. Store BS dates

Store the BS date as text. Use this when BS is the official date of record, for example in government or accounting software.

**Migration:**

```php
$table->string('date_of_birth', 10)->nullable();   // 2081-05-15
$table->string('appointment_at', 19)->nullable();  // 2081-05-15 14:30:00
```

> [!WARNING]
> Do not use `date`, `datetime` or `timestamp` columns for BS values. BS dates are not valid AD dates (for example, `2081-02-32` exists in BS), and the database may reject or change them.

**Model (optional):** `AsNepaliDate` turns the string into a `NepaliDate` when you read it, and always saves English digits:

```php
use RohanAdhikari\NepaliDate\Laravel\Casts\AsNepaliDate;
use RohanAdhikari\NepaliDate\Laravel\Casts\AsNepaliDateTime;

protected function casts(): array
{
    return [
        'date_of_birth'  => AsNepaliDate::class,                    // Y-m-d
        'appointment_at' => AsNepaliDateTime::class.':Y-m-d H:i:s',
    ];
}
```

**Form:** keep `format()` the same as the cast format:

```php
NepaliDatePicker::make('date_of_birth')->format('Y-m-d');
NepaliDatetimePicker::make('appointment_at')->format('Y-m-d H:i:s');
```

**Table:**

```php
TextColumn::make('date_of_birth')->nepaliDate(format: 'd F Y', locale: 'np');
```

### Sorting and comparing BS strings

If you store BS as `Y-m-d` (or `Y-m-d H:i:s`) with **English digits**, plain string order is date order, so `orderBy()`, `where('date', '>=', ...)` and similar queries work. Values saved in Nepali digits or in another format such as `d-m-Y` do not sort correctly.

### Nepali digits in the database

The pickers save English digits by default. To store Devanagari digits (`२०८१-०५-१५`), use `dehydrateStateInNepali()` on the picker. The column must be a `string`, and sorting will no longer match date order. Most apps should keep the default.

## Which cast for which column?

| Column holds…                     | Read it in a table with | Cast                            |
| --------------------------------- | ----------------------- | ------------------------------- |
| AD date (`date`)                  | `toNepaliDate()`        | none, or `ADAsNepaliDate` + `nepaliDate()` |
| AD datetime (`datetime`, `timestamp`, `created_at`) | `toNepaliDateTime()` | none, or `ADAsNepaliDateTime` + `nepaliDateTime()` |
| BS date string                    | `nepaliDate()`          | none, or `AsNepaliDate`         |
| BS datetime string                | `nepaliDateTime()`      | none, or `AsNepaliDateTime`     |

> [!NOTE]
> Laravel's `created_at` and `updated_at` are AD timestamps. Show them with `toNepaliDateTime()`, or `toNepaliDate()` for the date only.

## Timezones

Both the pickers and the formatters use the field's or column's `timezone()`, which defaults to Filament's timezone (`FilamentTimezone::get()`, usually your `app.timezone`). For Nepal, set it once in a service provider:

```php
use Filament\Support\Facades\FilamentTimezone;

FilamentTimezone::set('Asia/Kathmandu');
```

Or per field and column:

```php
NepaliDatetimePicker::make('appointment_at')->timezone('Asia/Kathmandu');
TextColumn::make('created_at')->toNepaliDateTime(timezone: 'Asia/Kathmandu');
```
