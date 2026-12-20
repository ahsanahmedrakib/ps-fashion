@php
    $navLink = 'nav-link inline-flex items-center gap-1 py-2 text-[0.68rem] font-bold tracking-[0.13em] uppercase transition-colors';
    $navActive = 'text-brand-900 is-active';
    $navIdle = 'text-brand-600 hover:text-brand-900';
@endphp

<header data-header class="site-header sticky top-0 z-50 border-b border-line/60 bg-paper/95">
    {{-- Utility bar --}}
    <div class="hidden bg-brand-900 text-white/70 lg:block">
        <div class="shell flex h-9 items-center justify-between text-[0.66rem] font-medium tracking-[0.04em]">
            <p class="flex items-center gap-2">
                <span class="h-1.5 w-1.5 rounded-full bg-gold-400"></span>
                Your apparel sourcing office in Dhaka, Bangladesh
            </p>
            <div class="flex items-center gap-6">
                <a href="mailto:{{ config('site.email') }}" class="flex items-center gap-1.5 transition hover:text-gold-300">
                    <x-icon name="mail" class="h-3.5 w-3.5" />
                    {{ config('site.email') }}
                </a>
                <a href="tel:{{ config('site.phone_href') }}" class="flex items-center gap-1.5 transition hover:text-gold-300">
                    <x-icon name="phone" class="h-3.5 w-3.5" />
                    {{ config('site.phone') }}
                </a>
                <span class="flex items-center gap-2">
                    @foreach (config('site.socials') as $social)
                        <a href="{{ $social['url'] }}" aria-label="{{ $social['name'] }}" class="transition hover:text-gold-300">
                            <x-icon :name="$social['icon']" class="h-3.5 w-3.5" />
                        </a>
                    @endforeach
                </span>
            </div>
        </div>
    </div>

    <div class="shell flex min-h-22 items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="group flex shrink-0 items-center" aria-label="{{ config('site.name') }} home">
            <img
                src="{{ asset('images/ps-fashion-logo.png') }}"
                alt="{{ config('site.name') }} - {{ config('site.tagline') }}"
                width="700"
                height="442"
                class="h-14 w-auto transition duration-500 group-hover:scale-[1.015] sm:h-17"
            >
        </a>

        <nav class="hidden items-center gap-4 xl:flex 2xl:gap-5" aria-label="Primary">
            <a href="{{ route('home') }}" class="{{ $navLink }} {{ request()->routeIs('home') ? $navActive : $navIdle }}">Home</a>

            <div class="dropdown relative">
                <a
                    href="{{ route('about') }}"
                    class="{{ $navLink }} {{ request()->routeIs('about*') ? $navActive : $navIdle }}"
                    aria-haspopup="true"
                >
                    About Us
                    <x-icon name="chevron-down" class="h-3 w-3" />
                </a>

                <div class="dropdown-panel absolute top-full left-0 pt-3">
                    <div class="w-64 rounded-lg border border-line bg-white p-2 shadow-xl">
                        @foreach ([
                            ['Company Profile', route('about.profile'), 'office', 'about.profile'],
                            ['Vision', route('about.vision'), 'target', 'about.vision'],
                            ['MD\'s Message', route('about.message'), 'quote', 'about.message'],
                            ['Chairman\'s Message', route('about.chairman-message'), 'award', 'about.chairman-message'],
                            ['Director\'s Message', route('about.director-message'), 'briefcase', 'about.director-message'],
                            ['Our Management', route('about.management'), 'users', 'about.management'],
                            ['Sister Concern', route('about.sister-concern'), 'globe', 'about.sister-concern'],
                            ['Video', route('about.video'), 'play', 'about.video'],
                        ] as [$label, $href, $icon, $route])
                            <a href="{{ $href }}" class="flex items-center gap-2.5 rounded-md px-3 py-2.5 text-[0.78rem] font-medium transition hover:bg-paper hover:text-brand-900 {{ request()->routeIs($route) ? 'bg-paper text-brand-900' : 'text-brand-600' }}">
                                <x-icon :name="$icon" class="h-4 w-4 text-gold-500" />
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <a href="{{ route('services') }}" class="{{ $navLink }} {{ request()->routeIs('services') ? $navActive : $navIdle }}">Our Services</a>

            <div class="mega-menu-link relative">
                <a
                    href="{{ route('products') }}"
                    class="{{ $navLink }} {{ request()->routeIs('products*') ? $navActive : $navIdle }}"
                    aria-haspopup="true"
                >
                    Product Gallery
                    <x-icon name="chevron-down" class="h-3 w-3" />
                </a>

                <div class="mega-menu absolute top-full left-1/2 z-50 w-107.5 max-w-[calc(100vw-3rem)] pt-4">
                    <div class="rounded-lg border border-line bg-white p-3 shadow-2xl">
                        <div class="grid gap-1">
                            @foreach ($galleryProducts as $product)
                                <a
                                    href="{{ route('products.show', $product->slug) }}"
                                    class="group flex items-center gap-3 rounded-md p-2 transition hover:bg-paper"
                                >
                                    <span class="h-11 w-14 shrink-0 overflow-hidden rounded-sm bg-paper-deep">
                                        @if ($product->cover_url)
                                            <img src="{{ $product->cover_url }}" alt="" loading="lazy" class="h-full w-full object-cover">
                                        @endif
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-[0.8rem] font-semibold text-brand-800">{{ $product->name }}</span>
                                        <span class="block truncate text-[0.68rem] text-slate-400">{{ implode(', ', array_slice($product->children ?? [], 0, 3)) }}</span>
                                    </span>
                                    <x-icon name="arrow-right" class="h-4 w-4 shrink-0 text-gold-500 transition group-hover:translate-x-0.5" />
                                </a>
                            @endforeach
                        </div>

                        <a href="{{ route('products') }}" class="mt-2 flex items-center justify-between rounded-md bg-brand-900 px-4 py-3 text-[0.72rem] font-bold tracking-[0.12em] text-white uppercase transition hover:bg-brand-800">
                            View full gallery
                            <x-icon name="arrow-up-right" class="h-4 w-4 text-gold-300" />
                        </a>
                    </div>
                </div>
            </div>

            <a href="{{ route('quality') }}" class="{{ $navLink }} {{ request()->routeIs('quality') ? $navActive : $navIdle }}">Quality</a>
            <a href="{{ route('compliance') }}" class="{{ $navLink }} {{ request()->routeIs('compliance') ? $navActive : $navIdle }}">Compliance</a>
            <a href="{{ route('innovation') }}" class="{{ $navLink }} {{ request()->routeIs('innovation') ? $navActive : $navIdle }}">Innovation</a>
            <a href="{{ route('career') }}" class="{{ $navLink }} {{ request()->routeIs('career') ? $navActive : $navIdle }}">Career</a>
            <a href="{{ route('contact') }}" class="{{ $navLink }} {{ request()->routeIs('contact') ? $navActive : $navIdle }}">Contact</a>
        </nav>

        <div class="flex items-center gap-2.5">
            <button
                type="button"
                data-mobile-toggle
                aria-expanded="false"
                aria-controls="mobile-menu"
                aria-label="Toggle navigation menu"
                class="grid h-11 w-11 place-items-center rounded-full border border-line bg-white/70 text-brand-900 transition hover:bg-white xl:hidden"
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

    <div id="mobile-menu" data-mobile-menu class="mobile-menu absolute inset-x-0 top-full z-40 border-t border-line bg-paper shadow-2xl xl:hidden">
        <nav class="shell py-4" aria-label="Mobile">
            <div class="flex flex-col gap-1">
                <a href="{{ route('home') }}" class="rounded-md px-4 py-3 text-sm font-semibold {{ request()->routeIs('home') ? 'bg-white text-brand-900' : 'text-brand-700' }}">Home</a>

                <details class="group mt-1 rounded-md bg-white/70">
                    <summary class="flex cursor-pointer list-none items-center justify-between px-4 py-3 text-sm font-semibold text-brand-800 [&::-webkit-details-marker]:hidden">
                        <span>About Us</span>
                        <x-icon name="chevron-down" class="h-4 w-4 text-gold-600 transition group-open:rotate-180" />
                    </summary>
                    <div class="flex flex-col gap-1 px-4 pb-4">
                        @foreach ([
                            ['Company Profile', route('about.profile'), 'about.profile'],
                            ['Vision', route('about.vision'), 'about.vision'],
                            ['MD\'s Message', route('about.message'), 'about.message'],
                            ['Chairman\'s Message', route('about.chairman-message'), 'about.chairman-message'],
                            ['Director\'s Message', route('about.director-message'), 'about.director-message'],
                            ['Our Management', route('about.management'), 'about.management'],
                            ['Sister Concern', route('about.sister-concern'), 'about.sister-concern'],
                            ['Video', route('about.video'), 'about.video'],
                        ] as [$label, $href, $route])
                            <a href="{{ $href }}" class="rounded-sm px-3 py-2 text-xs font-medium {{ request()->routeIs($route) ? 'bg-paper text-brand-900' : 'bg-white text-brand-600' }}">{{ $label }}</a>
                        @endforeach
                    </div>
                </details>

                <a href="{{ route('services') }}" class="mt-1 rounded-md px-4 py-3 text-sm font-semibold {{ request()->routeIs('services') ? 'bg-white text-brand-900' : 'text-brand-700' }}">Our Services</a>

                <details class="group mt-1 rounded-md bg-white/70">
                    <summary class="flex cursor-pointer list-none items-center justify-between px-4 py-3 text-sm font-semibold text-brand-800 [&::-webkit-details-marker]:hidden">
                        <span>Product Gallery</span>
                        <x-icon name="chevron-down" class="h-4 w-4 text-gold-600 transition group-open:rotate-180" />
                    </summary>
                    <div class="flex flex-col gap-1 px-4 pb-4">
                        @foreach ($galleryProducts as $product)
                            <a href="{{ route('products.show', $product->slug) }}" class="rounded-sm bg-white px-3 py-2 text-xs font-medium text-brand-600">{{ $product->name }}</a>
                        @endforeach
                    </div>
                </details>

                @foreach ([
                    ['Quality', route('quality'), 'quality'],
                    ['Compliance', route('compliance'), 'compliance'],
                    ['Innovation', route('innovation'), 'innovation'],
                    ['Career', route('career'), 'career'],
                    ['Contact', route('contact'), 'contact'],
                ] as [$label, $href, $route])
                    <a href="{{ $href }}" class="mt-1 rounded-md px-4 py-3 text-sm font-semibold {{ request()->routeIs($route) ? 'bg-white text-brand-900' : 'text-brand-700' }}">{{ $label }}</a>
                @endforeach
            </div>

            <div class="mt-4 flex flex-col gap-3 border-t border-line pt-5">
                <a href="mailto:{{ config('site.email') }}" class="flex items-center gap-2.5 text-xs text-brand-600">
                    <x-icon name="mail" class="h-4 w-4 text-gold-600" />
                    {{ config('site.email') }}
                </a>
                <a href="tel:{{ config('site.phone_href') }}" class="flex items-center gap-2.5 text-xs text-brand-600">
                    <x-icon name="phone" class="h-4 w-4 text-gold-600" />
                    {{ config('site.phone') }}
                </a>
            </div>
        </nav>
    </div>
</header>
