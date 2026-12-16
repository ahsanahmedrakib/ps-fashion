@extends('admin.layouts.app')

@section('title', 'Edit Team Member')
@section('heading', 'Edit Team Member')

@section('content')
    <div>
        <a href="{{ route('admin.team.index') }}" class="mb-5 inline-flex items-center gap-1.5 text-xs font-bold tracking-wide text-slate-400 uppercase transition hover:text-brand-800">
            <x-icon name="arrow-left" class="h-3.5 w-3.5" />
            Back to management
        </a>

        @include('admin.team._form')
    </div>
@endsection
