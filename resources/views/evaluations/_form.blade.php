@php($ratingOptions = [5 => 'Very Satisfied', 4 => 'Satisfied', 3 => 'Neutral', 2 => 'Dissatisfied', 1 => 'Very Dissatisfied'])
<div class="space-y-6">
    <div><label for="event_ID" class="mb-1 block font-medium text-gray-700">Select Event <span class="text-red-500">*</span></label>
        <select id="event_ID" name="event_ID" required class="w-full rounded-md border-gray-300 shadow-sm"><option value="">Choose an event</option>@foreach($events as $event)<option value="{{ $event->event_id }}" @selected(old('event_ID', $evaluation->event_ID ?? '') == $event->event_id)>{{ $event->title }} — {{ \Illuminate\Support\Carbon::parse($event->event_date)->format('M d, Y') }}</option>@endforeach</select>@error('event_ID')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div><label for="respondent_name" class="mb-1 block font-medium text-gray-700">Your Name <span class="text-red-500">*</span></label><input id="respondent_name" name="respondent_name" value="{{ old('respondent_name', $evaluation->respondent_name ?? '') }}" maxlength="150" required class="w-full rounded-md border-gray-300 shadow-sm" placeholder="Enter your name">@error('respondent_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
    <div class="rounded-lg bg-indigo-50 p-4 text-sm text-indigo-900"><strong>Rating Scale</strong><p class="mt-1">5 – Very Satisfied · 4 – Satisfied · 3 – Neutral · 2 – Dissatisfied · 1 – Very Dissatisfied</p></div>
    @foreach($questionSections as $section => $questions)
        <section><h3 class="mb-3 border-b border-gray-200 pb-2 text-lg font-semibold text-gray-800">{{ $section }}</h3>
        @foreach($questions as $number => $question)
            <fieldset class="mb-5 rounded-lg border border-gray-200 p-4"><legend class="px-1 font-medium text-gray-800">{{ $number }}. {{ $question }}</legend><div class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-5">
                @foreach($ratingOptions as $value => $label)
                    <label class="flex items-center gap-2 rounded-md bg-gray-50 p-2 text-sm"><input type="radio" name="q{{ $number }}" value="{{ $value }}" required @checked(old('q'.$number, $evaluation->{'q'.$number} ?? '') == $value) class="border-gray-300 text-indigo-600 focus:ring-indigo-500">{{ $label }}</label>
                @endforeach
            </div>@error('q'.$number)<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror</fieldset>
        @endforeach</section>
    @endforeach
    <div><label for="comments" class="mb-1 block font-medium text-gray-700">Comments and Suggestions <span class="font-normal text-gray-500">(Optional)</span></label><textarea id="comments" name="comments" rows="5" maxlength="3000" class="w-full rounded-md border-gray-300 shadow-sm" placeholder="Share suggestions to help improve future events...">{{ old('comments', $evaluation->comments ?? '') }}</textarea><p class="mt-1 text-right text-xs text-gray-500"><span id="comment-count">{{ strlen(old('comments', $evaluation->comments ?? '')) }}</span>/3000 characters</p>@error('comments')<p class="text-sm text-red-600">{{ $message }}</p>@enderror</div>
    <div class="flex flex-wrap gap-3"><button type="submit" class="rounded-md bg-indigo-600 px-5 py-2.5 font-medium text-white hover:bg-indigo-700">{{ $buttonText }}</button><a href="{{ route('evaluations.index') }}" class="rounded-md border border-gray-300 px-5 py-2.5 text-gray-700 hover:bg-gray-50">Cancel</a></div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const comments = document.getElementById('comments');
    const counter = document.getElementById('comment-count');
    if (comments && counter) comments.addEventListener('input', () => counter.textContent = comments.value.length);
});
</script>
