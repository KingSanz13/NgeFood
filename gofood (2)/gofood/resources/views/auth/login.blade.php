<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-xl font-bold text-denim-900">Selamat Datang Kembali</h1>
        <p class="mt-1 text-sm text-slate-500">Masuk untuk memesan menu favoritmu</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" x-data="{ showPass: false }" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1.5 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" :value="__('Password')" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-medium text-denim-600 hover:text-denim-800 hover:underline" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
            </div>

            <div class="relative mt-1.5">
                <x-text-input id="password" class="block w-full pr-10"
                                ::type="showPass ? 'text' : 'password'"
                                type="password"
                                name="password"
                                required autocomplete="current-password" placeholder="••••••••" />
                <button type="button" @click="showPass = !showPass"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-xs font-medium text-slate-400 hover:text-denim-700">
                    <span x-text="showPass ? 'Sembunyi' : 'Lihat'"></span>
                </button>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-denim-300 text-denim-700 shadow-sm focus:ring-denim-500" name="remember">
                <span class="ms-2 text-sm text-slate-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full py-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>

        @if (Route::has('register'))
            <p class="pt-2 text-center text-sm text-slate-600">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-denim-700 hover:underline">Daftar sekarang</a>
            </p>
        @endif
    </form>
</x-guest-layout>
