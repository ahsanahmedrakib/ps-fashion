@extends('layouts.app')

@section('title', 'Chairman\'s Message | '.config('site.name'))
@section('meta_description', 'A message from the Chairman of PS Fashion Avenue BD on integrity, teamwork, creativity, sustainability and responsible apparel sourcing.')

@section('content')
    @php
        $values = [
            ['shield', 'Integrity', 'We say what is true and hold to it - in our pricing, our timelines and the partners we recommend.'],
            ['users', 'Teamwork', 'Merchandising, design, quality and logistics work as one team around your programme.'],
            ['lightbulb', 'Creativity', 'We look for smarter ways to develop product, solve problems and add value to every order.'],
        ];
    @endphp

    <x-page-hero
        title="A note from our Chairman."
        eyebrow="Chairman's message"
        current="Chairman's Message"
        parent="About Us"
        :parent-href="route('about')"
        subtitle="On the values that guide PS Fashion Avenue BD, and the responsibility we carry to our clients, our people and the planet."
        image="images/office/office-1.jpeg"
    />

    {{-- Letter --}}
    <section class="section paper-texture">
        <div class="shell grid gap-12 lg:grid-cols-[0.8fr_1.2fr] lg:gap-16">
            <div class="reveal reveal-left">
                <div class="relative overflow-hidden rounded-sm">
                    <img src="{{ asset('images/team/nondita-saha-chairman.jpeg') }}" alt="Nondita Saha, Chairman of PS Fashion Avenue BD" loading="lazy" class="aspect-4/5 w-full object-cover object-top">
                    <div class="absolute inset-0 bg-linear-to-t from-brand-950/50 to-transparent"></div>
                </div>
                <div class="mt-5 rounded-sm border border-line bg-cream p-5">
                    <p class="font-display text-2xl text-ink">Nondita Saha</p>
                    <p class="mt-1 text-[0.64rem] font-bold tracking-[0.14em] text-gold-600 uppercase">Chairman · Dhaka, Bangladesh</p>
                    <p class="mt-3 text-xs leading-relaxed text-slate-500">
                        Long-term stewardship of the group, and of the trust our clients and partners place in us.
                    </p>
                </div>
            </div>

            <div class="reveal reveal-right">
                <span class="eyebrow">The message</span>
                <span class="mt-6 block font-display text-6xl leading-none text-gold-400">&ldquo;</span>
                <blockquote class="mt-2 font-display text-2xl leading-snug text-ink sm:text-3xl">
                    Our role is not just about sourcing apparel; it's about understanding your unique requirements and exceeding your expectations.
                </blockquote>

                <div class="mt-7 space-y-4 text-sm leading-relaxed text-slate-500 sm:text-base">
                    <p>
                        At PS FASHION AVENUE BD, we are guided by our core values: integrity, teamwork, and creativity. These principles inspire us to deliver innovative solutions and build meaningful partnerships with our clients.
                    </p>
                    <p>
                        We are deeply committed to sustainability and ethical practices, partnering with green-certified factories to ensure compliance with global standards. These allow us to contribute to a more responsible fashion industry while meeting the needs of our clients.
                    </p>
                    <p>
                        Our role is not just about sourcing apparel; it's about understanding your unique requirements and exceeding your expectations.
                    </p>
                    <p>
                        Together, let's shape the future of apparel sourcing and create extraordinary success for your business.
                    </p>
                </div>

                <div class="mt-8 flex items-center gap-3 border-t border-line pt-6">
                    <span class="grid h-12 w-12 place-items-center rounded-full bg-brand-900 font-display text-sm text-gold-300">NS</span>
                    <div>
                        <p class="text-sm font-bold text-brand-800">Nondita Saha</p>
                        <p class="text-[0.66rem] font-semibold tracking-[0.12em] text-slate-400 uppercase">Chairman · {{ config('site.name') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Values --}}
    <section class="section bg-cream">
        <div class="shell">
            <div class="reveal reveal-up max-w-2xl">
                <span class="eyebrow">Our core values</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                    The principles behind every decision.
                </h2>
            </div>

            <div class="mt-10 grid gap-5 md:grid-cols-3">
                @foreach ($values as [$icon, $title, $description])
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
        title="Let's shape the future of apparel sourcing."
        description="Tell us what you are planning for the season. You will get a direct answer, a practical next step and a team that listens."
        primaryLabel="Contact our team"
        secondaryLabel="Meet our management"
        :secondaryHref="route('about.management')"
    />
@endsection
