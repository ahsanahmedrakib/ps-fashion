@extends('admin.layouts.app')

@section('title', 'Add Admin')
@section('heading', 'Add Admin')

@section('content')
    <div>
        <a href="{{ route('admin.users.index') }}" class="mb-5 inline-flex items-center gap-1.5 text-xs font-bold tracking-wide text-slate-400 uppercase transition hover:text-brand-800">
            <x-icon name="arrow-left" class="h-3.5 w-3.5" />
            Back to admin users
        </a>

        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5 admin-card p-6 sm:p-8">
            @csrf

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="name" class="mb-2 block text-xs font-semibold text-brand-800">Full name <span class="text-ember-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required class="field @error('name') field-error @enderror" placeholder="e.g. Rahim Uddin">
                    @error('name') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="mb-2 block text-xs font-semibold text-brand-800">Email address <span class="text-ember-500">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required class="field @error('email') field-error @enderror" placeholder="name@company.com">
                    @error('email') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="role" class="mb-2 block text-xs font-semibold text-brand-800">Role <span class="text-ember-500">*</span></label>
                <select id="role" name="role" required class="field @error('role') field-error @enderror">
                    <option value="admin" @selected(old('role') === 'admin')>Admin - can add, update and view (no deleting)</option>
                    <option value="superadmin" @selected(old('role') === 'superadmin')>Superadmin - full access</option>
                </select>
                @error('role') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <x-password-field name="password" label="Password" :required="true" />
                <x-password-field name="password_confirmation" label="Confirm password" :required="true" />
            </div>

            <p class="rounded-lg bg-brand-50 px-4 py-3 text-xs leading-relaxed text-slate-500">
                The new admin can change their own name, email and password after signing in. Nobody else can change their password - not even a superadmin.
            </p>

            <div class="flex items-center gap-3 border-t border-brand-200 pt-5">
                <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-brand-900 px-5 py-2.5 text-xs font-bold tracking-wide text-white uppercase transition hover:bg-brand-800">
                    Create admin
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </button>
                <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-slate-400 hover:text-brand-800">Cancel</a>
            </div>
        </form>
    </div>
@endsection
