@extends('layouts.app')

@section('title', $seminar->title)

@section('content')
    <a href="{{ route('seminars.index') }}" class="crumb reveal"><x-icon name="arrow-left" /> All seminars</a>

    <div class="page-head reveal" style="--i:1">
        <div>
            <h1>{{ $seminar->title }}</h1>
            <p>Presented by {{ $seminar->speaker }}</p>
        </div>
        <div class="actions">
            <a href="{{ route('seminars.edit', $seminar) }}" class="btn"><x-icon name="edit" /> Edit</a>
            <form method="POST" action="{{ route('seminars.destroy', $seminar) }}" class="inline"
                  data-confirm="Delete “{{ $seminar->title }}” and all of its registrations?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger"><x-icon name="trash" /> Delete</button>
            </form>
        </div>
    </div>

    <div class="card card-pad hero-card reveal" style="--i:2">
        <dl class="detail-grid" style="margin:0">
            <div class="detail">
                <dt>Date &amp; time</dt>
                <dd>{{ $seminar->seminar_date->format('l, d M Y') }}<br><span class="muted">{{ $seminar->seminar_date->format('h:i A') }}</span></dd>
            </div>
            <div class="detail">
                <dt>Venue</dt>
                <dd>{{ $seminar->venue }}</dd>
            </div>
            <div class="detail">
                <dt>Seat availability</dt>
                <dd>@include('partials.seat-meter', ['seminar' => $seminar])</dd>
            </div>
            <div class="detail wide">
                <dt>About this seminar</dt>
                <dd style="font-weight:500">{!! nl2br(e($seminar->description ?: 'No description provided.')) !!}</dd>
            </div>
        </dl>
    </div>

    <div class="section-title reveal" style="--i:3">
        <h2>Registrations <span class="muted">({{ $registrations->count() }})</span></h2>
        @unless ($seminar->isFull())
            <a href="{{ route('registrations.create', ['seminar_id' => $seminar->id]) }}" class="btn btn-primary btn-sm"><x-icon name="plus" /> Register attendee</a>
        @endunless
    </div>

    <div class="card reveal" style="--i:4">
        @if ($registrations->isEmpty())
            <div class="empty">
                <div class="empty-icon"><x-icon name="users" /></div>
                <h3>No one has registered yet</h3>
                <p>Attendees you add will show up here.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                    <tr>
                        <th>Attendee</th>
                        <th>Organization</th>
                        <th>Status</th>
                        <th class="end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($registrations as $registration)
                        <tr style="--i:{{ $loop->index }}">
                            <td>
                                <div class="person">
                                    <span class="avatar">{{ strtoupper(substr($registration->name, 0, 1)) }}</span>
                                    <div>
                                        <a href="{{ route('registrations.show', $registration) }}"><b>{{ $registration->name }}</b></a>
                                        <small>{{ $registration->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $registration->organization ?: '—' }}</td>
                            <td>@include('partials.status-badge', ['status' => $registration->status])</td>
                            <td class="end">
                                <a href="{{ route('registrations.edit', $registration) }}" class="btn btn-sm btn-ghost"><x-icon name="edit" /> Edit</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
