@props([
    'label',
    'name',
])

<div class="grid gap-1.5">
    <label for="{{ $name }}" class="text-sm font-medium text-slate-700 dark:text-slate-200">
        {{ $label }}
    </label>
    <select
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes->merge(['class' => 'block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-slate-900 shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:focus:ring-blue-900']) }}
    >
        {{ $slot }}
    </select>
    @error($name)
        <p id="{{ $name }}-error" class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>
