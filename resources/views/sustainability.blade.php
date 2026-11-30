@extends('layouts.app')

@section('title', 'Sustainability | '.config('site.name'))
@section('meta_description', 'Discover how PS Fashion Avenue BD works towards responsible sourcing, ethical vendors, lower-impact materials and a smaller environmental footprint.')

@section('content')
    @php
        $pillars = config('site.pillars');
        $goals = config('site.sustainability_goals');
        $certifications = config('site.certifications');
    @endphp

    <x-page-hero
        title="Sustainability is not a feature. It is the foundation."
        eyebrow="People · Planet · Performance"
        current="Sustainability"
        subtitle="We are committed to ethical practice across our operations - reducing our footprint through thoughtful materials and responsible sourcing."
        image="images/sustainability/planet.jpg"
    />

    <section class="section paper-texture">
        <div class="shell">
            <div class="reveal reveal-up mx-auto max-w-3xl text-center">
                <span class="eyebrow justify-center">Our commitment</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl lg:text-[2.9rem]">
                    Responsible growth, built into every order.
                </h2>
                <p class="mt-5 text-sm leading-relaxed text-slate-500 sm:text-base">
                    PS Fashion Avenue BD is committed to sustainability and ethical practice across all aspects of its operations. We strive to reduce our environmental footprint through eco-friendly materials and responsible sourcing throughout our supply chain.
                </p>
            </div>

            <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($pillars as $pillar)
                    <div class="reveal reveal-up group overflow-hidden rounded-xl border border-line bg-cream" style="--reveal-delay: {{ $loop->index * 70 }}ms">
                        <div class="zoom-media aspect-[16/11] overflow-hidden">
                            <img src="{{ asset($pillar['image']) }}" alt="{{ $pillar['title'] }}" loading="lazy" class="h-full w-full object-cover">
                        </div>
                        <div class="p-6">
                            <span class="grid h-9 w-9 place-items-center rounded-full bg-leaf-50 text-leaf-600">
                                <x-icon :name="$pillar['icon']" class="h-4.5 w-4.5" />
                            </span>
                            <h3 class="mt-4 font-display text-xl font-medium text-ink">{{ $pillar['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ $pillar['description'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="relative overflow-hidden bg-brand-950">
        <div class="pointer-events-none absolute inset-0 pattern-grid opacity-60"></div>
        <div class="shell relative section">
            <div class="reveal reveal-up mx-auto max-w-2xl text-center">
                <span class="eyebrow eyebrow-light justify-center">Our goals</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-white sm:text-4xl lg:text-[2.9rem]">
                    Measurable progress, not just promises.
                </h2>
            </div>

            <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($goals as $goal)
                    <div class="reveal reveal-up rounded-xl border border-white/10 bg-white/[0.03] p-7 text-center" style="--reveal-delay: {{ $loop->index * 70 }}ms">
                        <p
                            class="counter font-display text-5xl leading-none text-gold-300"
                            data-counter="{{ $goal['value'] }}"
                            data-suffix="{{ $goal['suffix'] }}"
                        >{{ $goal['value'] }}{{ $goal['suffix'] }}</p>
                        <p class="mt-3 text-sm leading-relaxed text-white/55">{{ $goal['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section bg-cream">
        <div class="shell grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
            <div class="reveal reveal-left">
                <span class="eyebrow">How we make progress</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                    Small decisions, repeated at scale.
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">
                    We focus on the levers a buying house can genuinely influence: the materials we specify, the vendors we choose, the way orders are planned and the honesty of what we report.
                </p>

                <div class="mt-8 space-y-5">
                    @foreach ([
                        ['leaf', 'Material choices', 'Preferring traceable cotton, recycled fibres and lower-impact finishes wherever the brief allows.'],
                        ['droplet', 'Water & chemistry', 'Supporting vendors that invest in responsible dyeing, washing and wastewater treatment.'],
                        ['recycle', 'Less waste', 'Better sampling discipline and digital development to reduce deadstock and physical rounds.'],
                        ['users', 'People', 'Working with vendors that respect worker rights, safety and fair treatment.'],
                    ] as [$icon, $title, $description])
                        <div class="flex gap-4 border-t border-line pt-5">
                            <span class="mt-0.5 grid h-9 w-9 shrink-0 place-items-center rounded-full bg-white text-leaf-600 shadow-sm">
                                <x-icon :name="$icon" class="h-4.5 w-4.5" />
                            </span>
                            <div>
                                <h3 class="font-display text-lg font-medium text-ink">{{ $title }}</h3>
                                <p class="mt-1 text-sm leading-relaxed text-slate-500">{{ $description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="reveal reveal-right">
                <div class="overflow-hidden rounded-sm">
                    <img src="{{ asset('images/sustainability/cotton.jpg') }}" alt="Folded knitwear representing responsible cotton sourcing" loading="lazy" class="aspect-[4/5] w-full object-cover">
                </div>
            </div>
        </div>
    </section>

    <section class="section paper-texture">
        <div class="shell">
            <div class="reveal reveal-up rounded-xl border border-line bg-cream p-6 sm:p-8 lg:p-10">
                <div class="grid gap-8 lg:grid-cols-[1fr_1.3fr] lg:items-center lg:gap-12">
                    <div>
                        <span class="eyebrow">Our accreditations</span>
                        <h2 class="mt-4 font-display text-2xl leading-tight font-medium text-ink sm:text-3xl">Confidence in the partners behind your brand.</h2>
                        <p class="mt-4 text-sm leading-relaxed text-slate-500">
                            The certifications we work towards for our supply base, products and practices give you a structured way to measure performance and keep improving.
                        </p>
                        <div class="mt-6">
                            <x-button :href="route('contact')" variant="primary" size="md">
                                Talk to our team
                                <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                            </x-button>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-2 sm:grid-cols-4 lg:grid-cols-4">
                        @foreach ($certifications as $certification)
                            <div class="cert-badge">
                                <span class="grid h-8 w-8 place-items-center rounded-full bg-paper text-gold-600">
                                    <x-icon name="shield" class="h-4 w-4" />
                                </span>
                                <p class="mt-2 text-xs font-bold text-brand-700">{{ $certification['short'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-cta
        title="Build a collection you can stand behind."
        description="Let us help you source responsibly - without compromising on quality, comfort or style."
        primaryLabel="Start a project"
        secondaryLabel="Browse products"
    />
@endsection
