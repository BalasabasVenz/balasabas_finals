@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand name="Boat Management System" url="{{ route('dashboard') }}" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="size-8 rounded-full object-cover">
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand name="Boat Management System" url="{{ route('dashboard') }}" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="size-8 rounded-full object-cover">
        </x-slot>
    </flux:brand>
@endif
