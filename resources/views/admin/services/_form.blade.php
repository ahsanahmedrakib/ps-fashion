@php
    $isEdit = $service->exists;
@endphp

<form
    method="POST"
    action="{{ $isEdit ? route('admin.services.update', $service) : route('admin.services.store') }}"
    enctype="multipart/form-data"
    class="space-y-5 admin-card p-6 sm:p-8"
>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid gap-5 sm:grid-cols-[1fr_8rem]">
        <div>
            <label for="title" class="mb-2 block text-xs font-semibold text-brand-800">Title <span class="text-ember-500">*</span></label>
            <input type="text" id="title" name="title" value="{{ old('title', $service->title) }}" required class="field @error('title') field-error @enderror" placeholder="e.g. Manufacturer Sourcing">
            @error('title') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="sort_order" class="mb-2 block text-xs font-semibold text-brand-800">Sort order</label>
            <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $service->sort_order ?? 0) }}" class="field">
        </div>
    </div>

    <div>
        <label for="description" class="mb-2 block text-xs font-semibold text-brand-800">Description <span class="text-ember-500">*</span></label>
        <textarea id="description" name="description" rows="4" required class="field @error('description') field-error @enderror" placeholder="What this service covers...">{{ old('description', $service->description) }}</textarea>
        @error('description') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <x-image-field
            name="cover"
            label="Cover photo"
            :current="$service->cover_url"
            hint="Click the image to choose a new cover. It replaces the current one when you save."
        />
        @error('cover') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-wrap items-center gap-3 border-t border-brand-200 pt-5">
        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-brand-900 px-5 py-2.5 text-xs font-bold tracking-wide text-white uppercase transition hover:bg-brand-800">
            {{ $isEdit ? 'Save changes' : 'Create service' }}
            <x-icon name="check" class="h-4 w-4" />
        </button>
        <a href="{{ route('admin.services.index') }}" class="text-xs font-semibold text-slate-400 hover:text-brand-800">Cancel</a>
    </div>
</form>
