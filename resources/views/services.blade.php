@extends('layouts.app')

@section('title', 'Our Services | '.config('site.name'))
@section('meta_description', 'End-to-end apparel sourcing services from PS Fashion Avenue BD: vendor sourcing, design, product development, merchandising, quality assurance and export logistics.')

@section('content')
    @php
        $process = config('site.process');
    @endphp

    <x-page-hero
        title="The full buying office, without the overhead."
        eyebrow="Our services"
        current="Our Services"
        subtitle="From finding the right vendor to shipping the final carton, we manage the details that make a collection work - with one accountable team."
        image="images/capabilities/development.jpg"
    >
        <div class="mt-8 flex flex-wrap gap-3">
            <x-button :href="route('contact')" variant="gold" size="md">
                Start a project
                <x-icon name="arrow-right" class="h-4 w-4" />
            </x-button>
            <x-button :href="route('products')" variant="ghost-light" size="md">View product gallery</x-button>
        </div>
    </x-page-hero>

    <section class="section paper-texture">
        <div class="shell">
            <div class="reveal reveal-up mx-auto max-w-3xl text-center">
                <span class="eyebrow justify-center">What we do</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl lg:text-[2.9rem]">
                    Everything between the sketch and the shipment.
                </h2>
                <p class="mt-5 text-sm leading-relaxed text-slate-500 sm:text-base">
                    We are not a directory of factories. We are the team that helps you choose well, develop properly and deliver on time.
                </p>
            </div>

            <div class="mt-12 space-y-0">
                @foreach ($services as $service)
                    <article
                        id="{{ \Illuminate\Support\Str::slug($service->title) }}"
                        class="reveal reveal-up group grid scroll-mt-24 gap-6 border-t border-line py-8 sm:gap-8 sm:py-10 lg:grid-cols-[0.16fr_0.9fr_0.6fr] lg:items-center"
                    >
                        <div class="flex items-center gap-4">
                            <span class="font-display text-2xl text-gold-500">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            @php($serviceIcon = config('site.service_icons')[$service->title] ?? null)
                            @if ($serviceIcon)
                                <img src="{{ asset($serviceIcon) }}" alt="" loading="lazy" class="h-12 w-12 object-contain">
                            @endif
                        </div>

                        <div>
                            <h3 class="font-display text-2xl font-medium text-ink sm:text-3xl">{{ $service->title }}</h3>
                            <p class="mt-3 max-w-xl text-sm leading-relaxed text-slate-500">{{ $service->description }}</p>
                            <a href="{{ route('contact') }}" class="mt-4 inline-flex items-center gap-2 text-[0.7rem] font-bold tracking-[0.12em] text-brand-700 uppercase transition hover:text-gold-600">
                                Discuss this service
                                <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                            </a>
                        </div>

                        <div class="order-first lg:order-0">
                            <div class="overflow-hidden rounded-sm bg-paper-deep">
                                @if ($service->cover_url)
                                    <img src="{{ $service->cover_url }}" alt="{{ $service->title }} at {{ config('site.name') }}" loading="lazy" class="aspect-16/10 w-full object-cover transition duration-700 group-hover:scale-[1.04]">
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="relative overflow-hidden bg-brand-950">
        <div class="pointer-events-none absolute inset-0 pattern-grid opacity-60"></div>
        <div class="shell relative section">
            <div class="reveal reveal-up max-w-2xl">
                <span class="eyebrow eyebrow-light">How we work</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-white sm:text-4xl lg:text-[2.9rem]">
                    Five stages. One named contact.
                </h2>
            </div>

            <div class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-5 lg:gap-4">
                @foreach ($process as $step)
                    <div class="reveal reveal-up border-t border-white/15 pt-5" style="--reveal-delay: {{ $loop->index * 70 }}ms">
                        <span class="font-display text-sm text-gold-300">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="mt-3 font-display text-lg font-medium text-white">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-xs leading-relaxed text-white/50">{{ $step['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <div class="pt-16 sm:pt-20 lg:pt-24">
        <x-cta
            title="Tell us what you are making."
            description="Send a tech pack, a reference sample or a rough idea. We will reply with the most sensible sourcing route, a timeline and honest pricing."
            primaryLabel="Request a quote"
            secondaryLabel="Read about us"
            :secondaryHref="route('about')"
        />
    </div>
@endsection
