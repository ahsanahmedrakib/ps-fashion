@php
    $locations = config('site.locations');
    $headOffice = $locations[0];
@endphp

<footer class="relative overflow-hidden bg-gradient-to-b from-brand-100 via-brand-50 to-white">
    <div class="absolute inset-x-0 top-0 h-px bg-white/70"></div>
    <div class="absolute -top-24 right-10 h-64 w-64 rounded-full bg-white/50 blur-3xl"></div>

    <div class="shell relative">
        <div class="grid gap-10 py-14 lg:grid-cols-12 lg:gap-8 lg:py-16">
            <div class="lg:col-span-5">
                <a href="{{ route('home') }}" class="inline-flex items-center" aria-label="{{ config('site.name') }} home">
                    <img src="{{ asset('images/ps-fashion-logo.png') }}" alt="{{ config('site.name') }}" width="700" height="442" class="h-14 w-auto">
                </a>

                <p class="mt-5 max-w-md text-sm leading-relaxed text-slate-600">
                    {{ config('site.description') }}
                </p>

                <div class="mt-5 space-y-2.5 text-sm">
                    <a href="mailto:{{ config('site.email') }}" class="flex items-center gap-2.5 text-slate-600 transition hover:text-brand-600">
                        <x-icon name="mail" class="h-4 w-4 text-brand-600" />
                        {{ config('site.email') }}
                    </a>
                    <a href="tel:{{ config('site.phone_href') }}" class="flex items-center gap-2.5 text-slate-600 transition hover:text-brand-600">
                        <x-icon name="phone" class="h-4 w-4 text-brand-600" />
                        {{ config('site.phone') }}
                    </a>
                    <p class="flex items-start gap-2.5 text-slate-600">
                        <x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-brand-600" />
                        {{ $headOffice['address'] }}
                    </p>
                </div>

                <div class="mt-6 flex items-center gap-2">
                    @foreach (config('site.socials') as $social)
                        <a href="{{ $social['url'] }}" aria-label="{{ $social['name'] }}"
                            class="grid h-9 w-9 place-items-center rounded-full bg-white text-brand-700 shadow-sm transition hover:-translate-y-0.5 hover:bg-brand-700 hover:text-white">
                            <x-icon :name="$social['icon']" class="h-4 w-4" />
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-3">
                <h2 class="text-lg font-bold text-slate-800">Useful Links</h2>
                <ul class="mt-5 space-y-3 text-sm">
                    <li><a href="{{ route('home') }}#services" class="text-slate-600 transition hover:text-brand-600">Services</a></li>
                    <li><a href="{{ route('about') }}" class="text-slate-600 transition hover:text-brand-600">Company</a></li>
                    <li><a href="{{ route('home') }}#factory" class="text-slate-600 transition hover:text-brand-600">Factory</a></li>
                    <li><a href="{{ route('sustainability') }}" class="text-slate-600 transition hover:text-brand-600">Sustainability</a></li>
                    <li><a href="{{ route('about') }}#values" class="text-slate-600 transition hover:text-brand-600">Our Partners</a></li>
                    <li><a href="{{ route('products') }}" class="text-slate-600 transition hover:text-brand-600">Gallery</a></li>
                </ul>
            </div>

            <div class="lg:col-span-4">
                <h2 class="text-lg font-bold text-slate-800">Follow us on Maps</h2>
                <div class="mt-5 overflow-hidden rounded-lg border border-brand-200 bg-white shadow-sm">
                    <iframe
                        title="PS Fashion Avenue BD location map"
                        src="https://www.openstreetmap.org/export/embed.html?bbox=90.3986%2C23.7887%2C90.4146%2C23.7987&amp;layer=mapnik&amp;marker=23.7937%2C90.4066"
                        class="h-[230px] w-full border-0"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                    ></iframe>
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-3 border-t border-brand-200/70 py-5 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} {{ rtrim(config('site.name'), '.') }}. All rights reserved.</p>
            <p>
                Design &amp; Development by <a href="https://bct.com.bd" target="_blank" class="font-semibold text-brand-600 hover:text-brand-800">Bismillah Computer &amp; Technology</a>
            </p>
        </div>
    </div>
</footer>
