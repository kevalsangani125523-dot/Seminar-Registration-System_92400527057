<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <title>@yield('title', 'Seminars') · Seminar Registration</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>
<div class="aurora" aria-hidden="true"><i></i><i></i><i></i></div>

<header class="nav">
    <div class="container nav-inner">
        <a class="brand" href="{{ route('seminars.index') }}">
            <span class="brand-mark"><x-icon name="calendar" /></span>
            <span class="brand-text">Seminar Registration</span>
        </a>
        <nav class="nav-links" aria-label="Main">
            <a href="{{ route('seminars.index') }}" class="{{ request()->routeIs('seminars.*') ? 'active' : '' }}">Seminars</a>
            <a href="{{ route('registrations.index') }}" class="{{ request()->routeIs('registrations.*') ? 'active' : '' }}">Registrations</a>
        </nav>
        <a class="btn btn-primary btn-sm" href="{{ route('registrations.create') }}"><x-icon name="plus" /><span>New registration</span></a>
    </div>
</header>

<main class="container page">
    @include('partials.flash')
    @yield('content')
</main>

<dialog id="confirm-dialog" class="modal">
    <div class="modal-body">
        <div class="modal-icon"><x-icon name="trash" /></div>
        <h3>Are you sure?</h3>
        <p data-confirm-text>This action cannot be undone.</p>
    </div>
    <div class="modal-actions">
        <button type="button" class="btn btn-ghost" data-confirm-no>Keep it</button>
        <button type="button" class="btn btn-danger" data-confirm-yes>Yes, delete</button>
    </div>
</dialog>
</body>
</html>
