<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-extrabold text-xl text-denim-900 leading-tight">Edit Menu: {{ $menu->nama }}</h2>
            <a href="{{ route('admin.menus.index') }}" class="text-xs font-bold text-denim-600 hover:underline">&larr; Kembali ke Menu</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-soft rounded-3xl border border-denim-100 p-6 sm:p-8">
                <form action="{{ route('admin.menus.update', $menu) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('admin.menus._form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
