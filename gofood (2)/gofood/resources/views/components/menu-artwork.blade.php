@props(['kategori' => 'Makanan', 'nama' => 'Menu'])

@php
    $kat = strtolower((string) $kategori);
    $style = match (true) {
        str_contains($kat, 'kopi') || str_contains($kat, 'coffee') => [
            'bg' => 'from-amber-900 via-amber-800 to-stone-800',
            'accent' => 'bg-amber-400/20',
            'emoji' => '☕',
            'label' => 'Specialty Coffee',
        ],
        str_contains($kat, 'minum') || str_contains($kat, 'drink') || str_contains($kat, 'teh') => [
            'bg' => 'from-teal-700 via-emerald-700 to-cyan-800',
            'accent' => 'bg-emerald-300/20',
            'emoji' => '🧋',
            'label' => 'Fresh Beverage',
        ],
        str_contains($kat, 'fast') || str_contains($kat, 'burger') => [
            'bg' => 'from-orange-600 via-rose-600 to-amber-700',
            'accent' => 'bg-yellow-300/20',
            'emoji' => '🍔',
            'label' => 'Hot & Crispy',
        ],
        str_contains($kat, 'snack') || str_contains($kat, 'camil') => [
            'bg' => 'from-amber-500 via-orange-500 to-rose-500',
            'accent' => 'bg-white/20',
            'emoji' => '🍟',
            'label' => 'Tasty Bites',
        ],
        str_contains($kat, 'dessert') || str_contains($kat, 'cake') || str_contains($kat, 'kue') => [
            'bg' => 'from-pink-600 via-rose-500 to-purple-700',
            'accent' => 'bg-pink-200/25',
            'emoji' => '🍰',
            'label' => 'Sweet Treat',
        ],
        default => [
            'bg' => 'from-denim-700 via-denim-800 to-slate-900',
            'accent' => 'bg-amber-400/20',
            'emoji' => '🍛',
            'label' => 'Chef Signature',
        ],
    };
@endphp

<div {{ $attributes->merge(['class' => "relative overflow-hidden bg-gradient-to-br {$style['bg']} flex items-center justify-center select-none"]) }}>
    <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full {{ $style['accent'] }} blur-xl"></div>
    <div class="absolute -bottom-8 -left-8 h-28 w-28 rounded-full bg-white/10 blur-lg"></div>
    <div class="relative z-10 flex flex-col items-center gap-1.5 px-4 text-center">
        <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white/15 text-4xl shadow-inner backdrop-blur-sm ring-1 ring-white/25">
            {{ $style['emoji'] }}
        </span>
        <span class="text-[11px] font-semibold uppercase tracking-wider text-white/80">
            {{ $style['label'] }}
        </span>
    </div>
</div>
