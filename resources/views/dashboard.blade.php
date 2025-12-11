<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-lg rounded-xl p-6 sm:p-8">

                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-800 mb-6">
                    Selamat Datang, {{ Auth::user()->name }}!
                </h1>

                {{-- ========================== ADMIN DASHBOARD ========================== --}}
                @if (Auth::user()->isAdmin())
                    <p class="text-gray-700 mb-5 text-base sm:text-lg">
                        Anda login sebagai <span class="font-bold text-red-600">Administrator</span>.
                        Silakan kelola sistem melalui menu di bawah ini.
                    </p>

                    {{-- GRID CARD ADMIN --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">

                        {{-- Work Orders --}}
                        <a href="{{ route('workorders.index') }}"
                           class="group block bg-white rounded-2xl shadow-md hover:shadow-lg p-6 transition transform hover:-translate-y-1">
                            <div class="flex items-center space-x-4">

                                <div class="p-3 bg-indigo-600 text-white rounded-full shadow">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                                    </svg>
                                </div>

                                <div>
                                    <h4 class="text-lg font-bold text-gray-900">Kelola Work Orders</h4>
                                    <p class="text-gray-500 text-sm">Lihat dan kelola seluruh pekerjaan.</p>
                                </div>

                            </div>
                        </a>

                        {{-- History --}}
                        <a href="{{ route('workorders.history') }}"
                           class="group block bg-white rounded-2xl shadow-md hover:shadow-lg p-6 transition transform hover:-translate-y-1">
                            <div class="flex items-center space-x-4">

                                <div class="p-3 bg-yellow-500 text-white rounded-full shadow">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>

                                <div>
                                    <h4 class="text-lg font-bold text-gray-900">History Work Orders</h4>
                                    <p class="text-gray-500 text-sm">Pekerjaan yang telah selesai.</p>
                                </div>

                            </div>
                        </a>

                        {{-- Profil Admin --}}
                        <a href="{{ route('profile.settings') }}"
                           class="group block bg-white rounded-2xl shadow-md hover:shadow-lg p-6 transition transform hover:-translate-y-1">
                            <div class="flex items-center space-x-4">

                                <div class="p-3 bg-gray-700 text-white rounded-full shadow">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M4 20c0-4 4-6 8-6s8 2 8 6" />
                                    </svg>
                                </div>

                                <div>
                                    <h4 class="text-lg font-bold text-gray-900">Profil</h4>
                                    <p class="text-gray-500 text-sm">Atur informasi akun Anda.</p>
                                </div>

                            </div>
                        </a>

                    </div>
                @endif


                {{-- ========================== SEPARATOR ========================== --}}
                @if (Auth::user()->isAdmin() && Auth::user()->isTechnician())
                    <hr class="my-10">
                @endif


                {{-- ========================== TEKNISI DASHBOARD ========================== --}}
                @if (Auth::user()->isTechnician())
                    <p class="text-base sm:text-lg text-gray-700 mb-8">
                        Anda login sebagai <span class="font-extrabold text-blue-600">Teknisi</span>.
                    </p>

                    <div class="mt-6">
                        <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-4">Navigasi Cepat</h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                            {{-- Card Work Order --}}
                            <a href="{{ route('workorders.index') }}"
                               class="group block bg-white rounded-2xl shadow-md hover:shadow-lg p-6 transition transform hover:-translate-y-1">
                                <div class="flex items-center space-x-4">

                                    <div class="p-3 bg-indigo-600 text-white rounded-full shadow">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                                        </svg>
                                    </div>

                                    <div>
                                        <h4 class="text-lg font-bold text-gray-900">Work Orders</h4>
                                        <p class="text-gray-500 text-sm">Kelola dan lihat pekerjaan.</p>
                                    </div>

                                </div>
                            </a>

                            {{-- History --}}
                            <a href="{{ route('workorders.history') }}"
                               class="group block bg-white rounded-2xl shadow-md hover:shadow-lg p-6 transition transform hover:-translate-y-1">
                                <div class="flex items-center space-x-4">

                                    <div class="p-3 bg-yellow-500 text-white rounded-full shadow">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>

                                    <div>
                                        <h4 class="text-lg font-bold text-gray-900">History</h4>
                                        <p class="text-gray-500 text-sm">Pekerjaan yang telah selesai.</p>
                                    </div>

                                </div>
                            </a>

                            {{-- Profil Teknisi --}}
                            <a href="{{ route('profile.settings') }}"
                               class="group block bg-white rounded-2xl shadow-md hover:shadow-lg p-6 transition transform hover:-translate-y-1">
                                <div class="flex items-center space-x-4">

                                    <div class="p-3 bg-gray-700 text-white rounded-full shadow">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M4 20c0-4 4-6 8-6s8 2 8 6" />
                                        </svg>
                                    </div>

                                    <div>
                                        <h4 class="text-lg font-bold text-gray-900">Profil</h4>
                                        <p class="text-gray-500 text-sm">Atur informasi pribadi.</p>
                                    </div>

                                </div>
                            </a>

                        </div>
                    </div>
                @endif

            </div>

        </div>
    </div>
</x-app-layout>
