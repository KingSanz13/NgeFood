<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-extrabold text-xl text-denim-900 leading-tight">Edit Voucher: {{ $voucher->code }}</h2>
            <a href="{{ route('admin.vouchers.index') }}" class="text-xs font-bold text-denim-600 hover:underline">&larr; Kembali ke Voucher</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-soft rounded-3xl border border-denim-100 p-6 sm:p-8">
                <form action="{{ route('admin.vouchers.update', $voucher) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('admin.vouchers._form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
