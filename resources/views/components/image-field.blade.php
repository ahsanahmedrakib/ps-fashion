@props([
    'name',
    'label' => null,
    'current' => null,
    'hint' => null,
    'tileClass' => 'aspect-[16/10] w-full max-w-xs rounded-md',
    'imgClass' => 'object-cover',
])

@php
    $id = 'image-'.str_replace(['[', ']', '_'], ['-', '', '-'], $name);
@endphp

<div {{ $attributes }}>
    @if ($label)
        <span class="mb-2 block text-xs font-semibold text-brand-800">{{ $label }}</span>
    @endif

    <input type="file" id="{{ $id }}" name="{{ $name }}" accept="image/*" data-image-input class="sr-only">

    <button
        type="button"
        data-image-pick="{{ $id }}"
        aria-label="Choose {{ $label ?? 'image' }}"
        class="group relative block overflow-hidden border border-dashed border-brand-300 bg-brand-50 text-slate-400 transition hover:border-gold-400 hover:text-gold-600 {{ $tileClass }}"
    >
        <img
            data-image-preview
            @if ($current) src="{{ $current }}" @endif
            alt=""
            class="h-full w-full {{ $imgClass }} {{ $current ? '' : 'hidden' }}"
        >

        <span data-image-empty @class(['absolute inset-0 grid place-items-center', 'hidden' => filled($current)])>
            <span class="flex flex-col items-center gap-1.5">
                <x-icon name="upload" class="h-6 w-6" />
                <span class="text-[0.6rem] font-bold tracking-widest uppercase">Choose image</span>
            </span>
        </span>

        <span class="pointer-events-none absolute inset-x-0 bottom-0 flex items-center justify-center gap-1.5 bg-brand-950/70 px-3 py-1.5 text-[0.58rem] font-bold tracking-widest text-white uppercase opacity-0 backdrop-blur transition group-hover:opacity-100">
            <x-icon name="edit" class="h-3 w-3" />
            {{ $current ? 'Change image' : 'Add image' }}
        </span>
    </button>

    @if ($hint)
        <p class="mt-2 text-[0.68rem] text-slate-400">{{ $hint }}</p>
    @endif
</div>
