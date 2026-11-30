@props([
    'title',
    'subtitle' => null,
    'current' => null,
    'eyebrow' => null,
    'image' => 'images/hero/hero-1.jpg',
    'parent' => null,
    'parentHref' => null,
])

<section class="relative isolate overflow-hidden bg-brand-950">
    <div class="pointer-events-none absolute inset-0 pattern-grid opacity-50"></div>
    <div class="pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full bg-gold-500/10 blur-3xl"></div>
    <div class="pointer-events-none absolute bottom-0 left-1/4 h-64 w-64 rounded-full bg-ember-500/10 blur-3xl"></div>

    <div class="shell relative grid items-center gap-10 py-14 sm:py-16 lg:grid-cols-[1.05fr_0.95fr] lg:gap-16 lg:py-20">
        <div>
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-[0.66rem] font-bold tracking-[0.16em] uppercase">
                <a href="{{ route('home') }}" class="text-white/45 transition hover:text-white">Home</a>
                <x-icon name="chevron-right" class="h-3 w-3 text-white/25" />
                @if ($parent && $parentHref)
                    <a href="{{ $parentHref }}" class="text-white/45 transition hover:text-white">{{ $parent }}</a>
                    <x-icon name="chevron-right" class="h-3 w-3 text-white/25" />
                @endif
                <span class="text-gold-300">{{ $current ?? $title }}</span>
            </nav>

            @if ($eyebrow)
                <span class="mt-6 inline-flex items-center gap-2.5 text-[0.68rem] font-bold tracking-[0.2em] text-gold-300 uppercase">
                    <span class="h-px w-7 bg-gold-400"></span>
                    {{ $eyebrow }}
                </span>
            @endif

            <h1 class="mt-4 max-w-2xl font-display text-4xl leading-[1.05] font-medium tracking-[-0.02em] text-white sm:text-5xl lg:text-[3.4rem]">
                {{ $title }}
            </h1>

            @if ($subtitle)
                <p class="mt-5 max-w-xl text-sm leading-relaxed text-white/65 sm:text-base">
                    {{ $subtitle }}
                </p>
            @endif

            {{ $slot }}
        </div>

        <div class="relative hidden lg:block">
            <div class="absolute -top-4 -right-4 h-full w-full rounded-sm border border-gold-400/40"></div>
            <div class="relative overflow-hidden rounded-sm hero-frame">
                <img
                    src="{{ asset($image) }}"
                    alt=""
                    class="aspect-[4/3] w-full object-cover"
                    loading="eager"
                    decoding="async"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-brand-950/45 via-transparent to-transparent"></div>
            </div>
            <span class="absolute -bottom-5 left-5 inline-flex items-center gap-2 bg-gold-400 px-4 py-2 text-[0.64rem] font-bold tracking-[0.16em] text-brand-950 uppercase shadow-gold">
                {{ config('site.tagline') }}
            </span>
        </div>
    </div>
</section>
