@extends('admin.layouts.app')

@section('title', 'My Profile')
@section('heading', 'My Profile')

@section('content')
    <div>
        <div class="mb-5 flex items-center gap-4 admin-card p-5">
            <span class="grid h-12 w-12 place-items-center rounded-full bg-brand-900 text-sm font-bold text-gold-300">
                {{ \Illuminate\Support\Str::of($user->name)->explode(' ')->filter()->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('') }}
            </span>
            <div>
                <p class="text-sm font-semibold text-brand-900">{{ $user->name }}</p>
                <p class="text-xs text-slate-400">{{ $user->email }} &middot; {{ $user->roleLabel() }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-6 admin-card p-6 sm:p-8">
            @csrf
            @method('PUT')

            <div>
                <h2 class="font-display text-lg font-medium text-ink">Login details</h2>
                <p class="mt-1 text-xs text-slate-400">Only you can change your own account details.</p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="name" class="mb-2 block text-xs font-semibold text-brand-800">Login name <span class="text-ember-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required class="field @error('name') field-error @enderror">
                    @error('name') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="mb-2 block text-xs font-semibold text-brand-800">Email address <span class="text-ember-500">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required class="field @error('email') field-error @enderror">
                    @error('email') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="border-t border-brand-200 pt-6">
                <h2 class="font-display text-lg font-medium text-ink">Change password</h2>
                <p class="mt-1 text-xs text-slate-400">Leave these fields empty to keep your current password.</p>
            </div>

            <div>
                <x-password-field name="current_password" label="Current password" autocomplete="current-password" />
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <x-password-field name="password" label="New password" />
                <x-password-field name="password_confirmation" label="Confirm new password" />
            </div>

            <div class="flex items-center gap-3 border-t border-brand-200 pt-5">
                <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-brand-900 px-5 py-2.5 text-xs font-bold tracking-wide text-white uppercase transition hover:bg-brand-800">
                    Save changes
                    <x-icon name="check" class="h-4 w-4" />
                </button>
            </div>
        </form>
    </div>
@endsection
