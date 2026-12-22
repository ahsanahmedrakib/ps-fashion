@extends('layouts.app')

@section('title', 'Career | '.config('site.name'))
@section('meta_description', 'Build your career in apparel sourcing with PS Fashion Avenue BD. Explore merchandising, product development, design and quality roles in Dhaka and Gazipur.')

@section('content')
    @php
        $careers = config('site.careers');
        $values = config('site.values');
    @endphp

    <x-page-hero
        title="Build a career with taste."
        eyebrow="Career"
        current="Career"
        subtitle="We are a small, senior team who care about the craft of sourcing. If you like solving real problems for real brands, we would like to meet you."
        image="images/office/office-9.jpeg"
    >
        <div class="mt-8 flex flex-wrap gap-3">
            <x-button :href="route('contact')" variant="gold" size="md">
                Introduce yourself
                <x-icon name="arrow-right" class="h-4 w-4" />
            </x-button>
            <x-button :href="route('about')" variant="ghost-light" size="md">About the team</x-button>
        </div>
    </x-page-hero>

    <section class="section paper-texture">
        <div class="shell grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
            <div class="reveal reveal-left">
                <span class="eyebrow">Why join us</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                    Small team. Real ownership.
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-500 sm:text-base">
                    You will not be a small cog in a large machine. Our people manage their own accounts, talk directly to buyers and see the results of their work leave the port.
                </p>

                <div class="mt-8 space-y-4">
                    @foreach ([
                        ['users', 'Direct access to leadership', 'Ideas are heard and decisions happen quickly.'],
                        ['lightbulb', 'Learning across the stack', 'Merchandising, design, quality and logistics sit together.'],
                        ['heart', 'Respectful culture', 'We work hard, but we do not confuse urgency with disrespect.'],
                    ] as [$icon, $title, $description])
                        <div class="flex gap-4 border-t border-line pt-4">
                            <span class="mt-0.5 grid h-9 w-9 shrink-0 place-items-center rounded-full bg-white text-gold-600 shadow-sm">
                                <x-icon :name="$icon" class="h-4.5 w-4.5" />
                            </span>
                            <div>
                                <h3 class="text-sm font-bold text-brand-800">{{ $title }}</h3>
                                <p class="mt-0.5 text-sm leading-relaxed text-slate-500">{{ $description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="reveal reveal-right overflow-hidden rounded-sm">
                <img src="{{ asset('images/office/office-10.jpeg') }}" alt="The PS Fashion Avenue team collaborating in the office" loading="lazy" class="aspect-5/4 w-full object-cover">
            </div>
        </div>
    </section>

    {{-- Inside the office --}}
    <section class="section bg-cream">
        <div class="shell">
            <div class="reveal reveal-up flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-xl">
                    <span class="eyebrow">Life at PS Fashion</span>
                    <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">
                        A look inside our office.
                    </h2>
                </div>
                <p class="reveal reveal-right max-w-sm text-sm leading-relaxed text-slate-500">
                    Bright workspaces, close-knit teams and a studio where ideas move quickly from sketch to sample.
                </p>
            </div>

            <div class="mt-9 grid grid-cols-2 gap-3 lg:grid-cols-3" data-gallery="career">
                @foreach (['office-11', 'office-12', 'office-13', 'office-14', 'office-15', 'office-16'] as $image)
                    <div class="reveal reveal-up group relative overflow-hidden rounded-sm" style="--reveal-delay: {{ ($loop->index % 3) * 60 }}ms">
                        <img src="{{ asset('images/office/'.$image.'.jpeg') }}" alt="Inside the PS Fashion Avenue office in Dhaka" loading="lazy" class="aspect-4/3 w-full object-cover transition duration-700 group-hover:scale-[1.04]">
                    </div>
                @endforeach
                <div class="reveal reveal-up group relative overflow-hidden rounded-sm">
                    <img src="{{ asset('images/factory-gallery/stock-team-meeting.jpg') }}" alt="A sourcing team planning session" loading="lazy" class="aspect-4/3 w-full object-cover transition duration-700 group-hover:scale-[1.04]">
                </div>
            </div>
        </div>
    </section>

    <section class="section bg-cream">
        <div class="shell">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div class="reveal reveal-up">
                    <span class="eyebrow">Open roles</span>
                    <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-ink sm:text-4xl">Current opportunities.</h2>
                </div>
                <p class="reveal reveal-right max-w-sm text-sm leading-relaxed text-slate-500">
                    Do not see your role? Send a short introduction and tell us what you would bring.
                </p>
            </div>

            <div class="mt-9 overflow-hidden rounded-xl border border-line bg-cream">
                @foreach ($careers as $role)
                    <a href="mailto:{{ config('site.email') }}?subject={{ rawurlencode('Application: '.$role['title']) }}" class="reveal reveal-up group flex flex-col gap-4 border-b border-line px-6 py-5 transition last:border-0 hover:bg-paper sm:flex-row sm:items-center sm:justify-between" style="--reveal-delay: {{ $loop->index * 50 }}ms">
                        <div class="flex items-center gap-4">
                            <span class="grid h-10 w-10 place-items-center rounded-full bg-white text-gold-600 shadow-sm transition group-hover:bg-gold-400 group-hover:text-brand-950">
                                <x-icon name="briefcase" class="h-4.5 w-4.5" />
                            </span>
                            <div>
                                <h3 class="font-display text-xl font-medium text-ink">{{ $role['title'] }}</h3>
                                <p class="mt-0.5 text-[0.7rem] font-semibold tracking-[0.08em] text-slate-400 uppercase">{{ $role['team'] }} · {{ $role['location'] }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="rounded-full border border-line bg-white px-3 py-1 text-[0.66rem] font-semibold text-brand-700">{{ $role['type'] }}</span>
                            <x-icon name="arrow-up-right" class="h-5 w-5 text-gold-500 transition group-hover:translate-x-0.5 group-hover:-translate-y-0.5" />
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="relative overflow-hidden bg-brand-950">
        <div class="pointer-events-none absolute inset-0 pattern-grid opacity-60"></div>
        <div class="shell relative section">
            <div class="reveal reveal-up mx-auto max-w-2xl text-center">
                <span class="eyebrow eyebrow-light justify-center">Our culture</span>
                <h2 class="mt-5 font-display text-3xl leading-[1.08] font-medium tracking-[-0.02em] text-white sm:text-4xl">The values we hire for.</h2>
            </div>

            <div class="mt-10 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach (collect($values)->take(6) as $value)
                    <div class="reveal reveal-up rounded-lg border border-white/10 bg-white/3 p-5" style="--reveal-delay: {{ ($loop->index % 3) * 60 }}ms">
                        <div class="flex items-center gap-3">
                            <x-icon :name="$value['icon']" class="h-4.5 w-4.5 text-gold-300" />
                            <h3 class="font-display text-lg font-medium text-white">{{ $value['title'] }}</h3>
                        </div>
                        <p class="mt-2 text-sm leading-relaxed text-white/50">{{ $value['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <div class="pt-16 sm:pt-20 lg:pt-24">
        <x-cta
            title="Let us hear from you."
            description="Send your CV and a short note about the work you want to do. We read every application ourselves."
            primaryLabel="Email our team"
            :primaryHref="'mailto:'.config('site.email')"
            secondaryLabel="About us"
            :secondaryHref="route('about')"
        />
    </div>
@endsection
