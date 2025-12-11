<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Pengaturan Profil
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto py-8">

        {{-- Flash Message --}}
        @if (session('success'))
            <div class="mb-4 p-4 bg-green-500 text-white rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-500 text-white rounded-lg">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ==== INFORMASI PROFIL ==== --}}
        <div class="bg-white shadow rounded-xl p-6 mb-10">
            <h3 class="text-lg font-semibold mb-6">Informasi Profil</h3>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf

                {{-- Foto Profil --}}
                <div class="flex items-center gap-6 mb-6">
                    <img id="previewPhoto"
                        src="{{ $user->photo ? asset('storage/' . $user->photo) : asset('default-user.png') }}"
                        class="w-24 h-24 rounded-full object-cover border shadow">

                    <div>
                        <label class="block font-medium mb-1">Foto Profil</label>
                        <input type="file" name="photo" accept="image/*"
                               class="w-full border rounded-lg p-2"
                               onchange="previewImage(event)">
                        <p class="text-sm text-gray-500 mt-1">Format: JPG, PNG — Max 2MB</p>
                    </div>
                </div>

                {{-- Nama --}}
                <div class="mb-4">
                    <label class="font-medium">Nama</label>
                    <input type="text" name="name" value="{{ $user->name }}"
                        class="block w-full border p-3 rounded-lg mt-1">
                </div>

                {{-- Email --}}
                <div class="mb-4">
                    <label class="font-medium">Email</label>
                    <input type="email" name="email" value="{{ $user->email }}"
                        class="block w-full border p-3 rounded-lg mt-1">
                </div>

                <button
                    class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700 transition">
                    Simpan Perubahan
                </button>
            </form>
        </div>

        {{-- ==== UPDATE PASSWORD ==== --}}
        <div class="bg-white shadow rounded-xl p-6 mb-10">
            <h3 class="text-lg font-semibold mb-6">Ubah Password</h3>

            <form method="POST" action="{{ route('profile.updatePassword') }}">
                @csrf

                <div class="mb-4">
                    <label class="font-medium">Password Lama</label>
                    <input type="password" name="current_password"
                        class="block w-full border p-3 rounded-lg mt-1">
                </div>

                <div class="mb-4">
                    <label class="font-medium">Password Baru</label>
                    <input type="password" name="new_password"
                        class="block w-full border p-3 rounded-lg mt-1">
                </div>

                <div class="mb-4">
                    <label class="font-medium">Konfirmasi Password Baru</label>
                    <input type="password" name="new_password_confirmation"
                        class="block w-full border p-3 rounded-lg mt-1">
                </div>

                <button
                    class="bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700 transition">
                    Update Password
                </button>
            </form>
        </div>

        {{-- ==== HAPUS AKUN ==== --}}
        <div class="bg-white shadow rounded-xl p-6">
            <h3 class="text-lg font-semibold text-red-600 mb-4">
                Hapus Akun
            </h3>

            <p class="text-gray-700 mb-4">
                Menghapus akun akan menghapus semua data Anda secara permanen. Aksi ini tidak dapat dibatalkan.
            </p>

            <button
                onclick="document.getElementById('deleteModal').classList.remove('hidden')"
                class="bg-red-600 text-white px-5 py-2 rounded-lg hover:bg-red-700 transition">
                Hapus Akun
            </button>
        </div>

    </div>

    {{-- ==== MODAL HAPUS AKUN ==== --}}
    <div id="deleteModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded-xl shadow-xl w-full max-w-md">

            <h3 class="text-lg font-semibold text-red-600 mb-4">
                Konfirmasi Hapus Akun
            </h3>

            <form method="POST" action="{{ route('profile.delete') }}">
                @csrf
                @method('DELETE')

                <label class="font-medium">Masukkan Password</label>
                <input type="password" name="password"
                    class="block w-full border p-3 rounded-lg mt-1 mb-4">

                <div class="flex justify-between">
                    <button type="button"
                        onclick="document.getElementById('deleteModal').classList.add('hidden')"
                        class="px-4 py-2 rounded-lg bg-gray-300 hover:bg-gray-400">
                        Batal
                    </button>

                    <button class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700">
                        Hapus Akun
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            document.getElementById('previewPhoto').src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }
    </script>

</x-app-layout>
