<x-layouts.app :title="__('Trash - Deleted Boats')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        
        <!-- Success Message -->
        @if(session('success'))
            <div class="rounded-lg bg-green-50 p-4 text-green-800 dark:bg-green-900/20 dark:text-green-400">
                {{ session('success') }}
            </div>
        @endif

        <!-- Page Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-neutral-900 dark:text-white">Trash</h1>
                <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">
                    Deleted boats can be restored or permanently deleted from here.
                </p>
            </div>
        </div>

        <!-- Trash Table -->
        <div class="rounded-xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
            <div class="border-b border-neutral-200 px-6 py-4 dark:border-neutral-700">
                <h2 class="text-lg font-semibold text-neutral-900 dark:text-white">Deleted Boats</h2>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="border-b border-neutral-200 bg-neutral-50 dark:border-neutral-700 dark:bg-neutral-900">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-900 dark:text-white">Photo</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-900 dark:text-white">Name</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-900 dark:text-white">Boat Type</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-900 dark:text-white">Trips/Day</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-900 dark:text-white">Deleted At</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-neutral-900 dark:text-white">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                        @forelse($boats as $boat)
                            <tr class="hover:bg-neutral-50 dark:hover:bg-neutral-900">
                                <td class="px-6 py-4">
                                    @if($boat->photo)
                                        <img src="{{ asset('storage/' . $boat->photo) }}" alt="{{ $boat->name }}"
                                            class="h-12 w-12 rounded-full object-cover opacity-60">
                                    @else
                                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-neutral-400 text-white font-bold opacity-60">
                                            {{ strtoupper(substr($boat->name, 0, 2)) }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-neutral-900 dark:text-white">
                                    {{ $boat->name }}
                                </td>
                                <td class="px-6 py-4 text-sm text-neutral-600 dark:text-neutral-400">
                                    {{ $boat->boatType?->name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-neutral-600 dark:text-neutral-400">
                                    {{ $boat->trips_per_day ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-neutral-600 dark:text-neutral-400">
                                    {{ $boat->deleted_at->format('M d, Y h:i A') }}
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="flex gap-2">
                                        <form action="{{ route('boats.restore', $boat->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to restore this boat?')">
                                            @csrf
                                            <button type="submit"
                                                class="rounded bg-green-600 px-3 py-1 text-white hover:bg-green-700">
                                                Restore
                                            </button>
                                        </form>
                                        <form action="{{ route('boats.forceDelete', $boat->id) }}" method="POST" onsubmit="return confirm('Are you sure? This action cannot be undone!')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="rounded bg-red-600 px-3 py-1 text-white hover:bg-red-700">
                                                Delete Forever
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="h-16 w-16 text-neutral-400 dark:text-neutral-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                        <p class="mt-4 text-lg font-medium text-neutral-500 dark:text-neutral-400">
                                            Trash is empty
                                        </p>
                                        <p class="mt-1 text-sm text-neutral-400 dark:text-neutral-500">
                                            No deleted boats found.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($boats->hasPages())
                <div class="border-t border-neutral-200 px-6 py-4 dark:border-neutral-700">
                    {{ $boats->links() }}
                </div>
            @endif
        </div>

        <!-- Info Box -->
        <div class="rounded-xl border border-yellow-200 bg-yellow-50 p-4 dark:border-yellow-900/50 dark:bg-yellow-900/20">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-yellow-800 dark:text-yellow-300">
                        Important Information
                    </h3>
                    <div class="mt-2 text-sm text-yellow-700 dark:text-yellow-400">
                        <ul class="list-disc pl-5 space-y-1">
                            <li>Deleted boats are kept here for 30 days by default before being permanently deleted.</li>
                            <li>Use "Restore" to bring a boat back to the active list.</li>
                            <li>Use "Delete Forever" to permanently remove a boat (this action cannot be undone).</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
