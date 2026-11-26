@extends('layouts.app')

@section('title', 'Products & Capabilities | '.config('site.name'))
@section('meta_description', 'Explore the product categories sourced and developed by PS Fashion Avenue BD: knitwear, woven, denim, outerwear, activewear, kidswear, workwear and accessories.')

@section('content')
    @php
        $products = config('site.products');
        $capabilities = config('site.capabilities');
        $certifications = config('site.certifications');
    @endphp

    <x-page-hero
        title="Every category your collection needs."
        eyebrow="Products & capabilities"
        current="Products"
        subtitle="From everyday jersey to technical outerwear, we source and develop across the categories that matter - with one consistent quality standard."
        image="images/hero/hero-2.jpg"
    />

    {{-- Category quick nav --}}
    <section class="border-b border-brand-100 bg-white">
        <div class="shell">
            <div class="no-scrollbar flex gap-2 overflow-x-auto py-4">
                @foreach ($products as $product)
                    <a
                        href="#{{ $product['slug'] }}"
                        class="inline-flex shrink-0 items-center gap-2 rounded-full border border-brand-200 px-4 py-2 text-xs font-semibold text-slate-600 transition hover:border-brand-600 hover:bg-brand-700 hover:text-white"
                    >
                        <x-icon :name="$product['icon']" class="h-4 w-4 text-brand-600" />
                        {{ $product['name'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section bg-white">
        <div class="shell">
            <div class="reveal reveal-up max-w-2xl">
                <span class="eyebrow">Our portfolio</span>
                <h2 class="mt-3 text-2xl leading-tight font-extrabold text-slate-800 sm:text-3xl lg:text-[2.1rem]">Eight categories. One reliable partner.</h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">
                    Our broad portfolio leaves hardly any wish unfulfilled. From functional clothing to workwear and lifestyle essentials, we develop, source and deliver with one consistent standard.
                </p>
            </div>

            <div class="mt-12 space-y-12 sm:space-y-16">
                @foreach ($products as $product)
                    <div id="{{ $product['slug'] }}" class="scroll-mt-24 grid items-center gap-8 lg:grid-cols-2 lg:gap-14">
                        <div class="reveal {{ $loop->even ? 'reveal-right lg:order-2' : 'reveal-left' }}">
                            <div class="card-outline overflow-hidden">
                                <div class="zoom-media aspect-[4/3] overflow-hidden">
                                    <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }} sourced by {{ config('site.name') }}" loading="lazy" class="h-full w-full object-cover">
                                </div>
                            </div>
                        </div>

                        <div class="reveal {{ $loop->even ? 'reveal-left lg:order-1' : 'reveal-right' }}">
                            <span class="inline-flex items-center gap-2 rounded-full bg-brand-50 px-3 py-1 text-[0.64rem] font-semibold tracking-[0.16em] text-brand-600 uppercase">
                                <x-icon :name="$product['icon']" class="h-3.5 w-3.5" />
                                Product category
                            </span>
                            <h3 class="mt-4 text-2xl leading-tight font-extrabold text-slate-800 sm:text-3xl">{{ $product['name'] }}</h3>
                            <p class="mt-4 max-w-xl text-sm leading-relaxed text-slate-600">{{ $product['summary'] }}</p>

                            @if (! empty($product['children']))
                                <div class="mt-5 flex flex-wrap gap-2">
                                    @foreach ($product['children'] as $child)
                                        <span class="rounded-full border border-brand-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-600">{{ $child }}</span>
                                    @endforeach
                                </div>
                            @endif

                            @if (! empty($product['highlights']))
                                <ul class="mt-5 grid gap-2.5 sm:grid-cols-2">
                                    @foreach ($product['highlights'] as $highlight)
                                        <li class="flex items-start gap-2 text-sm text-slate-600">
                                            <span class="mt-0.5 grid h-4.5 w-4.5 shrink-0 place-items-center rounded-full bg-gold-100 text-gold-600">
                                                <x-icon name="check" class="h-3 w-3" />
                                            </span>
                                            {{ $highlight }}
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            <div class="mt-7 flex flex-wrap gap-3">
                                <x-button :href="route('contact')" variant="primary" size="md">
                                    Request a quote
                                    <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                                </x-button>
                                <x-button :href="route('sustainability')" variant="outline" size="md">Sustainability</x-button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Capabilities --}}
    <section class="section bg-brand-50/40">
        <div class="shell">
            <div class="reveal reveal-up max-w-2xl">
                <span class="eyebrow">Eligible capabilities</span>
                <h2 class="mt-3 text-2xl leading-tight font-extrabold text-slate-800 sm:text-3xl">What we bring to your programme.</h2>
            </div>

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($capabilities as $capability)
                    <div class="card-outline reveal reveal-up group p-6" style="--reveal-delay: {{ ($loop->index % 3) * 70 }}ms">
                        <span class="grid h-12 w-12 place-items-center rounded-xl bg-gold-100 text-gold-600 transition group-hover:bg-gold-400 group-hover:text-brand-950">
                            <x-icon :name="$capability['icon']" class="h-6 w-6" />
                        </span>
                        <h3 class="mt-5 text-lg font-bold text-slate-800">{{ $capability['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ $capability['description'] }}</p>
                    </div>
                @endforeach

                <div class="reveal reveal-up flex flex-col justify-between rounded-xl bg-brand-700 p-6 text-white">
                    <span class="grid h-12 w-12 place-items-center rounded-xl bg-white/15 text-gold-300">
                        <x-icon name="sparkles" class="h-6 w-6" />
                    </span>
                    <div class="mt-8">
                        <h3 class="text-lg font-bold">Need something else?</h3>
                        <p class="mt-2 text-sm leading-relaxed text-white/70">Custom development, private label and full-package programmes - built around your brief.</p>
                        <a href="{{ route('contact') }}" class="link-underline mt-4 inline-flex text-sm font-semibold text-gold-300">Talk to our team</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Certifications --}}
    <section class="section bg-white">
        <div class="shell">
            <div class="reveal reveal-up rounded-2xl border border-brand-100 bg-brand-50 p-6 sm:p-8 lg:p-10">
                <div class="grid gap-8 lg:grid-cols-[1fr_1.4fr] lg:items-center lg:gap-10">
                    <div>
                        <span class="eyebrow">Certified supply chain</span>
                        <h2 class="mt-3 text-2xl font-extrabold text-slate-800 sm:text-3xl">Standards we work with</h2>
                        <p class="mt-4 text-sm leading-relaxed text-slate-600">Partner facilities audited and aligned with globally recognised textile and social standards.</p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                        @foreach ($certifications as $certification)
                            <div class="cert-badge">
                                <span class="grid h-9 w-9 place-items-center rounded-full bg-brand-50 text-brand-600">
                                    <x-icon name="shield" class="h-4.5 w-4.5" />
                                </span>
                                <p class="mt-2 text-sm font-extrabold text-brand-700">{{ $certification['short'] }}</p>
                            </div>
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
