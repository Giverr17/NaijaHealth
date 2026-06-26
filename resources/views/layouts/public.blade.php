<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NaijaHealth')</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-brand-bg font-sans text-brand-dark min-h-screen flex flex-col">
    <!-- Public Navbar -->
    <header class="bg-brand-bg/90 backdrop-blur-md border-b border-brand-border sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-2 group">
                <div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center font-bold text-sm group-hover:bg-primary-light transition-colors">
                    NH
                </div>
                <span class="font-heading font-bold text-primary text-xl">NaijaHealth</span>
            </a>
            <div class="flex items-center gap-4">
                <a href="{{ url('/') }}" class="text-brand-mid text-sm font-semibold hover:text-primary transition-colors hidden sm:block">Home</a>
                <a href="{{ route('dashboard.articles.index') }}" class="text-primary text-sm font-semibold transition-colors hidden sm:block">Articles</a>
                <div class="w-px h-5 bg-brand-border mx-2 hidden sm:block"></div>
                @auth
                    <div class="hidden sm:flex items-center gap-4">
                        <div class="flex flex-col text-right">
                            <span class="text-xs text-brand-mid font-semibold">Welcome back,</span>
                            <span class="text-sm font-bold text-brand-dark">{{ auth()->user()->name }}</span>
                        </div>
                        <a href="{{ route('dashboard.redirect') }}" class="bg-brand-bg3 hover:bg-brand-border text-brand-dark px-4 py-2 rounded-lg text-sm font-semibold transition-colors">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="border border-brand-border text-brand-mid hover:bg-brand-bg3 px-4 py-2 rounded-lg text-sm font-semibold transition-colors">Logout</button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-brand-mid text-sm font-semibold hover:text-primary transition-colors hidden sm:block">Sign In</a>
                    <a href="{{ route('register') }}" class="bg-primary hover:bg-primary-light text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">Get Started</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 w-full max-w-7xl mx-auto p-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-brand-dark text-white/70 py-8 px-6 mt-auto">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-4 text-sm">
            <p>© 2026 NaijaHealth. Built for the community.</p>
            <nav class="flex gap-6">
                <a href="#privacy" class="hover:text-white transition-colors">Privacy Policy</a>
                <a href="#terms" class="hover:text-white transition-colors">Terms of Service</a>
            </nav>
        </div>
    </footer>
</body>
</html>
