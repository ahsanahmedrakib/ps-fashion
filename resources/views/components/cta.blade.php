@props([
    'title' => 'Let us build your next collection.',
    'description' => 'Tell us about your next collection and we will get back to you with ideas, timelines and a clear path to production.',
    'primaryLabel' => 'Start a project',
    'primaryHref' => null,
    'secondaryLabel' => 'Browse products',
    'secondaryHref' => null,
])

<section class="pb-14 sm:pb-16 lg:pb-20">
    <div class="shell">
        <div class="cta-surface relative overflow-hidden rounded-2xl border border-brand-200 px-6 py-10 sm:px-10 lg:py-12">
            <div class="pointer-events-none absolute -top-20 -right-16 h-64 w-64 rounded-full border border-brand-300/40"></div>
            <div class="pointer-events-none absolute -bottom-24 left-1/3 h-72 w-72 rounded-full bg-gold-400/15 blur-3xl"></div>

            <div class="relative flex flex-col items-start gap-8 lg:flex-row lg:items-center lg:justify-between lg:gap-12">
                <div class="max-w-2xl">
                    <span class="eyebrow reveal reveal-up">Let us work together</span>
                    <h2 class="reveal reveal-up mt-3 text-2xl leading-tight font-extrabold text-slate-800 sm:text-3xl lg:text-4xl" style="--reveal-delay: 80ms">
                        {{ $title }}
                    </h2>
                    <p class="reveal reveal-up mt-4 max-w-xl text-sm leading-relaxed text-slate-600 sm:text-base" style="--reveal-delay: 160ms">
                        {{ $description }}
                    </p>
                </div>

                <div class="reveal reveal-right flex flex-wrap gap-3" style="--reveal-delay: 220ms">
                    <x-button :href="$primaryHref ?? route('contact')" variant="primary" size="lg">
                        {{ $primaryLabel }}
                        <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                    </x-button>
                    <x-button :href="$secondaryHref ?? route('products')" variant="outline" size="lg">
                        {{ $secondaryLabel }}
                    </x-button>
                </div>
            </div>
        </div>
    </div>
</section>
