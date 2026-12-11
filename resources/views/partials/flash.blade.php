@if (session('success'))
    <div class="toast-stack" role="status" aria-live="polite">
        <div class="toast">
            <span class="toast-check"><x-icon name="check" /></span>
            <span>{{ session('success') }}</span>
            <button type="button" aria-label="Dismiss"><x-icon name="x" /></button>
        </div>
    </div>
@endif

@if ($errors->any())
    <div class="alert-error" role="alert">
        <x-icon name="alert" style="width:1.4em;height:1.4em" />
        <div>
            <strong>Please fix the following</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
