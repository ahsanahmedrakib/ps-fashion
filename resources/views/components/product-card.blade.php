@props(['product', 'index' => 0])

<a
    href="{{ route('products') }}#{{ $product['slug'] }}"
    class="product-card card-outline group block focus-visible:outline-none"
    aria-label="{{ $product['name'] }} - view product category"
>
    <div class="product-media relative aspect-[4/3] overflow-hidden bg-brand-50">
        <img
            src="{{ asset($product['image']) }}"
            alt="{{ $product['name'] }} sourced and manufactured through {{ config('site.name') }}"
            loading="lazy"
            decoding="async"
            class="h-full w-full object-cover"
        >

        <span class="absolute top-3 left-3 rounded-md bg-white/90 px-2.5 py-1 text-[0.6rem] font-bold tracking-[0.14em] text-brand-700 backdrop-blur">
            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
        </span>

        <span class="product-arrow absolute right-3 bottom-3 grid h-9 w-9 place-items-center rounded-full bg-white text-brand-700 shadow-sm">
            <x-icon name="arrow-up-right" class="h-4 w-4" />
        </span>
    </div>

    <div class="p-4 text-center">
        <h3 class="card-title">{{ $product['name'] }}</h3>

        <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-slate-500">
            {{ $product['summary'] }}
        </p>

        <span class="mt-3 inline-flex items-center gap-1 text-[0.68rem] font-semibold text-brand-600">
            View category
            <x-icon name="arrow-right" class="h-3 w-3 transition group-hover:translate-x-1" />
        </span>
    </div>
</a>
