<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Admin Login | {{ config('site.name') }}</title>
        <meta name="robots" content="noindex, nofollow">

        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
        <link rel="icon" type="image/png" href="{{ asset('images/ps-fashion-mark.png') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,400;9..144,500;9..144,600&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="grid min-h-screen place-items-center bg-brand-950 px-5 py-10 font-sans text-slate-600 antialiased">
        <div class="pointer-events-none fixed inset-0 pattern-grid opacity-40"></div>
        <div class="pointer-events-none fixed -top-32 right-0 h-96 w-96 rounded-full bg-gold-500/10 blur-3xl"></div>

        <div class="relative w-full max-w-md">
            <a href="{{ route('home') }}" class="mb-8 flex items-center justify-center gap-3">
                <img src="{{ asset('images/ps-fashion-logo-light.png') }}" alt="{{ config('site.name') }}" class="h-16 w-auto">
            </a>

            <div class="rounded-2xl border border-brand-200 bg-white p-7 shadow-2xl sm:p-9">
                <span class="eyebrow">Admin panel</span>
                <h1 class="mt-4 font-display text-3xl font-medium text-ink">Welcome back.</h1>
                <p class="mt-2 text-sm text-slate-500">Sign in to manage the website content.</p>

                @if ($errors->any())
                    <div class="mt-5 rounded-lg border border-ember-200 bg-ember-50 px-4 py-3 text-sm text-ember-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.store') }}" class="mt-7 space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="mb-2 block text-xs font-semibold text-brand-800">Email address</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="you@company.com" class="field @error('email') field-error @enderror">
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-xs font-semibold text-brand-800">Password</label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="Your password" class="field pr-12 @error('password') field-error @enderror">
                            <button
                                type="button"
                                data-password-toggle="password"
                                aria-label="Show password"
                                class="absolute inset-y-0 right-0 grid w-12 place-items-center text-slate-400 transition hover:text-brand-700"
                            >
                                <span data-eye-open><x-icon name="eye" class="h-5 w-5" /></span>
                                <span data-eye-closed class="hidden"><x-icon name="eye-off" class="h-5 w-5" /></span>
                            </button>
                        </div>
                    </div>

                    <label class="flex items-center gap-2.5 text-xs font-medium text-slate-500">
                        <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-brand-200 text-brand-800 accent-brand-800">
                        Keep me signed in
                    </label>

                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-brand-900 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-brand-800">
                        Sign in
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </button>
                </form>
            </div>

            <a href="{{ route('home') }}" class="mt-6 flex items-center justify-center gap-2 text-xs font-semibold text-white/50 transition hover:text-gold-300">
                <x-icon name="arrow-left" class="h-3.5 w-3.5" />
                Back to website
            </a>
        </div>

        <script>
            document.querySelectorAll('[data-password-toggle]').forEach((button) => {
                button.addEventListener('click', () => {
                    const input = document.getElementById(button.dataset.passwordToggle);
                    const show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    button.querySelector('[data-eye-open]').classList.toggle('hidden', show);
                    button.querySelector('[data-eye-closed]').classList.toggle('hidden', !show);
                    button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                });
            });
        </script>
    </body>
</html>
