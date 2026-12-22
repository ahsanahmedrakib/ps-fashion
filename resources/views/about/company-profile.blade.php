@extends('layouts.app')

@section('title', 'Company Profile | '.config('site.name'))
@section('meta_description', 'Learn how PS Fashion Avenue BD grew from a Dhaka buying office into a full-service apparel sourcing partner with in-house design, quality and compliance support.')

@section('content')
    @php
        $stats = config('site.stats');
        $values = collect(config('site.values'))->take(3);

        $milestones = [
            ['2026', 'Founded in Dhaka', 'PS Fashion Avenue BD is established as an apparel buying house headquartered in Uttara, Dhaka.'],
            ['12+', 'Professionals on the team', 'Merchandising, design, quality and compliance specialists with experience from globally renowned brands.'],
            ['100+', 'Manufacturer network', 'More than a hundred reliable manufacturers across knit, woven, sweater, home textile and accessories.'],
            ['7+', 'Global brands served', 'Walmart, Sonae, Peacock, H&M, Zara, Mango and Marks & Spencer, among others.'],
            ['6', 'Product categories', 'Knit garments, woven garments, denim, sweater, home textile and accessories.'],
        ];

        $structure = [
            ['users', 'Merchandising & sourcing', 'Named merchandisers own your programme, negotiate costing and follow every order through production.'],
            ['sparkles', 'Design & development', 'The studio handles trend research, CADs, tech packs, fabric sourcing and fit sessions under one roof.'],
            ['shield', 'Quality & compliance', 'Independent QC and compliance teams inspect product and verify the vendors behind it.'],
        ];
    @endphp

    <x-page-hero
        title="A buying house built for the long term."
        eyebrow="Company profile"
        current="Company Profile"
        parent="About Us"
        :parent-href="route('about')"
        subtitle="From a small Dhaka buying office to a full-service sourcing partner - built slowly, deliberately and around the clients who trust us with their collections."
        image="images/office/office-7.jpeg"
    />

    {{-- Story --}}
    <section class="section paper-texture">
        <div class="shell grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
            <div class="reveal reveal-left relative">
                <div class="overflow-hidden rounded-sm">
                    <img src="{{ asset('images/office/office-8.jpeg') }}" alt="Inside the PS Fashion Avenue office in Dhaka" loading="lazy" class="aspect-4/5 w-full object-cover">
                </div>
                <div class="absolute -right-4 -bottom-4 h-28 w-28 rounded-sm border border-gold-400/50"></div>
                <div class="absolute bottom-6 left-6 rounded-sm bg-brand-950/90 px-4 py-3 text-white backdrop-blur">
                    <p class="font-display text-2xl leading-none text-gold-300">{{ config('site.founded') }}</p>
                    <p class="mt-1 text-[0.58rem] font-bold tracking-[0.14em] text-white/50 uppercase">Sourcing since</p>
                </div>
            </div>

            <div class="reveal reveal-right">
                <span class="eyebrow">Our story</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                    Started small. Stayed close to the work.
                </h2>
                <p class="mt-5 text-sm leading-relaxed text-slate-500 sm:text-base">
                    PS Fashion Avenue BD began with a simple observation: too many good brands were losing time, margin and confidence in the gap between their design room and the factory floor. We built a buying house to close that gap.
                </p>
                <p class="mt-4 text-sm leading-relaxed text-slate-500">
                    Today our team combines merchandising, design, product development, quality and logistics in one office. That integration is deliberate - it means fewer handoffs, faster answers and one accountable partner for the entire programme.
                </p>
                <p class="mt-4 text-sm leading-relaxed text-slate-500">
                    We are not the largest buying house in Bangladesh, and we do not try to be. We would rather be the one that knows your product, answers the phone and tells you the truth.
                </p>

                <div class="mt-7 grid grid-cols-2 gap-4 border-t border-line pt-6">
                    @foreach ($stats as $stat)
                        <div>
                            <p
                                class="counter font-display text-3xl leading-none text-brand-900"
                                data-counter="{{ $stat['value'] }}"
                                data-prefix="{{ $stat['prefix'] }}"
                                data-suffix="{{ $stat['suffix'] }}"
                            >{{ $stat['prefix'] }}{{ $stat['value'] }}{{ $stat['suffix'] }}</p>
                            <p class="mt-1.5 text-[0.62rem] font-semibold tracking-[0.12em] text-slate-400 uppercase">{{ $stat['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Milestones --}}
    <section class="relative overflow-hidden bg-brand-950">
        <div class="pointer-events-none absolute inset-0 pattern-grid opacity-60"></div>
        <div class="shell relative section">
            <div class="reveal reveal-up max-w-2xl">
                <span class="eyebrow eyebrow-light">At a glance</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-white sm:text-4xl">The company behind your programme.</h2>
            </div>

            <div class="mt-12 grid gap-px overflow-hidden rounded-xl border border-white/10 bg-white/10 sm:grid-cols-2 lg:grid-cols-5">
                @foreach ($milestones as $milestone)
                    <div class="reveal reveal-up bg-brand-950 p-6" style="--reveal-delay: {{ $loop->index * 60 }}ms">
                        <p class="font-display text-3xl leading-none text-gold-300">{{ $milestone[0] }}</p>
                        <h3 class="mt-4 font-display text-lg font-medium text-white">{{ $milestone[1] }}</h3>
                        <p class="mt-2 text-xs leading-relaxed text-white/50">{{ $milestone[2] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Structure --}}
    <section class="section bg-cream">
        <div class="shell">
            <div class="reveal reveal-up max-w-2xl">
                <span class="eyebrow">How we are structured</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                    Three teams, one accountable programme.
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">
                    Your account is handled by a cross-functional pod, so decisions do not disappear between departments.
                </p>
            </div>

            <div class="mt-10 grid gap-5 md:grid-cols-3">
                @foreach ($structure as [$icon, $title, $description])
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

    {{-- Values --}}
    <section class="section paper-texture">
        <div class="shell grid items-center gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:gap-16">
            <div class="reveal reveal-left">
                <span class="eyebrow">What guides us</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                    Old-fashioned responsibility, modern execution.
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-500">
                    Our values are not a wall poster. They shape which vendors we work with, how we quote and what we do when a problem appears.
                </p>
                <div class="mt-6">
                    <x-button :href="route('about.management')" variant="dark" size="md">
                        Meet our management
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </x-button>
                </div>
            </div>

            <div class="grid gap-px overflow-hidden rounded-xl border border-line bg-line">
                @foreach ($values as $value)
                    <div class="reveal reveal-up flex items-start gap-4 bg-cream p-6" style="--reveal-delay: {{ $loop->index * 60 }}ms">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-white text-gold-600 shadow-sm">
                            <x-icon :name="$value['icon']" class="h-5 w-5" />
                        </span>
                        <div>
                            <h3 class="font-display text-lg font-medium text-ink">{{ $value['title'] }}</h3>
                            <p class="mt-1 text-sm leading-relaxed text-slate-500">{{ $value['description'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Office gallery --}}
    <section class="section bg-cream">
        <div class="shell">
            <div class="reveal reveal-up flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <span class="eyebrow">Our office</span>
                    <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                        Where the work happens.
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">
                        Our Uttara office brings merchandising, design, quality and compliance under one roof.
                    </p>
                </div>
                <x-button :href="route('contact')" variant="outline" size="md" class="shrink-0">
                    Visit us
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </x-button>
            </div>

            <div class="mt-10 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4" data-gallery="office">
                @foreach ([
                    'showroom-table.jpeg', 'workstations.jpeg', 'office-17.jpeg', 'lounge-garment-racks.png',
                    'desks.jpeg', 'office-7.jpeg', 'meeting-table.jpeg', 'sample-room-table.jpeg',
                    'office-meeting-room.png',
                ] as $image)
                    <figure class="reveal reveal-up group relative overflow-hidden rounded-sm" style="--reveal-delay: {{ ($loop->index % 4) * 50 }}ms">
                        <img src="{{ asset('images/office/'.$image) }}" alt="Inside the PS Fashion Avenue BD office in Uttara, Dhaka" loading="lazy" class="aspect-4/3 w-full object-cover transition duration-700 group-hover:scale-[1.04]">
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta
        title="Work with a team that knows your product."
        description="Tell us about your range and we will come back with a practical sourcing plan, sample timeline and honest cost guidance."
        primaryLabel="Start a conversation"
        secondaryLabel="See our services"
        :secondaryHref="route('services')"
    />
@endsection
