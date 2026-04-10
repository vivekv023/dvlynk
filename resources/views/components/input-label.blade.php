@props(['value' => ''])

<label {{ $attributes->merge(['class' => 'block text-sm font-semibold text-surface-700 dark:text-surface-300 mb-2']) }}>
    {{ $value ?? $slot }}
</label>
