@props(['href' => null, 'variant' => 'primary', 'size' => 'md', 'type' => 'button'])

@php
    $base = 'group inline-flex items-center justify-center gap-2 rounded-full font-bold tracking-[0.02em] transition duration-300 disabled:cursor-not-allowed';

    $sizes = [
        'sm' => 'px-4 py-2 text-[0.7rem]',
        'md' => 'px-5 py-2.5 text-xs sm:text-[0.8rem]',
        'lg' => 'px-7 py-3.5 text-sm',
    ];

    $variants = [
        'primary' => 'bg-brand-900 text-white shadow-soft hover:-translate-y-0.5 hover:bg-brand-800',
        'gold' => 'bg-gold-400 text-brand-950 shadow-gold hover:-translate-y-0.5 hover:bg-gold-300',
        'ember' => 'bg-ember-500 text-white shadow-soft hover:-translate-y-0.5 hover:bg-ember-600',
        'green' => 'bg-leaf-500 text-white shadow-soft hover:-translate-y-0.5 hover:bg-leaf-600',
        'light' => 'bg-white text-brand-900 shadow-soft hover:-translate-y-0.5 hover:bg-paper',
        'outline' => 'border border-brand-300 text-brand-800 hover:border-brand-800 hover:bg-white',
        'outline-light' => 'border border-white/40 text-white hover:bg-white hover:text-brand-900',
        'ghost' => 'px-0 text-brand-800 hover:text-brand-950',
        'ghost-light' => 'border border-white/40 text-white hover:bg-white hover:text-brand-900',
        'dark' => 'bg-brand-900 text-white hover:-translate-y-0.5 hover:bg-ember-500',
    ];

    $classes = trim($base.' '.($sizes[$size] ?? $sizes['md']).' '.($variants[$variant] ?? $variants['primary']));
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
