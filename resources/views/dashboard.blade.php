<x-layouts.app :title="__('Dashboard')">
    @php
        $totalBoats = \App\Models\Boat::count();
        $totalBoatTypes = \App\Models\BoatType::count();
        $totalTrips = \App\Models\Boat::sum('trips_per_day') ?? 0;
        
        // Get all boat types for filter
        $boatTypes = \App\Models\BoatType::orderBy('name')->get();
        
        // Search and filter functionality
        $query = \App\Models\Boat::with('boatType');
        if(request('search')) {
            $query->where('name', 'like', '%' . request('search') . '%');
        }
        if(request('boat_type_id')) {
            $query->where('boat_type_id', request('boat_type_id'));
        }
        $boats = $query->latest()->get();
    @endphp

    <div class="flex h-full w-full flex-1 flex-col gap-6">
        
        <!-- Page Header -->
        <div>
            <h1 class="text-3xl font-bold text-neutral-900 dark:text-white">Dashboard</h1>
            <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">
                Welcome to Boat Management System
            </p>
        </div>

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
                        <p class="mt-2 text-3xl font-bold text-neutral-900 dark:text-white">{{ number_format($totalTrips) }}</p>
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

        <!-- Recent Boats -->
        <div class="rounded-xl border border-neutral-200 bg-white shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
            <div class="border-b border-neutral-200 px-6 py-4 dark:border-neutral-700">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <h2 class="text-lg font-semibold text-neutral-900 dark:text-white">Boats</h2>
                    
                    <!-- Search Bar and Filters -->
                    <div class="flex items-center gap-3">
                        <form action="{{ route('dashboard') }}" method="GET" id="dashboardFilterForm" class="flex items-center gap-2">
                            <!-- Boat Type Filter -->
                            <select name="boat_type_id" onchange="this.form.submit()"
                                class="rounded-lg border border-neutral-300 py-2 px-4 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-neutral-600 dark:bg-neutral-700 dark:text-white">
                                <option value="">All Boat Types</option>
                                @foreach($boatTypes as $type)
                                    <option value="{{ $type->id }}" {{ request('boat_type_id') == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                            
                            <!-- Search Input -->
                            <div class="relative">
                                <input type="text" name="search" id="dashboardSearchInput" value="{{ request('search') }}" placeholder="Search boats..."
                                    class="w-full rounded-lg border border-neutral-300 py-2 pl-10 pr-4 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-neutral-600 dark:bg-neutral-700 dark:text-white md:w-64">
                                <svg class="absolute left-3 top-2.5 h-5 w-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                        </form>
                        
                        <a href="{{ route('boats.index') }}" 
                           class="text-sm font-medium text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 whitespace-nowrap">
                            View All →
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="p-6">
                @if($boats->count() > 0)
                    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                        @foreach($boats as $boat)
                            <a href="{{ route('boats.show', $boat) }}" class="block rounded-lg border border-neutral-200 bg-neutral-50 p-4 hover:border-blue-500 hover:shadow-md transition-all dark:border-neutral-700 dark:bg-neutral-900 dark:hover:border-blue-500">
                                <div class="flex items-start gap-4">
                                    <!-- Boat Photo/Initials -->
                                    <div class="flex-shrink-0">
                                        @if($boat->photo)
                                            <img src="{{ asset('storage/' . $boat->photo) }}" alt="{{ $boat->name }}"
                                                class="h-16 w-16 rounded-lg object-cover">
                                        @else
                                            <div class="flex h-16 w-16 items-center justify-center rounded-lg bg-blue-600 text-white text-xl font-bold">
                                                {{ strtoupper(substr($boat->name, 0, 2)) }}
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <!-- Boat Info -->
                                    <div class="flex-1 min-w-0">
                                        <h3 class="font-semibold text-neutral-900 dark:text-white truncate hover:text-blue-600 dark:hover:text-blue-400">
                                            {{ $boat->name }}
                                        </h3>
                                        <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">
                                            <span class="font-medium">Type:</span> {{ $boat->boatType?->name ?? 'N/A' }}
                                        </p>
                                        <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">
                                            <span class="font-medium">Trips:</span> {{ $boat->trips_per_day ?? 'N/A' }} per day
                                        </p>
                                        @if($boat->location_notes)
                                            <p class="mt-1 text-xs text-neutral-500 dark:text-neutral-500 truncate">
                                                📍 {{ $boat->location_notes }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="py-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-neutral-400 dark:text-neutral-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                        <p class="mt-2 text-sm text-neutral-600 dark:text-neutral-400">
                            No boats yet. <a href="{{ route('boats.index') }}" class="text-blue-600 hover:underline dark:text-blue-400">Add your first boat</a>
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        const dashboardSearchInput = document.getElementById('dashboardSearchInput');
        
        // Autofocus and set cursor at the end if there's a search value
        if (dashboardSearchInput.value) {
            dashboardSearchInput.focus();
            const length = dashboardSearchInput.value.length;
            dashboardSearchInput.setSelectionRange(length, length);
        }
    </script>
</x-layouts.app>
