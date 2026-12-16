<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Admin') | {{ config('site.name') }}</title>
        <meta name="robots" content="noindex, nofollow">

        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
        <link rel="icon" type="image/png" href="{{ asset('images/ps-fashion-mark.png') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300;9..144,400;9..144,500;9..144,600&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-brand-100 font-sans text-slate-600 antialiased">
        @php
            $adminNav = [
                ['Dashboard', route('admin.dashboard'), 'grid', 'admin.dashboard'],
                ['Admin Users', route('admin.users.index'), 'shield', 'admin.users.*'],
                ['Products', route('admin.products.index'), 'package', 'admin.products.*'],
                ['Services', route('admin.services.index'), 'sparkles', 'admin.services.*'],
                ['Management', route('admin.team.index'), 'users', 'admin.team.*'],
                ['Messages', route('admin.messages.index'), 'mail', 'admin.messages.*'],
            ];
            $user = request()->user();
        @endphp

        <div class="flex min-h-screen">
            <aside class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col border-r border-white/10 bg-brand-950 lg:flex">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-6 py-6">
                    <img src="{{ asset('images/ps-fashion-mark.png') }}" alt="" class="h-10 w-10 rounded-full bg-white/10 object-contain p-1">
                    <span>
                        <span class="block font-display text-lg leading-none text-white">PS Fashion</span>
                        <span class="mt-1 block text-[0.6rem] font-bold tracking-[0.2em] text-gold-300 uppercase">Admin Panel</span>
                    </span>
                </a>

                <nav class="mt-4 flex-1 space-y-1 px-3" aria-label="Admin">
                    @foreach ($adminNav as [$label, $href, $icon, $active])
                        <a
                            href="{{ $href }}"
                            class="flex items-center gap-3 rounded-lg px-3.5 py-3 text-sm font-semibold transition {{ request()->routeIs($active) ? 'bg-white/10 text-white' : 'text-white/55 hover:bg-white/5 hover:text-white' }}"
                        >
                            <x-icon :name="$icon" class="h-[1.1rem] w-[1.1rem] {{ request()->routeIs($active) ? 'text-gold-300' : '' }}" />
                            {{ $label }}
                        </a>
                    @endforeach
                </nav>

                <div class="space-y-1 border-t border-white/10 p-3">
                    <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-3 rounded-lg px-3.5 py-3 text-sm font-semibold text-white/55 transition hover:bg-white/5 hover:text-white">
                        <x-icon name="settings" class="h-[1.1rem] w-[1.1rem]" />
                        My Profile
                    </a>
                    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="flex items-center gap-3 rounded-lg px-3.5 py-3 text-sm font-semibold text-white/55 transition hover:bg-white/5 hover:text-white">
                        <x-icon name="external" class="h-[1.1rem] w-[1.1rem]" />
                        View Website
                    </a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3.5 py-3 text-sm font-semibold text-white/55 transition hover:bg-white/5 hover:text-white">
                            <x-icon name="logout" class="h-[1.1rem] w-[1.1rem]" />
                            Log Out
                        </button>
                    </form>
                </div>
            </aside>

            <div class="flex min-h-screen min-w-0 flex-1 flex-col lg:pl-64">
                <header class="sticky top-0 z-30 border-b border-brand-200 bg-white/95 shadow-[0_1px_8px_rgb(12_26_45/0.06)] backdrop-blur">
                    <div class="flex items-center justify-between gap-4 px-5 py-4 sm:px-8">
                        <div class="min-w-0">
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 lg:hidden">
                                <img src="{{ asset('images/ps-fashion-mark.png') }}" alt="" class="h-8 w-8">
                                <span class="font-display text-base text-brand-900">Admin</span>
                            </a>
                            <h1 class="hidden truncate font-display text-2xl font-medium text-ink lg:block">@yield('heading', 'Dashboard')</h1>
                        </div>

                        <div class="flex items-center gap-3">
                            <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-2.5 rounded-full border border-brand-200 bg-white py-1.5 pr-4 pl-1.5 transition hover:border-gold-300">
                                <span class="grid h-8 w-8 place-items-center rounded-full bg-brand-900 text-[0.68rem] font-bold text-gold-300">
                                    {{ $user?->name ? \Illuminate\Support\Str::of($user->name)->explode(' ')->filter()->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('') : 'AD' }}
                                </span>
                                <span class="hidden text-left sm:block">
                                    <span class="block text-xs font-semibold text-brand-900">{{ $user?->name }}</span>
                                    <span class="block text-[0.6rem] font-bold tracking-widest text-gold-600 uppercase">{{ $user?->roleLabel() }}</span>
                                </span>
                            </a>
                        </div>
                    </div>

                    <nav class="flex gap-1 overflow-x-auto px-3 pb-3 lg:hidden" aria-label="Admin mobile">
                        @foreach ($adminNav as [$label, $href, $icon, $active])
                            <a
                                href="{{ $href }}"
                                class="flex shrink-0 items-center gap-2 rounded-full px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs($active) ? 'bg-brand-900 text-white' : 'bg-white text-brand-700 border border-brand-200' }}"
                            >
                                <x-icon :name="$icon" class="h-4 w-4" />
                                {{ $label }}
                            </a>
                        @endforeach
                    </nav>
                </header>

                <main class="flex-1 px-5 py-8 sm:px-8">
                    <h1 class="mb-6 font-display text-2xl font-medium text-ink lg:hidden">@yield('heading', 'Dashboard')</h1>

                    @if (session('success'))
                        <div class="mb-6 flex items-start gap-3 rounded-lg border border-leaf-200 bg-leaf-50 px-4 py-3 text-sm text-leaf-700">
                            <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0" />
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-6 flex items-start gap-3 rounded-lg border border-ember-200 bg-ember-50 px-4 py-3 text-sm text-ember-600">
                            <x-icon name="shield" class="mt-0.5 h-4 w-4 shrink-0" />
                            <p>{{ session('error') }}</p>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-6 rounded-lg border border-ember-200 bg-ember-50 px-4 py-3 text-sm text-ember-700">
                            <p class="font-semibold">Please check the form below:</p>
                            <ul class="mt-1.5 list-inside list-disc space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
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

            document.querySelectorAll('[data-image-pick]').forEach((button) => {
                const input = document.getElementById(button.dataset.imagePick);

                if (!input) return;

                const image = button.querySelector('[data-image-preview]');
                const empty = button.querySelector('[data-image-empty]');

                button.addEventListener('click', () => input.click());

                input.addEventListener('change', () => {
                    const file = input.files && input.files[0];

                    if (!file || !file.type.startsWith('image/')) return;

                    image.src = URL.createObjectURL(file);
                    image.classList.remove('hidden');
                    empty?.classList.add('hidden');
                });
            });

            document.querySelectorAll('[data-multi-preview]').forEach((grid) => {
                const input = document.getElementById(grid.dataset.input);
                const addButton = grid.querySelector('[data-add-image]');

                if (!input || !addButton) return;

                const transfer = new DataTransfer();

                const sync = () => {
                    grid.querySelectorAll('[data-preview-item]').forEach((item) => item.remove());

                    Array.from(transfer.files).forEach((file, index) => {
                        const item = document.createElement('figure');
                        item.dataset.previewItem = '';
                        item.className = 'group relative aspect-square overflow-hidden rounded-md border border-gold-300 bg-white';

                        const img = document.createElement('img');
                        img.src = URL.createObjectURL(file);
                        img.alt = file.name;
                        img.className = 'h-full w-full object-cover';

                        const remove = document.createElement('button');
                        remove.type = 'button';
                        remove.setAttribute('aria-label', 'Remove selected image');
                        remove.className = 'absolute top-1 right-1 grid h-6 w-6 place-items-center rounded-full bg-ember-500 text-sm leading-none text-white transition hover:bg-ember-600';
                        remove.textContent = '\u00d7';
                        remove.addEventListener('click', () => {
                            const next = new DataTransfer();
                            Array.from(transfer.files).forEach((kept, keptIndex) => {
                                if (keptIndex !== index) next.items.add(kept);
                            });
                            transfer.items.clear();
                            Array.from(next.files).forEach((kept) => transfer.items.add(kept));
                            input.files = transfer.files;
                            sync();
                        });

                        item.append(img, remove);
                        grid.insertBefore(item, addButton);
                    });
                };

                addButton.addEventListener('click', () => input.click());

                input.addEventListener('change', () => {
                    Array.from(input.files).forEach((file) => transfer.items.add(file));
                    input.files = transfer.files;
                    sync();
                });
            });

            document.querySelectorAll('[data-sortable]').forEach((list) => {
                const status = document.querySelector('[data-sortable-status]');
                let dragged = null;
                let initialOrder = '';

                const order = () =>
                    Array.from(list.querySelectorAll('[data-sortable-item]'))
                        .map((item) => item.dataset.id)
                        .join(',');

                const setStatus = (message, tone = 'muted') => {
                    if (!status) return;
                    status.innerHTML = '';
                    const span = document.createElement('span');
                    span.textContent = message;
                    span.className =
                        'inline-flex items-center gap-1.5 text-[0.62rem] font-bold tracking-widest uppercase ' +
                        (tone === 'error' ? 'text-ember-600' : tone === 'success' ? 'text-leaf-600' : 'text-slate-400');
                    status.appendChild(span);
                };

                const persist = () => {
                    setStatus('Saving order...');

                    fetch(list.dataset.sortable, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            Accept: 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({ order: order().split(',').map(Number) }),
                    })
                        .then((response) => {
                            if (!response.ok) throw new Error('Request failed');
                            setStatus('Order saved', 'success');
                        })
                        .catch(() => setStatus('Could not save order', 'error'));
                };

                list.addEventListener('dragstart', (event) => {
                    const item = event.target.closest('[data-sortable-item]');
                    if (!item) return;

                    dragged = item;
                    initialOrder = order();
                    event.dataTransfer.effectAllowed = 'move';
                    event.dataTransfer.setData('text/plain', item.dataset.id);
                    item.classList.add('opacity-40');
                });

                list.addEventListener('dragover', (event) => {
                    event.preventDefault();
                    event.dataTransfer.dropEffect = 'move';

                    const target = event.target.closest('[data-sortable-item]');
                    if (!dragged || !target || target === dragged) return;

                    const rect = target.getBoundingClientRect();
                    const after = event.clientY - rect.top > rect.height / 2;
                    list.insertBefore(dragged, after ? target.nextElementSibling : target);
                });

                list.addEventListener('drop', (event) => event.preventDefault());

                list.addEventListener('dragend', () => {
                    if (!dragged) return;

                    dragged.classList.remove('opacity-40');
                    dragged = null;

                    if (order() !== initialOrder) persist();
                });
            });
        </script>

        @stack('scripts')
    </body>
</html>
