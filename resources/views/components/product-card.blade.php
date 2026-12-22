@props(['product', 'index' => 0])

<a
    href="{{ route('products.show', $product->slug) }}"
    class="product-card group block focus-visible:outline-none"
    aria-label="{{ $product->name }} - view product category"
>
    <div class="product-media relative aspect-4/5 overflow-hidden rounded-sm bg-paper-deep">
        @if ($product->cover_url)
            <img
                src="{{ $product->cover_url }}"
                alt="{{ $product->name }} sourced and developed through {{ config('site.name') }}"
                loading="lazy"
                decoding="async"
                class="h-full w-full object-cover"
            >
        @endif
        @if ($product->cover_url_2)
            <img
                src="{{ $product->cover_url_2 }}"
                alt=""
                loading="lazy"
                decoding="async"
                class="product-hover-img absolute inset-0 h-full w-full object-cover"
            >
        @endif
        <div class="absolute inset-0 bg-linear-to-t from-brand-950/75 via-brand-950/5 to-transparent"></div>

        <span class="absolute top-3 left-3 font-display text-sm text-white/80">
            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
        </span>

        <span class="product-arrow absolute top-3 right-3 grid h-9 w-9 place-items-center rounded-full bg-white/90 text-brand-900 backdrop-blur">
            <x-icon name="arrow-up-right" class="h-4 w-4" />
        </span>

        <div class="absolute inset-x-0 bottom-0 p-5">
            <h3 class="font-display text-2xl leading-tight font-medium text-white">{{ $product->name }}</h3>
            <p class="mt-1 text-[0.68rem] font-semibold tracking-widest text-gold-200 uppercase">
                {{ implode(' · ', array_slice($product->children ?? [], 0, 3)) }}
            </p>
        </div>
    </div>
</a>
