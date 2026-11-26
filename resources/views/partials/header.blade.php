@php
    $navLink = 'rounded-full px-3.5 py-2 text-sm font-semibold transition-colors';
    $navActive = 'text-brand-600';
    $navIdle = 'text-slate-700 hover:text-brand-600';
    $products = config('site.products');
@endphp

<header data-header class="site-header sticky top-0 z-50 border-b border-white/70 bg-[#eaf5fd]">
    <div class="shell flex min-h-[5rem] items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="group flex shrink-0 items-center" aria-label="{{ config('site.name') }} home">
            <img
                src="{{ asset('images/ps-fashion-logo.png') }}"
                alt="{{ config('site.name') }} - {{ config('site.tagline') }}"
                width="700"
                height="442"
                class="h-14 w-auto transition duration-500 group-hover:scale-[1.02] sm:h-16"
            >
        </a>

        <nav class="hidden items-center gap-0.5 lg:flex" aria-label="Primary">
            <a href="{{ route('home') }}" class="{{ $navLink }} {{ request()->routeIs('home') ? $navActive : $navIdle }}">Home</a>

            <div class="dropdown relative">
                <a
                    href="{{ route('about') }}"
                    class="{{ $navLink }} inline-flex items-center gap-1 {{ request()->routeIs('about') ? $navActive : $navIdle }}"
                    aria-haspopup="true"
                >
                    Company
                    <x-icon name="chevron-down" class="h-3.5 w-3.5" />
                </a>

                <div class="dropdown-panel absolute top-full left-0 pt-3">
                    <div class="w-60 rounded-xl border border-brand-100 bg-white p-2 shadow-xl">
                        <a href="{{ route('about') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-brand-50 hover:text-brand-600">
                            <x-icon name="office" class="h-4 w-4 text-brand-500" />
                            About Us
                        </a>
                        <a href="{{ route('about') }}#story" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-brand-50 hover:text-brand-600">
                            <x-icon name="quote" class="h-4 w-4 text-brand-500" />
                            Our Story
                        </a>
                        <a href="{{ route('about') }}#values" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-brand-50 hover:text-brand-600">
                            <x-icon name="heart" class="h-4 w-4 text-brand-500" />
                            Our Values
                        </a>
                        <a href="{{ route('about') }}#certifications" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-brand-50 hover:text-brand-600">
                            <x-icon name="shield" class="h-4 w-4 text-brand-500" />
                            Certifications
                        </a>
                    </div>
                </div>
            </div>

            <a href="{{ route('sustainability') }}" class="{{ $navLink }} {{ request()->routeIs('sustainability') ? $navActive : $navIdle }}">Sustainability</a>
            <a href="{{ route('home') }}#services" class="{{ $navLink }} {{ $navIdle }}">Services</a>
            <a href="{{ route('home') }}#factory" class="{{ $navLink }} {{ $navIdle }}">Factory</a>

            <div class="mega-menu-link relative">
                <a
                    href="{{ route('products') }}"
                    class="{{ $navLink }} inline-flex items-center gap-1 {{ request()->routeIs('products') ? $navActive : $navIdle }}"
                    aria-haspopup="true"
                >
                    Products
                    <x-icon name="chevron-down" class="h-3.5 w-3.5" />
                </a>

                <div class="mega-menu absolute top-full left-1/2 z-50 w-[660px] max-w-[calc(100vw-3rem)] pt-4">
                    <div class="rounded-xl border border-brand-100 bg-white p-3 shadow-2xl">
                        <div class="grid grid-cols-2 gap-1">
                            @foreach ($products as $product)
                                <a
                                    href="{{ route('products') }}#{{ $product['slug'] }}"
                                    class="group flex items-center gap-3 rounded-lg p-2.5 transition hover:bg-brand-50"
                                >
                                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-brand-50 text-brand-600 transition group-hover:bg-brand-600 group-hover:text-white">
                                        <x-icon :name="$product['icon']" class="h-4 w-4" />
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block truncate text-[0.82rem] font-semibold text-slate-800">{{ $product['name'] }}</span>
                                        <span class="block truncate text-[0.68rem] text-slate-400">
                                            {{ ! empty($product['children']) ? implode(', ', array_slice($product['children'], 0, 3)) : 'View range' }}
                                        </span>
                                    </span>
                                </a>
                            @endforeach
                        </div>

                        <div class="mt-3 flex items-center justify-between gap-3 rounded-lg bg-brand-50 px-4 py-3">
                            <div>
                                <p class="text-xs font-semibold text-brand-900">Need a custom programme?</p>
                                <p class="text-[0.7rem] text-slate-500">We develop products from scratch.</p>
                            </div>
                            <a href="{{ route('contact') }}" class="inline-flex shrink-0 items-center gap-1.5 text-[0.72rem] font-semibold text-brand-600 hover:text-brand-800">
                                Talk to us
                                <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <a href="{{ route('contact') }}" class="{{ $navLink }} {{ request()->routeIs('contact') ? $navActive : $navIdle }}">Contact</a>
        </nav>

        <div class="flex items-center gap-2.5">
            <div class="hidden xl:block">
                <x-button href="{{ route('contact') }}" variant="primary" size="sm">
                    Get a Quote
                    <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                </x-button>
            </div>

            <button
                type="button"
                data-mobile-toggle
                aria-expanded="false"
                aria-controls="mobile-menu"
                aria-label="Toggle navigation menu"
                class="grid h-11 w-11 place-items-center rounded-full border border-brand-200 bg-white/70 text-brand-900 transition hover:bg-white lg:hidden"
            >
                <span data-icon-open>
                    <x-icon name="menu" class="h-5 w-5" />
                </span>
                <span data-icon-close class="hidden">
                    <x-icon name="close" class="h-5 w-5" />
                </span>
            </button>
        </div>
    </div>

    <div id="mobile-menu" data-mobile-menu class="mobile-menu absolute inset-x-0 top-full z-40 border-t border-brand-100 bg-white shadow-2xl lg:hidden">
        <nav class="shell py-4" aria-label="Mobile">
            <div class="flex flex-col gap-1">
                <a href="{{ route('home') }}" class="rounded-lg px-4 py-3 text-sm font-semibold {{ request()->routeIs('home') ? 'bg-brand-50 text-brand-600' : 'text-slate-700' }}">Home</a>

                <details class="group mt-1 rounded-lg bg-brand-50/70">
                    <summary class="flex cursor-pointer list-none items-center justify-between px-4 py-3 text-sm font-semibold text-slate-800 [&::-webkit-details-marker]:hidden">
                        <span>Company</span>
                        <x-icon name="chevron-down" class="h-4 w-4 text-brand-600 transition group-open:rotate-180" />
                    </summary>
                    <div class="flex flex-col gap-1 px-4 pb-4">
                        <a href="{{ route('about') }}" class="rounded-md bg-white px-3 py-2 text-xs font-medium text-slate-600">About Us</a>
                        <a href="{{ route('about') }}#story" class="rounded-md bg-white px-3 py-2 text-xs font-medium text-slate-600">Our Story</a>
                        <a href="{{ route('about') }}#values" class="rounded-md bg-white px-3 py-2 text-xs font-medium text-slate-600">Our Values</a>
                        <a href="{{ route('about') }}#certifications" class="rounded-md bg-white px-3 py-2 text-xs font-medium text-slate-600">Certifications</a>
                    </div>
                </details>

                <a href="{{ route('sustainability') }}" class="mt-1 rounded-lg px-4 py-3 text-sm font-semibold {{ request()->routeIs('sustainability') ? 'bg-brand-50 text-brand-600' : 'text-slate-700' }}">Sustainability</a>
                <a href="{{ route('home') }}#services" class="rounded-lg px-4 py-3 text-sm font-semibold text-slate-700">Services</a>
                <a href="{{ route('home') }}#factory" class="rounded-lg px-4 py-3 text-sm font-semibold text-slate-700">Factory</a>

                <details class="group mt-1 rounded-lg bg-brand-50/70">
                    <summary class="flex cursor-pointer list-none items-center justify-between px-4 py-3 text-sm font-semibold text-slate-800 [&::-webkit-details-marker]:hidden">
                        <span>Products</span>
                        <x-icon name="chevron-down" class="h-4 w-4 text-brand-600 transition group-open:rotate-180" />
                    </summary>
                    <div class="flex flex-wrap gap-2 px-4 pb-4">
                        @foreach ($products as $product)
                            <a
                                href="{{ route('products') }}#{{ $product['slug'] }}"
                                class="rounded-full border border-brand-200 bg-white px-3 py-1.5 text-xs font-medium text-brand-700 transition hover:border-brand-600 hover:bg-brand-600 hover:text-white"
                            >
                                {{ $product['name'] }}
                            </a>
                        @endforeach
                    </div>
                </details>

                <a href="{{ route('contact') }}" class="mt-1 rounded-lg px-4 py-3 text-sm font-semibold {{ request()->routeIs('contact') ? 'bg-brand-50 text-brand-600' : 'text-slate-700' }}">Contact</a>
            </div>

            <div class="mt-4 flex flex-col gap-3 border-t border-brand-100 pt-5">
                <x-button href="{{ route('contact') }}" variant="primary" size="md" class="w-full">
                    Get a Quote
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </x-button>

                <a href="mailto:{{ config('site.email') }}" class="flex items-center gap-2.5 text-xs text-slate-500">
                    <x-icon name="mail" class="h-4 w-4 text-brand-600" />
                    {{ config('site.email') }}
                </a>
                <a href="tel:{{ config('site.phone_href') }}" class="flex items-center gap-2.5 text-xs text-slate-500">
                    <x-icon name="phone" class="h-4 w-4 text-brand-600" />
                    {{ config('site.phone') }}
                </a>
            </div>
        </nav>
    </div>
</header>
