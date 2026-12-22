@php
    $headOffice = config('site.locations')[0];
@endphp

<footer class="relative overflow-hidden bg-brand-950 text-white/65">
    <div class="pointer-events-none absolute inset-0 pattern-grid opacity-60"></div>
    <div class="pointer-events-none absolute -top-32 right-0 h-80 w-80 rounded-full bg-gold-500/10 blur-3xl"></div>

    <div class="relative">
        <div class="shell border-b border-white/10 py-14 lg:py-16">
            <div class="grid gap-12 lg:grid-cols-[1.4fr_0.8fr_0.8fr_1fr]">
                <div>
                    <a href="{{ route('home') }}" class="inline-flex items-center" aria-label="{{ config('site.name') }} home">
                        <img src="{{ asset('images/ps-fashion-logo-light.png') }}" alt="{{ config('site.name') }}" width="700" height="442" class="h-14 w-auto">
                    </a>

                    <p class="mt-5 max-w-sm text-sm leading-relaxed text-white/55">
                        {{ config('site.description') }}
                    </p>

                    <p class="mt-3 text-[0.62rem] font-bold tracking-[0.16em] text-gold-300/80 uppercase">
                        {{ config('site.slogans.lifestyle') }}
                    </p>

                    <div class="mt-6 flex items-center gap-2">
                        @foreach (config('site.socials') as $social)
                            <a href="{{ $social['url'] }}" aria-label="{{ $social['name'] }}"
                                class="grid h-9 w-9 place-items-center rounded-full border border-white/15 text-white/70 transition hover:border-gold-400 hover:bg-gold-400 hover:text-brand-950">
                                <x-icon :name="$social['icon']" class="h-4 w-4" />
                            </a>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h2 class="text-[0.68rem] font-bold tracking-[0.2em] text-gold-300 uppercase">Company</h2>
                    <ul class="mt-5 space-y-3 text-sm">
                        <li><a href="{{ route('about') }}" class="transition hover:text-white">About Us</a></li>
                        <li><a href="{{ route('services') }}" class="transition hover:text-white">Our Services</a></li>
                        <li><a href="{{ route('quality') }}" class="transition hover:text-white">Quality</a></li>
                        <li><a href="{{ route('compliance') }}" class="transition hover:text-white">Compliance</a></li>
                        <li><a href="{{ route('innovation') }}" class="transition hover:text-white">Innovation</a></li>
                        <li><a href="{{ route('career') }}" class="transition hover:text-white">Career</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-[0.68rem] font-bold tracking-[0.2em] text-gold-300 uppercase">Gallery</h2>
                    <ul class="mt-5 space-y-3 text-sm">
                        @foreach ($galleryProducts as $product)
                            <li>
                                <a href="{{ route('products.show', $product->slug) }}" class="transition hover:text-white">{{ $product->name }}</a>
                            </li>
                        @endforeach
                        <li><a href="{{ route('sustainability') }}" class="transition hover:text-white">Sustainability</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-[0.68rem] font-bold tracking-[0.2em] text-gold-300 uppercase">Get in touch</h2>
                    <div class="mt-5 space-y-3.5 text-sm">
                        <a href="mailto:{{ config('site.email') }}" class="flex items-start gap-2.5 transition hover:text-white">
                            <x-icon name="mail" class="mt-0.5 h-4 w-4 shrink-0 text-gold-400" />
                            {{ config('site.email') }}
                        </a>
                        <a href="tel:{{ config('site.phone_href') }}" class="flex items-start gap-2.5 transition hover:text-white">
                            <x-icon name="phone" class="mt-0.5 h-4 w-4 shrink-0 text-gold-400" />
                            {{ config('site.phone') }}
                        </a>
                        <a href="{{ config('site.website') }}" target="_blank" rel="noopener noreferrer" class="flex items-start gap-2.5 transition hover:text-white">
                            <x-icon name="globe" class="mt-0.5 h-4 w-4 shrink-0 text-gold-400" />
                            {{ str_replace(['https://', 'http://'], '', config('site.website')) }}
                        </a>
                        <p class="flex items-start gap-2.5">
                            <x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-gold-400" />
                            {{ $headOffice['address'] }}
                        </p>
                        <p class="flex items-start gap-2.5">
                            <x-icon name="clock" class="mt-0.5 h-4 w-4 shrink-0 text-gold-400" />
                            {{ config('site.hours') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="shell flex flex-col gap-3 py-5 text-xs text-white/40 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} {{ rtrim(config('site.name'), '.') }}. All rights reserved. <a href="{{ route('admin.login') }}" class="ml-1 transition hover:text-white">Admin</a></p>
            <p class="tracking-[0.08em] uppercase">{{ config('site.slogans.audience') }} · {{ config('site.slogans.manufacturing') }}</p>
            <p>
                Design &amp; Development by <a href="https://bct.com.bd" target="_blank" class="font-semibold text-gold-300/80 transition hover:text-gold-300">Bismillah Computer &amp; Technology</a>
            </p>
        </div>
    </div>
</footer>
