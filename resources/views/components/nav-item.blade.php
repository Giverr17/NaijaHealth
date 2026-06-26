@props(['href' => '#', 'label', 'icon', 'active' => false])

<a href="{{ $href }}"
   class="{{ $active
     ? 'border-l-2 border-accent bg-primary/30 text-white'
     : 'border-l-2 border-transparent text-white/50 hover:bg-white/5 hover:text-white'
   }} flex items-center gap-3 px-4 py-2.5 text-sm font-medium transition-all">
    <span class="text-base">{{ $icon }}</span>
    <span>{{ $label }}</span>
</a>
