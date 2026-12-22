@extends('layouts.app')

@section('title', 'Compliance & Ethics | ' . config('site.name'))
@section('meta_description',
    'PS Fashion Avenue BD works with audited vendors that respect worker rights, safety and
    environmental standards, with transparent documentation for buyers.')

@section('content')
    @php
        $compliance = config('site.compliance');
    @endphp

    <x-page-hero title="Ethics are part of the specification." eyebrow="Compliance" current="Compliance"
        subtitle="We believe your brand's values should not stop at the vendor gate. Our partner network is built on audited factories, fair treatment and transparent records."
        image="images/office/office-25.jpeg">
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
                <h2
                    class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl lg:text-[2.9rem]">
                    Vetted vendors. Visible standards.
                </h2>
                <p class="mt-5 text-sm leading-relaxed text-slate-500 sm:text-base">
                    We work with manufacturing partners that hold current social and technical audits - and we keep those
                    standards in view throughout the order.
                </p>
            </div>

            <div class="mt-12 grid gap-4 sm:grid-cols-2">
                @foreach ($compliance as $item)
                    <div class="reveal reveal-up flex gap-5 rounded-xl border border-line bg-cream p-6 sm:p-7"
                        style="--reveal-delay: {{ ($loop->index % 2) * 70 }}ms">
                        <span
                            class="mt-0.5 grid h-11 w-11 shrink-0 place-items-center rounded-full bg-white text-gold-600 shadow-sm">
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

    <section class="section bg-cream/30">
        <div class="shell">
            <div class="reveal reveal-up max-w-2xl">
                <span class="eyebrow">Audit framework</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                    Standards you can reference.
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">
                    Our vendor network is aligned with internationally recognised social, environmental and quality
                    standards. Audit reports and certificates can be shared as part of your due diligence.
                </p>
                <div class="mt-6">
                    <x-button :href="route('contact')" variant="gold" size="md">
                        Request our compliance pack
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </x-button>
                </div>
            </div>

            <div class="mt-12 grid grid-cols-2 gap-3 sm:grid-cols-3">
                @foreach ([['accord.png', 'ACCORD'], ['amfori.png', 'amfori'], ['better-cotton-initiative.png', 'Better Cotton Initiative'], ['bkmea.png', 'BKMEA'], ['bluesign.png', 'bluesign'], ['bsci.png', 'BSCI'], ['cotton-made-in-africa.png', 'Cotton Made in Africa'], ['c-tpat.png', 'C-TPAT'], ['eu.png', 'European Union'], ['firetrade.png', 'Fairtrade'], ['fsc.png', 'FSC'], ['giz.png', 'giz'], ['global-recycled-standard.png', 'Global Recycled Standard'], ['gots.png', 'GOTS'], ['iso-9001-14001-45001.png', 'ISO 9001 / 14001 / 45001'], ['iso-9001-2015.png', 'ISO 9001:2015'], ['oeko-tex.png', 'OEKO-TEX'], ['oeko-tex-standard-100.png', 'OEKO-TEX Standard 100'], ['recycled-blended-claim-standard.png', 'Recycled Blended Claim Standard'], ['wrap.png', 'WRAP'], ['zdhc-logo.png', 'ZDHC']] as [$file, $name])
                    <div class="reveal reveal-up flex flex-col items-center justify-center rounded-lg border border-line bg-white px-1.5 py-4 text-center"
                        style="--reveal-delay: {{ ($loop->index % 6) * 50 }}ms">
                        <img src="{{ asset('images/certifications/' . $file) }}" alt="{{ $name }}" loading="lazy"
                            class="h-20 w-auto object-contain sm:h-24">
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <div class="pt-16 sm:pt-20 lg:pt-24">
        <x-cta title="Responsible sourcing starts with a conversation."
            description="Tell us what your compliance team needs to see. We will help you build a vendor shortlist that meets it."
            primaryLabel="Talk to our team" secondaryLabel="Our services" :secondaryHref="route('services')" />
    </div>
@endsection
