@extends('layouts.app')

@section('title', 'Contact Us | '.config('site.name'))
@section('meta_description', 'Talk to PS Fashion Avenue BD about your next garment programme. Send a brief, request a quote or arrange a factory visit.')

@section('content')
    @php
        $process = config('site.process');
    @endphp

    <x-page-hero
        title="Let us start a conversation."
        eyebrow="Contact us"
        current="Contact"
        subtitle="Tell us what you are working on. We will come back with fabric options, sampling timelines and a clear plan for your programme."
        image="images/hero/hero-1.jpg"
    />

    {{-- Contact form --}}
    <section class="section bg-white">
        <div class="shell">
            @if (session('status'))
                <div class="reveal reveal-up mb-8 rounded-xl border border-emerald-300 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="reveal reveal-up mb-8 rounded-xl border border-red-300 bg-red-50 px-5 py-4 text-sm text-red-800">
                    <p class="font-semibold">Please check the highlighted fields.</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid gap-10 lg:grid-cols-[1fr_1.25fr] lg:items-start lg:gap-14">
                <div class="reveal reveal-left space-y-4">
                    <span class="eyebrow">Get in touch</span>
                    <h2 class="text-2xl leading-tight font-extrabold text-slate-800 sm:text-3xl">We would love to hear from you.</h2>
                    <p class="text-sm leading-relaxed text-slate-500 sm:text-base">Reach out with a tech pack, a target price or just an idea. Our sourcing team typically replies within one business day.</p>

                    <div class="mt-7 space-y-3">
                        <a href="mailto:{{ config('site.email') }}" class="card-outline group flex items-start gap-4 p-5">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600 transition group-hover:bg-brand-700 group-hover:text-white">
                                <x-icon name="mail" class="h-5 w-5" />
                            </span>
                            <span>
                                <span class="block text-[0.64rem] font-semibold tracking-[0.16em] text-brand-600 uppercase">Email us</span>
                                <span class="mt-1 block break-all text-sm font-semibold text-slate-700">{{ config('site.email') }}</span>
                            </span>
                        </a>

                        <a href="tel:{{ config('site.phone_href') }}" class="card-outline group flex items-start gap-4 p-5">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600 transition group-hover:bg-brand-700 group-hover:text-white">
                                <x-icon name="phone" class="h-5 w-5" />
                            </span>
                            <span>
                                <span class="block text-[0.64rem] font-semibold tracking-[0.16em] text-brand-600 uppercase">Call us</span>
                                <span class="mt-1 block text-sm font-semibold text-slate-700" dir="ltr">{{ config('site.phone') }}</span>
                            </span>
                        </a>

                        <div class="card-outline flex items-start gap-4 p-5">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600">
                                <x-icon name="map-pin" class="h-5 w-5" />
                            </span>
                            <span>
                                <span class="block text-[0.64rem] font-semibold tracking-[0.16em] text-brand-600 uppercase">Visit us</span>
                                <span class="mt-1 block text-sm leading-relaxed font-semibold text-slate-700">{{ config('site.locations.0.address') }}</span>
                            </span>
                        </div>

                        <div class="card-outline flex items-start gap-4 p-5">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600">
                                <x-icon name="clock" class="h-5 w-5" />
                            </span>
                            <span>
                                <span class="block text-[0.64rem] font-semibold tracking-[0.16em] text-brand-600 uppercase">Working hours</span>
                                <span class="mt-1 block text-sm font-semibold text-slate-700">Sunday - Friday · 9:00 - 18:00 (BST)</span>
                            </span>
                        </div>
                    </div>

                    <div class="mt-7 rounded-xl border border-brand-200 bg-brand-50 p-6">
                        <h3 class="text-base font-bold text-slate-800">Prefer WhatsApp?</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-500">Send a quick message and we will pick up the conversation from there.</p>
                        <a href="https://wa.me/{{ ltrim(config('site.whatsapp'), '+') }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-brand-700 hover:text-gold-600">
                            <x-icon name="whatsapp" class="h-5 w-5" />
                            Chat on WhatsApp
                        </a>
                    </div>
                </div>

                <div class="reveal reveal-right card-outline p-6 sm:p-8">
                    <span class="eyebrow">Project enquiry</span>
                    <h2 class="mt-3 text-xl font-extrabold text-slate-800 sm:text-2xl">Tell us about your project</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500">Fields marked with an asterisk are required.</p>

                    <form action="{{ route('contact.store') }}" method="POST" class="mt-6 space-y-5" novalidate>
                        @csrf

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="name" class="mb-2 block text-xs font-semibold text-slate-700">Full name <span class="text-gold-600">*</span></label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Your name" autocomplete="name" required class="field @error('name') field-error @enderror" aria-invalid="@error('name') true @else false @enderror">
                                @error('name') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="company" class="mb-2 block text-xs font-semibold text-slate-700">Company <span class="text-slate-400">(optional)</span></label>
                                <input type="text" id="company" name="company" value="{{ old('company') }}" placeholder="Brand or company name" autocomplete="organization" class="field @error('company') field-error @enderror">
                                @error('company') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="email" class="mb-2 block text-xs font-semibold text-slate-700">Email address <span class="text-gold-600">*</span></label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@company.com" autocomplete="email" required class="field @error('email') field-error @enderror" aria-invalid="@error('email') true @else false @enderror">
                                @error('email') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="phone" class="mb-2 block text-xs font-semibold text-slate-700">Phone / WhatsApp <span class="text-slate-400">(optional)</span></label>
                                <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+880 1XXX-XXXXXX" autocomplete="tel" class="field @error('phone') field-error @enderror">
                                @error('phone') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="subject" class="mb-2 block text-xs font-semibold text-slate-700">Subject <span class="text-gold-600">*</span></label>
                                <input type="text" id="subject" name="subject" value="{{ old('subject') }}" placeholder="e.g. Knitwear programme" required class="field @error('subject') field-error @enderror" aria-invalid="@error('subject') true @else false @enderror">
                                @error('subject') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="product_category" class="mb-2 block text-xs font-semibold text-slate-700">Product category</label>
                                <select id="product_category" name="product_category" class="field @error('product_category') field-error @enderror">
                                    <option value="">Select a category</option>
                                    @foreach (config('site.products') as $product)
                                        <option value="{{ $product['name'] }}" @selected(old('product_category') === $product['name'])>{{ $product['name'] }}</option>
                                    @endforeach
                                    <option value="Other" @selected(old('product_category') === 'Other')>Other</option>
                                </select>
                                @error('product_category') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="message" class="mb-2 block text-xs font-semibold text-slate-700">Your message <span class="text-gold-600">*</span></label>
                            <textarea id="message" name="message" rows="6" placeholder="Share your requirements, target quantities, fabrics or delivery timeline..." required class="field @error('message') field-error @enderror" aria-invalid="@error('message') true @else false @enderror">{{ old('message') }}</textarea>
                            @error('message') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-wrap items-center gap-4">
                            <x-button type="submit" variant="primary" size="md">
                                Send enquiry
                                <x-icon name="send" class="h-4 w-4 transition group-hover:translate-x-1" />
                            </x-button>
                            <p class="text-xs leading-relaxed text-slate-400">We will only use your details to reply to this enquiry.</p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- Process --}}
    <section class="section bg-brand-50/40">
        <div class="shell">
            <div class="reveal reveal-up mx-auto max-w-2xl text-center">
                <span class="eyebrow justify-center">What happens next</span>
                <h2 class="mt-3 text-2xl leading-tight font-extrabold text-slate-800 sm:text-3xl">From first message to first sample.</h2>
            </div>

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                @foreach ($process as $step)
                    <div class="reveal reveal-up card-outline p-5 text-center" style="--reveal-delay: {{ $loop->index * 70 }}ms">
                        <span class="mx-auto grid h-11 w-11 place-items-center rounded-full bg-brand-700 text-sm font-extrabold text-white">
                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <h3 class="mt-4 text-base font-bold text-slate-800">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-xs leading-relaxed text-slate-500">{{ $step['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Map --}}
    <section class="section bg-white">
        <div class="shell">
            <div class="reveal reveal-up grid gap-6 lg:grid-cols-[1fr_1.4fr] lg:items-center lg:gap-10">
                <div>
                    <span class="eyebrow">Find us</span>
                    <h2 class="mt-3 text-2xl leading-tight font-extrabold text-slate-800 sm:text-3xl">Visit our sourcing office.</h2>
                    <p class="mt-4 text-sm leading-relaxed text-slate-500">{{ config('site.locations.0.address') }}</p>
                    <p class="mt-2 text-sm text-slate-500">Appointments are welcome - let us know what you would like to see and we will arrange factory visits where possible.</p>
                    <a
                        href="https://www.openstreetmap.org/search?query=Dhaka%2C%20Bangladesh"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="link-underline mt-5 inline-flex text-sm font-semibold text-brand-700"
                    >
                        Open in OpenStreetMap
                        <x-icon name="arrow-up-right" class="ml-2 h-4 w-4" />
                    </a>
                </div>

                <div class="card-outline overflow-hidden p-1.5">
                    <iframe
                        title="PS Fashion Avenue BD location on OpenStreetMap"
                        src="https://www.openstreetmap.org/export/embed.html?bbox=90.3986%2C23.7887%2C90.4146%2C23.7987&amp;layer=mapnik&amp;marker=23.7937%2C90.4066"
                        class="h-[360px] w-full rounded-lg sm:h-[420px]"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                    ></iframe>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="section bg-brand-50/40">
        <div class="shell">
            <div class="reveal reveal-up mx-auto max-w-2xl text-center">
                <span class="eyebrow justify-center">Good to know</span>
                <h2 class="mt-3 text-2xl leading-tight font-extrabold text-slate-800 sm:text-3xl">Frequently asked questions.</h2>
            </div>

            <div class="mx-auto mt-10 grid max-w-5xl gap-3 sm:grid-cols-2">
                <details class="card-outline group p-5" open>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-sm font-bold text-slate-800">
                        Can you work from our tech packs?
                        <x-icon name="chevron-down" class="h-4 w-4 shrink-0 text-brand-500 transition group-open:rotate-180" />
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-slate-500">Yes. Send your tech pack, specs or reference samples and we will review construction, materials and sampling requirements before quoting.</p>
                </details>
                <details class="card-outline group p-5">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-sm font-bold text-slate-800">
                        Do you handle small orders?
                        <x-icon name="chevron-down" class="h-4 w-4 shrink-0 text-brand-500 transition group-open:rotate-180" />
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-slate-500">We do. Minimum quantities depend on the category, fabric and development work. Tell us your range and we will suggest the best route.</p>
                </details>
                <details class="card-outline group p-5">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-sm font-bold text-slate-800">
                        Can we visit the factories?
                        <x-icon name="chevron-down" class="h-4 w-4 shrink-0 text-brand-500 transition group-open:rotate-180" />
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-slate-500">Where scheduling allows, we are happy to arrange visits to partner facilities so you can see production and compliance standards first-hand.</p>
                </details>
                <details class="card-outline group p-5">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-sm font-bold text-slate-800">
                        What is your typical lead time?
                        <x-icon name="chevron-down" class="h-4 w-4 shrink-0 text-brand-500 transition group-open:rotate-180" />
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-slate-500">Sampling is usually 7-14 days and production lead times depend on quantity and material availability. We will give you a clear timeline in the quotation.</p>
                </details>
            </div>
        </div>
    </section>
@endsection
