@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-denim-200 bg-slate-50/60 focus:bg-white focus:border-denim-500 focus:ring-denim-500 rounded-xl shadow-sm transition duration-150']) }}>
