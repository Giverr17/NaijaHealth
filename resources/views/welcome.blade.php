<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NaijaHealth - Community Care</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-brand-bg font-sans text-brand-dark min-h-screen flex flex-col">
    <!-- Topbar -->
    <header class="bg-white/95 backdrop-blur-sm border-b border-brand-border px-4 sm:px-6 py-3 sm:py-4 fixed top-0 w-full z-50 shadow-sm">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-primary rounded shadow flex items-center justify-center text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </div>
                <span class="font-heading font-bold text-primary text-xl">NaijaHealth</span>
            </div>
            <nav class="hidden md:flex gap-6">
                <a href="#features" class="text-brand-mid hover:text-primary text-sm font-semibold transition-colors">Features</a>
                <a href="#roadmap" class="text-brand-mid hover:text-primary text-sm font-semibold transition-colors">Roadmap</a>
                <a href="{{ route('dashboard.articles.index') }}" class="text-brand-mid hover:text-primary text-sm font-semibold transition-colors">Articles</a>
                <a href="#about" class="text-brand-mid hover:text-primary text-sm font-semibold transition-colors">About Us</a>
            </nav>
            <div class="flex items-center gap-2 sm:gap-4">
                {{-- Language Selector - visible on all sizes --}}
                <div class="relative">
                    <select onchange="switchLanguage(this.value)" class="appearance-none bg-brand-bg/50 border border-brand-border px-2 sm:px-3 py-1.5 rounded text-xs sm:text-sm text-brand-dark focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors cursor-pointer pr-6 sm:pr-7">
                        <option value="en" {{ session('language') == 'en' ? 'selected' : '' }}>English</option>
                        <option value="yo" {{ session('language') == 'yo' ? 'selected' : '' }}>Yorùbá</option>
                        <option value="ha" {{ session('language') == 'ha' ? 'selected' : '' }}>Hausa</option>
                        <option value="ig" {{ session('language') == 'ig' ? 'selected' : '' }}>Igbo</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-1.5 sm:px-2 text-brand-mid">
                        <svg class="fill-current h-3 w-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
                        </svg>
                    </div>
                </div>
                @auth
                    <a href="{{ route('dashboard.redirect') }}" class="bg-brand-bg3 hover:bg-brand-border text-brand-dark px-3 sm:px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-colors">Dashboard</a>
                    <div class="hidden sm:flex items-center gap-4">
                        <div class="flex flex-col text-right">
                            <span class="text-xs text-brand-mid font-semibold">Welcome back,</span>
                            <span class="text-sm font-bold text-brand-dark">{{ auth()->user()->name }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="border border-brand-border text-brand-mid hover:bg-brand-bg3 px-4 py-2 rounded-lg text-sm font-semibold transition-colors">Logout</button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-primary text-xs sm:text-sm font-semibold hover:text-primary-light transition-colors hidden sm:block">Sign In</a>
                    <a href="{{ route('register') }}" class="bg-primary hover:bg-primary-light text-white px-3 sm:px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-colors whitespace-nowrap">Get Started</a>
                @endauth
                {{-- Mobile hamburger menu --}}
                <button onclick="document.getElementById('mobileNav').classList.toggle('hidden')" class="md:hidden p-2 -mr-2 text-brand-dark hover:bg-brand-bg3 rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
        {{-- Mobile navigation menu --}}
        <nav id="mobileNav" class="hidden md:hidden mt-3 pt-3 border-t border-brand-border flex flex-col gap-3">
            <a href="#features" class="text-brand-mid hover:text-primary text-sm font-semibold transition-colors py-1">Features</a>
            <a href="#roadmap" class="text-brand-mid hover:text-primary text-sm font-semibold transition-colors py-1">Roadmap</a>
            <a href="{{ route('dashboard.articles.index') }}" class="text-brand-mid hover:text-primary text-sm font-semibold transition-colors py-1">Articles</a>
            <a href="#about" class="text-brand-mid hover:text-primary text-sm font-semibold transition-colors py-1">About Us</a>
            @auth
                <form method="POST" action="{{ route('logout') }}" class="sm:hidden">
                    @csrf
                    <button type="submit" class="text-brand-mid hover:text-primary text-sm font-semibold transition-colors py-1">Logout</button>
                </form>
            @endauth
        </nav>
    </header>

    <!-- Main Content -->
    <main class="flex-grow pt-24">
        <!-- Hero Section -->
        <section class="max-w-6xl mx-auto px-6 py-16 flex flex-col md:flex-row items-center gap-10">
            <div class="flex-1 space-y-6">
                <h1 class="font-heading text-5xl text-primary font-bold leading-tight">Community Care, Built on Trust</h1>
                <p class="font-sans text-lg text-brand-mid max-w-lg">
                    Experience healthcare that understands you. NaijaHealth bridges the gap between expert medical advice and community-driven support, offering reliable, localized care designed for your peace of mind.
                </p>
                <div class="pt-4 flex flex-wrap gap-4">
                    <a href="{{ route('register') }}" class="bg-primary hover:bg-primary-light text-white px-6 py-3 rounded-lg text-base font-semibold transition-colors shadow text-center w-full sm:w-auto">Get Started</a>
                </div>
            </div>
            <div class="flex-1 w-full h-[400px] rounded-card overflow-hidden shadow-lg hidden md:block">
                <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Clinic Care" class="w-full h-full object-cover">
            </div>
        </section>

        <!-- Features Grid -->
        <section class="bg-brand-bg2 py-16 px-6">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="font-heading text-3xl text-primary font-bold mb-3">Our Core Services</h2>
                    <p class="text-brand-mid text-base max-w-2xl mx-auto">Accessible, high-quality healthcare features designed specifically for the community's needs.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white rounded-card border border-brand-border p-6 shadow-sm hover:-translate-y-1 transition-transform">
                        <div class="w-12 h-12 bg-brand-bg3 rounded-lg flex items-center justify-center text-primary text-2xl mb-4">🩺</div>
                        <h3 class="font-heading text-lg font-bold text-brand-dark mb-2">Consult a Doctor</h3>
                        <p class="text-sm text-brand-mid">Connect with verified local specialists for virtual consultations.</p>
                    </div>
                    <div class="bg-white rounded-card border border-brand-border p-6 shadow-sm hover:-translate-y-1 transition-transform lg:col-span-2 bg-gradient-to-br from-white to-brand-bg3">
                        <div class="flex justify-between items-start mb-4">
                            <div class="w-12 h-12 bg-accent/20 rounded-lg flex items-center justify-center text-accent text-2xl">🤖</div>
                            <span class="bg-primary/10 text-primary text-xs font-bold px-2 py-1 rounded-full">Popular</span>
                        </div>
                        <h3 class="font-heading text-lg font-bold text-brand-dark mb-2">AI Health Assistant</h3>
                        <p class="text-sm text-brand-mid max-w-sm">Access our 24/7 intelligent symptom triage system. Get immediate health information and guidance.</p>
                    </div>
                    <div class="bg-white rounded-card border border-brand-border p-6 shadow-sm hover:-translate-y-1 transition-transform">
                        <div class="w-12 h-12 bg-brand-bg3 rounded-lg flex items-center justify-center text-primary text-2xl mb-4">📅</div>
                        <h3 class="font-heading text-lg font-bold text-brand-dark mb-2">Book Appointments</h3>
                        <p class="text-sm text-brand-mid">Easily schedule in-person visits at top-rated clinics near you.</p>
                    </div>
                </div>
            </div>
        </section>



    </main>

    <!-- Language Strip -->
    <div class="bg-brand-bg2 border-t border-brand-border py-4 px-4 sm:px-6 text-center">
        <div class="text-sm text-brand-mid flex justify-center items-center gap-4 sm:gap-6 flex-wrap" id="lang-strip">
            <button type="button" class="notranslate lang-btn relative z-10 px-3 py-2 rounded-lg transition-colors hover:bg-brand-bg3 cursor-pointer {{ session('language', 'en') == 'en' ? 'font-bold text-primary bg-brand-bg3' : '' }}" onclick="switchLanguage('en')">English</button>
            <button type="button" class="notranslate lang-btn relative z-10 px-3 py-2 rounded-lg transition-colors hover:bg-brand-bg3 cursor-pointer {{ session('language') == 'yo' ? 'font-bold text-primary bg-brand-bg3' : '' }}" onclick="switchLanguage('yo')">Yorùbá</button>
            <button type="button" class="notranslate lang-btn relative z-10 px-3 py-2 rounded-lg transition-colors hover:bg-brand-bg3 cursor-pointer {{ session('language') == 'ha' ? 'font-bold text-primary bg-brand-bg3' : '' }}" onclick="switchLanguage('ha')">Hausa</button>
            <button type="button" class="notranslate lang-btn relative z-10 px-3 py-2 rounded-lg transition-colors hover:bg-brand-bg3 cursor-pointer {{ session('language') == 'ig' ? 'font-bold text-primary bg-brand-bg3' : '' }}" onclick="switchLanguage('ig')">Igbo</button>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-brand-dark text-white/70 py-10 px-6">
        <div class="max-w-6xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex flex-col items-center md:items-start gap-2">
                <span class="font-heading text-xl font-bold text-white">NaijaHealth</span>
                <p class="text-sm">© 2026 NaijaHealth. Built for the community.</p>
            </div>
            <nav class="flex flex-wrap justify-center gap-6 text-sm">
                <a href="#privacy" class="hover:text-white transition-colors">Privacy Policy</a>
                <a href="#terms" class="hover:text-white transition-colors">Terms of Service</a>
                <a href="#contact" class="hover:text-white transition-colors">Contact Support</a>
            </nav>
        </div>
    </footer>

    @include('partials.translator')
</body>
</html>