@extends('layouts.app')

@section('title', config('site.name').' | '.config('site.tagline'))
@section('meta_description', config('site.description'))

@section('content')
    @php
        $hero = config('site.hero');
        $pillars = config('site.pillars');
        $capabilities = config('site.capabilities');
        $values = config('site.values');
        $stats = config('site.stats');
        $balance = config('site.balance');
        $certifications = config('site.certifications');
        $strengths = config('site.strengths');
        $products = config('site.products');
        $connect = config('site.connect');
    @endphp

    {{-- Hero --}}
    <section class="relative isolate overflow-hidden bg-brand-950">
        <img
            src="{{ asset($hero['image']) }}"
            alt=""
            class="hero-media absolute inset-0 h-full w-full object-cover"
            loading="eager"
            decoding="async"
        >
        <div class="absolute inset-0 bg-gradient-to-r from-brand-950/95 via-brand-900/82 to-brand-700/45"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-brand-950/70 via-transparent to-transparent"></div>

        <div class="shell relative flex min-h-[520px] items-center py-16 sm:min-h-[560px] lg:min-h-[600px]">
            <div class="max-w-3xl reveal reveal-up">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-[0.68rem] font-semibold tracking-[0.18em] text-white/85 uppercase ring-1 ring-white/20 backdrop-blur">
                    {{ $hero['eyebrow'] }}
                </span>

                <h1 class="mt-6 text-3xl leading-[1.14] font-extrabold text-white text-shadow-hero sm:text-4xl lg:text-[2.85rem]">
                    {{ $hero['title'] }}
                </h1>

                <p class="mt-5 max-w-2xl text-sm leading-relaxed text-white/80 sm:text-base">
                    {{ $hero['description'] }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <x-button :href="url($hero['primary_url'])" variant="primary" size="lg">
                        <x-icon name="arrow-up-right" class="h-4 w-4" />
                        {{ $hero['primary_label'] }}
                    </x-button>
                    <x-button href="https://wa.me/{{ ltrim(config('site.whatsapp'), '+') }}" variant="green" size="lg">
                        <x-icon name="whatsapp" class="h-4 w-4" />
                        {{ $hero['secondary_label'] }}
                    </x-button>
                </div>

                <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-2">
                    @foreach ($hero['points'] as $point)
                        <span class="inline-flex items-center gap-2 text-[0.7rem] font-semibold tracking-[0.12em] text-white/65 uppercase">
                            <span class="grid h-5 w-5 place-items-center rounded-full bg-gold-400/20 text-gold-300">
                                <x-icon name="check" class="h-3 w-3" />
                            </span>
                            {{ $point }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Sustainability pillars --}}
    <section class="section bg-white">
        <div class="shell">
            <div class="reveal reveal-up mx-auto max-w-3xl text-center">
                <h2 class="text-2xl leading-tight font-extrabold text-slate-800 sm:text-3xl lg:text-[2.1rem]">
                    Ensuring Sustainable Growth Through Ethical and Compliant Practices
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">
                    We reduce our environmental footprint through eco-friendly materials and responsible manufacturing - without compromising on quality, comfort or style.
                </p>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($pillars as $pillar)
                    <a
                        href="{{ route('sustainability') }}"
                        class="card-outline reveal reveal-up group"
                        style="--reveal-delay: {{ $loop->index * 80 }}ms"
                    >
                        <div class="zoom-media aspect-[16/10] overflow-hidden">
                            <img src="{{ asset($pillar['image']) }}" alt="{{ $pillar['title'] }}" loading="lazy" class="h-full w-full object-cover">
                        </div>
                        <div class="p-5 text-center">
                            <h3 class="card-title">{{ $pillar['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ $pillar['description'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- About --}}
    <section id="story" class="section scroll-mt-24 bg-brand-50/40">
        <div class="shell grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
            <div class="reveal reveal-left relative">
                <div class="absolute -top-4 -left-4 h-24 w-24 rounded-xl border-2 border-gold-400/40"></div>

                <div class="relative grid grid-cols-2 gap-3">
                    <div class="col-span-2 overflow-hidden rounded-xl border border-brand-200 bg-white p-1.5 shadow-sm">
                        <img
                            src="{{ asset('images/about/factory.jpg') }}"
                            alt="Sewing floor at a PS Fashion Avenue partner factory"
                            loading="lazy"
                            class="aspect-[16/9] w-full rounded-lg object-cover"
                        >
                    </div>
                    <div class="overflow-hidden rounded-xl border border-brand-200 bg-white p-1.5 shadow-sm">
                        <img
                            src="{{ asset('images/about/team.jpg') }}"
                            alt="The PS Fashion Avenue sourcing team"
                            loading="lazy"
                            class="aspect-square w-full rounded-lg object-cover"
                        >
                    </div>
                    <div class="flex flex-col justify-center rounded-xl bg-brand-700 p-5 text-white">
                        <p class="text-3xl font-extrabold">{{ date('Y') - config('site.founded') }}+</p>
                        <p class="mt-1 text-[0.66rem] font-semibold tracking-[0.16em] text-brand-100 uppercase">Years of sourcing</p>
                        <p class="mt-3 text-xs leading-relaxed text-white/70">Trusted by brands across five continents.</p>
                    </div>
                </div>
            </div>

            <div class="reveal reveal-right rounded-xl border border-brand-300/80 bg-white p-7 shadow-sm sm:p-9">
                <span class="eyebrow">About Us</span>
                <h2 class="mt-3 text-2xl leading-tight font-extrabold text-slate-800 sm:text-3xl">
                    Sustainability Through Ethical Excellence
                </h2>
                <p class="mt-5 text-sm leading-relaxed text-slate-600">
                    <strong class="font-semibold text-slate-800">PS Fashion Avenue BD</strong> is a reliable garments buying house connecting global brands with modern, compliant factories across Bangladesh. From knitwear and woven to denim and outerwear, we manage the entire journey - development, sourcing, production and delivery.
                </p>
                <p class="mt-4 text-sm leading-relaxed text-slate-500">
                    Established with a policy of honest, open and ethical business, we believe in long-term partnerships rather than short-term gains. Our team works with customers who share that philosophy.
                </p>

                <ul class="mt-6 space-y-3">
                    @foreach ([
                        'A vetted network of compliant, audited factories',
                        'In-house design, sampling and quality control',
                        'One accountable team from brief to shipment',
                    ] as $point)
                        <li class="flex items-start gap-3 text-sm text-slate-600">
                            <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-brand-50 text-brand-600">
                                <x-icon name="check" class="h-3 w-3" />
                            </span>
                            {{ $point }}
                        </li>
                    @endforeach
                </ul>

                <div class="mt-7 flex flex-wrap gap-3">
                    <x-button :href="route('about')" variant="primary" size="md">
                        More about us
                        <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                    </x-button>
                    <x-button :href="route('contact')" variant="outline" size="md">
                        Talk to us
                    </x-button>
                </div>
            </div>
        </div>
    </section>

    {{-- Capabilities + values --}}
    <section id="services" class="section scroll-mt-24 bg-white">
        <div class="shell">
            <div class="reveal reveal-up relative overflow-hidden rounded-2xl border border-brand-900/10 bg-brand-950">
                <img
                    src="{{ asset('images/capabilities/production.jpg') }}"
                    alt=""
                    loading="lazy"
                    class="absolute inset-0 h-full w-full object-cover"
                >
                <div class="absolute inset-0 bg-gradient-to-r from-brand-950/96 via-brand-950/88 to-brand-900/70"></div>

                <div class="relative grid gap-6 p-6 sm:p-8 lg:grid-cols-[1.4fr_1fr] lg:p-10">
                    <div>
                        <h2 class="text-2xl font-extrabold text-white sm:text-3xl">Eligible Capabilities</h2>
                        <p class="mt-3 max-w-xl text-sm leading-relaxed text-white/75">
                            With strong design expertise, industry experience and advanced technology, we empower the global fashion industry to meet evolving consumer trends.
                        </p>

                        <div class="mt-7 grid grid-cols-1 gap-3 sm:grid-cols-6">
                            @foreach ($capabilities as $capability)
                                <div
                                    class="gold-card group flex flex-col justify-between gap-5 p-4 sm:p-5 {{ $loop->index < 3 ? 'sm:col-span-2' : 'sm:col-span-3' }}"
                                    style="--reveal-delay: {{ $loop->index * 70 }}ms"
                                >
                                    <x-icon :name="$capability['icon']" class="h-7 w-7 text-brand-950/80" />
                                    <h3 class="text-lg leading-tight font-bold text-brand-950 sm:text-xl">{{ $capability['title'] }}</h3>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="values-panel rounded-xl p-6 sm:p-7">
                        <h2 class="text-2xl font-extrabold text-white sm:text-[1.7rem]">Defined by Values</h2>

                        <ul class="mt-6 space-y-4">
                            @foreach ($values as $value)
                                <li class="flex gap-3">
                                    <span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full bg-gold-300 ring-4 ring-gold-300/20"></span>
                                    <div>
                                        <p class="text-sm font-bold text-white">{{ $value['title'] }}</p>
                                        <p class="mt-0.5 text-xs leading-relaxed text-white/70">{{ $value['description'] }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Statistics --}}
    <section class="section bg-white">
        <div class="shell">
            <h2 class="reveal reveal-up text-center text-2xl font-extrabold text-slate-800 sm:text-3xl">Our Statistics</h2>

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($stats as $stat)
                    <div class="stat-card reveal reveal-up" style="--reveal-delay: {{ ($loop->index % 3) * 80 }}ms">
                        <span class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-white text-brand-600 shadow-sm">
                            <x-icon :name="$stat['icon']" class="h-7 w-7" />
                        </span>
                        <p
                            class="counter mt-4 text-4xl font-extrabold text-slate-800"
                            data-counter="{{ $stat['value'] }}"
                            data-prefix="{{ $stat['prefix'] }}"
                            data-suffix="{{ $stat['suffix'] }}"
                        >{{ $stat['prefix'] }}{{ $stat['value'] }}{{ $stat['suffix'] }}</p>
                        <p class="mt-1.5 text-sm text-slate-500">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Balance --}}
    <section class="section bg-white">
        <div class="shell">
            <div class="grid gap-5 lg:grid-cols-2 lg:items-end lg:gap-12">
                <div class="reveal reveal-up">
                    <span class="eyebrow">Responsible production</span>
                    <h2 class="mt-3 text-2xl leading-tight font-extrabold text-slate-800 sm:text-3xl lg:text-[2.1rem]">
                        Balance Performance and Sustainability
                    </h2>
                </div>
                <p class="reveal reveal-right text-sm leading-relaxed text-slate-500 sm:text-base">
                    PS Fashion Avenue BD is a leading Bangladeshi buying house for high-quality woven and knitwear - combining comfort, style and durability with a supply chain that respects people and the planet.
                </p>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($balance as $item)
                    <div class="card-outline reveal reveal-up" style="--reveal-delay: {{ $loop->index * 80 }}ms">
                        <div class="zoom-media aspect-[16/10] overflow-hidden">
                            <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" loading="lazy" class="h-full w-full object-cover">
                        </div>
                        <div class="p-5 text-center">
                            <h3 class="card-title">{{ $item['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ $item['description'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Product portfolio --}}
    <section id="products" class="section scroll-mt-24 bg-brand-50/40">
        <div class="shell">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="reveal reveal-up max-w-2xl">
                    <span class="eyebrow">Product portfolio</span>
                    <h2 class="mt-3 text-2xl leading-tight font-extrabold text-slate-800 sm:text-3xl lg:text-[2.1rem]">
                        Every category your collection needs.
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-500 sm:text-base">
                        From everyday jersey to technical outerwear, we source and develop across the categories that matter - with one consistent quality standard.
                    </p>
                </div>

                <x-button :href="route('products')" variant="outline" size="md" class="reveal reveal-right shrink-0">
                    View all products
                    <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                </x-button>
            </div>

            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($products as $index => $product)
                    <div class="reveal reveal-up" style="--reveal-delay: {{ ($index % 4) * 70 }}ms">
                        <x-product-card :product="$product" :index="$index" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Accreditations --}}
    <section id="certifications" class="section scroll-mt-24 bg-white">
        <div class="shell">
            <div class="reveal reveal-up rounded-2xl border border-brand-100 bg-brand-50 p-6 sm:p-8 lg:p-10">
                <div class="grid gap-8 lg:grid-cols-[1.05fr_1fr] lg:items-center lg:gap-10">
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                        @foreach ($certifications as $certification)
                            <div class="cert-badge">
                                <span class="grid h-9 w-9 place-items-center rounded-full bg-brand-50 text-brand-600">
                                    <x-icon name="shield" class="h-4.5 w-4.5" />
                                </span>
                                <p class="mt-2 text-sm font-extrabold text-brand-700">{{ $certification['short'] }}</p>
                                <p class="mt-0.5 text-[0.6rem] leading-tight text-slate-500">{{ $certification['name'] }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div>
                        <span class="eyebrow">Our Accreditations</span>
                        <h2 class="mt-3 text-2xl leading-tight font-extrabold text-slate-800 sm:text-3xl">
                            Confidence in the partners behind your brand.
                        </h2>
                        <p class="mt-4 text-sm leading-relaxed text-slate-600">
                            We continuously seek innovative and practical opportunities to enhance energy efficiency, optimise resource utilisation and reduce our environmental footprint. Through sustainable practices and operational improvements, we create long-term value for both our business and stakeholders.
                        </p>
                        <p class="mt-3 text-sm leading-relaxed text-slate-500">
                            The certifications and compliance standards we have achieved provide a structured framework for measuring performance, tracking progress and setting ambitious goals.
                        </p>
                        <div class="mt-6">
                            <x-button :href="route('contact')" variant="primary" size="md">
                                Contact Us
                                <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                            </x-button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Strengths --}}
    <section id="factory" class="section scroll-mt-24 bg-white">
        <div class="shell">
            <div class="reveal reveal-up relative overflow-hidden rounded-2xl border border-brand-900/10 bg-brand-950">
                <img
                    src="{{ asset('images/about/factory.jpg') }}"
                    alt=""
                    loading="lazy"
                    class="absolute inset-0 h-full w-full object-cover"
                >
                <div class="absolute inset-0 bg-brand-950/82"></div>

                <div class="relative p-6 sm:p-8 lg:p-10">
                    <h2 class="text-center text-2xl font-extrabold text-white sm:text-3xl">PS Fashion Avenue BD Strengths</h2>

                    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($strengths as $strength)
                            <div class="gold-card group p-5 text-center" style="--reveal-delay: {{ ($loop->index % 3) * 70 }}ms">
                                <x-icon :name="$strength['icon']" class="mx-auto h-8 w-8 text-brand-950/80" />
                                <h3 class="mt-3 text-lg leading-tight font-bold text-brand-950">{{ $strength['title'] }}</h3>
                                <p class="mt-1.5 text-xs leading-relaxed text-brand-950/70">{{ $strength['description'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Connect --}}
    <section class="section bg-white">
        <div class="shell grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
            <div class="reveal reveal-left">
                <div class="laptop mx-auto max-w-md">
                    <div class="laptop-screen">
                        <div class="relative">
                            <img
                                src="{{ asset($connect['image']) }}"
                                alt="PS Fashion Connect lookbook"
                                loading="lazy"
                                class="aspect-[16/10] w-full object-cover"
                            >
                            <span class="absolute inset-0 grid place-items-center bg-brand-950/35 text-xl font-extrabold tracking-[0.35em] text-white sm:text-2xl">
                                CONNECT
                            </span>
                        </div>
                    </div>
                    <div class="laptop-base"></div>
                </div>
            </div>

            <div class="reveal reveal-right">
                <h2 class="text-2xl leading-tight font-extrabold text-slate-800 sm:text-3xl">
                    {{ $connect['title'] }}
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    {{ $connect['description'] }}
                </p>
                <div class="mt-6 flex flex-wrap items-center gap-4">
                    <x-button :href="route('contact')" variant="green" size="lg">
                        Contact us
                        <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                    </x-button>
                    <a href="mailto:{{ config('site.email') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-800">
                        or email {{ config('site.email') }}
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
