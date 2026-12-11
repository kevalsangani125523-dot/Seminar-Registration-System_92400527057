<div class="meter-wrap">
    <div class="meter-row">
        <span>{{ $seminar->seatsTaken() }} / {{ $seminar->capacity }} seats</span>
        <span>{{ $seminar->isFull() ? 'Full' : $seminar->seatsLeft().' left' }}</span>
    </div>
    <div class="meter" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $seminar->fillPercent() }}">
        <span class="meter-fill {{ $seminar->fillLevel() }}" style="--pct: {{ $seminar->fillPercent() }}%"></span>
    </div>
</div>
