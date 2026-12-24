<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Resident Details
            </h2>
            <a href="{{ route('residents.index') }}"
               class="px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded-md hover:bg-gray-300">
                ← Back to List
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg space-y-4">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase">Full Name</p>
                    <p class="text-base text-gray-900">{{ $resident->full_name }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase">Contact Number</p>
                    <p class="text-base text-gray-900">{{ $resident->contact_number }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase">Address</p>
                    <p class="text-base text-gray-900">{{ $resident->address }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase">Status</p>
                    <p class="text-base text-gray-900">{{ $resident->status }}</p>
                </div>

                <div class="pt-4 border-t flex justify-end gap-2">
                    <a href="{{ route('residents.edit', $resident) }}"
                       class="px-4 py-2 bg-amber-500 text-white text-sm rounded-md hover:bg-amber-600">
                        Edit
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>