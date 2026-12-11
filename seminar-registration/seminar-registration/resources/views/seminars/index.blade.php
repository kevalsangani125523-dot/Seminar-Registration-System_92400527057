@extends('layouts.app')

@section('title', 'Seminars')

@section('content')
    <div class="page-head reveal">
        <div>
            <h1>Seminars</h1>
            <p>Plan sessions, track seats and manage who is attending.</p>
        </div>
        <div class="actions">
            <a href="{{ route('seminars.create') }}" class="btn btn-primary"><x-icon name="plus" /> New seminar</a>
        </div>
    </div>

    <section class="stats" aria-label="Overview">
        <div class="card stat reveal hover-lift" style="--i:1">
            <div class="stat-icon"><x-icon name="calendar" /></div>
            <div><div class="stat-value" data-count="{{ $stats['seminars'] }}">{{ $stats['seminars'] }}</div><div class="stat-label">Total seminars</div></div>
        </div>
        <div class="card stat reveal hover-lift" style="--i:2">
            <div class="stat-icon"><x-icon name="clock" /></div>
            <div><div class="stat-value" data-count="{{ $stats['upcoming'] }}">{{ $stats['upcoming'] }}</div><div class="stat-label">Upcoming</div></div>
        </div>
        <div class="card stat reveal hover-lift" style="--i:3">
            <div class="stat-icon"><x-icon name="users" /></div>
            <div><div class="stat-value" data-count="{{ $stats['registrations'] }}">{{ $stats['registrations'] }}</div><div class="stat-label">Active registrations</div></div>
        </div>
        <div class="card stat reveal hover-lift" style="--i:4">
            <div class="stat-icon"><x-icon name="ticket" /></div>
            <div><div class="stat-value" data-count="{{ $stats['seats_left'] }}">{{ $stats['seats_left'] }}</div><div class="stat-label">Seats still open</div></div>
        </div>
    </section>

    <form method="GET" action="{{ route('seminars.index') }}" class="toolbar reveal" style="--i:5">
        <div class="search">
            <x-icon name="search" />
            <input type="search" name="search" value="{{ $search }}" class="input" placeholder="Search by title, speaker or venue">
        </div>
        <button class="btn" type="submit">Search</button>
        @if ($search !== '')
            <a href="{{ route('seminars.index') }}" class="btn btn-ghost">Clear</a>
        @endif
    </form>

    @if ($seminars->isEmpty())
        <div class="card empty reveal" style="--i:6">
            <div class="empty-icon"><x-icon name="calendar" /></div>
            <h3>No seminars found</h3>
            <p>Try a different search, or create your first seminar.</p>
            <a href="{{ route('seminars.create') }}" class="btn btn-primary"><x-icon name="plus" /> New seminar</a>
        </div>
    @else
        <div class="grid">
            @foreach ($seminars as $seminar)
                <article class="card sem-card hover-lift reveal" style="--i:{{ $loop->iteration + 5 }}">
                    <div class="sem-top">
                        <div class="date-chip" aria-hidden="true">
                            <small>{{ $seminar->seminar_date->format('M') }}</small>
                            <b>{{ $seminar->seminar_date->format('d') }}</b>
                        </div>
                        <div>
                            <a class="sem-title" href="{{ route('seminars.show', $seminar) }}">{{ $seminar->title }}</a>
                            <div class="muted" style="font-size:.88rem">{{ $seminar->seminar_date->format('l · h:i A') }}</div>
                        </div>
                    </div>

                    <div class="meta">
                        <div><x-icon name="mic" /> {{ $seminar->speaker }}</div>
                        <div><x-icon name="pin" /> {{ $seminar->venue }}</div>
                    </div>

                    @include('partials.seat-meter', ['seminar' => $seminar])

                    <div class="sem-foot">
                        <a href="{{ route('seminars.show', $seminar) }}" class="btn btn-sm"><x-icon name="eye" /> View</a>
                        <a href="{{ route('seminars.edit', $seminar) }}" class="btn btn-sm btn-ghost"><x-icon name="edit" /> Edit</a>
                        <form method="POST" action="{{ route('seminars.destroy', $seminar) }}" class="inline spacer"
                              data-confirm="Delete “{{ $seminar->title }}” and all of its registrations?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger btn-icon" aria-label="Delete seminar"><x-icon name="trash" /></button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    {{ $seminars->links() }}
@endsection
