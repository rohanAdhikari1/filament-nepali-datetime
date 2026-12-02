<?php

namespace RohanAdhikari\FilamentNepaliDatetime\Filters;

use Closure;
use Filament\Forms\Components\Select;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\Indicator;
use Illuminate\Database\Eloquent\Builder;
use RohanAdhikari\FilamentNepaliDatetime\Forms\NepaliFiscalYearSelect;
use RohanAdhikari\NepaliDate\Fiscal\FiscalPeriod;
use RohanAdhikari\NepaliDate\Fiscal\FiscalYear;
use RohanAdhikari\NepaliDate\Laravel\Database\FiscalQueries;
use RohanAdhikari\NepaliDate\NepaliDate;
use RohanAdhikari\NepaliDate\NepaliNumbers;

/**
 * Filters a table by Nepali fiscal year and, optionally, quarter.
 *
 * Works on columns that store AD datetimes (the default), AD dates
 * (->dateOnly()) or BS date strings such as those saved by
 * NepaliDatetimePicker (->bsDates()).
 */
class NepaliFiscalYearFilter extends Filter
{
    protected string | Closure | null $column = null;

    protected bool | Closure $storesBsDates = false;

    protected bool | Closure $isDateOnly = false;

    protected string | Closure | null $storedTimezone = null;

    protected bool | Closure $hasQuarters = true;

    protected string | Closure | null $locale = null;

    protected int | Closure $yearsBefore = 10;

    protected int | Closure $yearsAfter = 1;

    protected function setUp(): void
    {
        parent::setUp();

        $this->schema(static fn (NepaliFiscalYearFilter $filter): array => [
            NepaliFiscalYearSelect::make('fiscal_year')
                ->label($filter->getLocale() === 'np' ? 'आर्थिक वर्ष' : 'Fiscal year')
                ->locale($filter->getLocale())
                ->fiscalYearRange($filter->evaluate($filter->yearsBefore), $filter->evaluate($filter->yearsAfter)),
            Select::make('quarter')
                ->label($filter->getLocale() === 'np' ? 'त्रैमासिक' : 'Quarter')
                ->options(collect(range(1, 4))->mapWithKeys(fn (int $quarter): array => [
                    $quarter => $filter->getLocale() === 'np'
                        ? NepaliNumbers::convertToNepali((string) $quarter)
                        : "Q{$quarter}",
                ])->all())
                ->visible($filter->hasQuarters()),
        ]);

        $this->query(static function (NepaliFiscalYearFilter $filter, Builder $query, array $data): void {
            $period = $filter->resolvePeriod($data);

            if ($period === null) {
                return;
            }

            [$from, $until, $inclusive] = $filter->getBounds($period);
            $column = $query->qualifyColumn($filter->getColumn());

            $query
                ->where($column, '>=', $from)
                ->where($column, $inclusive ? '<=' : '<', $until);
        });

        $this->indicateUsing(static function (NepaliFiscalYearFilter $filter, array $data): array {
            if (blank($data['fiscal_year'] ?? null)) {
                return [];
            }

            try {
                $label = FiscalYear::parse((string) $data['fiscal_year'])->label($filter->getLocale());
            } catch (\Throwable) {
                return [];
            }

            $quarter = $filter->hasQuarters() ? ($data['quarter'] ?? null) : null;

            if (filled($quarter)) {
                $label .= $filter->getLocale() === 'np'
                    ? ' (त्रैमासिक ' . NepaliNumbers::convertToNepali((string) $quarter) . ')'
                    : " (Q{$quarter})";
            }

            return [Indicator::make(($filter->getLocale() === 'np' ? 'आर्थिक वर्ष: ' : 'Fiscal year: ') . $label)];
        });
    }

    /**
     * The column to filter. Defaults to the filter's name.
     */
    public function column(string | Closure | null $column): static
    {
        $this->column = $column;

        return $this;
    }

    /**
     * The column holds BS date strings (Y-m-d or Y-m-d H:i:s, English digits).
     */
    public function bsDates(bool | Closure $condition = true): static
    {
        $this->storesBsDates = $condition;

        return $this;
    }

    /**
     * The column is an AD `date` column without a time part.
     */
    public function dateOnly(bool | Closure $condition = true): static
    {
        $this->isDateOnly = $condition;

        return $this;
    }

    /**
     * Timezone AD datetimes are stored in. Defaults to `app.timezone`.
     */
    public function storedTimezone(string | Closure | null $timezone): static
    {
        $this->storedTimezone = $timezone;

        return $this;
    }

    public function quarters(bool | Closure $condition = true): static
    {
        $this->hasQuarters = $condition;

        return $this;
    }

    public function locale(string | Closure | null $locale): static
    {
        $this->locale = $locale;

        return $this;
    }

    public function fiscalYearRange(int | Closure $before = 10, int | Closure $after = 1): static
    {
        $this->yearsBefore = $before;
        $this->yearsAfter = $after;

        return $this;
    }

    public function getColumn(): string
    {
        return $this->evaluate($this->column) ?? $this->getName();
    }

    public function getLocale(): string
    {
        $locale = NepaliDate::normalizeLocale((string) $this->evaluate($this->locale));

        return NepaliDate::localeExists($locale) ? $locale : 'en';
    }

    public function hasQuarters(): bool
    {
        return (bool) $this->evaluate($this->hasQuarters);
    }

    public function storesBsDates(): bool
    {
        return (bool) $this->evaluate($this->storesBsDates);
    }

    public function isDateOnly(): bool
    {
        return (bool) $this->evaluate($this->isDateOnly);
    }

    public function getStoredTimezone(): string
    {
        return $this->evaluate($this->storedTimezone) ?? config('app.timezone') ?? 'UTC';
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function resolvePeriod(array $data): ?FiscalPeriod
    {
        if (blank($data['fiscal_year'] ?? null)) {
            return null;
        }

        try {
            $fiscalYear = FiscalYear::parse((string) $data['fiscal_year']);
        } catch (\Throwable) {
            return null;
        }

        $quarter = $this->hasQuarters() ? (int) ($data['quarter'] ?? 0) : 0;

        return $quarter >= 1 && $quarter <= 4 ? $fiscalYear->quarter($quarter) : $fiscalYear;
    }

    /**
     * @return array{string, string, bool} [from, until, whether `until` is inclusive]
     */
    public function getBounds(FiscalPeriod $period): array
    {
        if ($this->storesBsDates()) {
            // BS strings in Y-m-d[ H:i:s] order sort like the dates they hold.
            return [
                $period->start()->setLocale('en')->format('Y-m-d'),
                $period->end()->setLocale('en')->format('Y-m-d') . ' 23:59:59',
                true,
            ];
        }

        [$from, $until] = FiscalQueries::bounds($period, $this->isDateOnly() ? null : $this->getStoredTimezone());

        return [$from, $until, false];
    }
}
