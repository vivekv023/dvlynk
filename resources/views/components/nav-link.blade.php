@props(['active' => false, 'href' => '#'])

@php
$classes = ($active ?? false)
    ? 'inline-flex items-center gap-2 px-4 py-6 rounded-xl text-sm font-semibold text-primary-600 bg-primary-50 dark:bg-primary-900/30 dark:text-primary-400'
    : 'inline-flex items-center gap-2 px-4 py-6 rounded-xl text-sm font-medium text-surface-600 dark:text-surface-400 hover:text-primary-600 hover:bg-primary-50 dark:hover:bg-primary-900/20 transition-all duration-200';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
