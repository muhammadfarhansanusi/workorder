<x-guest-layout>
    <div class="w-full sm:max-w-md px-8 py-10 bg-white/60 backdrop-blur-lg shadow-2xl rounded-3xl border border-white/30">
        
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-indigo-700 mb-2">Selamat Datang di WELOOKS👋</h1>
            <p class="text-gray-600">Silakan masuk ke akun Anda</p>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div>
                <x-input-label for="email" :value="__('Email')" class="text-gray-700 font-semibold" />
                <x-text-input id="email" 
                    class="block mt-2 w-full px-4 py-2 rounded-xl border-gray-300 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400" 
                    type="email" 
                    name="email" 
                    :value="old('email')" 
                    required autofocus 
                    autocomplete="username" /> 
                    {{-- autocomplete="username" memicu browser menyimpan email --}}
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" class="text-gray-700 font-semibold" />
                <x-text-input id="password" 
                    class="block mt-2 w-full px-4 py-2 rounded-xl border-gray-300 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400" 
                    type="password" 
                    name="password" 
                    required 
                    autocomplete="current-password" />
                    {{-- autocomplete="current-password" memicu browser mengisi otomatis sandi --}}
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="block mt-4">
                <label for="remember_me" class="inline-flex items-center cursor-pointer hover:opacity-80 transition">
                    <input id="remember_me" type="checkbox" 
                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 w-5 h-5" 
                        name="remember">
                    <span class="ml-2 text-sm text-gray-700 font-medium">{{ __('Ingat saya') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-between mt-6">
                @if (Route::has('password.request'))
                    <a class="text-sm text-indigo-600 hover:text-indigo-800 font-medium transition duration-150 ease-in-out" 
                        href="{{ route('password.request') }}">
                        {{ __('Lupa kata sandi?') }}
                    </a>
                @endif

                <x-primary-button class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-xl font-semibold shadow-lg transition transform hover:scale-[1.02] active:scale-95">
                    {{ __('Masuk') }}
                </x-primary-button>
            </div>

            <div class="text-center mt-8 text-sm text-gray-600">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-800 font-semibold transition duration-150 ease-in-out">Daftar Sekarang</a>
            </div>
        </form>
    </div>

    <p class="mt-8 text-gray-500 text-sm">
        © {{ date('Y') }} WELOOKS APP
    </p>
</x-guest-layout>