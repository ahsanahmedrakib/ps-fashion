@extends('admin.layouts.app')

@section('title', 'Messages')
@section('heading', 'Messages')

@section('content')
    <div class="mb-6">
        <p class="max-w-xl text-sm text-slate-500">
            Enquiries sent through the website contact form. Open a message to read it in full.
        </p>
    </div>

    <div class="space-y-3">
        @forelse ($messages as $message)
            <div class="flex flex-wrap items-center gap-4 admin-card px-5 py-4">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-brand-900 text-[0.68rem] font-bold text-gold-300">
                    {{ \Illuminate\Support\Str::of($message->name)->explode(' ')->filter()->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('') }}
                </span>

                <div class="min-w-0 flex-1">
                    <p class="flex flex-wrap items-center gap-2 text-sm font-semibold text-brand-900">
                        {{ $message->name }}
                        <span class="text-xs font-normal text-slate-400">{{ $message->email }}</span>
                    </p>
                    <p class="truncate text-xs text-slate-400">
                        <span class="font-semibold text-gold-600">{{ $message->subject }}</span>
                        &middot; {{ \Illuminate\Support\Str::limit($message->message, 90) }}
                    </p>
                </div>

                <span class="text-[0.65rem] font-semibold tracking-wide text-slate-400 uppercase">
                    {{ $message->created_at?->format('d M Y, H:i') }}
                </span>

                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.messages.show', $message) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-brand-200 px-3 py-2 text-xs font-semibold text-brand-700 transition hover:border-gold-300 hover:text-brand-900">
                        <x-icon name="mail-open" class="h-3.5 w-3.5" />
                        View
                    </a>
                    @can('delete-content')
                        <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message? This cannot be undone.');">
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
            <div class="admin-card px-5 py-14 text-center">
                <span class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-paper text-slate-300">
                    <x-icon name="mail" class="h-5 w-5" />
                </span>
                <p class="mt-4 text-sm font-semibold text-brand-900">No messages yet</p>
                <p class="mt-1 text-xs text-slate-400">Enquiries from the contact form will appear here.</p>
            </div>
        @endforelse
    </div>

    @if ($messages->hasPages())
        <div class="mt-6">
            {{ $messages->links() }}
        </div>
    @endif
@endsection
