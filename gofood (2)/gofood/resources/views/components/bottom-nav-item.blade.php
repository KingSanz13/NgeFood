@props(['href', 'label', 'icon', 'active' => false, 'badge' => 0])

<a href="{{ $href }}" @if ($active) aria-current="page" @endif
   class="flex flex-1 flex-col items-center justify-center gap-1 border-t-2 py-2 text-xs font-medium
          {{ $active ? 'border-denim-600 text-denim-700' : 'border-transparent text-gray-500' }}">
    <span class="relative">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" />
        </svg>

        @if ($badge > 0)
            <span class="absolute -right-3 -top-2 flex h-4 min-w-[1rem] items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white">
                {{ $badge > 99 ? '99+' : $badge }}
            </span>
        @endif
    </span>
    <span>{{ $label }}</span>
</a>
