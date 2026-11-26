@props([
    'title',
    'subtitle' => null,
    'current' => null,
    'eyebrow' => null,
    'image' => 'images/hero/hero-1.jpg',
])

<section class="relative isolate overflow-hidden bg-brand-950">
    <img
        src="{{ asset($image) }}"
        alt=""
        class="absolute inset-0 h-full w-full object-cover"
        loading="eager"
        decoding="async"
    >
    <div class="absolute inset-0 bg-gradient-to-r from-brand-950/95 via-brand-900/82 to-brand-700/45"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-brand-950/70 via-transparent to-transparent"></div>

    <div class="shell relative flex min-h-[340px] flex-col justify-center py-14 sm:min-h-[380px] sm:py-16 lg:min-h-[420px]">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-[0.7rem] font-semibold tracking-[0.14em] uppercase">
            <a href="{{ route('home') }}" class="text-white/60 transition hover:text-white">Home</a>
            <x-icon name="chevron-right" class="h-3 w-3 text-white/35" />
            <span class="text-gold-300">{{ $current ?? $title }}</span>
        </nav>

        @if ($eyebrow)
            <span class="mt-5 inline-flex w-fit items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-[0.68rem] font-semibold tracking-[0.16em] text-white/85 uppercase ring-1 ring-white/20 backdrop-blur">
                {{ $eyebrow }}
            </span>
        @endif

        <h1 class="mt-5 max-w-4xl text-3xl leading-[1.12] font-extrabold text-white sm:text-4xl lg:text-5xl">
            {{ $title }}
        </h1>

        @if ($subtitle)
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-white/80">
                {{ $subtitle }}
            </p>
        @endif
    </div>
</section>
