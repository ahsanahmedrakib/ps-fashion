@extends('layouts.app')

@section('title', 'About Us | '.config('site.name'))
@section('meta_description', 'Learn about PS Fashion Avenue BD, a Bangladesh-based garments buying house with a vetted factory network, in-house design and end-to-end sourcing.')

@section('content')
    @php
        $services = config('site.services');
        $process = config('site.process');
        $capabilities = config('site.capabilities');
        $values = config('site.values');
        $certifications = config('site.certifications');
    @endphp

    <x-page-hero
        title="Sustainability Through Ethical Excellence"
        eyebrow="About PS Fashion"
        current="About us"
        subtitle="A Bangladesh-based garments buying house built on flexibility, compliance and long-term partnerships with the world's fashion brands."
        image="images/hero/hero-3.jpg"
    />

    {{-- Story --}}
    <section id="story" class="section scroll-mt-24 bg-white">
        <div class="shell grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
            <div class="reveal reveal-left relative">
                <div class="absolute -top-4 -left-4 h-24 w-24 rounded-xl border-2 border-gold-400/40"></div>
                <div class="relative grid grid-cols-2 gap-3">
                    <div class="col-span-2 overflow-hidden rounded-xl border border-brand-200 bg-white p-1.5 shadow-sm">
                        <img src="{{ asset('images/about/factory.jpg') }}" alt="Sewing floor at a partner factory" loading="lazy" class="aspect-[16/9] w-full rounded-lg object-cover">
                    </div>
                    <div class="overflow-hidden rounded-xl border border-brand-200 bg-white p-1.5 shadow-sm">
                        <img src="{{ asset('images/about/team.jpg') }}" alt="The PS Fashion Avenue team" loading="lazy" class="aspect-square w-full rounded-lg object-cover">
                    </div>
                    <div class="flex flex-col justify-center rounded-xl bg-brand-700 p-5 text-white">
                        <p class="text-3xl font-extrabold">{{ date('Y') - config('site.founded') }}+</p>
                        <p class="mt-1 text-[0.66rem] font-semibold tracking-[0.16em] text-brand-100 uppercase">Years of sourcing</p>
                        <p class="mt-3 text-xs leading-relaxed text-white/70">A family business with a hands-on approach.</p>
                    </div>
                </div>
            </div>

            <div class="reveal reveal-right rounded-xl border border-brand-300/80 bg-white p-7 shadow-sm sm:p-9">
                <span class="eyebrow">Our story</span>
                <h2 class="mt-3 text-2xl leading-tight font-extrabold text-slate-800 sm:text-3xl">
                    Tradition, flexibility and a hands-on approach.
                </h2>
                <p class="mt-5 text-sm leading-relaxed text-slate-600">
                    From a small sourcing office, our family business has grown into an export-ready buying house. Our strength lies in developing tailor-made solutions for each customer - combining a vetted factory network with decades of combined experience in apparel manufacturing, quality and logistics.
                </p>
                <p class="mt-4 text-sm leading-relaxed text-slate-500">
                    We see ourselves as an efficient, reliable partner at our customers' side. Every programme is treated as a long-term relationship: honest communication, consistent quality and a willingness to adapt quickly.
                </p>

                <blockquote class="mt-6 border-l-2 border-gold-400 pl-5">
                    <p class="text-base font-semibold text-slate-800 italic">“{{ config('site.tagline') }}”</p>
                    <footer class="mt-2 text-[0.68rem] font-semibold tracking-[0.16em] text-gold-600 uppercase">The PS Fashion team</footer>
                </blockquote>

                <div class="mt-7 flex flex-wrap gap-3">
                    <x-button :href="route('products')" variant="primary" size="md">
                        Explore our products
                        <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                    </x-button>
                    <x-button :href="route('contact')" variant="outline" size="md">Talk to us</x-button>
                </div>
            </div>
        </div>
    </section>

    {{-- Values --}}
    <section id="values" class="section scroll-mt-24 bg-brand-50/40">
        <div class="shell">
            <div class="reveal reveal-up mx-auto max-w-2xl text-center">
                <span class="eyebrow justify-center">Defined by values</span>
                <h2 class="mt-3 text-2xl leading-tight font-extrabold text-slate-800 sm:text-3xl">The principles behind every order.</h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">Six values that shape how we source, communicate and deliver - every single day.</p>
            </div>

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($values as $value)
                    <div class="card-outline reveal reveal-up group p-6" style="--reveal-delay: {{ ($loop->index % 3) * 70 }}ms">
                        <span class="grid h-12 w-12 place-items-center rounded-xl bg-gold-100 text-gold-600 transition group-hover:bg-gold-400 group-hover:text-brand-950">
                            <x-icon :name="$value['icon']" class="h-6 w-6" />
                        </span>
                        <h3 class="mt-5 text-lg font-bold text-slate-800">{{ $value['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ $value['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Capabilities --}}
    <section class="section bg-white">
        <div class="shell">
            <div class="reveal reveal-up photo-panel">
                <img src="{{ asset('images/capabilities/production.jpg') }}" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-brand-950/96 via-brand-950/88 to-brand-900/70"></div>

                <div class="relative p-6 sm:p-8 lg:p-10">
                    <span class="eyebrow eyebrow-light">Eligible capabilities</span>
                    <h2 class="mt-3 text-2xl font-extrabold text-white sm:text-3xl">A complete sourcing partner, under one roof.</h2>
                    <p class="mt-3 max-w-2xl text-sm leading-relaxed text-white/75">
                        With strong design expertise, industry experience and advanced technology, we help the global fashion industry meet evolving consumer trends.
                    </p>

                    <div class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($capabilities as $capability)
                            <div class="gold-card flex items-center gap-4 p-5">
                                <x-icon :name="$capability['icon']" class="h-8 w-8 shrink-0 text-brand-950/80" />
                                <div>
                                    <h3 class="text-lg leading-tight font-bold text-brand-950">{{ $capability['title'] }}</h3>
                                    <p class="mt-1 text-xs leading-relaxed text-brand-950/70">{{ $capability['description'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Services --}}
    <section id="partners" class="section scroll-mt-24 bg-brand-50/40">
        <div class="shell">
            <div class="reveal reveal-up mx-auto max-w-2xl text-center">
                <span class="eyebrow justify-center">What we do</span>
                <h2 class="mt-3 text-2xl leading-tight font-extrabold text-slate-800 sm:text-3xl">Our services include</h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">One partner for the details that make a programme work - from the first material conversation to the final delivery.</p>
            </div>

            <div class="mt-10 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($services as $service)
                    <div class="reveal reveal-up flex items-start gap-3 rounded-lg border border-brand-200 bg-white p-4 transition hover:border-brand-400 hover:shadow-sm" style="--reveal-delay: {{ ($loop->index % 3) * 60 }}ms">
                        <span class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-full bg-brand-700 text-white">
                            <x-icon name="check" class="h-3.5 w-3.5" />
                        </span>
                        <span class="text-sm leading-relaxed text-slate-600">{{ $service }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Process --}}
    <section class="section bg-white">
        <div class="shell">
            <div class="reveal reveal-up mx-auto max-w-2xl text-center">
                <span class="eyebrow justify-center">How we work</span>
                <h2 class="mt-3 text-2xl leading-tight font-extrabold text-slate-800 sm:text-3xl">A clear path from idea to delivery.</h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">A simple, transparent process with clear milestones - and a named contact at every stage.</p>
            </div>

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                @foreach ($process as $step)
                    <div class="reveal reveal-up card-outline p-5 text-center" style="--reveal-delay: {{ $loop->index * 70 }}ms">
                        <span class="mx-auto grid h-11 w-11 place-items-center rounded-full bg-brand-700 text-sm font-extrabold text-white">
                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <h3 class="mt-4 text-base font-bold text-slate-800">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-xs leading-relaxed text-slate-500">{{ $step['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Certifications --}}
    <section id="certifications" class="section scroll-mt-24 bg-white">
        <div class="shell">
            <div class="reveal reveal-up rounded-2xl border border-brand-100 bg-brand-50 p-6 sm:p-8 lg:p-10">
                <div class="grid gap-8 lg:grid-cols-[1.05fr_1fr] lg:items-center lg:gap-10">
                    <div>
                        <span class="eyebrow">Certifications</span>
                        <h2 class="mt-3 text-2xl leading-tight font-extrabold text-slate-800 sm:text-3xl">Teaming up with trusted certifiers.</h2>
                        <p class="mt-4 text-sm leading-relaxed text-slate-600">
                            The certifications we work towards for our supply base, products and practices give you confidence in the partners behind your brand.
                        </p>
                        <div class="mt-6">
                            <x-button :href="route('contact')" variant="primary" size="md">
                                Talk to our team
                                <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                            </x-button>
                        </div>
                    </div>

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
                </div>
            </div>
        </div>
    </section>

    <x-cta
        title="Let us build your next collection."
        description="Whether you need a full programme or a single category, our team is ready to talk through options, timelines and pricing."
    />
@endsection
