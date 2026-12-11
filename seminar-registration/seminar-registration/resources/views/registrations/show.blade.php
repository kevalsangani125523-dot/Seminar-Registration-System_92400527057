@extends('layouts.app')

@section('title', $registration->name)

@section('content')
    <a href="{{ route('registrations.index') }}" class="crumb reveal"><x-icon name="arrow-left" /> All registrations</a>

    <div class="page-head reveal" style="--i:1">
        <div class="person">
            <span class="avatar" style="width:56px;height:56px;font-size:1.3rem;border-radius:16px">{{ strtoupper(substr($registration->name, 0, 1)) }}</span>
            <div>
                <h1>{{ $registration->name }}</h1>
                <p>@include('partials.status-badge', ['status' => $registration->status])</p>
            </div>
        </div>
        <div class="actions">
            <a href="{{ route('registrations.edit', $registration) }}" class="btn"><x-icon name="edit" /> Edit</a>
            <form method="POST" action="{{ route('registrations.destroy', $registration) }}" class="inline"
                  data-confirm="Delete the registration for {{ $registration->name }}?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger"><x-icon name="trash" /> Delete</button>
            </form>
        </div>
    </div>

    <div class="card card-pad hero-card reveal" style="--i:2">
        <dl class="detail-grid" style="margin:0">
            <div class="detail">
                <dt>Seminar</dt>
                <dd>
                    <a href="{{ route('seminars.show', $registration->seminar) }}">{{ $registration->seminar->title }}</a><br>
                    <span class="muted">{{ $registration->seminar->seminar_date->format('d M Y, h:i A') }} · {{ $registration->seminar->venue }}</span>
                </dd>
            </div>
            <div class="detail">
                <dt>Email</dt>
                <dd>{{ $registration->email }}</dd>
            </div>
            <div class="detail">
                <dt>Phone</dt>
                <dd>{{ $registration->phone ?: '—' }}</dd>
            </div>
            <div class="detail">
                <dt>Organization / college</dt>
                <dd>{{ $registration->organization ?: '—' }}</dd>
            </div>
            <div class="detail">
                <dt>Registered</dt>
                <dd>{{ $registration->created_at->format('d M Y, h:i A') }}</dd>
            </div>
            <div class="detail">
                <dt>Last updated</dt>
                <dd>{{ $registration->updated_at->format('d M Y, h:i A') }}</dd>
            </div>
            <div class="detail wide">
                <dt>Notes</dt>
                <dd style="font-weight:500">{!! nl2br(e($registration->notes ?: '—')) !!}</dd>
            </div>
        </dl>
    </div>
@endsection
