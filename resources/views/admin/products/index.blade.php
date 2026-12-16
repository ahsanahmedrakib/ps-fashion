@extends('admin.layouts.app')

@section('title', 'Products')
@section('heading', 'Products')

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="max-w-xl text-sm text-slate-500">
            Each product is a category page with its own cover, slug, specs and image gallery. Categories marked as "In navigation" appear in the website's Product Gallery menu.
        </p>
        <a href="{{ route('admin.products.create') }}" class="inline-flex shrink-0 items-center gap-2 rounded-lg bg-brand-900 px-4 py-2.5 text-xs font-bold tracking-wide text-white uppercase transition hover:bg-brand-800">
            <x-icon name="plus" class="h-4 w-4" />
            Add product
        </a>
    </div>

    <div class="mb-2 flex items-center justify-end" data-sortable-status aria-live="polite">
        <span class="inline-flex items-center gap-1.5 text-[0.62rem] font-bold tracking-widest text-slate-400 uppercase">
            <x-icon name="grip" class="h-3.5 w-3.5" />
            Drag rows to reorder
        </span>
    </div>

    <div class="overflow-hidden admin-card">
        <div class="divide-y divide-brand-200" data-sortable="{{ route('admin.products.reorder') }}">
            @forelse ($products as $product)
                <div class="flex flex-wrap items-center gap-4 px-5 py-4 cursor-grab active:cursor-grabbing" data-sortable-item data-id="{{ $product->id }}" draggable="true">
                    <span class="h-14 w-18 shrink-0 overflow-hidden rounded-sm bg-paper-deep">
                        @if ($product->cover_url)
                            <img src="{{ $product->cover_url }}" alt="" class="h-full w-full object-cover">
                        @endif
                    </span>

                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-brand-900">{{ $product->name }}</p>
                        <p class="truncate text-xs text-slate-400">/{{ $product->slug }} &middot; {{ $product->images_count }} gallery {{ \Illuminate\Support\Str::plural('image', $product->images_count) }}</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full px-2.5 py-1 text-[0.58rem] font-bold tracking-wider uppercase {{ $product->is_active ? 'bg-leaf-50 text-leaf-600' : 'bg-paper text-slate-400' }}">
                            {{ $product->is_active ? 'Live' : 'Hidden' }}
                        </span>
                        @if ($product->show_in_nav)
                            <span class="rounded-full bg-gold-50 px-2.5 py-1 text-[0.58rem] font-bold tracking-wider text-gold-600 uppercase">In nav</span>
                        @endif
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('products.show', $product->slug) }}" target="_blank" rel="noopener" class="grid h-9 w-9 place-items-center rounded-lg border border-brand-200 text-brand-700 transition hover:border-gold-300 hover:text-brand-900" aria-label="View {{ $product->name }} on the website">
                            <x-icon name="external" class="h-4 w-4" />
                        </a>
                        <a href="{{ route('admin.products.edit', $product) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-brand-200 px-3 py-2 text-xs font-semibold text-brand-700 transition hover:border-gold-300 hover:text-brand-900">
                            <x-icon name="edit" class="h-3.5 w-3.5" />
                            Edit
                        </a>
                        @can('delete-content')
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete {{ $product->name }} and its gallery images? This cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-ember-200 px-3 py-2 text-xs font-semibold text-ember-600 transition hover:bg-ember-50">
                                    <x-icon name="trash" class="h-3.5 w-3.5" />
                                    Delete
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
            @empty
                <p class="px-5 py-12 text-center text-sm text-slate-400">No product categories yet. Add your first one.</p>
            @endforelse
        </div>
    </div>
@endsection
