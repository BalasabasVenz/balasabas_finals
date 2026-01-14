<x-layouts.app :title="$boat->name">
    <div class="flex h-full w-full flex-1 flex-col gap-6">
        
        <!-- Back Button -->
        <div>
            <a href="{{ url()->previous() }}" class="inline-flex items-center text-sm text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">
                <svg class="mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back
            </a>
        </div>

        <!-- Boat Details Card -->
        <div class="rounded-xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
            <div class="border-b border-neutral-200 px-6 py-4 dark:border-neutral-700">
                <h1 class="text-2xl font-bold text-neutral-900 dark:text-white">{{ $boat->name }}</h1>
            </div>

            <div class="p-6">
                <div class="grid gap-6 md:grid-cols-2">
                    <!-- Boat Photo -->
                    <div class="flex items-center justify-center rounded-lg bg-neutral-100 dark:bg-neutral-900 p-8">
                        @if($boat->photo)
                            <img src="{{ asset('storage/' . $boat->photo) }}" alt="{{ $boat->name }}"
                                class="max-h-96 rounded-lg object-cover shadow-lg">
                        @else
                            <div class="flex h-64 w-64 items-center justify-center rounded-lg bg-blue-600 text-white text-6xl font-bold">
                                {{ strtoupper(substr($boat->name, 0, 2)) }}
                            </div>
                        @endif
                    </div>

                    <!-- Boat Information -->
                    <div class="space-y-6">
                        <div>
                            <h2 class="text-lg font-semibold text-neutral-900 dark:text-white mb-4">Boat Information</h2>
                            
                            <div class="space-y-4">
                                <!-- Boat Name -->
                                <div class="rounded-lg bg-neutral-50 p-4 dark:bg-neutral-900">
                                    <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Boat Name</p>
                                    <p class="mt-1 text-lg font-semibold text-neutral-900 dark:text-white">{{ $boat->name }}</p>
                                </div>

                                <!-- Boat Type -->
                                <div class="rounded-lg bg-neutral-50 p-4 dark:bg-neutral-900">
                                    <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Boat Type</p>
                                    <p class="mt-1 text-lg font-semibold text-neutral-900 dark:text-white">
                                        {{ $boat->boatType?->name ?? 'N/A' }}
                                    </p>
                                    @if($boat->boatType?->description)
                                        <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">{{ $boat->boatType->description }}</p>
                                    @endif
                                </div>

                                <!-- Trips per Day -->
                                <div class="rounded-lg bg-neutral-50 p-4 dark:bg-neutral-900">
                                    <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Trips per Day</p>
                                    <p class="mt-1 text-lg font-semibold text-neutral-900 dark:text-white">
                                        {{ $boat->trips_per_day ?? 'N/A' }}
                                    </p>
                                </div>

                                <!-- Location Notes -->
                                @if($boat->location_notes)
                                    <div class="rounded-lg bg-neutral-50 p-4 dark:bg-neutral-900">
                                        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Location Notes</p>
                                        <p class="mt-1 text-base text-neutral-900 dark:text-white">
                                            📍 {{ $boat->location_notes }}
                                        </p>
                                    </div>
                                @endif

                                <!-- Created & Updated -->
                                <div class="rounded-lg bg-neutral-50 p-4 dark:bg-neutral-900">
                                    <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Record Information</p>
                                    <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">
                                        Created: {{ $boat->created_at->format('M d, Y h:i A') }}
                                    </p>
                                    <p class="text-sm text-neutral-600 dark:text-neutral-400">
                                        Updated: {{ $boat->updated_at->format('M d, Y h:i A') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-3">
                            <a href="{{ route('boats.exportPdf', ['boat_id' => $boat->id]) }}" 
                               class="flex-1 rounded-lg bg-green-600 px-4 py-3 text-center font-medium text-white hover:bg-green-700">
                                Export PDF
                            </a>
                            <a href="{{ route('boats.index') }}" 
                               class="flex-1 rounded-lg bg-blue-600 px-4 py-3 text-center font-medium text-white hover:bg-blue-700">
                                View All Boats
                            </a>
                            <a href="{{ route('dashboard') }}" 
                               class="flex-1 rounded-lg border border-neutral-300 px-4 py-3 text-center font-medium text-neutral-700 hover:bg-neutral-50 dark:border-neutral-600 dark:text-neutral-300 dark:hover:bg-neutral-900">
                                Go to Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
