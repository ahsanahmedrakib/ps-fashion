@extends('layouts.app')

@section('title', 'Director\'s Message | '.config('site.name'))
@section('meta_description', 'A message from the Director of PS Fashion Avenue BD on vendor selection, capacity planning, compliance and accountable delivery.')

@section('content')
    @php
        $focus = [
            ['factory', 'Vendor network', 'Factories are visited, audited and matched to the product, volume and price point before we commit.'],
            ['layers', 'Capacity planning', 'We plan capacity around your calendar so lines are booked for your order, not promised at the last minute.'],
            ['truck', 'Delivery discipline', 'Milestones are tracked from sample to shipment, with problems raised early and owned by name.'],
        ];
    @endphp

    <x-page-hero
        title="A note from our Director."
        eyebrow="Director's message"
        current="Director's Message"
        parent="About Us"
        :parent-href="route('about')"
        subtitle="On the operations behind every promise - the factory, the capacity and the people who deliver your order."
        image="images/office/office-10.jpeg"
    />

    {{-- Letter --}}
    <section class="section paper-texture">
        <div class="shell grid gap-12 lg:grid-cols-[0.8fr_1.2fr] lg:gap-16">
            <div class="reveal reveal-left">
                <div class="relative overflow-hidden rounded-sm">
                    <img src="{{ asset('images/team/md-ataur-rahman-mostak-director.png') }}" alt="Md Ataur Rahman Mostak, Director of PS Fashion Avenue BD" loading="lazy" class="aspect-4/5 w-full object-cover object-top">
                    <div class="absolute inset-0 bg-linear-to-t from-brand-950/50 to-transparent"></div>
                </div>
                <div class="mt-5 rounded-sm border border-line bg-cream p-5">
                    <p class="font-display text-2xl text-ink">Md Ataur Rahman Mostak</p>
                    <p class="mt-1 text-[0.64rem] font-bold tracking-[0.14em] text-gold-600 uppercase">Director · Dhaka, Bangladesh</p>
                    <p class="mt-3 text-xs leading-relaxed text-slate-500">
                        Operations, vendor network and capacity planning - making sure the right factory is ready when your order is.
                    </p>
                </div>
            </div>

            <div class="reveal reveal-right">
                <span class="eyebrow">The message</span>
                <span class="mt-6 block font-display text-6xl leading-none text-gold-400">&ldquo;</span>
                <blockquote class="mt-2 font-display text-2xl leading-snug text-ink sm:text-3xl">
                    The right factory, with the right capacity, at the right moment - that is what operations must deliver.
                </blockquote>

                <div class="mt-7 space-y-4 text-sm leading-relaxed text-slate-500 sm:text-base">
                    <p>
                        Every order we accept is a promise about quality, timing and the price we quoted. My role is to make sure the operations behind that promise are real: the factory, the capacity and the people who will actually run the line.
                    </p>
                    <p>
                        We keep a close, first-hand view of our vendor network. Factories are visited, audited and matched to the product and volume in front of us - not chosen from a list. When capacity is tight or a detail changes, we would rather raise it early than let it surprise you at shipment.
                    </p>
                    <p>
                        Compliance sits alongside delivery. We work with factories that can evidence safe conditions, fair treatment and responsible practices, because a good price is never a good deal if it comes at someone else's cost.
                    </p>
                    <p>
                        From the first sample to the final inspection, my team stays accountable for what happens on the floor. If you want a partner who tells you the truth about capacity and delivery, we should talk.
                    </p>
                </div>

                <div class="mt-8 flex items-center gap-3 border-t border-line pt-6">
                    <span class="grid h-12 w-12 place-items-center rounded-full bg-brand-900 font-display text-sm text-gold-300">AM</span>
                    <div>
                        <p class="text-sm font-bold text-brand-800">Md Ataur Rahman Mostak</p>
                        <p class="text-[0.66rem] font-semibold tracking-[0.12em] text-slate-400 uppercase">Director · {{ config('site.name') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Focus --}}
    <section class="section bg-cream">
        <div class="shell">
            <div class="reveal reveal-up max-w-2xl">
                <span class="eyebrow">What I focus on</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                    Operations you can hold us to.
                </h2>
            </div>

            <div class="mt-10 grid gap-5 md:grid-cols-3">
                @foreach ($focus as [$icon, $title, $description])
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
        title="Put experienced operations behind your next order."
        description="Share your product and calendar. We will come back with the right factory, honest capacity and a delivery plan we can stand behind."
        primaryLabel="Contact our team"
        secondaryLabel="Meet our management"
        :secondaryHref="route('about.management')"
    />
@endsection
