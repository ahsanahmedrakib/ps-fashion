@extends('layouts.app')

@section('title', 'Sustainability | '.config('site.name'))
@section('meta_description', 'Discover how PS Fashion Avenue BD works towards responsible sourcing, ethical factories, lower-impact materials and a smaller environmental footprint.')

@section('content')
    @php
        $pillars = config('site.pillars');
        $goals = config('site.sustainability_goals');
        $balance = config('site.balance');
        $certifications = config('site.certifications');
    @endphp

    <x-page-hero
        title="Sustainability is not a feature. It is the foundation."
        eyebrow="People · Planet · Performance"
        current="Sustainability"
        subtitle="We are committed to ethical practices across every part of our operations - reducing our footprint through eco-friendly materials and responsible manufacturing."
        image="images/sustainability/planet.jpg"
    />

    {{-- Commitment --}}
    <section class="section bg-white">
        <div class="shell">
            <div class="reveal reveal-up mx-auto max-w-2xl text-center">
                <span class="eyebrow justify-center">Our commitment</span>
                <h2 class="mt-3 text-2xl leading-tight font-extrabold text-slate-800 sm:text-3xl">Responsible growth, built into every order.</h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">
                    PS Fashion Avenue BD is committed to sustainability and ethical practices across all aspects of its operations. We strive to reduce our environmental footprint by utilising eco-friendly materials and implementing responsible manufacturing practices throughout our supply chain.
                </p>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($pillars as $pillar)
                    <div class="card-outline reveal reveal-up" style="--reveal-delay: {{ $loop->index * 80 }}ms">
                        <div class="zoom-media aspect-[16/10] overflow-hidden">
                            <img src="{{ asset($pillar['image']) }}" alt="{{ $pillar['title'] }}" loading="lazy" class="h-full w-full object-cover">
                        </div>
                        <div class="p-5 text-center">
                            <h3 class="card-title">{{ $pillar['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ $pillar['description'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Goals --}}
    <section class="section bg-brand-50/50">
        <div class="shell">
            <div class="reveal reveal-up mx-auto max-w-2xl text-center">
                <span class="eyebrow justify-center">Our goals</span>
                <h2 class="mt-3 text-2xl leading-tight font-extrabold text-slate-800 sm:text-3xl">Measurable progress, not just promises.</h2>
            </div>

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($goals as $goal)
                    <div class="stat-card reveal reveal-up" style="--reveal-delay: {{ $loop->index * 80 }}ms">
                        <p class="counter text-4xl font-extrabold text-slate-800" data-counter="{{ $goal['value'] }}" data-suffix="{{ $goal['suffix'] }}">{{ $goal['value'] }}{{ $goal['suffix'] }}</p>
                        <p class="mt-2 text-sm text-slate-500">{{ $goal['label'] }}</p>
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
                    <span class="eyebrow">Balance performance &amp; sustainability</span>
                    <h2 class="mt-3 text-2xl leading-tight font-extrabold text-slate-800 sm:text-3xl lg:text-[2.1rem]">High-quality garments, made responsibly.</h2>
                </div>
                <p class="reveal reveal-right text-sm leading-relaxed text-slate-500 sm:text-base">We combine comfort, style and durability with a supply chain that respects people and the planet.</p>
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

    {{-- Accreditations --}}
    <section id="certifications" class="section scroll-mt-24 bg-white">
        <div class="shell">
            <div class="reveal reveal-up rounded-2xl border border-brand-100 bg-brand-50 p-6 sm:p-8 lg:p-10">
                <div class="grid gap-8 lg:grid-cols-2 lg:items-center lg:gap-10">
                    <div>
                        <span class="eyebrow">Our accreditations</span>
                        <h2 class="mt-3 text-2xl leading-tight font-extrabold text-slate-800 sm:text-3xl">Confidence in the partners behind your brand.</h2>
                        <p class="mt-4 text-sm leading-relaxed text-slate-600">
                            We continuously seek innovative and practical opportunities to enhance energy efficiency, optimise resource utilisation and reduce our environmental footprint. The certifications we pursue provide a structured framework for measuring performance and setting ambitious sustainability goals.
                        </p>
                        <p class="mt-3 text-sm leading-relaxed text-slate-500">These initiatives strengthen our commitment to responsible manufacturing and continuous improvement across all aspects of our operations.</p>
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
