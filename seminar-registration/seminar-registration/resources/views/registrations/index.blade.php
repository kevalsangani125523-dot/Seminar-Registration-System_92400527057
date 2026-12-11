@extends('layouts.app')

@section('title', 'Registrations')

@section('content')
    <div class="page-head reveal">
        <div>
            <h1>Registrations</h1>
            <p>Everyone who has signed up, across all seminars.</p>
        </div>
        <div class="actions">
            <a href="{{ route('registrations.create') }}" class="btn btn-primary"><x-icon name="plus" /> New registration</a>
        </div>
    </div>

    <form method="GET" action="{{ route('registrations.index') }}" class="toolbar reveal" style="--i:1">
        <div class="search">
            <x-icon name="search" />
            <input type="search" name="search" value="{{ $search }}" class="input" placeholder="Search name, email or organization">
        </div>
        <select name="seminar_id" class="select" aria-label="Seminar">
            <option value="">All seminars</option>
            @foreach ($seminars as $seminar)
                <option value="{{ $seminar->id }}" @selected((string) $seminarId === (string) $seminar->id)>{{ $seminar->title }}</option>
            @endforeach
        </select>
        <select name="status" class="select" aria-label="Status" style="flex-basis:150px">
            <option value="">Any status</option>
            @foreach (\App\Models\Registration::STATUSES as $s)
                <option value="{{ $s }}" @selected($status === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button class="btn" type="submit">Filter</button>
        <a href="{{ route('registrations.index') }}" class="btn btn-ghost">Reset</a>
    </form>

    <div class="card reveal" style="--i:2">
        @if ($registrations->isEmpty())
            <div class="empty">
                <div class="empty-icon"><x-icon name="users" /></div>
                <h3>No registrations found</h3>
                <p>Adjust the filters or add a new registration.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                    <tr>
                        <th>Attendee</th>
                        <th>Seminar</th>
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
                            <td><a href="{{ route('seminars.show', $registration->seminar) }}">{{ $registration->seminar->title }}</a></td>
                            <td>@include('partials.status-badge', ['status' => $registration->status])</td>
                            <td class="end">
                                <a href="{{ route('registrations.show', $registration) }}" class="btn btn-sm btn-ghost btn-icon" aria-label="View"><x-icon name="eye" /></a>
                                <a href="{{ route('registrations.edit', $registration) }}" class="btn btn-sm btn-ghost btn-icon" aria-label="Edit"><x-icon name="edit" /></a>
                                <form method="POST" action="{{ route('registrations.destroy', $registration) }}" class="inline"
                                      data-confirm="Delete the registration for {{ $registration->name }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger btn-icon" aria-label="Delete"><x-icon name="trash" /></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{ $registrations->links() }}
@endsection
