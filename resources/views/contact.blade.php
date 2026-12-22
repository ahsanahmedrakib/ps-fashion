@extends('layouts.app')

@section('title', 'Contact Us | '.config('site.name'))
@section('meta_description', 'Talk to PS Fashion Avenue BD about your next garment programme. Send a brief, request a quote or arrange a conversation with our Dhaka team.')

@section('content')
    @php
        $process = config('site.process');
        $headOffice = config('site.locations')[0];
    @endphp

    <x-page-hero
        title="Let us start a conversation."
        eyebrow="Contact us"
        current="Contact"
        subtitle="Tell us what you are working on. We will come back with fabric options, sampling timelines and a clear plan for your programme."
        image="images/office/office-17.jpeg"
    />

    <section class="section paper-texture">
        <div class="shell">
            @if (session('success'))
                <div class="reveal reveal-up mb-8 rounded-xl border border-leaf-300 bg-leaf-50 px-5 py-4 text-sm font-medium text-leaf-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="reveal reveal-up mb-8 rounded-xl border border-ember-300 bg-ember-50 px-5 py-4 text-sm text-ember-700">
                    <p class="font-semibold">Please check the highlighted fields.</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid gap-10 lg:grid-cols-[0.8fr_1.2fr] lg:items-start lg:gap-16">
                <div class="reveal reveal-left">
                    <span class="eyebrow">Get in touch</span>
                    <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">We would love to hear from you.</h2>
                    <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">Reach out with a tech pack, a target price or just an idea. Our sourcing team typically replies within one business day.</p>
                    <p class="mt-2 font-display text-lg italic text-brand-700">We would be happy to reply!</p>

                    <div class="mt-8 space-y-3">
                        <a href="mailto:{{ config('site.email') }}" class="group flex items-start gap-4 rounded-xl border border-line bg-cream p-5 transition hover:border-gold-300">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-white text-gold-600 shadow-sm transition group-hover:bg-gold-400 group-hover:text-brand-950">
                                <x-icon name="mail" class="h-5 w-5" />
                            </span>
                            <span>
                                <span class="block text-[0.62rem] font-bold tracking-[0.14em] text-gold-600 uppercase">Email us</span>
                                <span class="mt-1 block break-all text-sm font-semibold text-brand-800">{{ config('site.email') }}</span>
                            </span>
                        </a>

                        <a href="{{ config('site.website') }}" target="_blank" rel="noopener noreferrer" class="group flex items-start gap-4 rounded-xl border border-line bg-cream p-5 transition hover:border-gold-300">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-white text-gold-600 shadow-sm transition group-hover:bg-gold-400 group-hover:text-brand-950">
                                <x-icon name="globe" class="h-5 w-5" />
                            </span>
                            <span>
                                <span class="block text-[0.62rem] font-bold tracking-[0.14em] text-gold-600 uppercase">Website</span>
                                <span class="mt-1 block break-all text-sm font-semibold text-brand-800">{{ str_replace(['https://', 'http://'], '', config('site.website')) }}</span>
                            </span>
                        </a>

                        <a href="tel:{{ config('site.phone_href') }}" class="group flex items-start gap-4 rounded-xl border border-line bg-cream p-5 transition hover:border-gold-300">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-white text-gold-600 shadow-sm transition group-hover:bg-gold-400 group-hover:text-brand-950">
                                <x-icon name="phone" class="h-5 w-5" />
                            </span>
                            <span>
                                <span class="block text-[0.62rem] font-bold tracking-[0.14em] text-gold-600 uppercase">Call us</span>
                                <span class="mt-1 block text-sm font-semibold text-brand-800" dir="ltr">{{ config('site.phone') }}</span>
                            </span>
                        </a>

                        <div class="flex items-start gap-4 rounded-xl border border-line bg-cream p-5">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-white text-gold-600 shadow-sm">
                                <x-icon name="map-pin" class="h-5 w-5" />
                            </span>
                            <span>
                                <span class="block text-[0.62rem] font-bold tracking-[0.14em] text-gold-600 uppercase">Visit us</span>
                                <span class="mt-1 block text-sm leading-relaxed font-semibold text-brand-800">{{ $headOffice['address'] }}</span>
                            </span>
                        </div>

                        <div class="flex items-start gap-4 rounded-xl border border-line bg-cream p-5">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-white text-gold-600 shadow-sm">
                                <x-icon name="clock" class="h-5 w-5" />
                            </span>
                            <span>
                                <span class="block text-[0.62rem] font-bold tracking-[0.14em] text-gold-600 uppercase">Working hours</span>
                                <span class="mt-1 block text-sm font-semibold text-brand-800">{{ config('site.hours') }}</span>
                            </span>
                        </div>
                    </div>

                    <div class="mt-6 rounded-xl bg-brand-950 p-6 text-white">
                        <h3 class="font-display text-lg font-medium text-white">Prefer WhatsApp?</h3>
                        <p class="mt-2 text-sm leading-relaxed text-white/55">Send a quick message and we will pick up the conversation from there.</p>
                        <a href="https://wa.me/{{ ltrim(config('site.whatsapp'), '+') }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-gold-300 hover:text-gold-200">
                            <x-icon name="whatsapp" class="h-5 w-5" />
                            Chat on WhatsApp
                        </a>
                    </div>
                </div>

                <div class="reveal reveal-right rounded-xl border border-line bg-cream p-6 sm:p-8 lg:p-10">
                    <span class="eyebrow">Project enquiry</span>
                    <h2 class="mt-4 font-display text-2xl font-medium text-ink sm:text-3xl">Tell us about your project</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500">Fields marked with an asterisk are required.</p>

                    <form action="{{ route('contact.store') }}" method="POST" class="mt-6 space-y-5" novalidate data-ajax-form>
                        @csrf

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="name" class="mb-2 block text-xs font-semibold text-brand-800">Full name <span class="text-ember-500">*</span></label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Your name" autocomplete="name" required class="field @error('name') field-error @enderror" aria-invalid="@error('name') true @else false @enderror">
                                @error('name') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="company" class="mb-2 block text-xs font-semibold text-brand-800">Company <span class="text-slate-400">(optional)</span></label>
                                <input type="text" id="company" name="company" value="{{ old('company') }}" placeholder="Brand or company name" autocomplete="organization" class="field @error('company') field-error @enderror">
                                @error('company') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="email" class="mb-2 block text-xs font-semibold text-brand-800">Email address <span class="text-ember-500">*</span></label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@company.com" autocomplete="email" required class="field @error('email') field-error @enderror" aria-invalid="@error('email') true @else false @enderror">
                                @error('email') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="phone" class="mb-2 block text-xs font-semibold text-brand-800">Phone / WhatsApp <span class="text-slate-400">(optional)</span></label>
                                <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+880 1XXX-XXXXXX" autocomplete="tel" class="field @error('phone') field-error @enderror">
                                @error('phone') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="subject" class="mb-2 block text-xs font-semibold text-brand-800">Subject <span class="text-ember-500">*</span></label>
                                <input type="text" id="subject" name="subject" value="{{ old('subject') }}" placeholder="e.g. Knitwear programme" required class="field @error('subject') field-error @enderror" aria-invalid="@error('subject') true @else false @enderror">
                                @error('subject') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="product_category" class="mb-2 block text-xs font-semibold text-brand-800">Product category</label>
                                <select id="product_category" name="product_category" class="field @error('product_category') field-error @enderror">
                                    <option value="">Select a category</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->name }}" @selected(old('product_category') === $product->name)>{{ $product->name }}</option>
                                    @endforeach
                                    <option value="Other" @selected(old('product_category') === 'Other')>Other</option>
                                </select>
                                @error('product_category') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="message" class="mb-2 block text-xs font-semibold text-brand-800">Your message <span class="text-ember-500">*</span></label>
                            <textarea id="message" name="message" rows="6" placeholder="Share your requirements, target quantities, fabrics or delivery timeline..." required class="field @error('message') field-error @enderror" aria-invalid="@error('message') true @else false @enderror">{{ old('message') }}</textarea>
                            @error('message') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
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

    <section class="section bg-cream">
        <div class="shell">
            <div class="reveal reveal-up mx-auto max-w-2xl text-center">
                <span class="eyebrow justify-center">What happens next</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">From first message to first sample.</h2>
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-5 lg:gap-4">
                @foreach ($process as $step)
                    <div class="reveal reveal-up border-t border-line pt-5" style="--reveal-delay: {{ $loop->index * 60 }}ms">
                        <span class="font-display text-sm text-gold-600">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="mt-3 font-display text-lg font-medium text-ink">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-xs leading-relaxed text-slate-500">{{ $step['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section paper-texture">
        <div class="shell">
            <div class="reveal reveal-up grid gap-6 lg:grid-cols-[0.8fr_1.2fr] lg:items-center lg:gap-12">
                <div>
                    <span class="eyebrow">Find us</span>
                    <h2 class="mt-5 font-display text-3xl leading-tight font-medium text-ink sm:text-4xl">Visit our sourcing office.</h2>
                    <p class="mt-4 text-sm leading-relaxed text-slate-500">{{ $headOffice['address'] }}</p>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500">Appointments are welcome - let us know what you would like to see and we will arrange vendor visits where possible.</p>
                    <a
                        href="https://www.google.com/maps/search/?api=1&query=23.87210739598447,90.402436204104"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="link-underline mt-5 inline-flex items-center gap-2 text-sm font-semibold text-brand-800"
                    >
                        Open in Google Maps
                        <x-icon name="arrow-up-right" class="h-4 w-4" />
                    </a>
                </div>

                <div class="overflow-hidden rounded-xl border border-line p-1.5">
                    <iframe
                        title="PS Fashion Avenue BD location on Google Maps"
                        src="https://maps.google.com/maps?q=23.87210739598447,90.402436204104&z=17&t=k&output=embed"
                        class="h-85 w-full rounded-lg sm:h-105"
                        style="border:0;"
                        loading="lazy"
                        allowfullscreen
                        referrerpolicy="strict-origin-when-cross-origin"
                    ></iframe>
                </div>
            </div>

            <div class="reveal reveal-up mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3" data-gallery="contact">
                @foreach (['office-18', 'office-19', 'office-20'] as $image)
                    <div class="group relative overflow-hidden rounded-sm" style="--reveal-delay: {{ $loop->index * 60 }}ms">
                        <img src="{{ asset('images/office/'.$image.'.jpeg') }}" alt="Inside the PS Fashion Avenue sourcing office in Dhaka" loading="lazy" class="aspect-4/3 w-full object-cover transition duration-700 group-hover:scale-[1.04]">
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
