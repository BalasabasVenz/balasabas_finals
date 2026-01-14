<x-layouts.app :title="__('Boat Types Management')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        
        <!-- Success Message -->
        @if(session('success'))
            <div class="rounded-lg bg-green-50 p-4 text-green-800 dark:bg-green-900/20 dark:text-green-400">
                {{ session('success') }}
            </div>
        @endif

        <!-- Page Header -->
        <div class="flex items-center justify-between">
            <h1 class="text-3xl font-bold text-neutral-900 dark:text-white">Boat Types</h1>
            <a href="{{ route('boat-types.trash') }}" 
               class="rounded-lg bg-neutral-600 px-4 py-2 font-medium text-white hover:bg-neutral-700">
                View Trash
            </a>
        </div>

        <!-- Add New Boat Type Form -->
        <div class="rounded-xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
            <h2 class="mb-4 text-xl font-bold text-neutral-900 dark:text-white">Add New Boat Type</h2>
            
            <form action="{{ route('boat-types.store') }}" method="POST">
                @csrf
                <div class="grid gap-4 md:grid-cols-2">
                    <!-- Name -->
                    <div>
                        <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Type Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            class="w-full rounded-lg border border-neutral-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-neutral-600 dark:bg-neutral-700 dark:text-white"
                            placeholder="e.g., Speedboat, Banca, Ferry">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Description</label>
                        <input type="text" name="description" value="{{ old('description') }}"
                            class="w-full rounded-lg border border-neutral-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-neutral-600 dark:bg-neutral-700 dark:text-white"
                            placeholder="Brief description of this boat type">
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit"
                        class="rounded-lg bg-blue-600 px-6 py-2 font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        Add Boat Type
                    </button>
                </div>
            </form>
        </div>

        <!-- Boat Types Table -->
        <div class="rounded-xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
            <div class="border-b border-neutral-200 px-6 py-4 dark:border-neutral-700">
                <h2 class="text-lg font-semibold text-neutral-900 dark:text-white">All Boat Types</h2>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="border-b border-neutral-200 bg-neutral-50 dark:border-neutral-700 dark:bg-neutral-900">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-900 dark:text-white">Name</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-900 dark:text-white">Description</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-900 dark:text-white">Boats Count</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-900 dark:text-white">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                        @forelse($boatTypes as $boatType)
                            <tr class="hover:bg-neutral-50 dark:hover:bg-neutral-900">
                                <td class="px-6 py-4 text-sm font-medium text-neutral-900 dark:text-white">
                                    {{ $boatType->name }}
                                </td>
                                <td class="px-6 py-4 text-sm text-neutral-600 dark:text-neutral-400">
                                    {{ $boatType->description ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-neutral-600 dark:text-neutral-400">
                                    <span class="inline-flex items-center rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-800 dark:bg-blue-900/20 dark:text-blue-400">
                                        {{ $boatType->boats_count }} {{ Str::plural('boat', $boatType->boats_count) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="flex gap-2">
                                        <button onclick="openEditModal({{ $boatType->id }}, '{{ addslashes($boatType->name) }}', '{{ addslashes($boatType->description ?? '') }}', '{{ route('boat-types.update', $boatType) }}')"
                                            class="rounded bg-yellow-600 px-3 py-1 text-white hover:bg-yellow-700">
                                            Edit
                                        </button>
                                        <form action="{{ route('boat-types.destroy', $boatType) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this boat type? It will be moved to trash.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="rounded bg-red-600 px-3 py-1 text-white hover:bg-red-700">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-neutral-500 dark:text-neutral-400">
                                    No boat types found. Add your first boat type above!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="border-t border-neutral-200 px-6 py-4 dark:border-neutral-700">
                {{ $boatTypes->links() }}
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50">
        <div class="w-full max-w-2xl rounded-xl bg-white p-6 dark:bg-neutral-800">
            <h2 class="mb-4 text-xl font-bold text-neutral-900 dark:text-white">Edit Boat Type</h2>
            
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                
                <div class="grid gap-4">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Type Name *</label>
                        <input type="text" name="name" id="editName" required
                            class="w-full rounded-lg border border-neutral-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-neutral-600 dark:bg-neutral-700 dark:text-white">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Description</label>
                        <input type="text" name="description" id="editDescription"
                            class="w-full rounded-lg border border-neutral-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-neutral-600 dark:bg-neutral-700 dark:text-white">
                    </div>
                </div>

                <div class="mt-6 flex gap-2">
                    <button type="submit"
                        class="rounded-lg bg-blue-600 px-6 py-2 font-medium text-white hover:bg-blue-700">
                        Update Boat Type
                    </button>
                    <button type="button" onclick="closeEditModal()"
                        class="rounded-lg bg-neutral-200 px-6 py-2 font-medium text-neutral-700 hover:bg-neutral-300 dark:bg-neutral-700 dark:text-neutral-300 dark:hover:bg-neutral-600">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(id, name, description, updateUrl) {
            document.getElementById('editForm').action = updateUrl;
            document.getElementById('editName').value = name;
            document.getElementById('editDescription').value = description;
            document.getElementById('editModal').classList.remove('hidden');
            document.getElementById('editModal').classList.add('flex');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
            document.getElementById('editModal').classList.remove('flex');
        }

        // Close modal when clicking outside
        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeEditModal();
            }
        });
    </script>
</x-layouts.app>
