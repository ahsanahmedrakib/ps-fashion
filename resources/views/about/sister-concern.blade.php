@extends('layouts.app')

@section('title', 'Sister Concern | '.config('site.name'))
@section('meta_description', 'PS Design Studio, PS Quality Services and PS Logistics support the buying house with specialist design, inspection and export coordination.')

@section('content')
    @php
        $units = [
            [
                'icon' => 'sparkles',
                'name' => 'PS Design Studio',
                'tagline' => 'Where the range takes shape',
                'description' => 'Our in-house studio supports the buying team with trend research, technical sketches, CADs and rapid sampling. It gives every client access to design capability without building their own team in Bangladesh.',
                'services' => ['Seasonal trend research', 'Tech pack development', 'CADs and graphics', 'Fit and sampling support'],
                'image' => 'images/capabilities/design.jpg',
            ],
            [
                'icon' => 'check-circle',
                'name' => 'PS Quality Services',
                'tagline' => 'Independent eyes on every order',
                'description' => 'A dedicated inspection unit audits product at pre-production, inline and final stages. It operates separately from merchandising, so quality decisions are never compromised by delivery pressure.',
                'services' => ['Pre-production reviews', 'Inline and final inspections', 'AQL reporting', 'Lab-test coordination'],
                'image' => 'images/capabilities/production.jpg',
            ],
            [
                'icon' => 'truck',
                'name' => 'PS Logistics',
                'tagline' => 'From packing to final delivery',
                'description' => 'Our logistics unit coordinates export documentation, consolidation and shipment follow-up. It keeps the final mile as carefully managed as the production line.',
                'services' => ['Export documentation', 'Consolidation planning', 'Shipment follow-up', 'Delivery coordination'],
                'image' => 'images/capabilities/sourcing.jpg',
            ],
        ];

        $workflow = [
            ['01', 'Design & development', 'The studio turns your brief into tech packs and samples.'],
            ['02', 'Production & inspection', 'Quality Services checks the product while it is being made.'],
            ['03', 'Documentation & delivery', 'Logistics prepares the shipment and follows it to your door.'],
        ];
    @endphp

    <x-page-hero
        title="Specialist units behind the buying house."
        eyebrow="Sister concern"
        current="Sister Concern"
        parent="About Us"
        :parent-href="route('about')"
        subtitle="Three focused teams support the buying house with design, quality and logistics - so your programme stays joined-up from concept to delivery."
        image="images/capabilities/showroom.jpg"
    />

    {{-- Units --}}
    <section class="section paper-texture">
        <div class="shell space-y-16 sm:space-y-20">
            @foreach ($units as $unit)
                <article class="grid items-center gap-8 lg:grid-cols-2 lg:gap-16">
                    <div class="reveal {{ $loop->even ? 'reveal-right lg:order-2' : 'reveal-left' }}">
                        <div class="group relative overflow-hidden rounded-sm">
                            <img src="{{ asset($unit['image']) }}" alt="{{ $unit['name'] }}" loading="lazy" class="aspect-[5/4] w-full object-cover transition duration-700 group-hover:scale-[1.04]">
                            <div class="absolute inset-0 bg-gradient-to-t from-brand-950/35 to-transparent"></div>
                            <span class="absolute top-4 left-4 font-display text-sm text-white/85">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                    </div>

                    <div class="reveal {{ $loop->even ? 'reveal-left lg:order-1' : 'reveal-right' }}">
                        <span class="inline-flex items-center gap-2 text-[0.68rem] font-bold tracking-[0.16em] text-gold-600 uppercase">
                            <x-icon :name="$unit['icon']" class="h-4 w-4" />
                            {{ $unit['tagline'] }}
                        </span>
                        <h2 class="mt-3 font-display text-3xl leading-tight font-medium text-ink sm:text-4xl">{{ $unit['name'] }}</h2>
                        <p class="mt-4 max-w-xl text-sm leading-relaxed text-slate-500 sm:text-base">{{ $unit['description'] }}</p>

                        <ul class="mt-6 grid gap-2.5 border-t border-line pt-5 sm:grid-cols-2">
                            @foreach ($unit['services'] as $service)
                                <li class="flex items-start gap-2.5 text-sm text-slate-500">
                                    <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-gold-50 text-gold-600">
                                        <x-icon name="check" class="h-3 w-3" />
                                    </span>
                                    {{ $service }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Workflow --}}
    <section class="relative overflow-hidden bg-brand-950">
        <div class="pointer-events-none absolute inset-0 pattern-grid opacity-60"></div>
        <div class="shell relative section">
            <div class="reveal reveal-up mx-auto max-w-2xl text-center">
                <span class="eyebrow eyebrow-light justify-center">One joined-up programme</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-white sm:text-4xl">
                    Three units, one line of sight.
                </h2>
            </div>

            <div class="mt-12 grid gap-px overflow-hidden rounded-xl border border-white/10 bg-white/10 md:grid-cols-3">
                @foreach ($workflow as [$number, $title, $description])
                    <div class="reveal reveal-up bg-brand-950 p-7" style="--reveal-delay: {{ $loop->index * 70 }}ms">
                        <span class="font-display text-3xl text-gold-300/70">{{ $number }}</span>
                        <h3 class="mt-4 font-display text-xl font-medium text-white">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-white/55">{{ $description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <div class="pt-16 sm:pt-20 lg:pt-24">
        <x-cta
            title="A full support system, under one name."
            description="You deal with one buying team, backed by design, quality and logistics specialists who already know your account."
            primaryLabel="Talk to our team"
            secondaryLabel="Explore our services"
            :secondaryHref="route('services')"
        />
    </div>
@endsection
