@extends('admin.layouts.app')

@section('title', 'Management')
@section('heading', 'Management Team')

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="max-w-xl text-sm text-slate-500">
            The leadership team shown on the Management page. Each member has a name, designation, description and optional photo.
        </p>
        <a href="{{ route('admin.team.create') }}" class="inline-flex shrink-0 items-center gap-2 rounded-lg bg-brand-900 px-4 py-2.5 text-xs font-bold tracking-wide text-white uppercase transition hover:bg-brand-800">
            <x-icon name="plus" class="h-4 w-4" />
            Add member
        </a>
    </div>

    <div class="mb-2 flex items-center justify-end" data-sortable-status aria-live="polite">
        <span class="inline-flex items-center gap-1.5 text-[0.62rem] font-bold tracking-widest text-slate-400 uppercase">
            <x-icon name="grip" class="h-3.5 w-3.5" />
            Drag rows to reorder
        </span>
    </div>

    <div class="overflow-hidden admin-card">
        <div class="divide-y divide-brand-200" data-sortable="{{ route('admin.team.reorder') }}">
            @forelse ($members as $member)
                <div class="flex flex-wrap items-center gap-4 px-5 py-4 cursor-grab active:cursor-grabbing" data-sortable-item data-id="{{ $member->id }}" draggable="true">
                    <span class="grid h-12 w-12 shrink-0 place-items-center overflow-hidden rounded-full bg-brand-900 text-xs font-bold text-gold-300">
                        @if ($member->image_url)
                            <img src="{{ $member->image_url }}" alt="" class="h-full w-full object-cover">
                        @else
                            {{ $member->initials }}
                        @endif
                    </span>

                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-brand-900">{{ $member->name }}</p>
                        <p class="truncate text-xs text-gold-600">{{ $member->designation }}</p>
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.team.edit', $member) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-brand-200 px-3 py-2 text-xs font-semibold text-brand-700 transition hover:border-gold-300 hover:text-brand-900">
                            <x-icon name="edit" class="h-3.5 w-3.5" />
                            Edit
                        </a>
                        @can('delete-content')
                            <form method="POST" action="{{ route('admin.team.destroy', $member) }}" onsubmit="return confirm('Delete {{ $member->name }}? This cannot be undone.');">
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
                <p class="px-5 py-12 text-center text-sm text-slate-400">No team members yet.</p>
            @endforelse
        </div>
    </div>
@endsection
