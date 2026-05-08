@props(['active', 'icon', 'label'])

@php
$classes = ($active ?? false)
            ? 'bg-[#ff6b00] text-white shadow-lg shadow-[#ff6b00]/20'
            : 'text-white/40 hover:text-white hover:bg-white/5';
@endphp

<a {{ $attributes->merge(['class' => $classes . ' flex items-center px-4 py-3 rounded-2xl transition-all duration-300 group']) }}>
    <svg class="w-5 h-5 mr-3 transition-colors {{ ($active ?? false) ? 'text-white' : 'text-white/20 group-hover:text-[#ff6b00]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $icon }}"></path>
    </svg>
    <span class="font-bold text-sm uppercase tracking-widest text-[10px]">{{ $label }}</span>
</a>