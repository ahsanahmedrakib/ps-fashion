@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
    <div class="mb-8 rounded-2xl border border-brand-200 bg-gradient-to-br from-brand-950 via-brand-900 to-brand-800 p-7 text-white sm:p-9">
        <span class="text-[0.65rem] font-bold tracking-[0.22em] text-gold-300 uppercase">Welcome back, {{ request()->user()->name }}</span>
        <h2 class="mt-3 max-w-xl font-display text-3xl leading-tight font-medium text-white sm:text-4xl">Everything your website shows, managed from one place.</h2>
        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-white/55">Update products, services and management team below. Changes appear on the public website immediately.</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        @foreach ([
            ['Product categories', $counts['products'], route('admin.products.index'), 'package'],
            ['Services', $counts['services'], route('admin.services.index'), 'sparkles'],
            ['Team members', $counts['team'], route('admin.team.index'), 'users'],
            ['Contact messages', $counts['messages'], route('admin.messages.index'), 'mail'],
            ['Admin accounts', $counts['admins'], route('admin.users.index'), 'shield'],
        ] as [$label, $count, $href, $icon])
            <a href="{{ $href }}" class="card-outline group p-6">
                <span class="grid h-11 w-11 place-items-center rounded-full bg-paper text-gold-600 transition group-hover:bg-gold-400 group-hover:text-brand-950">
                    <x-icon :name="$icon" class="h-5 w-5" />
                </span>
                <p class="mt-5 font-display text-4xl leading-none text-ink">{{ $count }}</p>
                <p class="mt-2 text-[0.65rem] font-bold tracking-[0.14em] text-slate-400 uppercase">{{ $label }}</p>
            </a>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
        <div class="admin-card p-6">
            <div class="flex items-center justify-between gap-4">
                <h3 class="font-display text-xl font-medium text-ink">Recent product categories</h3>
                <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-1.5 text-[0.68rem] font-bold tracking-widest text-gold-600 uppercase hover:text-gold-500">
                    <x-icon name="plus" class="h-3.5 w-3.5" />
                    Add
                </a>
            </div>

            <div class="mt-4 divide-y divide-brand-200">
                @forelse ($recentProducts as $product)
                    <a href="{{ route('admin.products.edit', $product) }}" class="flex items-center gap-4 py-3.5 transition hover:opacity-80">
                        <span class="h-11 w-14 shrink-0 overflow-hidden rounded-sm bg-paper-deep">
                            @if ($product->cover_url)
                                <img src="{{ $product->cover_url }}" alt="" class="h-full w-full object-cover">
                            @endif
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-sm font-semibold text-brand-900">{{ $product->name }}</span>
                            <span class="block text-xs text-slate-400">/{{ $product->slug }}</span>
                        </span>
                        <span class="rounded-full px-2.5 py-1 text-[0.6rem] font-bold tracking-wider uppercase {{ $product->is_active ? 'bg-leaf-50 text-leaf-600' : 'bg-paper text-slate-400' }}">
                            {{ $product->is_active ? 'Live' : 'Hidden' }}
                        </span>
                    </a>
                @empty
                    <p class="py-8 text-center text-sm text-slate-400">No product categories yet.</p>
                @endforelse
            </div>
        </div>

        <div class="admin-card p-6">
            <h3 class="font-display text-xl font-medium text-ink">Quick actions</h3>
            <div class="mt-4 space-y-2">
                @foreach ([
                    ['Add a product category', route('admin.products.create'), 'package'],
                    ['Add a service', route('admin.services.create'), 'sparkles'],
                    ['Add a team member', route('admin.team.create'), 'users'],
                    ['Update my profile', route('admin.profile.edit'), 'settings'],
                ] as [$label, $href, $icon])
                    <a href="{{ $href }}" class="flex items-center gap-3 rounded-lg border border-brand-200 bg-brand-50 px-4 py-3 text-sm font-semibold text-brand-800 transition hover:border-gold-300 hover:bg-white">
                        <x-icon :name="$icon" class="h-4 w-4 text-gold-600" />
                        {{ $label }}
                        <x-icon name="arrow-right" class="ml-auto h-4 w-4 text-slate-300" />
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endsection
