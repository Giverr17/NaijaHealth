@props(['title', 'breadcrumb' => null])

<header class="bg-white border-b border-brand-border px-4 lg:px-6 py-3.5 flex items-center justify-between shadow-sm shrink-0">
    <div class="flex items-center gap-3">
        <button @click="sidebarOpen = true" class="lg:hidden p-2 -ml-2 text-brand-dark hover:bg-brand-bg3 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
        <div class="flex flex-col">
            @if($breadcrumb)
                <span class="text-xs text-brand-mid mb-1 hidden sm:block">{{ $breadcrumb }}</span>
            @endif
            <h1 class="font-heading text-base sm:text-lg text-brand-dark font-bold leading-tight">{{ $title }}</h1>
        </div>
    </div>

    <div class="flex items-center gap-4">
        <div class="relative">
            <select onchange="switchLanguage(this.value)" class="appearance-none w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans pr-8 text-brand-dark">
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
    </div>
</header>
