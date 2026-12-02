<?php

namespace RohanAdhikari\FilamentNepaliDatetime\StateCasts;

use Filament\Schemas\Components\StateCasts\Contracts\StateCast;
use RohanAdhikari\NepaliDate\NepaliDate;

class NepaliDateTimeStateCast implements StateCast
{
    public function __construct(
        protected string $format,
        protected string $internalFormat,
        protected string $locale,
        protected string $timezone
    ) {}

    public function get(mixed $state): ?string
    {
        if (blank($state)) {
            return null;
        }
        $state = NepaliDate::tryMake($state, $this->internalFormat);

        if ($state === null) {
            return null;
        }

        $state->shiftTimezone($this->timezone);

        return $state->setLocale($this->locale)->format($this->format);
    }

    public function set(mixed $state): ?string
    {
        if (blank($state)) {
            return null;
        }
        $state = NepaliDate::tryMake($state, $this->format);

        if ($state === null) {
            return null;
        }

        $state = $state->setTimezone($this->timezone);

        return $state->setLocale('en')->format($this->internalFormat);
    }
}
