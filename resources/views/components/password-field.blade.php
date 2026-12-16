@props([
    'name' => 'password',
    'label' => 'Password',
    'autocomplete' => 'new-password',
    'required' => false,
])

<div>
    <label for="{{ $name }}" class="mb-2 block text-xs font-semibold text-brand-800">
        {{ $label }}
        @if ($required)
            <span class="text-ember-500">*</span>
        @endif
    </label>
    <div class="relative">
        <input
            type="password"
            id="{{ $name }}"
            name="{{ $name }}"
            @if ($required) required @endif
            autocomplete="{{ $autocomplete }}"
            {{ $attributes->merge(['class' => 'field pr-12']) }}
        >
        <button
            type="button"
            data-password-toggle="{{ $name }}"
            aria-label="Show password"
            class="absolute inset-y-0 right-0 grid w-12 place-items-center text-slate-400 transition hover:text-brand-700"
        >
            <span data-eye-open><x-icon name="eye" class="h-5 w-5" /></span>
            <span data-eye-closed class="hidden"><x-icon name="eye-off" class="h-5 w-5" /></span>
        </button>
    </div>
    @error($name)
        <p class="mt-1.5 text-xs text-ember-600">{{ $message }}</p>
    @enderror
</div>
