@props(['active'])

@php
$classes = ($active ?? false)
    ? 'flex items-center w-full px-4 py-2.5 text-sm font-semibold text-indigo-700 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-950/60 border-l-2 border-indigo-500 transition-all duration-150'
    : 'flex items-center w-full px-4 py-2.5 text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-slate-800 border-l-2 border-transparent hover:border-slate-200 dark:hover:border-slate-700 transition-all duration-150';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
