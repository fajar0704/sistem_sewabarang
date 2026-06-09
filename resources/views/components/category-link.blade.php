@props(['active'])

@php
$classes = ($active ?? false)
            ? 'items-center rounded-lg border border-gray-200 px-4 py-2 bg-gray-100 dark:border-gray-700 dark:bg-gray-700'
            : 'items-center rounded-lg border border-gray-200 bg-white px-4 py-2 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
