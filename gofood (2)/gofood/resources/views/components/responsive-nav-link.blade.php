@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-denim-400 text-start text-base font-medium text-denim-700 bg-denim-50 focus:outline-none focus:text-denim-800 focus:bg-denim-100 focus:border-denim-700 transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-denim-900 hover:bg-denim-50 hover:border-denim-200 focus:outline-none focus:text-denim-900 focus:bg-denim-50 focus:border-denim-200 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
