<?php

namespace RohanAdhikari\FilamentNepaliDatetime\Forms;

use Closure;
use Filament\Forms\Components\Select;
use RohanAdhikari\NepaliDate\Fiscal\FiscalYear;
use RohanAdhikari\NepaliDate\Laravel\ValidationRule\FiscalYearRule;
use RohanAdhikari\NepaliDate\NepaliDate;

/**
 * A select of Nepali fiscal years (1 Shrawan to the end of Asar).
 *
 * The stored value is always the English label, such as "2083/84", which
 * FiscalYear::parse() reads back. Only the option labels are localized.
 */
class NepaliFiscalYearSelect extends Select
{
    protected int | Closure $yearsBefore = 10;

    protected int | Closure $yearsAfter = 1;

    protected string | Closure | null $locale = null;

    protected bool | Closure $hasFullLabels = false;

    protected function setUp(): void
    {
        parent::setUp();

        $this->options(static fn (NepaliFiscalYearSelect $component): array => $component->getFiscalYearOptions());

        $this->rule(new FiscalYearRule);
    }

    /**
     * How many fiscal years before and after the current one to offer.
     */
    public function fiscalYearRange(int | Closure $before = 10, int | Closure $after = 1): static
    {
        $this->yearsBefore = $before;
        $this->yearsAfter = $after;

        return $this;
    }

    public function locale(string | Closure | null $locale): static
    {
        $this->locale = $locale;

        return $this;
    }

    /**
     * Show "2083/2084" instead of "2083/84".
     */
    public function fullLabels(bool | Closure $condition = true): static
    {
        $this->hasFullLabels = $condition;

        return $this;
    }

    public function getLocale(): string
    {
        $locale = NepaliDate::normalizeLocale((string) $this->evaluate($this->locale));

        return NepaliDate::localeExists($locale) ? $locale : 'en';
    }

    /**
     * @return array<string, string>
     */
    public function getFiscalYearOptions(): array
    {
        $current = FiscalYear::current()->startYear();
        $first = max(FiscalYear::MIN_YEAR, $current - (int) $this->evaluate($this->yearsBefore));
        $last = min(FiscalYear::MAX_YEAR, $current + (int) $this->evaluate($this->yearsAfter));
        $locale = $this->getLocale();
        $full = (bool) $this->evaluate($this->hasFullLabels);

        $options = [];

        for ($year = $last; $year >= $first; $year--) {
            $fiscalYear = FiscalYear::of($year);

            $options[$fiscalYear->label('en')] = $full
                ? $fiscalYear->fullLabel($locale)
                : $fiscalYear->label($locale);
        }

        return $options;
    }
}
