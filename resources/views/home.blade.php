@extends('layouts.app')

@section('title', config('site.name').' | '.config('site.tagline'))
@section('meta_description', config('site.description'))

@section('content')
    @php
        $hero = config('site.hero');
        $intro = config('site.intro');
        $stats = config('site.stats');
        $gallery = collect($gallery)->where('show_in_nav', true);
        $differentiators = config('site.differentiators');
        $process = config('site.process');
        $pillars = config('site.pillars');
        $certifications = config('site.certifications');
    @endphp

    {{-- Hero --}}
    <section class="relative isolate overflow-hidden bg-brand-950">
        <div class="pointer-events-none absolute inset-0 pattern-grid opacity-50"></div>
        <div class="pointer-events-none absolute -top-40 right-0 h-136 w-136 rounded-full bg-gold-500/10 blur-3xl"></div>
        <div class="pointer-events-none absolute bottom-0 -left-20 h-80 w-80 rounded-full bg-ember-500/10 blur-3xl"></div>

        <div class="shell relative grid items-center gap-14 py-16 lg:grid-cols-[1.06fr_0.94fr] lg:gap-12 lg:py-24">
            <div class="reveal reveal-up min-w-0">
                <span class="flex items-center gap-2.5 text-[0.7rem] font-bold tracking-[0.2em] text-gold-300 uppercase">
                    <span class="h-px w-8 shrink-0 bg-gold-400"></span>
                    <span class="min-w-0">{{ $hero['eyebrow'] }}</span>
                </span>

                <h1 class="mt-6 font-display text-[2.6rem] leading-[0.98] font-medium tracking-tight text-white sm:text-6xl lg:text-[4.15rem]">
                    Apparel sourcing,
                    <span class="mt-1 block italic text-gradient-gold">designed around</span>
                    your brand.
                </h1>

                <p class="mt-5 text-[0.7rem] font-bold tracking-[0.18em] text-gold-300/90 uppercase">
                    {{ config('site.slogans.partner') }}
                </p>

                <p class="mt-6 max-w-xl text-sm leading-relaxed text-white/60 sm:text-base">
                    {{ $hero['description'] }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <x-button :href="route('contact')" variant="gold" size="lg">
                        {{ $hero['primary_label'] }}
                        <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                    </x-button>
                    <x-button :href="route('products')" variant="ghost-light" size="lg">
                        {{ $hero['secondary_label'] }}
                    </x-button>
                </div>

                <ul class="mt-9 flex flex-col gap-3 text-[0.72rem] font-semibold tracking-widest text-white/55 uppercase sm:flex-row sm:flex-wrap sm:gap-x-6">
                    @foreach ($hero['points'] as $point)
                        <li class="flex items-center gap-2">
                            <span class="h-1.5 w-1.5 rounded-full bg-gold-400"></span>
                            {{ $point }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="reveal reveal-right relative mx-auto w-full max-w-md lg:max-w-none">
                <div class="absolute -top-5 -right-4 z-0 h-[92%] w-[86%] rounded-sm border border-gold-400/35"></div>

                <div class="relative z-10 ml-auto w-[88%] overflow-hidden rounded-sm hero-frame">
                    <img
                        src="{{ asset($hero['image']) }}"
                        alt="A curated showroom of garments in development"
                        class="aspect-4/5 w-full object-cover"
                        loading="eager"
                        decoding="async"
                    >
                    <div class="absolute inset-0 bg-linear-to-t from-brand-950/50 via-transparent to-transparent"></div>
                </div>

                <div class="absolute bottom-8 left-0 z-20 w-[46%] overflow-hidden rounded-sm border-[6px] border-cream shadow-2xl">
                    <img
                        src="{{ asset($hero['secondary_image']) }}"
                        alt="The PS Fashion Avenue merchandising team"
                        class="aspect-square w-full object-cover"
                        loading="lazy"
                    >
                </div>

                <div class="absolute top-6 left-0 z-20 rounded-sm bg-cream px-4 py-3 shadow-soft">
                    <p class="font-display text-2xl leading-none text-brand-900">Since {{ config('site.founded') }}</p>
                    <p class="mt-1 text-[0.6rem] font-bold tracking-[0.16em] text-gold-600 uppercase">Sourcing from Dhaka</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Intro --}}
    <section class="section paper-texture">
        <div class="shell grid gap-12 lg:grid-cols-[0.95fr_1.05fr] lg:gap-20">
            <div class="reveal reveal-left">
                <span class="eyebrow">{{ $intro['eyebrow'] }}</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl lg:text-[2.9rem]">
                    {{ $intro['title'] }}
                </h2>
                <p class="mt-6 max-w-xl text-sm leading-relaxed text-slate-500 sm:text-base">
                    {{ $intro['description'] }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-6">
                    <x-button :href="route('about.profile')" variant="primary" size="md">
                        Our Company Profile
                        <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                    </x-button>
                    <a href="{{ route('services') }}" class="link-underline text-xs font-bold tracking-[0.12em] text-brand-700 uppercase">
                        What we do
                    </a>
                </div>
            </div>

            <div class="reveal reveal-right">
                <div class="grid grid-cols-2 gap-px overflow-hidden rounded-lg border border-line bg-line">
                    @foreach ($stats as $stat)
                        <div class="bg-cream p-6 sm:p-8">
                            <x-icon :name="$stat['icon']" class="h-5 w-5 text-gold-500" />
                            <p
                                class="counter mt-4 font-display text-4xl leading-none text-brand-900 sm:text-5xl"
                                data-counter="{{ $stat['value'] }}"
                                data-prefix="{{ $stat['prefix'] }}"
                                data-suffix="{{ $stat['suffix'] }}"
                            >{{ $stat['prefix'] }}{{ $stat['value'] }}{{ $stat['suffix'] }}</p>
                            <p class="mt-2 text-[0.68rem] font-semibold tracking-[0.12em] text-slate-400 uppercase">{{ $stat['label'] }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="mt-5 flex items-center gap-3 rounded-lg border border-gold-200 bg-gold-50 px-5 py-4">
                    <x-icon name="award" class="h-5 w-5 shrink-0 text-gold-600" />
                    <p class="text-xs leading-relaxed text-brand-700">
                        Partner vendors aligned with BSCI, SEDEX, WRAP, OEKO-TEX and ISO standards.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Services --}}
    <section id="services" class="section scroll-mt-24 bg-cream">
        <div class="shell">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div class="reveal reveal-up max-w-2xl">
                    <span class="eyebrow">Our services</span>
                    <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl lg:text-[2.9rem]">
                        The full buying office, without the overhead.
                    </h2>
                </div>
                <x-button :href="route('services')" variant="outline" size="md" class="reveal reveal-right shrink-0">
                    All services
                    <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                </x-button>
            </div>

            <div class="mt-10 grid gap-x-14 md:grid-cols-2">
                @foreach ($services as $service)
                    <a
                        href="{{ route('services') }}#{{ \Illuminate\Support\Str::slug($service->title) }}"
                        class="reveal reveal-up group flex items-start gap-5 border-t border-line py-6"
                        style="--reveal-delay: {{ ($loop->index % 2) * 70 }}ms"
                    >
                        <span class="number-badge mt-1 shrink-0 text-base">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="h-11 w-11 shrink-0 overflow-hidden rounded-full border border-line bg-white">
                            @php($serviceIcon = config('site.service_icons')[$service->title] ?? null)
                            @if ($serviceIcon)
                                <img src="{{ asset($serviceIcon) }}" alt="" loading="lazy" class="h-full w-full object-contain p-1 transition duration-500 group-hover:scale-105">
                            @elseif ($service->cover_url)
                                <img src="{{ $service->cover_url }}" alt="" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            @endif
                        </span>
                        <span class="flex-1">
                            <span class="flex items-center justify-between gap-3">
                                <span class="font-display text-xl font-medium text-ink transition group-hover:text-brand-700">{{ $service->title }}</span>
                                <x-icon name="arrow-up-right" class="h-4 w-4 shrink-0 text-gold-500 opacity-0 transition group-hover:opacity-100" />
                            </span>
                            <span class="mt-1.5 block text-sm leading-relaxed text-slate-500">{{ $service->description }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Product gallery --}}
    <section id="gallery" class="section scroll-mt-24 paper-texture">
        <div class="shell">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div class="reveal reveal-up max-w-2xl">
                    <span class="eyebrow">Product gallery</span>
                    <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl lg:text-[2.9rem]">
                        A portfolio built for modern collections.
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">
                        From everyday jersey to refined home textiles, we develop and source across the categories your customers actually wear.
                    </p>
                </div>
                <x-button :href="route('products')" variant="outline" size="md" class="reveal reveal-right shrink-0">
                    View full gallery
                    <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                </x-button>
            </div>

            <div class="mt-10 grid grid-cols-2 gap-4 lg:grid-cols-4">
                @foreach ($gallery as $product)
                    <a
                        href="{{ route('products.show', $product->slug) }}"
                        class="reveal reveal-up product-card group {{ $loop->first ? 'col-span-2 row-span-2' : '' }}"
                        style="--reveal-delay: {{ $loop->index * 60 }}ms"
                    >
                        <div class="product-media relative overflow-hidden rounded-sm bg-paper-deep {{ $loop->first ? 'aspect-[4/4.4] lg:aspect-auto lg:h-full' : 'aspect-4/5' }}">
                            @if ($product->cover_url)
                                <img
                                    src="{{ $product->cover_url }}"
                                    alt="{{ $product->name }} sourced through {{ config('site.name') }}"
                                    loading="lazy"
                                    class="h-full w-full object-cover"
                                >
                            @endif
                            @if ($product->cover_url_2)
                                <img
                                    src="{{ $product->cover_url_2 }}"
                                    alt=""
                                    loading="lazy"
                                    class="product-hover-img absolute inset-0 h-full w-full object-cover"
                                >
                            @endif
                            <div class="absolute inset-0 bg-linear-to-t from-brand-950/80 via-brand-950/5 to-transparent"></div>
                            <span class="absolute top-3 left-3 font-display text-sm text-white/80">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="product-arrow absolute top-3 right-3 grid h-9 w-9 place-items-center rounded-full bg-white/90 text-brand-900 backdrop-blur">
                                <x-icon name="arrow-up-right" class="h-4 w-4" />
                            </span>
                            <div class="absolute inset-x-0 bottom-0 p-4 sm:p-5">
                                <h3 class="font-display text-xl font-medium leading-tight text-white sm:text-2xl">{{ $product->name }}</h3>
                                <p class="mt-1 text-[0.62rem] font-semibold tracking-widest text-gold-200 uppercase">
                                    {{ implode(' · ', array_slice($product->children ?? [], 0, 3)) }}
                                </p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Why us --}}
    <section class="section bg-cream">
        <div class="shell grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
            <div class="reveal reveal-left relative">
                <div class="overflow-hidden rounded-sm">
                    <img
                        src="{{ asset('images/office/office-3.jpeg') }}"
                        alt="The PS Fashion Avenue team at work inside the office"
                        loading="lazy"
                        class="aspect-4/5 w-full object-cover"
                    >
                </div>
                <div class="absolute -bottom-6 -right-4 max-w-60 rounded-sm bg-brand-950 p-6 text-white shadow-2xl">
                    <p class="font-display text-4xl leading-none text-gold-300">1%</p>
                    <p class="mt-2 text-[0.66rem] font-bold tracking-[0.14em] text-white/50 uppercase">Rework tolerance</p>
                    <p class="mt-3 text-xs leading-relaxed text-white/60">A culture of getting it right before it ships.</p>
                </div>
            </div>

            <div class="reveal reveal-right">
                <span class="eyebrow">Why partner with us</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl lg:text-[2.8rem]">
                    The difference is who answers the phone.
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">
                    We are small enough to care about every order and experienced enough to solve the problems that appear between sampling and shipment.
                </p>

                <div class="mt-8 space-y-6">
                    @foreach ($differentiators as $item)
                        <div class="flex gap-4">
                            <img src="{{ asset($item['logo']) }}" alt="" loading="lazy" class="mt-0.5 h-12 w-12 shrink-0 object-contain">
                            <div>
                                <h3 class="font-display text-lg font-medium text-ink">{{ $item['title'] }}</h3>
                                <p class="mt-1 text-sm leading-relaxed text-slate-500">{{ $item['description'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Process --}}
    <section class="relative overflow-hidden bg-brand-950">
        <div class="pointer-events-none absolute inset-0 pattern-grid opacity-60"></div>
        <div class="pointer-events-none absolute top-0 right-0 h-72 w-72 rounded-full bg-gold-500/10 blur-3xl"></div>

        <div class="shell relative section">
            <div class="reveal reveal-up mx-auto max-w-2xl text-center">
                <span class="eyebrow eyebrow-light justify-center">How we work</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-white sm:text-4xl lg:text-[2.9rem]">
                    A clear path from idea to delivery.
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-white/55 sm:text-base">
                    Five transparent stages, one named contact, and no surprises along the way.
                </p>
            </div>

            <div class="relative mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-5 lg:gap-4">
                <div class="absolute top-5 right-0 left-0 hidden h-px bg-white/15 lg:block"></div>

                @foreach ($process as $step)
                    <div class="reveal reveal-up relative" style="--reveal-delay: {{ $loop->index * 80 }}ms">
                        <span class="relative z-10 grid h-10 w-10 place-items-center rounded-full border border-gold-400/50 bg-brand-950 font-display text-sm text-gold-300">
                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <h3 class="mt-5 font-display text-lg font-medium leading-snug text-white">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-xs leading-relaxed text-white/50">{{ $step['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Quality & compliance --}}
    <section class="section paper-texture">
        <div class="shell">
            <div class="grid gap-5 lg:grid-cols-2">
                <a href="{{ route('quality') }}" class="reveal reveal-up group relative overflow-hidden rounded-xl border border-line bg-white p-7 transition hover:border-gold-300 sm:p-10">
                    <div class="flex items-start justify-between gap-6">
                        <div class="max-w-md">
                            <span class="eyebrow">Quality assurance</span>
                            <h2 class="mt-4 font-display text-2xl leading-tight font-medium text-ink sm:text-3xl">Standards that travel with every order.</h2>
                            <p class="mt-3 text-sm leading-relaxed text-slate-500">
                                Independent inspections, lab testing and AQL reporting - from pre-production sample to final shipment.
                            </p>
                        </div>
                        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-paper text-gold-600 transition group-hover:bg-gold-400 group-hover:text-brand-950">
                            <x-icon name="check-circle" class="h-6 w-6" />
                        </span>
                    </div>
                    <span class="mt-6 inline-flex items-center gap-2 text-[0.7rem] font-bold tracking-[0.12em] text-brand-700 uppercase">
                        Explore quality
                        <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                    </span>
                </a>

                <a href="{{ route('compliance') }}" class="reveal reveal-up group relative overflow-hidden rounded-xl bg-brand-900 p-7 text-white transition hover:bg-brand-800 sm:p-10" style="--reveal-delay: 80ms">
                    <div class="pointer-events-none absolute -top-16 -right-10 h-48 w-48 rounded-full border border-gold-400/20"></div>
                    <div class="flex items-start justify-between gap-6">
                        <div class="max-w-md">
                            <span class="eyebrow eyebrow-light">Compliance</span>
                            <h2 class="mt-4 font-display text-2xl leading-tight font-medium text-white sm:text-3xl">Ethics are part of the specification.</h2>
                            <p class="mt-3 text-sm leading-relaxed text-white/55">
                                Audited vendors, worker dignity and transparent documentation for your brand's due diligence.
                            </p>
                        </div>
                        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-white/10 text-gold-300 transition group-hover:bg-gold-400 group-hover:text-brand-950">
                            <x-icon name="shield" class="h-6 w-6" />
                        </span>
                    </div>
                    <span class="mt-6 inline-flex items-center gap-2 text-[0.7rem] font-bold tracking-[0.12em] text-gold-300 uppercase">
                        Explore compliance
                        <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                    </span>
                </a>
            </div>

            <div class="mt-5 grid grid-cols-2 gap-px overflow-hidden rounded-lg border border-line bg-line sm:grid-cols-4 lg:grid-cols-6">
                @foreach (collect($certifications)->take(12) as $certification)
                    <div class="flex items-center justify-center gap-2 bg-cream px-3 py-4 text-center">
                        <x-icon name="shield" class="h-3.5 w-3.5 shrink-0 text-gold-500" />
                        <span class="text-[0.68rem] font-bold tracking-[0.06em] text-brand-700">{{ $certification['short'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Sustainability --}}
    <section class="section bg-cream">
        <div class="shell grid items-center gap-12 lg:grid-cols-[0.9fr_1.1fr] lg:gap-16">
            <div class="reveal reveal-left order-2 lg:order-1">
                <span class="eyebrow">Sustainability</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl lg:text-[2.8rem]">
                    Better choices, made quietly, every season.
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">
                    We believe responsible sourcing is not a campaign - it is how good product is made. From traceable cotton to lower-impact washes, we help our partners make progress that lasts.
                </p>

                <div class="mt-8 grid gap-4 sm:grid-cols-2">
                    @foreach ($pillars as $pillar)
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 grid h-9 w-9 shrink-0 place-items-center rounded-full bg-leaf-50 text-leaf-600">
                                <x-icon :name="$pillar['icon']" class="h-4.5 w-4.5" />
                            </span>
                            <div>
                                <h3 class="text-sm font-bold text-brand-800">{{ $pillar['title'] }}</h3>
                                <p class="mt-0.5 text-xs leading-relaxed text-slate-500">{{ $pillar['description'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    <x-button :href="route('sustainability')" variant="outline" size="md">
                        Our sustainability approach
                        <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                    </x-button>
                </div>
            </div>

            <div class="reveal reveal-right order-1 lg:order-2">
                <div class="relative overflow-hidden rounded-sm">
                    <img
                        src="{{ asset('images/sustainability/planet.jpg') }}"
                        alt="A forest landscape representing responsible sourcing"
                        loading="lazy"
                        class="aspect-5/4 w-full object-cover"
                    >
                    <div class="absolute inset-0 bg-linear-to-t from-brand-950/50 to-transparent"></div>
                    <div class="absolute bottom-5 left-5 right-5 rounded-sm bg-cream/95 p-4 backdrop-blur">
                        <p class="font-display text-lg leading-snug text-brand-900">
                            "The best collections are the ones you can stand behind."
                        </p>
                        <p class="mt-1 text-[0.62rem] font-bold tracking-[0.16em] text-gold-600 uppercase">{{ config('site.name') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-cta
        title="Let us build your next collection."
        description="Share your brief, tech pack or even a rough idea. We will come back with fabric options, sampling timelines and a clear sourcing plan."
        primaryLabel="Request a quote"
        secondaryLabel="Explore our services"
        :secondaryHref="route('services')"
    />
@endsection
