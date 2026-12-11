@csrf

<div class="form-grid">
    <div class="field full">
        <label for="seminar_id">Seminar <span class="req">*</span></label>
        <select id="seminar_id" name="seminar_id" class="select @error('seminar_id') invalid @enderror" required>
            <option value="">Select a seminar…</option>
            @foreach ($seminars as $seminar)
                <option value="{{ $seminar->id }}" @selected((string) old('seminar_id', $registration->seminar_id) === (string) $seminar->id)>
                    {{ $seminar->title }} — {{ $seminar->seminar_date->format('d M Y') }}
                </option>
            @endforeach
        </select>
        @error('seminar_id') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="name">Full name <span class="req">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $registration->name) }}"
               class="input @error('name') invalid @enderror" required>
        @error('name') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="email">Email <span class="req">*</span></label>
        <input type="email" id="email" name="email" value="{{ old('email', $registration->email) }}"
               class="input @error('email') invalid @enderror" required>
        @error('email') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="phone">Phone</label>
        <input type="tel" id="phone" name="phone" value="{{ old('phone', $registration->phone) }}"
               class="input @error('phone') invalid @enderror">
        @error('phone') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="organization">Organization / college</label>
        <input type="text" id="organization" name="organization" value="{{ old('organization', $registration->organization) }}"
               class="input @error('organization') invalid @enderror">
        @error('organization') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="status">Status <span class="req">*</span></label>
        <select id="status" name="status" class="select @error('status') invalid @enderror" required>
            @foreach (\App\Models\Registration::STATUSES as $status)
                <option value="{{ $status }}" @selected(old('status', $registration->status ?? 'confirmed') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
        @error('status') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field full">
        <label for="notes">Notes</label>
        <textarea id="notes" name="notes" rows="3"
                  class="textarea @error('notes') invalid @enderror">{{ old('notes', $registration->notes) }}</textarea>
        @error('notes') <div class="error-text">{{ $message }}</div> @enderror
    </div>
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary"><x-icon name="check" /> {{ $submitLabel }}</button>
    <a href="{{ route('registrations.index') }}" class="btn btn-ghost">Cancel</a>
</div>
