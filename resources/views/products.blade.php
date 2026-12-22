@extends('layouts.app')

@section('title', 'Product Gallery | '.config('site.name'))
@section('meta_description', 'Explore the product categories sourced and developed by PS Fashion Avenue BD: knit garments, woven garments, denim, sweater, home textile and accessories.')

@section('content')
    @php
        $capabilities = config('site.capabilities');
        $certifications = config('site.certifications');
    @endphp

    <x-page-hero
        title="A portfolio built for modern collections."
        eyebrow="Product gallery"
        current="Product Gallery"
        subtitle="From everyday jersey to refined home textiles, we develop and source across the categories your customers actually wear."
        image="images/hero/hero-2.jpg"
    >
        <div class="mt-8 flex flex-wrap gap-2">
            @foreach ($products as $product)
                <a href="{{ route('products.show', $product->slug) }}" class="rounded-full border border-white/20 px-4 py-2 text-[0.68rem] font-bold tracking-widest text-white/75 uppercase transition hover:border-gold-400 hover:bg-gold-400 hover:text-brand-950">
                    {{ $product->name }}
                </a>
            @endforeach
        </div>
    </x-page-hero>

    {{-- Categories --}}
    <section class="section paper-texture">
        <div class="shell">
            <div class="reveal reveal-up flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <span class="eyebrow">Our portfolio</span>
                    <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl lg:text-[2.9rem]">
                        One consistent standard, many categories.
                    </h2>
                    <p class="mt-5 text-sm leading-relaxed text-slate-500 sm:text-base">
                        Each category has its own page - with the fabrics we work with, typical order sizes and how we develop the product. Choose a category to explore it properly.
                    </p>
                    <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">
                        Through our comprehensive services, we produce a wide range of garments, including knit, woven, sweater, and home textiles, tailored to every lifestyle with precision and care.
                    </p>
                </div>
                <x-button :href="route('contact')" variant="outline" size="md" class="shrink-0">
                    Discuss your range
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </x-button>
            </div>

            <div class="mt-12 grid grid-cols-2 gap-4 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($products as $product)
                    <div class="reveal reveal-up" style="--reveal-delay: {{ ($loop->index % 4) * 50 }}ms">
                        <x-product-card :product="$product" :index="$loop->index" />
                    </div>
                @endforeach

                <a href="{{ route('contact') }}" class="reveal reveal-up group flex flex-col justify-between rounded-sm bg-brand-950 p-6 text-white" style="--reveal-delay: 50ms">
                    <span class="grid h-11 w-11 place-items-center rounded-full bg-white/10 text-gold-300">
                        <x-icon name="sparkles" class="h-5 w-5" />
                    </span>
                    <div class="mt-10">
                        <h3 class="font-display text-2xl leading-tight font-medium text-white">Something else?</h3>
                        <p class="mt-2 text-sm leading-relaxed text-white/55">Custom development, private label and full-package programmes built around your brief.</p>
                        <span class="mt-4 inline-flex items-center gap-2 text-[0.68rem] font-bold tracking-[0.12em] text-gold-300 uppercase">
                            Talk to our team
                            <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                        </span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    {{-- Collections --}}
    <section class="section bg-cream">
        <div class="shell">
            <div class="reveal reveal-up max-w-2xl">
                <span class="eyebrow">Our collections</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                    Every collection, every item.
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">
                    Men's, women's, kids', home textile, uniform and accessories - the full range we develop and source.
                </p>
            </div>

            <div class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach (config('site.collections') as $collection)
                    <div class="reveal reveal-up rounded-xl border border-line bg-cream p-6" style="--reveal-delay: {{ ($loop->index % 3) * 60 }}ms">
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="font-display text-xl font-medium text-ink">{{ $collection['name'] }}</h3>
                            <span class="text-[0.62rem] font-bold tracking-[0.12em] text-slate-400 uppercase">{{ count($collection['items']) }} items</span>
                        </div>
                        <div class="mt-4 flex flex-wrap gap-1.5">
                            @foreach ($collection['items'] as $item)
                                <span class="rounded-full border border-line bg-white px-2.5 py-1 text-[0.66rem] font-semibold text-brand-700">{{ $item }}</span>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Capabilities --}}
    <section class="section bg-cream">
        <div class="shell">
            <div class="reveal reveal-up max-w-2xl">
                <span class="eyebrow">What we bring</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">More than a factory introduction.</h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">
                    Whichever category you choose, the same design, development and quality support sits behind it.
                </p>
            </div>

            <div class="mt-10 grid gap-px overflow-hidden rounded-xl border border-line bg-line sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($capabilities as $capability)
                    <div class="reveal reveal-up group bg-cream p-7 transition hover:bg-white" style="--reveal-delay: {{ ($loop->index % 3) * 60 }}ms">
                        <span class="grid h-11 w-11 place-items-center rounded-full bg-white text-gold-600 shadow-sm transition group-hover:bg-gold-400 group-hover:text-brand-950">
                            <x-icon :name="$capability['icon']" class="h-5 w-5" />
                        </span>
                        <h3 class="mt-5 font-display text-xl font-medium text-ink">{{ $capability['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ $capability['description'] }}</p>
                    </div>
                @endforeach

                <a href="{{ route('quality') }}" class="reveal reveal-up flex flex-col justify-between bg-brand-950 p-7 text-white" style="--reveal-delay: 60ms">
                    <span class="grid h-11 w-11 place-items-center rounded-full bg-white/10 text-gold-300">
                        <x-icon name="shield" class="h-5 w-5" />
                    </span>
                    <div class="mt-8">
                        <h3 class="font-display text-xl font-medium text-white">Quality without compromise</h3>
                        <p class="mt-2 text-sm leading-relaxed text-white/55">See how inspections, lab testing and AQL reporting protect every category we source.</p>
                        <span class="mt-4 inline-flex items-center gap-2 text-[0.7rem] font-bold tracking-[0.12em] text-gold-300 uppercase">
                            Our quality approach
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    {{-- Certifications --}}
    <section class="section-sm bg-cream pb-10">
        <div class="shell">
            <div class="reveal reveal-up rounded-xl border border-line bg-paper p-6 sm:p-8">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div class="max-w-md">
                        <span class="eyebrow">Certified supply chain</span>
                        <h2 class="mt-3 font-display text-2xl font-medium text-ink">Standards we work with.</h2>
                    </div>
                    <div class="grid grid-cols-3 gap-2 sm:grid-cols-4 lg:grid-cols-6">
                        @foreach (collect($certifications)->take(12) as $certification)
                            <span class="rounded-md border border-line bg-cream px-2 py-2 text-center text-[0.6rem] font-bold tracking-[0.04em] text-brand-700">{{ $certification['short'] }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-cta
        title="Ready to develop your next range?"
        description="Send us your tech pack or a simple idea. We will come back with fabric options, sampling timelines and a clear production plan."
        primaryLabel="Request a quote"
        secondaryLabel="About us"
        :secondaryHref="route('about')"
    />
@endsection
