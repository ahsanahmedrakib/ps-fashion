@extends('layouts.app')

@section('title', 'Company Video | '.config('site.name'))
@section('meta_description', 'Take a short film tour of PS Fashion Avenue BD - our studio, showroom, vendor network and quality process in Dhaka, Bangladesh.')

@section('content')
    @php
        $chapters = [
            ['01', 'The studio', 'Trend research, sketches and tech packs take shape with the design team.'],
            ['02', 'The showroom', 'Fabric, trim and sample libraries support confident, tactile decisions.'],
            ['03', 'The supply chain', 'Vendors are selected, briefed and monitored by our merchandising team.'],
            ['04', 'The quality line', 'Independent inspectors check product before it leaves for your market.'],
        ];

        $stills = [
            ['images/capabilities/design.jpg', 'Design studio'],
            ['images/capabilities/showroom.jpg', 'Sample showroom'],
            ['images/capabilities/production.jpg', 'Production floor'],
            ['images/products/knitwear.jpg', 'Finished product'],
        ];
    @endphp

    <x-page-hero
        title="Inside PS Fashion Avenue BD."
        eyebrow="Company film"
        current="Video"
        parent="About Us"
        :parent-href="route('about')"
        subtitle="A short walk through our studio, showroom and quality process - and the people who keep every programme moving."
        image="images/capabilities/showroom.jpg"
    />

    {{-- Film --}}
    <section class="section paper-texture">
        <div class="shell">
            <div class="reveal reveal-up relative overflow-hidden rounded-2xl">
                <img src="{{ asset('images/capabilities/showroom.jpg') }}" alt="Inside the PS Fashion Avenue showroom" loading="lazy" class="h-[380px] w-full object-cover sm:h-[520px]">
                <div class="absolute inset-0 bg-gradient-to-t from-brand-950/90 via-brand-950/45 to-brand-950/10"></div>

                <div class="absolute inset-0 flex flex-col justify-between p-7 sm:p-12">
                    <span class="inline-flex w-fit items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-[0.62rem] font-bold tracking-[0.16em] text-white/75 uppercase backdrop-blur">
                        <span class="h-1.5 w-1.5 rounded-full bg-gold-400"></span>
                        Company film · 04:12
                    </span>

                    <div class="max-w-2xl">
                        <h2 class="font-display text-3xl leading-tight font-medium text-white sm:text-5xl">
                            See how a collection comes together.
                        </h2>
                        <p class="mt-4 max-w-lg text-sm leading-relaxed text-white/60">
                            From first sketch to final inspection, the film follows the work that happens between your brief and your delivery.
                        </p>
                        <div class="mt-6">
                            <a href="{{ route('contact') }}" class="group inline-flex items-center gap-3 rounded-full bg-white/10 py-2 pr-5 pl-2 backdrop-blur transition hover:bg-white/15">
                                <span class="grid h-12 w-12 place-items-center rounded-full bg-gold-400 text-brand-950 transition group-hover:scale-105">
                                    <x-icon name="play" class="ml-0.5 h-5 w-5" />
                                </span>
                                <span class="text-xs font-bold tracking-[0.12em] text-white uppercase">Request the full film</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <p class="reveal reveal-up mt-4 text-center text-xs text-slate-400">
                The full company film is shared on request. Contact our team and we will send you a private link.
            </p>
        </div>
    </section>

    {{-- Chapters --}}
    <section class="section bg-cream">
        <div class="shell">
            <div class="reveal reveal-up max-w-2xl">
                <span class="eyebrow">What you will see</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                    Four chapters, one sourcing story.
                </h2>
            </div>

            <div class="mt-10 grid gap-px overflow-hidden rounded-xl border border-line bg-line sm:grid-cols-2">
                @foreach ($chapters as [$number, $title, $description])
                    <div class="reveal reveal-up bg-cream p-7 transition hover:bg-white" style="--reveal-delay: {{ ($loop->index % 2) * 60 }}ms">
                        <span class="font-display text-3xl text-gold-400">{{ $number }}</span>
                        <h3 class="mt-3 font-display text-xl font-medium text-ink">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ $description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Stills --}}
    <section class="section-sm bg-cream pb-16">
        <div class="shell">
            <div class="reveal reveal-up flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-xl">
                    <span class="eyebrow">From the film</span>
                    <h2 class="mt-4 font-display text-2xl font-medium text-ink sm:text-3xl">A look behind the scenes.</h2>
                </div>
                <x-button :href="route('contact')" variant="outline" size="md" class="shrink-0">
                    Request the film
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </x-button>
            </div>

            <div class="mt-8 grid grid-cols-2 gap-3 lg:grid-cols-4">
                @foreach ($stills as [$image, $label])
                    <div class="reveal reveal-up group relative overflow-hidden rounded-sm" style="--reveal-delay: {{ $loop->index * 50 }}ms">
                        <img src="{{ asset($image) }}" alt="{{ $label }}" loading="lazy" class="aspect-[4/5] w-full object-cover transition duration-700 group-hover:scale-[1.04]">
                        <div class="absolute inset-0 bg-gradient-to-t from-brand-950/70 to-transparent"></div>
                        <p class="absolute bottom-3 left-3 text-[0.62rem] font-bold tracking-[0.12em] text-white uppercase">{{ $label }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta
        title="Prefer a live walkthrough?"
        description="We are happy to host a video call from the studio and showroom, or arrange a visit when you are next in Dhaka."
        primaryLabel="Arrange a walkthrough"
        secondaryLabel="About our profile"
        :secondaryHref="route('about.profile')"
    />
@endsection
