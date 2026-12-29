<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Member Details
            </h2>
            <a href="{{ route('members.index') }}"
               class="px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-300">
                ← Back to List
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase">Member ID</p>
                    <p class="mt-1 text-sm text-gray-900">{{ $member->member_id }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase">Full Name</p>
                    <p class="mt-1 text-sm text-gray-900">{{ $member->fullname }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase">Email</p>
                    <p class="mt-1 text-sm text-gray-900">{{ $member->email }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase">Year Level</p>
                    <p class="mt-1 text-sm text-gray-900">{{ $member->yr_lvl }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase">Course</p>
                    <p class="mt-1 text-sm text-gray-900">{{ $member->course }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase">Contact Number</p>
                    <p class="mt-1 text-sm text-gray-900">{{ $member->contact }}</p>
                </div>

                <div class="pt-4 border-t border-gray-200 flex justify-end">
                    <a href="{{ route('members.edit', $member) }}"
                       class="px-4 py-2 bg-amber-500 text-white text-sm font-medium rounded-md hover:bg-amber-600">
                        Edit
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>