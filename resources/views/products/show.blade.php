@extends('layouts.app')

@section('title', $product->name.' Sourcing | '.config('site.name'))
@section('meta_description', $product->summary ?? config('site.description'))

@section('content')
    @php
        $process = config('site.process');
        $related = $related ?? collect();
        $children = $product->children ?? [];
        $highlights = $product->highlights ?? [];

        $coverImages = collect([$product->cover_url, $product->cover_url_2])->filter()->values();
        $galleryImages = $coverImages
            ->concat($product->images->map(fn ($image) => $image->url))
            ->values();
        $galleryOffset = $coverImages->count();
        $previewImage = $product->cover_url_2 ?? $product->cover_url;
        $previewIndex = (int) $coverImages->search($previewImage);
    @endphp

    <x-page-hero
        :title="$product->name.' sourcing, developed with care.'"
        eyebrow="Product category"
        :current="$product->name"
        parent="Product Gallery"
        :parent-href="route('products')"
        :subtitle="$product->summary"
        :image="$product->cover_image ?? 'images/hero/hero-2.jpg'"
    >
        @if ($children)
            <div class="mt-8 flex flex-wrap gap-2">
                @foreach ($children as $child)
                    <span class="rounded-full border border-white/20 px-4 py-2 text-[0.66rem] font-bold tracking-widest text-white/75 uppercase">
                        {{ $child }}
                    </span>
                @endforeach
            </div>
        @endif
    </x-page-hero>

    {{-- Specs --}}
    @if ($product->specList())
        <section class="border-b border-line bg-cream">
            <div class="shell grid gap-px overflow-hidden sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($product->specList() as $spec)
                    <div class="reveal reveal-up border-line px-1 py-6 sm:border-r sm:last:border-r-0 sm:px-6" style="--reveal-delay: {{ $loop->index * 50 }}ms">
                        <p class="text-[0.6rem] font-bold tracking-[0.16em] text-slate-400 uppercase">{{ $spec['label'] }}</p>
                        <p class="mt-2 font-display text-lg leading-snug text-brand-900">{{ $spec['value'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Overview --}}
    <section class="section paper-texture">
        <div class="shell">
            <div class="grid items-start gap-12 lg:grid-cols-2 lg:gap-16">
                <div class="reveal reveal-left">
                    <button type="button" data-gallery-open="{{ $previewIndex }}" class="group relative block w-full overflow-hidden rounded-sm bg-paper-deep text-left" aria-label="Preview {{ $product->name }} images">
                        @if ($previewImage)
                            <img src="{{ $previewImage }}" alt="{{ $product->name }} sourced by {{ config('site.name') }}" class="aspect-5/4 w-full object-cover transition duration-700 group-hover:scale-[1.04]">
                        @endif
                        <span class="pointer-events-none absolute inset-0 bg-linear-to-t from-brand-950/30 to-transparent"></span>
                        <span class="absolute right-3 bottom-3 inline-flex items-center gap-1.5 rounded-full bg-white/90 px-3 py-1.5 text-[0.6rem] font-bold tracking-[0.14em] text-brand-900 uppercase backdrop-blur">
                            <x-icon name="image" class="h-3.5 w-3.5" />
                            Preview
                        </span>
                    </button>

                    <div class="mt-5 grid grid-cols-2 gap-3">
                        <div class="rounded-sm border border-line bg-cream p-5">
                            <p class="text-[0.6rem] font-bold tracking-[0.14em] text-gold-600 uppercase">Category</p>
                            <p class="mt-1.5 font-display text-lg text-brand-900">{{ $product->name }}</p>
                        </div>
                        <div class="rounded-sm border border-line bg-cream p-5">
                            <p class="text-[0.6rem] font-bold tracking-[0.14em] text-gold-600 uppercase">Sourcing office</p>
                            <p class="mt-1.5 font-display text-lg text-brand-900">Dhaka, Bangladesh</p>
                        </div>
                    </div>
                </div>

                <div class="reveal reveal-right">
                    <span class="eyebrow">Category overview</span>
                    <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                        Product understanding, not just order taking.
                    </h2>

                    @foreach ($product->overviewParagraphs() as $paragraph)
                        <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">{{ $paragraph }}</p>
                    @endforeach

                    @if ($children)
                        <div class="mt-7">
                            <p class="text-[0.64rem] font-bold tracking-[0.14em] text-slate-400 uppercase">What we develop</p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach ($children as $child)
                                    <span class="rounded-full border border-line bg-white px-3 py-1.5 text-[0.7rem] font-semibold text-brand-700">{{ $child }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($highlights)
                        <div class="mt-7">
                            <p class="text-[0.64rem] font-bold tracking-[0.14em] text-slate-400 uppercase">Category capabilities</p>
                            <ul class="mt-3 space-y-2.5">
                                @foreach ($highlights as $highlight)
                                    <li class="flex items-start gap-2.5 text-sm text-slate-500">
                                        <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-gold-50 text-gold-600">
                                            <x-icon name="check" class="h-3 w-3" />
                                        </span>
                                        {{ $highlight }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mt-8 flex flex-wrap gap-3">
                        <x-button :href="route('contact')" variant="primary" size="md">
                            Request a quote
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </x-button>
                        <x-button :href="route('quality')" variant="outline" size="md">Quality approach</x-button>
                    </div>
                </div>
            </div>

            @if ($product->images->isNotEmpty())
                <div class="mt-14">
                    <p class="text-[0.64rem] font-bold tracking-[0.14em] text-slate-400 uppercase">From the gallery</p>
                    <div class="mt-3 grid grid-cols-3 gap-2.5 sm:grid-cols-4 lg:grid-cols-6">
                        @foreach ($product->images as $image)
                            <button type="button" data-gallery-open="{{ $galleryOffset + $loop->index }}" class="group/img block overflow-hidden rounded-sm bg-paper-deep" aria-label="Preview gallery image {{ $loop->iteration }}">
                                <img src="{{ $image->url }}" alt="{{ $product->name }} gallery image {{ $loop->iteration }}" loading="lazy" class="aspect-square w-full object-cover transition duration-500 group-hover/img:scale-105">
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Process --}}
    <section class="relative overflow-hidden bg-brand-950">
        <div class="pointer-events-none absolute inset-0 pattern-grid opacity-60"></div>
        <div class="shell relative section">
            <div class="reveal reveal-up max-w-2xl">
                <span class="eyebrow eyebrow-light">How it runs</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-white sm:text-4xl">
                    A clear path from brief to delivery.
                </h2>
            </div>

            <div class="mt-12 grid gap-px overflow-hidden rounded-xl border border-white/10 bg-white/10 sm:grid-cols-2 lg:grid-cols-5">
                @foreach ($process as $step)
                    <div class="reveal reveal-up bg-brand-950 p-6" style="--reveal-delay: {{ $loop->index * 50 }}ms">
                        <span class="font-display text-3xl text-gold-300/70">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="mt-4 font-display text-lg font-medium text-white">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-xs leading-relaxed text-white/50">{{ $step['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Related --}}
    @if ($related->isNotEmpty())
        <section class="section paper-texture">
            <div class="shell">
                <div class="reveal reveal-up flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                    <div class="max-w-2xl">
                        <span class="eyebrow">More categories</span>
                        <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                            Explore the rest of the gallery.
                        </h2>
                    </div>
                    <x-button :href="route('products')" variant="outline" size="md" class="shrink-0">
                        View all categories
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </x-button>
                </div>

                <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)
                        <x-product-card :product="$item" :index="$loop->index" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <div class="pt-16 sm:pt-20 lg:pt-24">
        <x-cta
            :title="'Ready to develop '.strtolower($product->name).'?'"
            description="Send us your tech pack or a simple reference. We will come back with fabric options, sampling timelines and a clear production plan."
            primaryLabel="Request a quote"
            secondaryLabel="Explore our services"
            :secondaryHref="route('services')"
        />
    </div>

    {{-- Image preview --}}
    @if ($galleryImages->isNotEmpty())
        <div
            data-lightbox
            class="fixed inset-0 z-80 hidden items-center justify-center bg-brand-950/95 p-4 backdrop-blur-sm"
            role="dialog"
            aria-modal="true"
            aria-label="{{ $product->name }} image preview"
        >
            <button type="button" data-lightbox-close class="absolute top-5 right-5 z-10 grid h-11 w-11 place-items-center rounded-full bg-white/10 text-white transition hover:bg-white/20" aria-label="Close preview">
                <x-icon name="close" class="h-5 w-5" />
            </button>

            <button type="button" data-lightbox-prev class="absolute left-3 z-10 grid h-11 w-11 place-items-center rounded-full bg-white/10 text-white transition hover:bg-white/20 sm:left-6" aria-label="Previous image">
                <x-icon name="arrow-left" class="h-5 w-5" />
            </button>

            <figure class="w-full max-w-5xl">
                <img src="" alt="" data-lightbox-image class="mx-auto max-h-[82vh] w-auto max-w-full rounded-sm object-contain">
                <figcaption data-lightbox-counter class="mt-4 text-center text-[0.68rem] font-bold tracking-[0.18em] text-white/60 uppercase"></figcaption>
            </figure>

            <button type="button" data-lightbox-next class="absolute right-3 z-10 grid h-11 w-11 place-items-center rounded-full bg-white/10 text-white transition hover:bg-white/20 sm:right-6" aria-label="Next image">
                <x-icon name="arrow-right" class="h-5 w-5" />
            </button>
        </div>
    @endif
