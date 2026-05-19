<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonInterface;

/**
 * Client-scoped open enrollment window (dates on the client user record).
 * When opens/closes are both null, no calendar restriction applies (legacy behavior).
 */
final class ClientEnrollmentWindow
{
    public function __construct(
        public readonly bool $configured,
        /** none | before | open | after — meaningful when configured is true */
        public readonly string $phase,
        public readonly ?CarbonInterface $opensOn,
        public readonly ?CarbonInterface $closesOn,
        public readonly ?CarbonInterface $coverageEffectiveOn,
    ) {}

    public function allowsEmployeeSubmission(): bool
    {
        if (!$this->configured) {
            return true;
        }

        return $this->phase === 'open';
    }

    /**
     * @return array{opens_on: ?string, closes_on: ?string, coverage_effective: ?string}
     */
    public function labelsForDisplay(): array
    {
        return [
            'opens_on' => $this->opensOn?->format('M j, Y'),
            'closes_on' => $this->closesOn?->format('M j, Y'),
            'coverage_effective' => $this->coverageEffectiveOn?->format('M j, Y'),
        ];
    }

    public static function forClient(?User $client): self
    {
        if (!$client || $client->role !== 'client') {
            return new self(false, 'none', null, null, null);
        }

        $opens = $client->enrollment_opens_on;
        $closes = $client->enrollment_closes_on;
        $coverage = $client->coverage_effective_date;

        if (!$opens || !$closes) {
            return new self(false, 'none', null, null, $coverage);
        }

        $today = Carbon::today();
        $phase = 'open';
        if ($today->lt($opens)) {
            $phase = 'before';
        } elseif ($today->gt($closes)) {
            $phase = 'after';
        }

        return new self(true, $phase, $opens, $closes, $coverage);
    }
}
