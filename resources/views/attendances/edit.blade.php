<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Edit Attendance') }}</h2>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
            
            <form method="POST" action="{{ route('attendances.update', $attendance) }}">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Member *</label>
                    <select name="member_id" class="w-full rounded-md border-gray-300 dark:bg-gray-900 dark:text-white">
                        <option value="">— Select a member —</option>
                        @foreach ($members as $member)
                            <option value="{{ $member->member_id }}" {{ old('member_id', $attendance->member_id) == $member->member_id ? 'selected' : '' }}>
                                {{ $member->fullname }} ({{ $member->course }})
                            </option>
                        @endforeach
                    </select>
                    @error('member_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Event *</label>
                    <select name="event_id" class="w-full rounded-md border-gray-300 dark:bg-gray-900 dark:text-white">
                        <option value="">— Select an event —</option>
                        @foreach ($events as $event)
                            <option value="{{ $event->event_id }}" {{ old('event_id', $attendance->event_id) == $event->event_id ? 'selected' : '' }}>
                                {{ $event->title }} — {{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}
                            </option>
                        @endforeach
                    </select>
                    @error('event_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date *</label>
                        <input type="date" name="attd_date" value="{{ old('attd_date',  $attendance->attd_date->format('Y-m-d')) }}"
                               class="w-full rounded-md border-gray-300 dark:bg-gray-900 dark:text-white">
                        @error('attd_date') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status *</label>
                        <select name="attd_status" class="w-full rounded-md border-gray-300 dark:bg-gray-900 dark:text-white">
                            @foreach (['present', 'absent', 'late', 'excused'] as $s)
                                <option value="{{ $s }}" {{ old('attd_status', $attendance->attd_status) === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                        @error('attd_status') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">Save</button>
                    <a href="{{ route('attendances.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-md text-sm">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
