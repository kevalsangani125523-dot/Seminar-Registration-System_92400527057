@extends('layouts.app')

@section('title', 'Edit seminar')

@section('content')
    <a href="{{ route('seminars.show', $seminar) }}" class="crumb reveal"><x-icon name="arrow-left" /> Back to seminar</a>
    <div class="page-head reveal" style="--i:1">
        <div>
            <h1>Edit seminar</h1>
            <p>{{ $seminar->title }}</p>
        </div>
    </div>
    <div class="card card-pad reveal" style="--i:2">
        <form method="POST" action="{{ route('seminars.update', $seminar) }}" novalidate>
            @method('PUT')
            @include('seminars._form', ['submitLabel' => 'Save changes'])
        </form>
    </div>
@endsection
