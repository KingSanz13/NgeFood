<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-denim-700 border border-transparent rounded-xl font-semibold text-sm text-white shadow-sm hover:bg-denim-800 hover:shadow-md focus:bg-denim-800 active:bg-denim-900 focus:outline-none focus:ring-2 focus:ring-denim-500 focus:ring-offset-2 transition duration-150']) }}>
    {{ $slot }}
</button>
