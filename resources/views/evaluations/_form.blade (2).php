<div class="space-y-5">
    <div>
        <label for="member_ID" class="mb-1 block">Member</label>
        <select id="member_ID" name="member_ID" required class="w-full rounded border-gray-300">
            <option value="">Choose a member</option>
            @foreach ($members as $member)
                <option value="{{ $member->member_ID }}"
                    @selected((string) old('member_ID', $evaluation->member_ID ?? '') === (string) $member->member_ID)>
                    {{ $member->fullname }}
                </option>
            @endforeach
        </select>
        @error('member_ID') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="event_ID" class="mb-1 block">Event</label>
        <select id="event_ID" name="event_ID" required class="w-full rounded border-gray-300">
            <option value="">Choose an event</option>
            @foreach ($events as $event)
                <option value="{{ $event->event_ID }}"
                    @selected((string) old('event_ID', $evaluation->event_ID ?? '') === (string) $event->event_ID)>
                    {{ $event->event_name }}
                </option>
            @endforeach
        </select>
        @error('event_ID') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="rating" class="mb-1 block">Rating</label>
        <select id="rating" name="rating" required class="w-full rounded border-gray-300">
            <option value="">Choose a rating</option>
            @foreach ([1 => 'Poor', 2 => 'Fair', 3 => 'Good', 4 => 'Very Good', 5 => 'Excellent'] as $value => $label)
                <option value="{{ $value }}"
                    @selected((string) old('rating', $evaluation->rating ?? '') === (string) $value)>
                    {{ $value }} - {{ $label }}
                </option>
            @endforeach
        </select>
        <p id="rating-preview" class="mt-2 text-lg font-semibold text-amber-500" aria-live="polite">Select a rating</p>
        @error('rating') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="eval_date" class="mb-1 block">Evaluation date</label>
        <input id="eval_date" type="date" name="eval_date"
               value="{{ old('eval_date', isset($evaluation) ? $evaluation->eval_date->format('Y-m-d') : '') }}"
               required class="w-full rounded border-gray-300">
        @error('eval_date') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-3">
        <button type="submit" class="rounded bg-blue-600 px-5 py-2 font-semibold text-white">{{ $submitLabel }}</button>
        <a href="{{ route('evaluations.index') }}" class="rounded border px-5 py-2">Cancel</a>
    </div>
</div>

{{-- JavaScript feature: live star-rating preview for Create and Edit --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ratingSelect = document.getElementById('rating');
    const ratingPreview = document.getElementById('rating-preview');

    if (!ratingSelect || !ratingPreview) return;

    function updateRatingPreview() {
        const rating = Number(ratingSelect.value);

        if (!rating || rating < 1 || rating > 5) {
            ratingPreview.textContent = 'Select a rating';
            return;
        }

        ratingPreview.textContent =
            '★'.repeat(rating) + '☆'.repeat(5 - rating) +
            ' (' + rating + '/5)';
    }

    ratingSelect.addEventListener('change', updateRatingPreview);
    updateRatingPreview();
});
</script>
