@props(['disabled' => false, 'error' => false])

@php
$classes = $error 
    ? 'border-red-300 focus:border-red-500 focus:ring-red-500 dark:border-red-600 dark:focus:border-red-500' 
    : 'border-surface-300 focus:border-primary-500 focus:ring-primary-500 dark:border-surface-600 dark:focus:border-primary-500';
@endphp

<input 
    @disabled($disabled) 
    {{ $attributes->merge(['class' => 'block w-full px-4 py-3 bg-white dark:bg-surface-800 border-2 rounded-xl shadow-sm transition-all duration-200 ' . $classes . ' placeholder-surface-400 dark:placeholder-surface-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20 dark:focus:ring-primary-500/20 disabled:opacity-50 disabled:cursor-not-allowed']) }}
>
