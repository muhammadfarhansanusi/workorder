<x-guest-layout>
    <div class="w-full sm:max-w-md px-8 py-10 bg-white/60 backdrop-blur-lg shadow-2xl rounded-3xl border border-white/30">
        
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-indigo-700 mb-2">Buat Akun Baru ✨</h1>
            <p class="text-gray-600">Daftar untuk memulai petualangan Anda</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div>
                <x-input-label for="name" :value="__('Nama Lengkap')" class="text-gray-700 font-semibold" />
                <x-text-input id="name"
                    class="block mt-2 w-full px-4 py-2 rounded-xl border-gray-300 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400"
                    type="text"
                    name="name"
                    :value="old('name')"
                    required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="email" :value="__('Email')" class="text-gray-700 font-semibold" />
                <x-text-input id="email"
                    class="block mt-2 w-full px-4 py-2 rounded-xl border-gray-300 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="password" :value="__('Kata Sandi')" class="text-gray-700 font-semibold" />
                <x-text-input id="password"
                    class="block mt-2 w-full px-4 py-2 rounded-xl border-gray-300 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400"
                    type="password"
                    name="password"
                    required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="password_confirmation" :value="__('Konfirmasi Kata Sandi')" class="text-gray-700 font-semibold" />
                <x-text-input id="password_confirmation"
                    class="block mt-2 w-full px-4 py-2 rounded-xl border-gray-300 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400"
                    type="password"
                    name="password_confirmation"
                    required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="flex items-center justify-between mt-6">
                <a class="text-sm text-indigo-600 hover:text-indigo-800 font-medium transition duration-150 ease-in-out"
                    href="{{ route('login') }}">
                    {{ __('Sudah punya akun?') }}
                </a>

                <x-primary-button
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-xl font-semibold shadow-lg transition transform hover:scale-[1.02] active:scale-95">
                    {{ __('Daftar') }}
                </x-primary-button>
            </div>
        </form>
    </div>

    <p class="mt-8 text-gray-500 text-sm">
        © {{ date('Y') }} MyLaravelApp — Dibuat dengan 💖 menggunakan Laravel & TailwindCSS
    </p>
</x-guest-layout>