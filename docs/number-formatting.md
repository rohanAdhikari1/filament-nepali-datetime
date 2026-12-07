---
title: Number & Money Formatting
description: Nepali digits, lakh/crore grouping, रू currency and amounts in words for Filament tables and infolists.
---

# Number & Money Formatting

Numbers in Nepal are grouped in the South Asian way (lakh and crore): `12,34,567`, not `1,234,567`. These methods format numbers that way, can switch to Devanagari digits (`१२,३४,५६७`), add the रू symbol, and write amounts in words.

![Nepali number formatting](../.github/screenshots/textentry-2.png)

| Method            | `TextColumn` | `TextEntry` | Output example                   |
| ----------------- | :----------: | :---------: | -------------------------------- |
| `nepaliNumeric()` | ✅           | ✅          | `१२,३४,५६७`                       |
| `nepaliNumber()`  | ✅           | ✅          | `रू १२,३४,५६७ मात्र`               |
| `nepaliMoney()`   | ✅           | ✅          | `रू 12,34,567 /-`                 |
| `nepaliWord()`    | —            | ✅          | `One Lakh Twenty Three Thousand…` |

Values that are not numeric are shown unchanged, and empty values stay empty.

## `nepaliNumeric()`

Groups digits the Nepali way, optionally in Devanagari.

```php
TextColumn::make('population')->nepaliNumeric();             // 12,34,567
TextColumn::make('population')->nepaliNumeric(locale: 'np'); // १२,३४,५६७
```

| Parameter | Type                          | Default | Description                       |
| --------- | ----------------------------- | ------- | --------------------------------- |
| `locale`  | `'en' \| 'np' \| Closure \| null` | `'en'`  | `'np'` for Devanagari digits.     |

Decimals are kept, and a zero decimal part is dropped: `1234.50` → `1,234.50`, `1234.00` → `1,234`.

## `nepaliNumber()`

The most flexible formatter: grouping, digits, currency symbol and the "only" suffix, each on its own switch.

```php
TextEntry::make('salary')->nepaliNumber();
// 12,34,567

TextEntry::make('salary')->nepaliNumber(currencySymbol: true, locale: 'np');
// रू १२,३४,५६७

TextEntry::make('salary')->nepaliNumber(currencySymbol: 'NPR', only: true);
// NPR 12,34,567 /-

TextEntry::make('salary')->nepaliNumber(format: false, locale: 'np');
// १२३४५६७
```

| Parameter        | Type                         | Default | Description                                                                 |
| ---------------- | ---------------------------- | ------- | --------------------------------------------------------------------------- |
| `currencySymbol` | `bool \| string \| Closure`  | `false` | `true` adds `रू`. A string adds that text instead, for example `'Rs.'` or `'NPR'`. |
| `only`           | `bool \| Closure`            | `false` | Adds the "only" suffix: `मात्र` in `np`, `/-` in `en`.                       |
| `locale`         | `'en' \| 'np' \| Closure`    | `'en'`  | `'np'` for Devanagari digits.                                               |
| `format`         | `bool \| Closure`            | `true`  | Group digits with commas. `false` leaves the digits ungrouped.              |

## `nepaliMoney()`

A shortcut for money: the symbol and the "only" suffix are on by default, and digits are always grouped. It also sets Filament's `money()` mode.

```php
TextColumn::make('total')->nepaliMoney();
// रू 12,34,567 /-

TextColumn::make('total')->nepaliMoney(locale: 'np');
// रू १२,३४,५६७ मात्र

TextColumn::make('total')->nepaliMoney(currencySymbol: 'Rs.', only: false);
// Rs. 12,34,567

TextColumn::make('total_paisa')->nepaliMoney(divideBy: 100);
// stored in paisa, shown in rupees
```

| Parameter        | Type                              | Default | Description                                                    |
| ---------------- | --------------------------------- | ------- | -------------------------------------------------------------- |
| `currencySymbol` | `bool \| string \| Closure \| null` | `true`  | `true` adds `रू`, a string adds that text, `false` adds none.    |
| `divideBy`       | `int \| Closure`                  | `0`     | Divide the value before showing it, for amounts stored in paisa. `0` means no division. |
| `locale`         | `'en' \| 'np' \| Closure \| null`  | `'en'`  | `'np'` for Devanagari digits and `मात्र`.                       |
| `only`           | `bool \| Closure`                 | `true`  | Adds `मात्र` (`np`) or `/-` (`en`).                              |

## `nepaliWord()`

Writes a number in words, in the Nepali counting system (lakh, crore, arab…). **Infolists only** (`TextEntry`).

```php
TextEntry::make('amount')->nepaliWord();
// One Lakh Twenty Three Thousand Four Hundred Fifty Six

TextEntry::make('amount')->nepaliWord(currency: true);
// 123456.50 → One Lakh Twenty Three Thousand Four Hundred Fifty Six Rupees and Fifty Paisa

TextEntry::make('amount')->nepaliWord(locale: 'np', only: true);
// एक लाख तेइस हजार चार सय छपन्न मात्र
```

| Parameter  | Type                      | Default | Description                                                                 |
| ---------- | ------------------------- | ------- | --------------------------------------------------------------------------- |
| `currency` | `bool \| Closure`         | `false` | Adds `Rupees` / `रुपैंया`, and writes decimals as `Paisa` / `पैसा`.          |
| `only`     | `bool \| Closure`         | `false` | Adds `Only` / `मात्र` at the end.                                            |
| `locale`   | `'en' \| 'np' \| Closure` | `'en'`  | Language of the words.                                                      |

Up to two decimal places are used.

This is useful on invoices and cheques:

```php
TextEntry::make('grand_total')->nepaliMoney(locale: 'np'),
TextEntry::make('grand_total')
    ->label('Amount in words')
    ->nepaliWord(currency: true, only: true, locale: 'np'),
```

## Tooltips

All of these have a tooltip version (`nepaliNumberTooltip()`, `nepaliMoneyTooltip()`, `nepaliNumericTooltip()`, `nepaliWordTooltip()`) with the same parameters. See [Tooltips](tooltips.md).

## Using the helpers directly

The formatting comes from `NepaliNumbers` in the NepaliDate package, which you can call anywhere, for example in exports, PDFs or Blade views:

```php
use RohanAdhikari\NepaliDate\NepaliNumbers;

NepaliNumbers::nepaliNumberFormat('1234567');                     // 12,34,567
NepaliNumbers::convertToNepali('2081');                           // २०८१
NepaliNumbers::convertToEnglish('२०८१');                          // 2081
NepaliNumbers::getNepaliCurrency('1234567', true, true, true, 'np'); // रू १२,३४,५६७ मात्र
NepaliNumbers::getNepaliWord('123456', false, 'en');              // One Lakh Twenty Three Thousand Four Hundred Fifty Six
```
