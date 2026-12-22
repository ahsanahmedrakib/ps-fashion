@extends('layouts.app')

@section('title', 'Quality Assurance | '.config('site.name'))
@section('meta_description', 'Independent quality assurance from PS Fashion Avenue BD: pre-production control, inline inspections, AQL final checks and accredited lab testing.')

@section('content')
    @php
        $quality = config('site.quality');
        $certifications = config('site.certifications');
    @endphp

    <x-page-hero
        title="Standards that travel with every order."
        eyebrow="Quality assurance"
        current="Quality"
        subtitle="Quality is not a final inspection. It is a discipline we build into sampling, materials and production follow-up from day one."
        image="images/office/office-27.jpeg"
    >
        <div class="mt-8 flex flex-wrap gap-3">
            <x-button :href="route('contact')" variant="gold" size="md">
                Talk to our QC team
                <x-icon name="arrow-right" class="h-4 w-4" />
            </x-button>
            <x-button :href="route('compliance')" variant="ghost-light" size="md">See compliance</x-button>
        </div>
    </x-page-hero>

    <section class="section paper-texture">
        <div class="shell">
            <div class="reveal reveal-up mx-auto max-w-3xl text-center">
                <span class="eyebrow justify-center">Our approach</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl lg:text-[2.9rem]">
                    Get it right before it ships.
                </h2>
                <p class="mt-5 text-sm leading-relaxed text-slate-500 sm:text-base">
                    Our quality team is independent from merchandising and production. Their only job is to protect the standard you agreed.
                </p>
            </div>

            <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($quality as $item)
                    <div class="reveal reveal-up rounded-xl border border-line bg-cream p-6" style="--reveal-delay: {{ $loop->index * 70 }}ms">
                        <span class="grid h-11 w-11 place-items-center rounded-full bg-white text-gold-600 shadow-sm">
                            <x-icon :name="$item['icon']" class="h-5 w-5" />
                        </span>
                        <h3 class="mt-5 font-display text-xl font-medium text-ink">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ $item['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="relative overflow-hidden bg-brand-950">
        <div class="pointer-events-none absolute inset-0 pattern-grid opacity-60"></div>
        <div class="shell relative section">
            <div class="grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
                <div class="reveal reveal-left">
                    <span class="eyebrow eyebrow-light">The QC workflow</span>
                    <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-white sm:text-4xl">
                        Checks at the moments that matter.
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-white/55 sm:text-base">
                        Every order follows a documented inspection plan, with reports shared to you as we progress.
                    </p>
                </div>

                <div class="space-y-6">
                    @foreach ([
                        ['Pre-production', 'Approved samples, measurement specs and risk points reviewed before bulk starts.'],
                        ['Inline', 'Early output audited for measurements, workmanship and trims while there is still time to correct.'],
                        ['Final AQL', 'Random sampling to the AQL level you agree, with a full report and photographs.'],
                        ['Shipment', 'Packing, carton marking and loading checked against your requirements.'],
                    ] as $step)
                        <div class="reveal reveal-right flex gap-5 border-b border-white/10 pb-5" style="--reveal-delay: {{ $loop->index * 70 }}ms">
                            <span class="font-display text-sm text-gold-300">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <div>
                                <h3 class="font-display text-lg font-medium text-white">{{ $step[0] }}</h3>
                                <p class="mt-1 text-sm leading-relaxed text-white/50">{{ $step[1] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Factory visits --}}
    <section class="section paper-texture">
        <div class="shell">
            <div class="reveal reveal-up max-w-2xl">
                <span class="eyebrow">Factory visits</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                    Seen first-hand, not on a list.
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">
                    Our team visits the factories we work with - walking the floors, meeting the people and checking the lines behind every order.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4" data-gallery="factory">
                @foreach ([
                    'factory-visit-group.jpeg', 'sewing-floor.jpeg', 'production-machines.jpeg',
                    'fabric-inspection.jpeg', 'factory-visit-sign.jpeg', 'factory-visit-team.jpeg',
                ] as $image)
                    <figure class="reveal reveal-up group relative overflow-hidden rounded-sm" style="--reveal-delay: {{ ($loop->index % 4) * 50 }}ms">
                        <img src="{{ asset('images/factory-gallery/'.$image) }}" alt="Factory floor visit by the PS Fashion Avenue BD team" loading="lazy" class="aspect-4/3 w-full object-cover transition duration-700 group-hover:scale-[1.04]">
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-sm bg-cream">
        <div class="shell">
            <div class="reveal reveal-up rounded-xl border border-line bg-paper p-6 sm:p-8">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div class="max-w-md">
                        <span class="eyebrow">Testing & certification</span>
                        <h2 class="mt-3 font-display text-2xl font-medium text-ink">Supported by accredited labs.</h2>
                        <p class="mt-2 text-sm leading-relaxed text-slate-500">Colour fastness, shrinkage, pilling and fibre composition tests arranged through recognised partners.</p>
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
        title="Put quality on your next order."
        description="Tell us your AQL standard and testing requirements. We will build them into the inspection plan from the start."
        primaryLabel="Request a quote"
        secondaryLabel="Our services"
        :secondaryHref="route('services')"
    />
@endsection
