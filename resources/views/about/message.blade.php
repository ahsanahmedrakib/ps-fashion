@extends('layouts.app')

@section('title', 'MD\'s Message | '.config('site.name'))
@section('meta_description', 'A personal message from the Managing Director of PS Fashion Avenue BD on honesty, accountability and building long-term apparel sourcing partnerships.')

@section('content')
    @php
        $promises = [
            ['quote', 'We will tell you what is true', 'Timelines, costs and capability - you get a straight answer, even when it is not the easy one.'],
            ['shield', 'We will protect your brand', 'Quality and compliance are not optional extras. They are built into how we select vendors and inspect product.'],
            ['handshake', 'We will stay accountable', 'One named team owns your programme. When something needs solving, you know exactly who to call.'],
        ];
    @endphp

    <x-page-hero
        title="A note from our Managing Director."
        eyebrow="MD's message"
        current="MD's Message"
        parent="About Us"
        :parent-href="route('about')"
        subtitle="On why PS Fashion Avenue BD was founded, and the standard we hold ourselves to every day."
        image="images/office/office-22.jpeg"
    />

    {{-- Letter --}}
    <section class="section paper-texture">
        <div class="shell grid gap-12 lg:grid-cols-[0.8fr_1.2fr] lg:gap-16">
            <div class="reveal reveal-left">
                <div class="relative overflow-hidden rounded-sm">
                    <img src="{{ asset('images/team/proshad-kumar-saha-md.jpeg') }}" alt="Proshad Kumar Saha, Managing Director of PS Fashion Avenue BD" loading="lazy" class="aspect-[4/5] w-full object-cover object-top">
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-950/50 to-transparent"></div>
                </div>
                <div class="mt-5 rounded-sm border border-line bg-cream p-5">
                    <p class="font-display text-2xl text-ink">Proshad Kumar Saha</p>
                    <p class="mt-1 text-[0.64rem] font-bold tracking-[0.14em] text-gold-600 uppercase">Managing Director · Dhaka, Bangladesh</p>
                    <p class="mt-3 text-xs leading-relaxed text-slate-500">
                        A buying house should make the difficult parts of sourcing feel simple. That is the standard we hold ourselves to every day.
                    </p>
                </div>
            </div>

            <div class="reveal reveal-right">
                <span class="eyebrow">The message</span>
                <span class="mt-6 block font-display text-6xl leading-none text-gold-400">&ldquo;</span>
                <blockquote class="mt-2 font-display text-2xl leading-snug text-ink sm:text-3xl">
                    A buying house should make the difficult parts of sourcing feel simple.
                </blockquote>

                <div class="mt-7 space-y-4 text-sm leading-relaxed text-slate-500 sm:text-base">
                    <p>
                        When we started PS Fashion Avenue BD, the market was full of promises. Fast sampling, unbeatable prices, endless capacity. What was harder to find was a partner who would tell the truth when a date slipped or a fabric did not behave.
                    </p>
                    <p>
                        We built this company around that gap. Our clients deserve to know where an order stands, what a change will cost and whether a vendor is genuinely right for the product. Those answers are not always convenient, but they are always necessary.
                    </p>
                    <p>
                        That belief shapes everything: the factories we choose, the way we report on quality and the people we hire. We are not trying to be the biggest buying house in Bangladesh. We are trying to be the one our clients trust with their next season.
                    </p>
                    <p>
                        Thank you for considering us. We would be glad to show you how we work.
                    </p>
                </div>

                <div class="mt-8 flex items-center gap-3 border-t border-line pt-6">
                    <span class="grid h-12 w-12 place-items-center rounded-full bg-brand-900 font-display text-sm text-gold-300">PS</span>
                    <div>
                        <p class="text-sm font-bold text-brand-800">Proshad Kumar Saha</p>
                        <p class="text-[0.66rem] font-semibold tracking-[0.12em] text-slate-400 uppercase">Managing Director · {{ config('site.name') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Promises --}}
    <section class="section bg-cream">
        <div class="shell">
            <div class="reveal reveal-up max-w-2xl">
                <span class="eyebrow">Three promises</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                    What you can expect from us.
                </h2>
            </div>

            <div class="mt-10 grid gap-5 md:grid-cols-3">
                @foreach ($promises as [$icon, $title, $description])
                    <div class="reveal reveal-up rounded-xl border border-line bg-cream p-7" style="--reveal-delay: {{ $loop->index * 70 }}ms">
                        <span class="grid h-11 w-11 place-items-center rounded-full bg-white text-gold-600 shadow-sm">
                            <x-icon :name="$icon" class="h-5 w-5" />
                        </span>
                        <h3 class="mt-5 font-display text-xl font-medium text-ink">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ $description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta
        title="Start with a conversation."
        description="Tell us what you are planning for the season. You will get a direct answer, a practical next step and a team that listens."
        primaryLabel="Contact our team"
        secondaryLabel="Meet our management"
        :secondaryHref="route('about.management')"
    />
@endsection
