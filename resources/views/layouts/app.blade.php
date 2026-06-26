<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'NaijaHealth' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="flex h-screen overflow-hidden bg-brand-bg font-sans text-brand-dark" x-data="{ sidebarOpen: false }">
    <x-sidebar />

    <div class="flex flex-col flex-1 overflow-hidden">
        {{-- Handle both Livewire slots and Blade yields for topbar --}}
        @if(isset($topbar))
            {{ $topbar }}
        @elseif(View::hasSection('topbar'))
            @yield('topbar')
        @endif
        
        <main class="flex-1 overflow-y-auto p-6">
            {{-- The main content area --}}
            {{ $slot ?? '' }}
            @yield('content')
        </main>
    </div>

    @livewireScripts
    @stack('scripts')

    @include('partials.translator')
</body>
</html>
