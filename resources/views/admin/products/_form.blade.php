@php
    $isEdit = $product->exists;
    $specsText = collect($product->specs ?? [])
        ->map(fn ($spec) => ($spec['label'] ?? '').' | '.($spec['value'] ?? ''))
        ->implode("\n");
@endphp

<form
    method="POST"
    action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
    enctype="multipart/form-data"
    class="space-y-8"
>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    {{-- Basics --}}
    <section class="admin-card p-6 sm:p-8">
        <h2 class="font-display text-lg font-medium text-ink">Category details</h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="mb-2 block text-xs font-semibold text-brand-800">Name <span class="text-ember-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required class="field @error('name') field-error @enderror" placeholder="e.g. Knitwear">
                @error('name') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="slug" class="mb-2 block text-xs font-semibold text-brand-800">Slug</label>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $product->slug) }}" class="field @error('slug') field-error @enderror" placeholder="auto-generated from the name">
                <p class="mt-1.5 text-[0.68rem] text-slate-400">Used in the URL: /products/<span class="font-semibold">your-slug</span></p>
                @error('slug') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mt-5">
            <label for="summary" class="mb-2 block text-xs font-semibold text-brand-800">Short summary</label>
            <textarea id="summary" name="summary" rows="3" class="field @error('summary') field-error @enderror" placeholder="One or two sentences shown on the category page and listing.">{{ old('summary', $product->summary) }}</textarea>
            @error('summary') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
        </div>

        <div class="mt-5 grid gap-5 sm:grid-cols-3">
            <div>
                <label for="sort_order" class="mb-2 block text-xs font-semibold text-brand-800">Sort order</label>
                <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $product->sort_order ?? 0) }}" class="field">
            </div>

            <label class="flex items-center gap-2.5 rounded-lg border border-brand-200 bg-brand-50 px-4 py-3 text-xs font-semibold text-brand-800 sm:mt-7">
                <input type="checkbox" name="is_active" value="1" class="h-4 w-4 accent-brand-800" @checked(old('is_active', $product->is_active ?? true))>
                Show on website
            </label>

            <label class="flex items-center gap-2.5 rounded-lg border border-brand-200 bg-brand-50 px-4 py-3 text-xs font-semibold text-brand-800 sm:mt-7">
                <input type="checkbox" name="show_in_nav" value="1" class="h-4 w-4 accent-brand-800" @checked(old('show_in_nav', $product->show_in_nav ?? true))>
                In navigation
            </label>
        </div>
    </section>

    {{-- Images --}}
    <section class="admin-card p-6 sm:p-8">
        <h2 class="font-display text-lg font-medium text-ink">Images</h2>
        <p class="mt-1 text-xs text-slate-400">The first cover is used on cards and menus. The second cover is used as the secondary image on the product page. Gallery images appear on the category page.</p>

        <div class="mt-5 grid gap-6 sm:grid-cols-2">
            <div>
                <x-image-field
                    name="cover"
                    label="Cover photo"
                    :current="$product->cover_url"
                    hint="Click the image to choose a new cover. It replaces the current one when you save."
                />
                @error('cover') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <x-image-field
                    name="cover_2"
                    label="Cover photo 2"
                    :current="$product->cover_url_2"
                    hint="Optional second cover. It is used as the secondary image on the product page."
                />
                @error('cover_2') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label class="mb-2 block text-xs font-semibold text-brand-800">Gallery images</label>

                <div class="grid grid-cols-3 gap-2.5 sm:grid-cols-4" data-multi-preview data-input="gallery">
                    @if ($isEdit)
                        @foreach ($product->images as $image)
                            <figure class="group relative aspect-square overflow-hidden rounded-md border border-brand-200 bg-white">
                                <img src="{{ $image->url }}" alt="" class="h-full w-full object-cover">
                                <button
                                    type="submit"
                                    form="delete-image-{{ $image->id }}"
                                    aria-label="Remove image"
                                    onclick="return confirm('Remove this image?');"
                                    class="absolute top-1 right-1 grid h-6 w-6 place-items-center rounded-full bg-ember-500 text-white opacity-0 transition group-hover:opacity-100"
                                >
                                    <x-icon name="close" class="h-3 w-3" />
                                </button>
                            </figure>
                        @endforeach
                    @endif

                    <button
                        type="button"
                        data-add-image
                        aria-label="Add gallery images"
                        class="grid aspect-square place-items-center rounded-md border border-dashed border-brand-300 bg-brand-50 text-slate-400 transition hover:border-gold-400 hover:bg-gold-50 hover:text-gold-600"
                    >
                        <span class="flex flex-col items-center gap-1">
                            <x-icon name="plus" class="h-6 w-6" />
                            <span class="text-[0.58rem] font-bold tracking-widest uppercase">Add</span>
                        </span>
                    </button>
                </div>

                <input type="file" id="gallery" name="gallery[]" accept="image/*" multiple class="sr-only">
                <p class="mt-2 text-[0.68rem] text-slate-400">Click + to add images. You can keep adding more - each selection stacks in the grid.</p>
                @error('gallery') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
                @error('gallery.*') <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p> @enderror
            </div>
        </div>
    </section>

    {{-- Content --}}
    <section class="admin-card p-6 sm:p-8">
        <h2 class="font-display text-lg font-medium text-ink">Category content</h2>

        <div class="mt-5">
            <label for="overview" class="mb-2 block text-xs font-semibold text-brand-800">Overview paragraphs</label>
            <textarea id="overview" name="overview" rows="5" class="field" placeholder="Separate paragraphs with a blank line.">{{ old('overview', $product->overview) }}</textarea>
        </div>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="children" class="mb-2 block text-xs font-semibold text-brand-800">Sub-categories / products</label>
                <input type="text" id="children" name="children" value="{{ old('children', implode(', ', $product->children ?? [])) }}" class="field" placeholder="T-Shirts, Polos, Hoodies">
                <p class="mt-1.5 text-[0.68rem] text-slate-400">Comma separated.</p>
            </div>

            <div>
                <label for="highlights" class="mb-2 block text-xs font-semibold text-brand-800">Highlights</label>
                <textarea id="highlights" name="highlights" rows="3" class="field" placeholder="One highlight per line">{{ old('highlights', implode("\n", $product->highlights ?? [])) }}</textarea>
            </div>
        </div>

        <div class="mt-5">
            <label for="specs" class="mb-2 block text-xs font-semibold text-brand-800">Specs</label>
            <textarea id="specs" name="specs" rows="4" class="field" placeholder="Typical MOQ | 1,000 pcs per style / colour">{{ old('specs', $specsText) }}</textarea>
            <p class="mt-1.5 text-[0.68rem] text-slate-400">One per line, formatted as <span class="font-semibold">Label | Value</span>.</p>
        </div>
    </section>

    <div class="flex flex-wrap items-center gap-3">
        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-brand-900 px-5 py-3 text-xs font-bold tracking-wide text-white uppercase transition hover:bg-brand-800">
            {{ $isEdit ? 'Save changes' : 'Create product' }}
            <x-icon name="check" class="h-4 w-4" />
        </button>
        <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-slate-400 hover:text-brand-800">Cancel</a>
    </div>
</form>

@if ($isEdit)
    @foreach ($product->images as $image)
        <form id="delete-image-{{ $image->id }}" method="POST" action="{{ route('admin.products.images.destroy', [$product, $image]) }}" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    @endforeach
@endif
