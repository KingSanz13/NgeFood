<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 bg-white border border-denim-200 rounded-md font-semibold text-sm text-gray-700 shadow-sm hover:bg-denim-50 focus:outline-none focus:ring-2 focus:ring-denim-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
