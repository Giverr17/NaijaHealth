<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NaijaHealth')</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-brand-bg flex flex-col items-center justify-center p-6 font-sans text-brand-dark">
    
    <!-- Logo -->
    <div class="mb-8 flex flex-col items-center gap-3">
        <div class="w-12 h-12 bg-primary rounded shadow flex items-center justify-center text-white">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
        </div>
        <h1 class="font-heading text-primary text-3xl font-bold">NaijaHealth</h1>
    </div>

    <!-- Main Card -->
    <div class="bg-white rounded-card border border-brand-border p-8 w-full @yield('container_width', 'max-w-md') shadow-sm">
        @if(isset($slot))
            {{ $slot }}
        @else
            @yield('content')
        @endif
    </div>

    <!-- Language Selector -->
    <div class="mt-8 relative w-48">
        <select onchange="switchLanguage(this.value)" class="appearance-none w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans pr-8 text-brand-dark shadow-sm">
            <option value="en" {{ session('language') == 'en' ? 'selected' : '' }}>English</option>
            <option value="yo" {{ session('language') == 'yo' ? 'selected' : '' }}>Yorùbá</option>
            <option value="ha" {{ session('language') == 'ha' ? 'selected' : '' }}>Hausa</option>
            <option value="ig" {{ session('language') == 'ig' ? 'selected' : '' }}>Igbo</option>
        </select>
        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-brand-mid">
            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
            </svg>
        </div>
    </div>

    @include('partials.translator')
</body>
</html>
