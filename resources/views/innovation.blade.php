@extends('layouts.app')

@section('title', 'Innovation | '.config('site.name'))
@section('meta_description', 'From 3D sampling to lower-impact materials, PS Fashion Avenue BD uses design technology and trend intelligence to move collections forward.')

@section('content')
    @php
        $innovation = config('site.innovation');
        $services = config('site.services');
    @endphp

    <x-page-hero
        title="New ideas, made practical."
        eyebrow="Innovation"
        current="Innovation"
        subtitle="We use design technology, material exploration and sharper planning to shorten development, reduce waste and keep your range commercially relevant."
        image="images/capabilities/design.jpg"
    >
        <div class="mt-8 flex flex-wrap gap-3">
            <x-button :href="route('contact')" variant="gold" size="md">
                Develop with us
                <x-icon name="arrow-right" class="h-4 w-4" />
            </x-button>
            <x-button :href="route('services')" variant="ghost-light" size="md">See our services</x-button>
        </div>
    </x-page-hero>

    <section class="section paper-texture">
        <div class="shell">
            <div class="reveal reveal-up mx-auto max-w-3xl text-center">
                <span class="eyebrow justify-center">What we explore</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl lg:text-[2.9rem]">
                    Better process is a form of creativity.
                </h2>
                <p class="mt-5 text-sm leading-relaxed text-slate-500 sm:text-base">
                    Innovation at a buying house is not about novelty for its own sake. It is about making the right product faster, with less waste and more confidence.
                </p>
            </div>

            <div class="mt-12 grid gap-4 sm:grid-cols-2">
                @foreach ($innovation as $item)
                    <div class="reveal reveal-up group rounded-xl border border-line bg-cream p-7 transition hover:border-gold-300" style="--reveal-delay: {{ ($loop->index % 2) * 70 }}ms">
                        <div class="flex items-center gap-4">
                            <span class="grid h-11 w-11 place-items-center rounded-full bg-white text-gold-600 shadow-sm transition group-hover:bg-gold-400 group-hover:text-brand-950">
                                <x-icon :name="$item['icon']" class="h-5 w-5" />
                            </span>
                            <h3 class="font-display text-xl font-medium text-ink">{{ $item['title'] }}</h3>
                        </div>
                        <p class="mt-3 text-sm leading-relaxed text-slate-500">{{ $item['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section bg-cream">
        <div class="shell grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
            <div class="reveal reveal-left">
                <div class="grid grid-cols-5 gap-3">
                    <div class="col-span-3 overflow-hidden rounded-sm">
                        <img src="{{ asset('images/capabilities/development.jpg') }}" alt="Product development process at PS Fashion Avenue BD" loading="lazy" class="aspect-[3/4] w-full object-cover">
                    </div>
                    <div class="col-span-2 space-y-3">
                        <div class="overflow-hidden rounded-sm">
                            <img src="{{ asset('images/capabilities/showroom.jpg') }}" alt="Fabric and sample library" loading="lazy" class="aspect-square w-full object-cover">
                        </div>
                        <div class="flex flex-col justify-center rounded-sm bg-gold-400 p-4 text-brand-950">
                            <p class="font-display text-3xl leading-none">{{ date('Y') - config('site.founded') }}+</p>
                            <p class="mt-1.5 text-[0.6rem] font-bold tracking-[0.14em] uppercase opacity-70">Years of know-how</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="reveal reveal-right">
                <span class="eyebrow">Inside the studio</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                    A development partner, not a message relay.
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">
                    Our design and development team works directly with you and the vendor, so feedback does not get lost in translation. Sketches become tech packs, tech packs become samples, and samples become production-ready specifications.
                </p>

                <ul class="mt-7 space-y-3 border-t border-line pt-6">
                    @foreach (['Seasonal trend and colour direction', 'CADs, artwork and technical drawings', 'Fit sessions and construction advice', 'Fabric and trim sourcing support'] as $point)
                        <li class="flex items-start gap-3 text-sm text-slate-500">
                            <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-gold-50 text-gold-600">
                                <x-icon name="check" class="h-3 w-3" />
                            </span>
                            {{ $point }}
                        </li>
                    @endforeach
                </ul>

                <div class="mt-7">
                    <x-button :href="route('contact')" variant="primary" size="md">
                        Talk to our design team
                        <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                    </x-button>
                </div>
            </div>
        </div>
    </section>

    <x-cta
        title="Have an idea that needs developing?"
        description="Bring us a sketch, a reference or a problem to solve. Our studio and sourcing teams will find the most practical route to production."
        primaryLabel="Start a project"
        secondaryLabel="View product gallery"
        :secondaryHref="route('products')"
    />
@endsection
