@props([
    'title' => 'Let us build your next collection.',
    'description' => 'Tell us about your next collection and we will get back to you with ideas, timelines and a clear path to production.',
    'primaryLabel' => 'Start a project',
    'primaryHref' => null,
    'secondaryLabel' => 'Browse products',
    'secondaryHref' => null,
])

<section class="pb-16 sm:pb-20 lg:pb-24">
    <div class="shell">
        <div class="relative overflow-hidden rounded-2xl bg-brand-950 px-6 py-12 sm:px-10 lg:px-14 lg:py-16">
            <div class="pointer-events-none absolute inset-0 pattern-grid opacity-60"></div>
            <div class="pointer-events-none absolute -top-24 -right-10 h-72 w-72 rounded-full border border-gold-400/20"></div>
            <div class="pointer-events-none absolute -bottom-24 left-1/4 h-72 w-72 rounded-full bg-ember-500/15 blur-3xl"></div>

            <div class="relative flex flex-col items-start gap-8 lg:flex-row lg:items-end lg:justify-between lg:gap-12">
                <div class="max-w-2xl">
                    <span class="reveal reveal-up inline-flex items-center gap-2.5 text-[0.68rem] font-bold tracking-[0.2em] text-gold-300 uppercase">
                        <span class="h-px w-7 bg-gold-400"></span>
                        Let us work together
                    </span>
                    <h2 class="reveal reveal-up mt-4 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-white sm:text-4xl lg:text-[2.9rem]" style="--reveal-delay: 80ms">
                        {{ $title }}
                    </h2>
                    <p class="reveal reveal-up mt-4 max-w-xl text-sm leading-relaxed text-white/60 sm:text-base" style="--reveal-delay: 160ms">
                        {{ $description }}
                    </p>
                </div>

                <div class="reveal reveal-right flex flex-wrap gap-3" style="--reveal-delay: 220ms">
                    <x-button :href="$primaryHref ?? route('contact')" variant="gold" size="lg">
                        {{ $primaryLabel }}
                        <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                    </x-button>
                    <x-button :href="$secondaryHref ?? route('products')" variant="ghost-light" size="lg">
                        {{ $secondaryLabel }}
                    </x-button>
                </div>
            </div>
        </div>
    </div>
</section>
