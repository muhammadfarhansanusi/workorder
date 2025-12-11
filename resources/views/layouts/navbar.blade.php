<nav class="bg-indigo-700 text-white shadow-lg" x-data="{ open: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-3">
            
            {{-- Logo/Nama Aplikasi --}}
            <h1 class="font-bold text-xl sm:text-2xl">Work Order System</h1>

            {{-- Menu Desktop (Sembunyikan di Mobile) --}}
            <div class="hidden sm:flex items-center space-x-4">
                <a href="{{ route('dashboard') }}" class="px-2 py-1 hover:text-gray-200 transition duration-150">Dashboard</a>
                <a href="{{ route('workorders.index') }}" class="px-2 py-1 hover:text-gray-200 transition duration-150">Work Orders</a>
                <a href="{{ route('profile.settings') }}" class="px-2 py-1 hover:text-gray-200 transition duration-150">Profil</a>
                <a href="{{ route('workorders.history') }}" class="px-2 py-1 hover:text-gray-200 transition duration-150">History</a>
                <a href="{{ route('settings.index') }}" class="px-2 py-1 hover:text-gray-200 transition duration-150">Pengaturan</a>


                {{-- Informasi User & Logout Desktop --}}
                @auth
                    <span class="ml-4 text-sm">👤 {{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="ml-3 bg-red-600 hover:bg-red-700 px-3 py-1 rounded text-sm transition duration-150">
                            Logout
                        </button>
                    </form>
                @endauth
            </div>
            
            {{-- Tombol Hamburger (Hanya Tampil di Mobile) --}}
            <div class="sm:hidden flex items-center">
                {{-- Nama User di Mobile --}}
                @auth
                    <span class="mr-3 text-sm">👤 {{ Auth::user()->name }}</span>
                @endauth

                <button @click="open = !open" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-200 hover:text-white hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white" aria-controls="mobile-menu" aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <svg x-show="!open" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="open" x-cloak class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    {{-- Menu Mobile (Tampil ketika Hamburger Diklik) --}}
    <div x-show="open" @click.away="open = false" class="sm:hidden" id="mobile-menu">
        <div class="px-2 pt-2 pb-3 space-y-1">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-indigo-600 transition duration-150">Dashboard</a>
            <a href="{{ route('workorders.index') }}" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-indigo-600 transition duration-150">Work Orders</a>
            <a href="{{ route('profile.settings') }}" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-indigo-600 transition duration-150">Profil</a>
            <a href="{{ route('workorders.history') }}" class="block px-3 py-2 rounded-md text-base font-medium hover:bg-indigo-600 transition duration-150">History</a>

            {{-- Logout di Mobile --}}
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-3 py-2 rounded-md text-base font-medium bg-red-600 hover:bg-red-700 mt-2 transition duration-150">
                        Logout
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>