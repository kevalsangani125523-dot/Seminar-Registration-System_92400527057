<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Seminar extends Model
{
    protected $fillable = [
        'title',
        'speaker',
        'venue',
        'description',
        'seminar_date',
        'capacity',
    ];

    protected function casts(): array
    {
        return [
            'seminar_date' => 'datetime',
            'capacity' => 'integer',
        ];
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    /**
     * Seats used by registrations that are not cancelled.
     * Uses the withCount() value when it was loaded, otherwise queries.
     */
    public function seatsTaken(): int
    {
        if (array_key_exists('active_registrations_count', $this->attributes)) {
            return (int) $this->attributes['active_registrations_count'];
        }

        return $this->registrations()->active()->count();
    }

    public function seatsLeft(): int
    {
        return max(0, $this->capacity - $this->seatsTaken());
    }

    public function isFull(): bool
    {
        return $this->seatsLeft() <= 0;
    }

    /** Share of seats taken, 0-100, for the seat meter. */
    public function fillPercent(): int
    {
        if ($this->capacity <= 0) {
            return 0;
        }

        return (int) min(100, round($this->seatsTaken() / $this->capacity * 100));
    }

    /** CSS modifier for the seat meter: '', 'warn' or 'full'. */
    public function fillLevel(): string
    {
        return match (true) {
            $this->isFull() => 'full',
            $this->fillPercent() >= 80 => 'warn',
            default => '',
        };
    }
}
