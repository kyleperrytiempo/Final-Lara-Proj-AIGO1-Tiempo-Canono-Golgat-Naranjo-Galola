<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Residents
            </h2>
            <a href="{{ route('residents.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                + Add Resident
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

            {{-- Flash Success Message --}}
            @if (session('success'))
                <div class="p-4 bg-green-100 border border-green-300 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Search Form --}}
            <form method="GET" action="{{ route('residents.index') }}" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search by name, address, or contact..."
                       class="w-full sm:w-80 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <button type="submit"
                        class="px-4 py-2 bg-gray-800 text-white text-sm rounded-md hover:bg-gray-700">
                    Search
                </button>
                @if (request('search'))
                    <a href="{{ route('residents.index') }}"
                       class="px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded-md hover:bg-gray-300">
                        Clear
                    </a>
                @endif
            </form>

            {{-- Records Table --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Full Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Address</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($residents as $resident)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $resident->full_name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $resident->contact_number }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $resident->address }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $resident->status }}</td>
                                <td class="px-6 py-4 text-sm text-right space-x-2">
                                    <a href="{{ route('residents.show', $resident) }}" class="text-indigo-600 hover:underline">View</a>
                                    <a href="{{ route('residents.edit', $resident) }}" class="text-amber-600 hover:underline">Edit</a>

                                    {{-- Admin-only Delete Button --}}
                                    @if (auth()->user()->role === 'admin')
                                        <button type="button"
                                                onclick="openDeleteModal('{{ route('residents.destroy', $resident) }}', '{{ addslashes($resident->full_name) }}')"
                                                class="text-red-600 hover:underline">
                                            Delete
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-6 text-center text-sm text-gray-500">
                                    No residents found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination Links --}}
            <div>
                {{ $residents->withQueryString()->links() }}
            </div>
        </div>
    </div>

    {{-- JavaScript Delete Confirmation Modal --}}
    <div id="deleteModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4 shadow-lg">
            <h3 class="text-lg font-semibold text-gray-900">Confirm Delete</h3>
            <p class="mt-2 text-sm text-gray-600">
                Are you sure you want to delete <strong id="deleteName"></strong>? This cannot be undone.
            </p>
            <div class="mt-4 flex justify-end gap-2">
                <button type="button" onclick="closeDeleteModal()"
                        class="px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded-md hover:bg-gray-300">
                    Cancel
                </button>
                <form id="deleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">
                        Yes, Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openDeleteModal(actionUrl, name) {
            document.getElementById('deleteForm').action = actionUrl;
            document.getElementById('deleteName').textContent = name;
            document.getElementById('deleteModal').classList.remove('hidden');
        }
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }
    </script>
</x-app-layout>