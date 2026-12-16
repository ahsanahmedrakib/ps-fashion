@php
    $isEdit = $member->exists;
@endphp

<form
    method="POST"
    action="{{ $isEdit ? route('admin.team.update', $member) : route('admin.team.store') }}"
    enctype="multipart/form-data"
    class="space-y-5 admin-card p-6 sm:p-8"
>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="name" class="mb-2 block text-xs font-semibold text-brand-800">Name <span class="text-ember-500">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $member->name) }}" required class="field @error('name') field-error @enderror" placeholder="e.g. Anup Saha">
            @error('name') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="designation" class="mb-2 block text-xs font-semibold text-brand-800">Designation <span class="text-ember-500">*</span></label>
            <input type="text" id="designation" name="designation" value="{{ old('designation', $member->designation) }}" required class="field @error('designation') field-error @enderror" placeholder="e.g. Chief Executive Officer">
            @error('designation') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="description" class="mb-2 block text-xs font-semibold text-brand-800">Description</label>
        <textarea id="description" name="description" rows="4" class="field" placeholder="A short bio...">{{ old('description', $member->description) }}</textarea>
        @error('description') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-[1fr_8rem]">
        <div>
            <x-image-field
                name="image"
                label="Photo"
                :current="$member->image_url"
                tile-class="h-32 w-32 rounded-full"
                img-class="object-cover object-top"
                hint="Click the photo to choose a new one. It replaces the current photo when you save."
            />
            @error('image') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="sort_order" class="mb-2 block text-xs font-semibold text-brand-800">Sort order</label>
            <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $member->sort_order ?? 0) }}" class="field">
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-3 border-t border-brand-200 pt-5">
        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-brand-900 px-5 py-2.5 text-xs font-bold tracking-wide text-white uppercase transition hover:bg-brand-800">
            {{ $isEdit ? 'Save changes' : 'Add member' }}
            <x-icon name="check" class="h-4 w-4" />
        </button>
        <a href="{{ route('admin.team.index') }}" class="text-xs font-semibold text-slate-400 hover:text-brand-800">Cancel</a>
    </div>
</form>
