@extends('layouts.app')

@section('title', 'Our Management | '.config('site.name'))
@section('meta_description', 'Meet the senior management team behind PS Fashion Avenue BD - merchandising, design, quality, compliance and logistics leaders close to every account.')

@section('content')
    @php
        $practices = [
            ['users', 'Cross-functional pods', 'Each account is supported by merchandising, design, quality and logistics together - not passed between silos.'],
            ['clock', 'Weekly account reviews', 'Open orders, risks and upcoming milestones are reviewed every week, with actions owned by name.'],
            ['shield', 'Twenty-four hour escalation', 'If something needs a decision, senior management is available and expected to respond within a day.'],
        ];
    @endphp

    <x-page-hero
        title="Senior people, close to the work."
        eyebrow="Our management"
        current="Our Management"
        parent="About Us"
        :parent-href="route('about')"
        subtitle="Our leadership team stays close to every account. You will meet them in the first conversation and throughout your programme."
        image="images/office/office-21.jpeg"
    />

    {{-- Team --}}
    <section class="section paper-texture">
        <div class="shell">
            <div class="reveal reveal-up max-w-2xl">
                <span class="eyebrow">Leadership</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                    Experience that stays in the room.
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">
                    Our department heads are not figureheads. They review orders, solve problems and sit in the decisions that affect your delivery.
                </p>
            </div>

            <article class="reveal reveal-up mt-12 grid overflow-hidden rounded-xl border border-gold-400/25 bg-cream sm:grid-cols-[0.7fr_1.3fr]">
                <div class="relative overflow-hidden bg-white">
                    <img src="{{ asset('images/team/proshad-kumar-saha-md.jpeg') }}" alt="Proshad Kumar Saha, Managing Director of PS Fashion Avenue BD" loading="lazy" class="aspect-4/5 h-full w-full object-cover object-top">
                    <div class="absolute inset-0 bg-linear-to-t from-brand-950/40 to-transparent"></div>
                </div>
                <div class="flex flex-col justify-center p-7 sm:p-9">
                    <span class="eyebrow">Managing Director</span>
                    <h3 class="mt-4 font-display text-2xl font-medium text-ink sm:text-3xl">Proshad Kumar Saha</h3>
                    <p class="mt-1 text-[0.64rem] font-bold tracking-[0.12em] text-gold-600 uppercase">Managing Director · Dhaka, Bangladesh</p>
                    <p class="mt-4 text-sm leading-relaxed text-slate-500">
                        Sets the direction of the company and stays personally close to the accounts we take on. Final word on the standards we quote, the vendors we approve and how honestly we report back.
                    </p>
                    <a href="{{ route('about.message') }}" class="mt-5 inline-flex items-center gap-2 text-[0.72rem] font-bold tracking-[0.12em] text-brand-800 uppercase transition hover:text-gold-600">
                        Read the MD's message
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            </article>

            <div class="mt-10 flex items-center gap-4">
                <span class="h-px flex-1 bg-line"></span>
                <span class="text-[0.64rem] font-bold tracking-[0.18em] text-slate-400 uppercase">Senior Management</span>
                <span class="h-px flex-1 bg-line"></span>
            </div>

            <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($team->where('designation', '!=', 'Managing Director') as $member)
                    <article class="reveal reveal-up overflow-hidden rounded-xl border border-line bg-cream" style="--reveal-delay: {{ ($loop->index % 2) * 60 }}ms">
                        <div class="relative overflow-hidden bg-white">
                            @if ($member->image_url)
                                <img src="{{ $member->image_url }}" alt="{{ $member->name }}, {{ $member->designation }}" loading="lazy" class="aspect-4/5 w-full object-cover object-top">
                            @else
                                <div class="grid aspect-4/5 w-full place-items-center bg-brand-900">
                                    <span class="font-display text-6xl text-gold-300/80">{{ $member->initials }}</span>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-linear-to-t from-brand-950/40 to-transparent"></div>
                        </div>
                        <div class="p-7">
                            <h3 class="font-display text-xl font-medium text-ink">{{ $member->name }}</h3>
                            <p class="mt-1 text-[0.64rem] font-bold tracking-[0.12em] text-gold-600 uppercase">{{ $member->designation }}</p>
                            @if ($member->description)
                                <p class="mt-4 text-sm leading-relaxed text-slate-500">{{ $member->description }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- How we work --}}
    <section class="relative overflow-hidden bg-brand-950">
        <div class="pointer-events-none absolute inset-0 pattern-grid opacity-60"></div>
        <div class="shell relative section grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:gap-16">
            <div class="reveal reveal-left">
                <span class="eyebrow eyebrow-light">How we work together</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-white sm:text-4xl">
                    Small enough to care. Structured enough to deliver.
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-white/55">
                    Good management should be invisible in the best way: clear decisions, no surprises and a team that knows what happens next.
                </p>
            </div>

            <div class="space-y-4">
                @foreach ($practices as [$icon, $title, $description])
                    <div class="reveal reveal-up flex items-start gap-4 rounded-xl border border-white/10 bg-white/3 p-6" style="--reveal-delay: {{ $loop->index * 70 }}ms">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-gold-400/15 text-gold-300">
                            <x-icon :name="$icon" class="h-5 w-5" />
                        </span>
                        <div>
                            <h3 class="font-display text-lg font-medium text-white">{{ $title }}</h3>
                            <p class="mt-1 text-sm leading-relaxed text-white/55">{{ $description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Careers --}}
    <section class="section bg-cream">
        <div class="shell">
            <div class="reveal reveal-up flex flex-col gap-6 rounded-2xl border border-line bg-paper p-7 sm:p-10 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-xl">
                    <span class="eyebrow">Join the team</span>
                    <h2 class="mt-4 font-display text-2xl font-medium text-ink sm:text-3xl">We hire people who care about the details.</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-500">
                        If you are a merchandiser, designer, quality professional or logistics specialist who wants to work closer to the product, we would like to hear from you.
                    </p>
                </div>
                <x-button :href="route('career')" variant="dark" size="md" class="shrink-0">
                    View open roles
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </x-button>
            </div>
        </div>
    </section>

    <x-cta
        title="Put a senior team behind your next order."
        description="Speak directly with the people who will own your programme - no call centre, no layers, no guesswork."
        primaryLabel="Talk to our team"
        secondaryLabel="Read our profile"
        :secondaryHref="route('about.profile')"
    />
@endsection
