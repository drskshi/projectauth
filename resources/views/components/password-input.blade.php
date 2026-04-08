@props([
    'name',
    'id',
    'label' => '',
    'autocomplete' => 'current-password',
    'placeholder' => '',
    'required' => true,
    'showLabel' => true,
])

<div {{ $attributes->merge(['class' => '']) }}>
    @if ($showLabel && $label !== '')
        <label for="{{ $id }}" class="block text-sm font-medium text-slate-700 dark:text-slate-300">{{ $label }}</label>
    @endif
    <div class="relative mt-1">
        <input
            type="password"
            name="{{ $name }}"
            id="{{ $id }}"
            @if ($required) required @endif
            autocomplete="{{ $autocomplete }}"
            @if ($placeholder !== '') placeholder="{{ $placeholder }}" @endif
            class="block w-full rounded-lg border border-slate-300 bg-white py-2 pl-3 pr-10 text-slate-900 placeholder-slate-400 focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500 dark:border-slate-700 dark:bg-slate-950/50 dark:text-white dark:placeholder-slate-500 @error($name) border-red-500 dark:border-red-500 @enderror"
        />
        <button
            type="button"
            class="absolute inset-y-0 right-0 flex items-center rounded-r-lg px-3 text-slate-500 hover:text-slate-800 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-teal-500 dark:text-slate-400 dark:hover:text-slate-200"
            data-password-toggle="{{ $id }}"
            aria-label="Show password"
            aria-pressed="false"
        >
            <span data-icon-show class="block" aria-hidden="true">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
            </span>
            <span data-icon-hide class="hidden" aria-hidden="true">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.524 10.524 0 0 1-4.293 5.774M6.228 6.228 3 3m12.734 12.734L21 21"/></svg>
            </span>
        </button>
    </div>
    @error($name)
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
    {{ $slot }}
</div>
