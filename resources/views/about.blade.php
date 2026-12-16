@extends('layouts.app')

@section('title', 'About Us | '.config('site.name'))
@section('meta_description', 'Meet PS Fashion Avenue BD - a Bangladesh-based garments buying house built on honest communication, technical depth and long-term partnerships with global fashion brands.')

@section('content')
    @php
        $stats = config('site.stats');
        $certifications = config('site.certifications');

        $pages = [
            ['Company Profile', 'The story, structure and standards behind the buying house.', route('about.profile'), 'office', '01'],
            ['Vision', 'What we are building towards, and the commitments that guide us.', route('about.vision'), 'target', '02'],
            ['MD\'s Message', 'A personal note on honesty, accountability and partnership.', route('about.message'), 'quote', '03'],
            ['Our Management', 'The senior team that stays close to every account.', route('about.management'), 'users', '04'],
            ['Sister Concern', 'Krishnachura Fashions Ltd. - our export-oriented knitwear factory.', route('about.sister-concern'), 'globe', '05'],
            ['Video', 'A short film from inside our studio, showroom and supply chain.', route('about.video'), 'play', '06'],
        ];
    @endphp

    <x-page-hero
        title="Built on trust. Proven by delivery."
        eyebrow="About PS Fashion Avenue BD"
        current="About Us"
        subtitle="A Bangladesh-based garments buying house with a modern design studio, an accountable merchandising team and a vetted network of responsible vendors."
        image="images/office/office-4.jpeg"
    >
        <div class="mt-8 flex flex-wrap gap-3">
            <x-button :href="route('contact')" variant="gold" size="md">
                Request a quote
                <x-icon name="arrow-right" class="h-4 w-4" />
            </x-button>
            <x-button :href="route('services')" variant="ghost-light" size="md">Our services</x-button>
        </div>
    </x-page-hero>

    {{-- Company profile overview --}}
    <section class="section paper-texture">
        <div class="shell grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
            <div class="reveal reveal-left relative">
                <div class="grid grid-cols-5 gap-3">
                    <div class="col-span-3 overflow-hidden rounded-sm">
                        <img src="{{ asset('images/office/office-5.jpeg') }}" alt="The PS Fashion Avenue merchandising team at work in the office" loading="lazy" class="aspect-[3/4] w-full object-cover">
                    </div>
                    <div class="col-span-2 space-y-3">
                        <div class="overflow-hidden rounded-sm">
                            <img src="{{ asset('images/office/office-6.jpeg') }}" alt="Daily work inside the PS Fashion Avenue office" loading="lazy" class="aspect-square w-full object-cover">
                        </div>
                        <div class="flex flex-col justify-center rounded-sm bg-brand-950 p-4 text-white">
                            <p class="font-display text-3xl leading-none text-gold-300">{{ date('Y') - config('site.founded') }}+</p>
                            <p class="mt-1.5 text-[0.6rem] font-bold tracking-[0.14em] text-white/50 uppercase">Years of sourcing</p>
                        </div>
                    </div>
                </div>
                <div class="absolute -bottom-5 left-5 rounded-sm border border-gold-300 bg-cream px-4 py-2.5 shadow-soft">
                    <p class="text-[0.62rem] font-bold tracking-[0.16em] text-gold-600 uppercase">Dhaka · Bangladesh</p>
                </div>
            </div>

            <div class="reveal reveal-right">
                <span class="eyebrow">Who we are</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                    A contemporary buying house with an old-fashioned sense of responsibility.
                </h2>
                <p class="mt-5 text-sm leading-relaxed text-slate-500 sm:text-base">
                    PS Fashion Avenue BD connects global brands with the right manufacturers, develops product with technical care and manages every order as if it were our own label.
                </p>
                <p class="mt-4 text-sm leading-relaxed text-slate-500">
                    Merchandising, design, product development, quality and logistics sit under one roof - so you get fewer handoffs, clearer communication and a partner accountable from first sketch to final shipment.
                </p>

                <div class="mt-7 grid grid-cols-2 gap-4 border-t border-line pt-6">
                    @foreach (collect($stats)->take(2) as $stat)
                        <div>
                            <p
                                class="counter font-display text-3xl leading-none text-brand-900"
                                data-counter="{{ $stat['value'] }}"
                                data-prefix="{{ $stat['prefix'] }}"
                                data-suffix="{{ $stat['suffix'] }}"
                            >{{ $stat['prefix'] }}{{ $stat['value'] }}{{ $stat['suffix'] }}</p>
                            <p class="mt-1.5 text-[0.64rem] font-semibold tracking-[0.12em] text-slate-400 uppercase">{{ $stat['label'] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-7">
                    <x-button :href="route('about.profile')" variant="dark" size="md">
                        Read our company profile
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </x-button>
                </div>
            </div>
        </div>
    </section>

    {{-- Explore --}}
    <section class="section bg-cream">
        <div class="shell">
            <div class="reveal reveal-up flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <span class="eyebrow">Explore about us</span>
                    <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                        The people, principles and units behind the work.
                    </h2>
                </div>
                <x-button :href="route('contact')" variant="outline" size="md" class="shrink-0">
                    Talk to our team
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </x-button>
            </div>

            <div class="mt-10 grid gap-px overflow-hidden rounded-xl border border-line bg-line md:grid-cols-2 lg:grid-cols-3">
                @foreach ($pages as [$label, $description, $href, $icon, $number])
                    <a href="{{ $href }}" class="reveal reveal-up group flex flex-col bg-cream p-7 transition hover:bg-white" style="--reveal-delay: {{ ($loop->index % 3) * 60 }}ms">
                        <div class="flex items-center justify-between">
                            <span class="grid h-11 w-11 place-items-center rounded-full bg-white text-gold-600 shadow-sm transition group-hover:bg-gold-400 group-hover:text-brand-950">
                                <x-icon :name="$icon" class="h-5 w-5" />
                            </span>
                            <span class="font-display text-sm text-slate-300">{{ $number }}</span>
                        </div>
                        <h3 class="mt-6 font-display text-xl font-medium text-ink">{{ $label }}</h3>
                        <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-500">{{ $description }}</p>
                        <span class="mt-5 inline-flex items-center gap-2 text-[0.68rem] font-bold tracking-[0.14em] text-gold-600 uppercase">
                            Read more
                            <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Vision teaser --}}
    <section class="relative overflow-hidden bg-brand-950">
        <div class="pointer-events-none absolute inset-0 pattern-grid opacity-60"></div>
        <div class="shell relative section">
            <div class="reveal reveal-up mx-auto max-w-2xl text-center">
                <span class="eyebrow eyebrow-light justify-center">Vision & mission</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-white sm:text-4xl lg:text-[2.9rem]">
                    To make sourcing feel human again.
                </h2>
            </div>

            <div class="mt-12 grid gap-5 lg:grid-cols-2">
                <div class="reveal reveal-up rounded-xl border border-white/10 bg-white/[0.03] p-7 sm:p-9">
                    <span class="grid h-11 w-11 place-items-center rounded-full bg-white/10 text-gold-300">
                        <x-icon name="target" class="h-5 w-5" />
                    </span>
                    <h3 class="mt-5 font-display text-2xl font-medium text-white">Our vision</h3>
                    <p class="mt-3 text-sm leading-relaxed text-white/55">
                        To be the most trusted buying office for brands that value quality, transparency and responsible production.
                    </p>
                    <a href="{{ route('about.vision') }}" class="mt-5 inline-flex items-center gap-2 text-[0.68rem] font-bold tracking-[0.14em] text-gold-300 uppercase transition hover:text-gold-200">
                        Explore our vision
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>

                <div class="reveal reveal-up rounded-xl border border-gold-400/25 bg-gold-400/[0.06] p-7 sm:p-9" style="--reveal-delay: 80ms">
                    <span class="grid h-11 w-11 place-items-center rounded-full bg-gold-400/15 text-gold-300">
                        <x-icon name="handshake" class="h-5 w-5" />
                    </span>
                    <h3 class="mt-5 font-display text-2xl font-medium text-white">Our mission</h3>
                    <p class="mt-3 text-sm leading-relaxed text-white/55">
                        To give every client the confidence of a local team in Bangladesh - combining design sensitivity, technical discipline and honest communication.
                    </p>
                    <a href="{{ route('about.vision') }}" class="mt-5 inline-flex items-center gap-2 text-[0.68rem] font-bold tracking-[0.14em] text-gold-300 uppercase transition hover:text-gold-200">
                        See our commitments
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Management teaser --}}
    <section class="section paper-texture">
        <div class="shell">
            <div class="reveal reveal-up flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <span class="eyebrow">Our management</span>
                    <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                        Senior people, hands-on with every account.
                    </h2>
                </div>
                <x-button :href="route('about.management')" variant="outline" size="md" class="shrink-0">
                    Meet the team
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </x-button>
            </div>

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($management as $member)
                    <div class="reveal reveal-up overflow-hidden rounded-xl border border-line bg-cream text-center" style="--reveal-delay: {{ $loop->index * 60 }}ms">
                        @if ($member->image_url)
                            <img src="{{ $member->image_url }}" alt="{{ $member->name }}, {{ $member->designation }}" loading="lazy" class="aspect-[4/5] w-full bg-white object-cover object-top">
                        @else
                            <div class="grid aspect-[4/5] w-full place-items-center bg-brand-900">
                                <span class="font-display text-5xl text-gold-300/80">{{ $member->initials }}</span>
                            </div>
                        @endif
                        <div class="p-6">
                            <h3 class="font-display text-lg font-medium text-ink">{{ $member->name }}</h3>
                            <p class="mt-1 text-[0.64rem] font-bold tracking-[0.12em] text-gold-600 uppercase">{{ $member->designation }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Sister concern & film --}}
    <section class="section bg-cream">
        <div class="shell grid gap-5 lg:grid-cols-2">
            <a href="{{ route('about.sister-concern') }}" class="reveal reveal-up group relative overflow-hidden rounded-2xl">
                <img src="{{ asset('images/sister-concern/factory-building.jpg') }}" alt="Krishnachura Fashions Ltd. factory building" loading="lazy" class="h-[340px] w-full object-cover transition duration-700 group-hover:scale-[1.04]">
                <div class="absolute inset-0 bg-gradient-to-t from-brand-950/90 via-brand-950/40 to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 p-7 sm:p-9">
                    <span class="eyebrow eyebrow-light">Sister concern</span>
                    <h2 class="mt-3 font-display text-2xl font-medium text-white sm:text-3xl">Our sister concern in knitwear.</h2>
                    <span class="mt-4 inline-flex items-center gap-2 text-[0.68rem] font-bold tracking-[0.14em] text-gold-300 uppercase">
                        Explore the factory
                        <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                    </span>
                </div>
            </a>

            <a href="{{ route('about.video') }}" class="reveal reveal-up group relative overflow-hidden rounded-2xl" style="--reveal-delay: 80ms">
                <img src="{{ asset('images/capabilities/showroom.jpg') }}" alt="Inside the PS Fashion Avenue showroom" loading="lazy" class="h-[340px] w-full object-cover transition duration-700 group-hover:scale-[1.04]">
                <div class="absolute inset-0 bg-gradient-to-t from-brand-950/90 via-brand-950/40 to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 p-7 sm:p-9">
                    <span class="eyebrow eyebrow-light">Company film</span>
                    <h2 class="mt-3 font-display text-2xl font-medium text-white sm:text-3xl">See how a collection comes together.</h2>
                    <span class="mt-4 inline-flex items-center gap-2 text-[0.68rem] font-bold tracking-[0.14em] text-gold-300 uppercase">
                        Watch the film
                        <x-icon name="play" class="h-4 w-4" />
                    </span>
                </div>
            </a>
        </div>
    </section>

    {{-- Certifications --}}
    <section class="section-sm bg-cream pb-10">
        <div class="shell">
            <div class="reveal reveal-up rounded-xl border border-line bg-paper p-6 sm:p-8">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div class="max-w-md">
                        <span class="eyebrow">Accreditations</span>
                        <h2 class="mt-3 font-display text-2xl font-medium text-ink">Standards we work with.</h2>
                    </div>
                    <div class="grid grid-cols-3 gap-2 sm:grid-cols-4 lg:grid-cols-6">
                        @foreach (collect($certifications)->take(12) as $certification)
                            <span class="rounded-md border border-line bg-cream px-2 py-2 text-center text-[0.6rem] font-bold tracking-[0.04em] text-brand-700">{{ $certification['short'] }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-cta
        title="Let us build your next collection."
        description="Whether you need a full programme or a single category, our team is ready to talk through options, timelines and pricing."
        primaryLabel="Talk to our team"
        secondaryLabel="See our services"
        :secondaryHref="route('services')"
    />
@endsection
