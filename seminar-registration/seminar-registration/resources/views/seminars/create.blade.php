@extends('layouts.app')

@section('title', 'New seminar')

@section('content')
    <a href="{{ route('seminars.index') }}" class="crumb reveal"><x-icon name="arrow-left" /> All seminars</a>
    <div class="page-head reveal" style="--i:1">
        <div>
            <h1>New seminar</h1>
            <p>Enter the details attendees will see.</p>
        </div>
    </div>
    <div class="card card-pad reveal" style="--i:2">
        <form method="POST" action="{{ route('seminars.store') }}" novalidate>
            @include('seminars._form', ['submitLabel' => 'Create seminar'])
        </form>
    </div>
@endsection
