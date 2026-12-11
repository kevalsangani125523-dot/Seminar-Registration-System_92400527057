@extends('layouts.app')

@section('title', 'Edit registration')

@section('content')
    <a href="{{ route('registrations.show', $registration) }}" class="crumb reveal"><x-icon name="arrow-left" /> Back to registration</a>
    <div class="page-head reveal" style="--i:1">
        <div>
            <h1>Edit registration</h1>
            <p>{{ $registration->name }}</p>
        </div>
    </div>
    <div class="card card-pad reveal" style="--i:2">
        <form method="POST" action="{{ route('registrations.update', $registration) }}" novalidate>
            @method('PUT')
            @include('registrations._form', ['submitLabel' => 'Save changes'])
        </form>
    </div>
@endsection
