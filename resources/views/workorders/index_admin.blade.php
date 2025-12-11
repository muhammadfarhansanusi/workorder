<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Work Order') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Alert --}}
            @if (session('success'))
                <div class="mb-6 bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Button + Pending Badge --}}
            <div class="flex justify-between items-center mb-6">
                <a href="{{ route('workorders.create') }}"
                   class="px-6 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                    + Tambah Work Order
                </a>

                <span class="bg-yellow-500 text-white px-4 py-2 rounded-lg shadow">
                    Pending Approval: {{ $pendingCount }}
                </span>
            </div>

            {{-- FILTER --}}
            <form method="GET" action="{{ route('workorders.index') }}" class="mb-6 bg-white p-4 rounded-lg shadow">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    {{-- Tanggal Mulai --}}
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Tanggal Mulai</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    {{-- Tanggal Akhir --}}
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Tanggal Akhir</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    {{-- Search --}}
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Cari</label>
                        <input type="text" name="q" value="{{ request('q') }}"
                               placeholder="Cari judul, note, atau ID WO..."
                               class="w-full border-gray-300 rounded-lg shadow-sm px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    {{-- Buttons --}}
                    <div class="flex items-end gap-3">
                        <button class="px-5 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition w-full">
                            Filter
                        </button>

                        <a href="{{ route('workorders.index') }}"
                           class="px-5 py-2 bg-gray-300 text-gray-800 rounded-lg shadow hover:bg-gray-400 transition w-full text-center">
                            Reset
                        </a>
                    </div>
                </div>
            </form>

            {{-- TABLE --}}
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <table class="w-full table-auto">
                    <thead class="bg-gray-100 text-gray-700 font-semibold">
                        <tr>
                            <th class="px-4 py-3 text-left">ID WO</th>
                            <th class="px-4 py-3 text-left">Judul</th>
                            <th class="px-4 py-3 text-left">Kategori</th> {{-- Kategori Baru --}}
                            <th class="px-4 py-3 text-left">Prioritas</th>
                            <th class="px-4 py-3 text-left">Teknisi Bertugas</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-left">Dibuat</th>
                            <th class="px-4 py-3 text-left">Batas Akhir</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-800">
                        @forelse ($workOrders as $wo)
                            <tr class="border-b hover:bg-gray-50 transition">

                                {{-- ID --}}
                                <td class="px-4 py-3 font-semibold text-gray-900">
                                    {{ $wo->id }}
                                </td>

                                {{-- Judul --}}
                                <td class="px-4 py-3 font-medium">
                                    {{ $wo->title }}
                                </td>

                                {{-- Kategori --}}
                                <td class="px-4 py-3">
                                    <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-lg text-sm font-medium">
                                        {{ $wo->category ?? '-' }}
                                    </span>
                                </td>

                                {{-- Priority --}}
                                <td class="px-4 py-3">
                                    @if ($wo->priority === 'High')
                                        <span class="px-3 py-1 bg-red-600 text-white rounded-lg text-sm">High</span>
                                    @elseif ($wo->priority === 'Medium')
                                        <span class="px-3 py-1 bg-yellow-500 text-white rounded-lg text-sm">Medium</span>
                                    @else
                                        <span class="px-3 py-1 bg-green-600 text-white rounded-lg text-sm">Low</span>
                                    @endif
                                </td>

                                {{-- Technicians --}}
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-2">
                                        @foreach ($wo->technicians as $tech)
                                            <span class="px-3 py-1 bg-gray-200 rounded-lg text-sm">
                                                {{ $tech->name }}
                                            </span>
                                        @endforeach

                                        @if ($wo->technicians->isEmpty())
                                            <span class="text-gray-400 italic">Belum ada teknisi</span>
                                        @endif
                                    </div>
                                </td>

                                {{-- Status --}}
                                <td class="px-4 py-3">
                                    <span class="px-3 py-1 rounded-lg text-sm
                                        @if ($wo->status == 'Open') bg-blue-600 text-white
                                        @elseif ($wo->status == 'In Progress') bg-yellow-500 text-white
                                        @else bg-green-600 text-white @endif">
                                        {{ $wo->status }}
                                    </span>

                                    @if ($wo->pending_status)
                                        <div class="text-xs text-yellow-600 mt-1">
                                            Pending: {{ $wo->pending_status }}
                                        </div>
                                    @endif
                                </td>

                                {{-- Dibuat --}}
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $wo->created_at->format('d M Y') }}
                                </td>

                                {{-- Due Date --}}
                                <td class="px-4 py-3">
                                    {{ \Carbon\Carbon::parse($wo->due_date)->format('d M Y') }}
                                </td>

                                {{-- Actions --}}
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ route('workorders.show', $wo->id) }}"
                                    class="text-blue-600 hover:underline mr-4">
                                        Lihat Detail
                                    </a>

                                    <form method="POST" action="{{ route('workorders.destroy', $wo->id) }}"
                                        class="inline-block"
                                        onsubmit="return confirm('Hapus Work Order ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-8 text-gray-500">
                                    Belum ada Work Order.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>


        </div>
    </div>
</x-app-layout>
