@extends('admin.layouts.app')

@section('title', 'Message from '.$message->name)
@section('heading', 'Message')

@section('content')
    <div>
        <a href="{{ route('admin.messages.index') }}" class="mb-5 inline-flex items-center gap-1.5 text-xs font-bold tracking-wide text-slate-400 uppercase transition hover:text-brand-800">
            <x-icon name="arrow-left" class="h-3.5 w-3.5" />
            Back to messages
        </a>

        <article class="admin-card p-6 sm:p-8">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-brand-200 pb-6">
                <div>
                    <p class="text-[0.62rem] font-bold tracking-[0.16em] text-gold-600 uppercase">{{ $message->subject }}</p>
                    <h2 class="mt-2 font-display text-2xl font-medium text-ink">{{ $message->name }}</h2>
                    <p class="mt-1 text-xs text-slate-400">
                        {{ $message->created_at?->format('d M Y, H:i') }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="mailto:{{ $message->email }}" class="inline-flex items-center gap-1.5 rounded-lg bg-brand-900 px-3 py-2 text-xs font-semibold text-white transition hover:bg-brand-800">
                        <x-icon name="mail" class="h-3.5 w-3.5" />
                        Reply by email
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

            <dl class="grid gap-4 border-b border-brand-200 py-6 sm:grid-cols-3">
                <div>
                    <dt class="text-[0.6rem] font-bold tracking-[0.14em] text-slate-400 uppercase">Email</dt>
                    <dd class="mt-1 text-sm text-brand-900"><a href="mailto:{{ $message->email }}" class="hover:text-gold-600">{{ $message->email }}</a></dd>
                </div>
                <div>
                    <dt class="text-[0.6rem] font-bold tracking-[0.14em] text-slate-400 uppercase">Phone</dt>
                    <dd class="mt-1 text-sm text-brand-900">
                        @if ($message->phone)
                            <a href="tel:{{ $message->phone }}" class="hover:text-gold-600">{{ $message->phone }}</a>
                        @else
                            <span class="text-slate-400">Not provided</span>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-[0.6rem] font-bold tracking-[0.14em] text-slate-400 uppercase">Subject</dt>
                    <dd class="mt-1 text-sm text-brand-900">{{ $message->subject }}</dd>
                </div>
            </dl>

            <div class="pt-6">
                <p class="text-[0.6rem] font-bold tracking-[0.14em] text-slate-400 uppercase">Message</p>
                <p class="mt-3 text-sm leading-relaxed whitespace-pre-line text-slate-600">{{ $message->message }}</p>
            </div>
        </article>
    </div>
@endsection
