@props(['type' => 'button', 'disabled' => false])

<button 
    type="{{ $type }}"
    @disabled($disabled)
    {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-2 px-6 py-3 bg-white dark:bg-surface-800 border-2 border-surface-300 dark:border-surface-600 hover:border-primary-500 dark:hover:border-primary-500 text-surface-700 dark:text-surface-300 font-semibold rounded-xl shadow-sm hover:shadow-md focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:focus:ring-offset-surface-800 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed']) }}
>
    {{ $slot }}
</button>
