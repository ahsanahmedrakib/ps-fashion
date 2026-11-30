@extends('layouts.app')

@section('title', 'Compliance & Ethics | '.config('site.name'))
@section('meta_description', 'PS Fashion Avenue BD works with audited vendors that respect worker rights, safety and environmental standards, with transparent documentation for buyers.')

@section('content')
    @php
        $compliance = config('site.compliance');
        $certifications = config('site.certifications');
    @endphp

    <x-page-hero
        title="Ethics are part of the specification."
        eyebrow="Compliance"
        current="Compliance"
        subtitle="We believe your brand's values should not stop at the vendor gate. Our partner network is built on audited factories, fair treatment and transparent records."
        image="images/about/factory.jpg"
    >
        <div class="mt-8 flex flex-wrap gap-3">
            <x-button :href="route('contact')" variant="gold" size="md">
                Request documentation
                <x-icon name="arrow-right" class="h-4 w-4" />
            </x-button>
            <x-button :href="route('quality')" variant="ghost-light" size="md">See quality</x-button>
        </div>
    </x-page-hero>

    <section class="section paper-texture">
        <div class="shell">
            <div class="reveal reveal-up mx-auto max-w-3xl text-center">
                <span class="eyebrow justify-center">Our commitment</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl lg:text-[2.9rem]">
                    Vetted vendors. Visible standards.
                </h2>
                <p class="mt-5 text-sm leading-relaxed text-slate-500 sm:text-base">
                    We work with manufacturing partners that hold current social and technical audits - and we keep those standards in view throughout the order.
                </p>
            </div>

            <div class="mt-12 grid gap-4 sm:grid-cols-2">
                @foreach ($compliance as $item)
                    <div class="reveal reveal-up flex gap-5 rounded-xl border border-line bg-cream p-6 sm:p-7" style="--reveal-delay: {{ ($loop->index % 2) * 70 }}ms">
                        <span class="mt-0.5 grid h-11 w-11 shrink-0 place-items-center rounded-full bg-white text-gold-600 shadow-sm">
                            <x-icon :name="$item['icon']" class="h-5 w-5" />
                        </span>
                        <div>
                            <h3 class="font-display text-xl font-medium text-ink">{{ $item['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ $item['description'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="relative overflow-hidden bg-brand-950">
        <div class="pointer-events-none absolute inset-0 pattern-grid opacity-60"></div>
        <div class="shell relative section grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
            <div class="reveal reveal-left">
                <span class="eyebrow eyebrow-light">Audit framework</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-white sm:text-4xl">
                    Standards you can reference.
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-white/55 sm:text-base">
                    Our vendor network is aligned with internationally recognised social, environmental and quality standards. Audit reports and certificates can be shared as part of your due diligence.
                </p>
                <div class="mt-6">
                    <x-button :href="route('contact')" variant="gold" size="md">
                        Request our compliance pack
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </x-button>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                @foreach ($certifications as $certification)
                    <div class="reveal reveal-up rounded-lg border border-white/10 bg-white/[0.03] px-3 py-4 text-center" style="--reveal-delay: {{ ($loop->index % 6) * 50 }}ms">
                        <p class="text-sm font-bold text-gold-300">{{ $certification['short'] }}</p>
                        <p class="mt-1 text-[0.58rem] leading-tight text-white/40">{{ $certification['name'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <div class="pt-16 sm:pt-20 lg:pt-24">
        <x-cta
            title="Responsible sourcing starts with a conversation."
            description="Tell us what your compliance team needs to see. We will help you build a vendor shortlist that meets it."
            primaryLabel="Talk to our team"
            secondaryLabel="Our services"
            :secondaryHref="route('services')"
        />
    </div>
@endsection
