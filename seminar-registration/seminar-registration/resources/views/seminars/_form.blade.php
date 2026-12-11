@csrf

<div class="form-grid">
    <div class="field full">
        <label for="title">Title <span class="req">*</span></label>
        <input type="text" id="title" name="title" value="{{ old('title', $seminar->title) }}"
               class="input @error('title') invalid @enderror" placeholder="e.g. Introduction to Laravel" required>
        @error('title') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="speaker">Speaker <span class="req">*</span></label>
        <input type="text" id="speaker" name="speaker" value="{{ old('speaker', $seminar->speaker) }}"
               class="input @error('speaker') invalid @enderror" required>
        @error('speaker') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="venue">Venue <span class="req">*</span></label>
        <input type="text" id="venue" name="venue" value="{{ old('venue', $seminar->venue) }}"
               class="input @error('venue') invalid @enderror" required>
        @error('venue') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="seminar_date">Date &amp; time <span class="req">*</span></label>
        <input type="datetime-local" id="seminar_date" name="seminar_date"
               value="{{ old('seminar_date', $seminar->seminar_date?->format('Y-m-d\TH:i')) }}"
               class="input @error('seminar_date') invalid @enderror" required>
        @error('seminar_date') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="capacity">Capacity (seats) <span class="req">*</span></label>
        <input type="number" id="capacity" name="capacity" min="1" max="10000"
               value="{{ old('capacity', $seminar->capacity) }}"
               class="input @error('capacity') invalid @enderror" required>
        @error('capacity') <div class="error-text">{{ $message }}</div> @enderror
    </div>

    <div class="field full">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"
                  class="textarea @error('description') invalid @enderror"
                  placeholder="What will attendees learn?">{{ old('description', $seminar->description) }}</textarea>
        @error('description') <div class="error-text">{{ $message }}</div> @enderror
    </div>
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary"><x-icon name="check" /> {{ $submitLabel }}</button>
    <a href="{{ route('seminars.index') }}" class="btn btn-ghost">Cancel</a>
</div>
