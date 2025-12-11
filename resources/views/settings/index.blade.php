<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pengaturan Kategori
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">

                {{-- Form Tambah --}}
                <form action="{{ route('settings.store') }}" method="POST" class="mb-6">
                    @csrf
                    <label class="block font-medium mb-1">Nama Kategori</label>
                    <div class="flex gap-2">
                        <input type="text" name="value" required
                               class="w-full border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">
                            Tambah
                        </button>
                    </div>
                </form>

                {{-- Daftar Kategori --}}
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-2 text-left">Nama Kategori</th>
                            <th class="p-2 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr class="border-b">
                                <td class="p-2">{{ $category->value }}</td>
                                <td class="p-2 text-right">
                                    <form action="{{ route('settings.destroy', $category) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="p-4 text-center text-gray-500 italic">
                                    Belum ada kategori.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>

        </div>
    </div>
</x-app-layout>
