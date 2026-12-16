@extends('admin.layouts.app')

@section('title', 'Admin Users')
@section('heading', 'Admin Users')

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="max-w-xl text-sm text-slate-500">
            Everyone who can sign in to the admin panel. Superadmins manage accounts and can delete content; admins can add and update content and manage product gallery images.
        </p>
        @can('manage-admins')
            <a href="{{ route('admin.users.create') }}" class="inline-flex shrink-0 items-center gap-2 rounded-lg bg-brand-900 px-4 py-2.5 text-xs font-bold tracking-wide text-white uppercase transition hover:bg-brand-800">
                <x-icon name="plus" class="h-4 w-4" />
                Add admin
            </a>
        @endcan
    </div>

    <div class="overflow-hidden admin-card">
        <div class="divide-y divide-brand-200">
            @foreach ($users as $user)
                <div class="flex flex-wrap items-center gap-4 px-5 py-4">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-brand-900 text-xs font-bold text-gold-300">
                        {{ \Illuminate\Support\Str::of($user->name)->explode(' ')->filter()->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('') }}
                    </span>

                    <div class="min-w-0 flex-1">
                        <p class="flex flex-wrap items-center gap-2 text-sm font-semibold text-brand-900">
                            {{ $user->name }}
                            @if ($user->is(request()->user()))
                                <span class="rounded-full bg-gold-50 px-2 py-0.5 text-[0.55rem] font-bold tracking-widest text-gold-600 uppercase">You</span>
                            @endif
                        </p>
                        <p class="truncate text-xs text-slate-400">{{ $user->email }}</p>
                    </div>

                    <span class="rounded-full px-3 py-1 text-[0.6rem] font-bold tracking-widest uppercase {{ $user->isSuperadmin() ? 'bg-brand-900 text-gold-300' : 'bg-paper text-brand-700 border border-brand-200' }}">
                        {{ $user->roleLabel() }}
                    </span>

                    @if ($user->is(request()->user()))
                        <a href="{{ route('admin.profile.edit') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-brand-200 px-3 py-2 text-xs font-semibold text-brand-700 transition hover:border-gold-300 hover:text-brand-900">
                            <x-icon name="edit" class="h-3.5 w-3.5" />
                            Edit my info
                        </a>
                    @endif

                    @can('manage-admins')
                        @unless ($user->is(request()->user()))
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete {{ $user->name }}? This cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-ember-200 px-3 py-2 text-xs font-semibold text-ember-600 transition hover:bg-ember-50">
                                    <x-icon name="trash" class="h-3.5 w-3.5" />
                                    Delete
                                </button>
                            </form>
                        @endunless
                    @endcan
                </div>
            @endforeach
        </div>
    </div>
@endsection
