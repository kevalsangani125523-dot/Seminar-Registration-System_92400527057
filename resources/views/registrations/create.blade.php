@extends('layouts.app')

@section('title', 'New registration')

@section('content')
    <a href="{{ route('registrations.index') }}" class="crumb reveal"><x-icon name="arrow-left" /> All registrations</a>
    <div class="page-head reveal" style="--i:1">
        <div>
            <h1>New registration</h1>
            <p>Reserve a seat for an attendee.</p>
        </div>
    </div>
    <div class="card card-pad reveal" style="--i:2">
        <form method="POST" action="{{ route('registrations.store') }}" novalidate>
            @include('registrations._form', ['submitLabel' => 'Save registration'])
        </form>
    </div>
@endsection
