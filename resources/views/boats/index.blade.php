<x-layouts.app :title="__('DagatWise - Boat Management')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        
        <!-- Success Message -->
        @if(session('success'))
            <div class="rounded-lg bg-green-50 p-4 text-green-800 dark:bg-green-900/20 dark:text-green-400">
                {{ session('success') }}
            </div>
        @endif

        <!-- Statistics Cards -->
        <div class="grid gap-4 md:grid-cols-3">
            <!-- Total Boats -->
            <div class="rounded-xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Total Boats</p>
                        <p class="mt-2 text-3xl font-bold text-neutral-900 dark:text-white">{{ number_format($totalBoats) }}</p>
                    </div>
                    <div class="rounded-full bg-blue-100 p-3 dark:bg-blue-900/20">
                        <svg class="h-8 w-8 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M2 12C3.5 12 4.5 10.5 6 10.5C7.5 10.5 8.5 12 10 12C11.5 12 12.5 10.5 14 10.5C15.5 10.5 16.5 12 18 12C19.5 12 20.5 10.5 22 10.5V8.5C20.5 8.5 19.5 10 18 10C16.5 10 15.5 8.5 14 8.5C12.5 8.5 11.5 10 10 10C8.5 10 7.5 8.5 6 8.5C4.5 8.5 3.5 10 2 10V12Z"></path>
                            <path d="M2 16C3.5 16 4.5 14.5 6 14.5C7.5 14.5 8.5 16 10 16C11.5 16 12.5 14.5 14 14.5C15.5 14.5 16.5 16 18 16C19.5 16 20.5 14.5 22 14.5V12.5C20.5 12.5 19.5 14 18 14C16.5 14 15.5 12.5 14 12.5C12.5 12.5 11.5 14 10 14C8.5 14 7.5 12.5 6 12.5C4.5 12.5 3.5 14 2 14V16Z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Boat Types -->
            <div class="rounded-xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Total Boat Types</p>
                        <p class="mt-2 text-3xl font-bold text-neutral-900 dark:text-white">{{ number_format($totalBoatTypes) }}</p>
                    </div>
                    <div class="rounded-full bg-purple-100 p-3 dark:bg-purple-900/20">
                        <svg class="h-8 w-8 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Trips -->
            <div class="rounded-xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Total Trips/Day</p>
                        <p class="mt-2 text-3xl font-bold text-neutral-900 dark:text-white">{{ number_format($totalTrips ?? 0) }}</p>
                    </div>
                    <div class="rounded-full bg-green-100 p-3 dark:bg-green-900/20">
                        <svg class="h-8 w-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add New Boat Form -->
        <div class="rounded-xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
            <h2 class="mb-4 text-xl font-bold text-neutral-900 dark:text-white">Add New Boat</h2>
            
            <form action="{{ route('boats.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="grid gap-4 md:grid-cols-2">
                    <!-- Name -->
                    <div>
                        <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Boat Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            class="w-full rounded-lg border border-neutral-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-neutral-600 dark:bg-neutral-700 dark:text-white">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Boat Type -->
                    <div>
                        <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Boat Type</label>
                        <select name="boat_type_id"
                            class="w-full rounded-lg border border-neutral-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-neutral-600 dark:bg-neutral-700 dark:text-white">
                            <option value="">Select Type</option>
                            @foreach($boatTypes as $type)
                                <option value="{{ $type->id }}" {{ old('boat_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('boat_type_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Trips per Day -->
                    <div>
                        <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Trips per Day</label>
                        <input type="number" name="trips_per_day" value="{{ old('trips_per_day') }}" min="0"
                            class="w-full rounded-lg border border-neutral-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-neutral-600 dark:bg-neutral-700 dark:text-white">
                        @error('trips_per_day')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Photo -->
                    <div>
                        <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Photo (JPG/PNG, Max 2MB)</label>
                        <input type="file" name="photo" accept="image/jpeg,image/png"
                            class="w-full rounded-lg border border-neutral-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-neutral-600 dark:bg-neutral-700 dark:text-white">
                        @error('photo')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Location Notes -->
                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Location Notes</label>
                        <input type="text" name="location_notes" value="{{ old('location_notes') }}"
                            class="w-full rounded-lg border border-neutral-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-neutral-600 dark:bg-neutral-700 dark:text-white">
                        @error('location_notes')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit"
                        class="rounded-lg bg-blue-600 px-6 py-2 font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        Add Boat
                    </button>
                </div>
            </form>
        </div>

        <!-- Search and Filter -->
        <div class="rounded-xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
            <form method="GET" action="{{ route('boats.index') }}" id="filterForm" class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-[200px]">
                    <input type="text" name="search" id="searchInput" value="{{ request('search') }}" placeholder="Search by boat name..."
                        class="w-full rounded-lg border border-neutral-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-neutral-600 dark:bg-neutral-700 dark:text-white">
                </div>
                <div class="min-w-[200px]">
                    <select name="boat_type_id" onchange="this.form.submit()"
                        class="w-full rounded-lg border border-neutral-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-neutral-600 dark:bg-neutral-700 dark:text-white">
                        <option value="">All Types</option>
                        @foreach($boatTypes as $type)
                            <option value="{{ $type->id }}" {{ request('boat_type_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <a href="{{ route('boats.index') }}"
                    class="rounded-lg bg-neutral-200 px-6 py-2 font-medium text-neutral-700 hover:bg-neutral-300 focus:outline-none focus:ring-2 focus:ring-neutral-400 dark:bg-neutral-700 dark:text-neutral-300 dark:hover:bg-neutral-600">
                    Clear
                </a>
                <a href="{{ route('boats.exportPdf', request()->query()) }}"
                    class="rounded-lg bg-green-600 px-6 py-2 font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                    Export PDF
                </a>
            </form>
        </div>

        <script>
            const searchInput = document.getElementById('searchInput');
            
            // Autofocus and set cursor at the end if there's a search value
            if (searchInput.value) {
                searchInput.focus();
                const length = searchInput.value.length;
                searchInput.setSelectionRange(length, length);
            }
        </script>

        <!-- Boats Table -->
        <div class="rounded-xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="border-b border-neutral-200 bg-neutral-50 dark:border-neutral-700 dark:bg-neutral-900">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-900 dark:text-white">Photo</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-900 dark:text-white">Name</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-900 dark:text-white">Boat Type</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-900 dark:text-white">Trips/Day</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-900 dark:text-white">Location</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-900 dark:text-white">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                        @forelse($boats as $boat)
                            <tr class="hover:bg-neutral-50 dark:hover:bg-neutral-900">
                                <td class="px-6 py-4">
                                    @if($boat->photo)
                                        <img src="{{ asset('storage/' . $boat->photo) }}" alt="{{ $boat->name }}"
                                            class="h-12 w-12 rounded-full object-cover">
                                    @else
                                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-600 text-white font-bold">
                                            {{ strtoupper(substr($boat->name, 0, 2)) }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-neutral-900 dark:text-white">{{ $boat->name }}</td>
                                <td class="px-6 py-4 text-sm text-neutral-600 dark:text-neutral-400">
                                    {{ $boat->boatType?->name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-neutral-600 dark:text-neutral-400">
                                    {{ $boat->trips_per_day ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-neutral-600 dark:text-neutral-400">
                                    {{ $boat->location_notes ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="flex gap-2">
                                        <button onclick="openEditModal({{ $boat->id }}, '{{ addslashes($boat->name) }}', {{ $boat->boat_type_id ?? 'null' }}, {{ $boat->trips_per_day ?? 'null' }}, '{{ addslashes($boat->location_notes) }}', '{{ route('boats.update', $boat) }}', '{{ $boat->photo }}')"
                                            class="rounded bg-yellow-600 px-3 py-1 text-white hover:bg-yellow-700">
                                            Edit
                                        </button>
                                        <form action="{{ route('boats.destroy', $boat) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this boat?')">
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
                                <td colspan="6" class="px-6 py-8 text-center text-neutral-500 dark:text-neutral-400">
                                    No boats found. Add your first boat above!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="border-t border-neutral-200 px-6 py-4 dark:border-neutral-700">
                {{ $boats->links() }}
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50">
        <div class="w-full max-w-2xl rounded-xl bg-white p-6 dark:bg-neutral-800">
            <h2 class="mb-4 text-xl font-bold text-neutral-900 dark:text-white">Edit Boat</h2>
            
            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Boat Name *</label>
                        <input type="text" name="name" id="editName" required
                            class="w-full rounded-lg border border-neutral-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-neutral-600 dark:bg-neutral-700 dark:text-white">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Boat Type</label>
                        <select name="boat_type_id" id="editBoatType"
                            class="w-full rounded-lg border border-neutral-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-neutral-600 dark:bg-neutral-700 dark:text-white">
                            <option value="">Select Type</option>
                            @foreach($boatTypes as $type)
                                <option value="{{ $type->id }}">{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Trips per Day</label>
                        <input type="number" name="trips_per_day" id="editTrips" min="0"
                            class="w-full rounded-lg border border-neutral-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-neutral-600 dark:bg-neutral-700 dark:text-white">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Photo (JPG/PNG, Max 2MB)</label>
                        <div id="currentPhotoPreview" class="mb-2 hidden">
                            <div class="flex items-center gap-3 rounded-lg border border-neutral-300 bg-neutral-50 p-3 dark:border-neutral-600 dark:bg-neutral-900">
                                <img id="currentPhotoImg" src="" alt="Current photo" class="h-16 w-16 rounded-lg object-cover">
                                <div class="flex-1">
                                    <p class="text-sm text-neutral-600 dark:text-neutral-400">Current Photo</p>
                                </div>
                                <button type="button" id="removePhotoBtn" onclick="removePhoto()" class="rounded-lg bg-red-600 px-3 py-1 text-sm font-medium text-white hover:bg-red-700">
                                    Remove
                                </button>
                            </div>
                        </div>
                        <input type="file" name="photo" accept="image/jpeg,image/png"
                            class="w-full rounded-lg border border-neutral-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-neutral-600 dark:bg-neutral-700 dark:text-white">
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Location Notes</label>
                        <input type="text" name="location_notes" id="editLocation"
                            class="w-full rounded-lg border border-neutral-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-neutral-600 dark:bg-neutral-700 dark:text-white">
                    </div>
                </div>

                <div class="mt-6 flex gap-2">
                    <button type="submit"
                        class="rounded-lg bg-blue-600 px-6 py-2 font-medium text-white hover:bg-blue-700">
                        Update Boat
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
        let currentBoatId = null;
        let currentPhotoPath = null;

        function openEditModal(id, name, boatTypeId, trips, location, updateUrl, photoPath = null) {
            currentBoatId = id;
            currentPhotoPath = photoPath;
            document.getElementById('editForm').action = updateUrl;
            document.getElementById('editName').value = name;
            document.getElementById('editBoatType').value = boatTypeId || '';
            document.getElementById('editTrips').value = trips || '';
            document.getElementById('editLocation').value = location || '';
            
            // Show/hide photo preview
            if (photoPath) {
                document.getElementById('currentPhotoPreview').classList.remove('hidden');
                document.getElementById('currentPhotoImg').src = '/storage/' + photoPath;
            } else {
                document.getElementById('currentPhotoPreview').classList.add('hidden');
            }
            
            document.getElementById('editModal').classList.remove('hidden');
            document.getElementById('editModal').classList.add('flex');
        }

        function removePhoto() {
            if (!currentBoatId || !confirm('Are you sure you want to remove this photo?')) return;
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';
            
            fetch(`/boats/${currentBoatId}/remove-photo`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    document.getElementById('currentPhotoPreview').classList.add('hidden');
                    currentPhotoPath = null;
                    alert('Photo removed successfully!');
                } else {
                    alert(data.message || 'Failed to remove photo.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while removing the photo. Check console for details.');
            });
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