@endsection

@push('scripts')
    @if ($galleryImages->isNotEmpty())
        <script>
            (() => {
                const lightbox = document.querySelector('[data-lightbox]');

                if (!lightbox) {
                    return;
                }

                const images = @json($galleryImages->values());
                const image = lightbox.querySelector('[data-lightbox-image]');
                const counter = lightbox.querySelector('[data-lightbox-counter]');
                const prev = lightbox.querySelector('[data-lightbox-prev]');
                const next = lightbox.querySelector('[data-lightbox-next]');
                let current = 0;

                const render = () => {
                    image.src = images[current];
                    image.alt = `Image ${current + 1} of ${images.length}`;
                    counter.textContent = `${current + 1} / ${images.length}`;
                    const multiple = images.length > 1;
                    prev.classList.toggle('hidden', !multiple);
                    next.classList.toggle('hidden', !multiple);
                };

                const open = (index) => {
                    current = index;
                    render();
                    lightbox.classList.remove('hidden');
                    lightbox.classList.add('flex');
                    document.body.style.overflow = 'hidden';
                };

                const close = () => {
                    lightbox.classList.add('hidden');
                    lightbox.classList.remove('flex');
                    document.body.style.overflow = '';
                };

                const move = (direction) => {
                    current = (current + direction + images.length) % images.length;
                    render();
                };

                document.querySelectorAll('[data-gallery-open]').forEach((button) => {
                    button.addEventListener('click', () => open(Number(button.dataset.galleryOpen || 0)));
                });

                lightbox.querySelector('[data-lightbox-close]').addEventListener('click', close);
                prev.addEventListener('click', () => move(-1));
                next.addEventListener('click', () => move(1));
                lightbox.addEventListener('click', (event) => {
                    if (event.target === lightbox) {
                        close();
                    }
                });
                document.addEventListener('keydown', (event) => {
                    if (lightbox.classList.contains('hidden')) {
                        return;
                    }

                    if (event.key === 'Escape') close();
                    if (event.key === 'ArrowLeft') move(-1);
                    if (event.key === 'ArrowRight') move(1);
                });
            })();
        </script>
    @endif
@endpush
