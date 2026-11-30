@extends('layouts.app')

@section('title', 'Vision & Mission | '.config('site.name'))
@section('meta_description', 'Our vision is to make apparel sourcing feel human again - combining design sensitivity, technical discipline and honest communication for global fashion brands.')

@section('content')
    @php
        $commitments = [
            ['quote', 'Tell the truth about timelines', 'We would rather give an honest date and hold it than promise speed we cannot deliver. Clear T&A plans keep everyone aligned.'],
            ['handshake', 'Protect the partnership', 'Long-term relationships matter more than a single order. We price fairly, communicate early and solve problems with you.'],
            ['shield', 'Choose responsible vendors', 'Every partner is vetted for social, technical and environmental standards before your programme is placed.'],
            ['sparkles', 'Bring design sensitivity', 'Sourcing is not just administration. We understand product, fit and the details that make a collection feel considered.'],
        ];

        $goals = config('site.sustainability_goals');
    @endphp

    <x-page-hero
        title="Sourcing with a human standard."
        eyebrow="Vision & mission"
        current="Vision"
        parent="About Us"
        :parent-href="route('about')"
        subtitle="We want to be the buying office brands call when they need clarity, candour and a partner who treats their product like their own."
        image="images/capabilities/design.jpg"
    />

    {{-- Vision and mission --}}
    <section class="section paper-texture">
        <div class="shell">
            <div class="reveal reveal-up mx-auto max-w-2xl text-center">
                <span class="eyebrow justify-center">Why we exist</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl lg:text-[2.9rem]">
                    To make sourcing feel human again.
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">
                    Behind every purchase order is a brand team with deadlines, margins and a reputation to protect. Our job is to make that pressure easier to carry.
                </p>
            </div>

            <div class="mt-12 grid gap-5 lg:grid-cols-2">
                <div class="reveal reveal-up rounded-xl border border-line bg-cream p-7 sm:p-9">
                    <span class="grid h-11 w-11 place-items-center rounded-full bg-white text-gold-600 shadow-sm">
                        <x-icon name="target" class="h-5 w-5" />
                    </span>
                    <h3 class="mt-5 font-display text-2xl font-medium text-ink">Our vision</h3>
                    <p class="mt-3 text-sm leading-relaxed text-slate-500">
                        To be the most trusted buying office for brands that value quality, transparency and responsible production - known for solving problems quietly and delivering on every promise.
                    </p>
                </div>

                <div class="reveal reveal-up rounded-xl border border-line bg-brand-950 p-7 text-white sm:p-9" style="--reveal-delay: 80ms">
                    <span class="grid h-11 w-11 place-items-center rounded-full bg-gold-400/15 text-gold-300">
                        <x-icon name="handshake" class="h-5 w-5" />
                    </span>
                    <h3 class="mt-5 font-display text-2xl font-medium text-white">Our mission</h3>
                    <p class="mt-3 text-sm leading-relaxed text-white/55">
                        To give every client the confidence of a local team on the ground in Bangladesh - combining design sensitivity, technical discipline and honest communication in everything we do.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Commitments --}}
    <section class="section bg-cream">
        <div class="shell">
            <div class="reveal reveal-up max-w-2xl">
                <span class="eyebrow">What it means in practice</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                    Four commitments behind every order.
                </h2>
            </div>

            <div class="mt-10 grid gap-px overflow-hidden rounded-xl border border-line bg-line sm:grid-cols-2">
                @foreach ($commitments as [$icon, $title, $description])
                    <div class="reveal reveal-up bg-cream p-7 transition hover:bg-white" style="--reveal-delay: {{ ($loop->index % 2) * 60 }}ms">
                        <span class="grid h-10 w-10 place-items-center rounded-full bg-white text-gold-600 shadow-sm">
                            <x-icon :name="$icon" class="h-5 w-5" />
                        </span>
                        <h3 class="mt-5 font-display text-xl font-medium text-ink">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ $description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Goals --}}
    <section class="relative overflow-hidden bg-brand-950">
        <div class="pointer-events-none absolute inset-0 pattern-grid opacity-60"></div>
        <div class="shell relative section">
            <div class="reveal reveal-up mx-auto max-w-2xl text-center">
                <span class="eyebrow eyebrow-light justify-center">Looking ahead</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-white sm:text-4xl">
                    Growth we can measure responsibly.
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-white/55">
                    We set ourselves targets that go beyond volume - because a bigger buying house is only worthwhile if it is also a better one.
                </p>
            </div>

            <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($goals as $goal)
                    <div class="reveal reveal-up rounded-xl border border-white/10 bg-white/[0.03] p-6 text-center" style="--reveal-delay: {{ $loop->index * 60 }}ms">
                        <p class="font-display text-4xl leading-none text-gold-300">{{ $goal['value'] }}{{ $goal['suffix'] }}</p>
                        <p class="mt-3 text-xs leading-relaxed text-white/55">{{ $goal['label'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-10 text-center">
                <x-button :href="route('sustainability')" variant="ghost-light" size="md">
                    Our sustainability approach
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </x-button>
            </div>
        </div>
    </section>

    <div class="pt-16 sm:pt-20 lg:pt-24">
        <x-cta
            title="A shared standard, from the first call."
            description="If our way of working sounds like the partner your brand needs, let us walk you through how a programme would run."
            primaryLabel="Talk to our team"
            secondaryLabel="Read our profile"
            :secondaryHref="route('about.profile')"
        />
    </div>
@endsection
