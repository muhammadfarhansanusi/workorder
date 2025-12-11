<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                History Work Orders
            </h2>

            <a href="{{ route('workorders.index') }}"
               class="text-sm text-gray-500 hover:text-indigo-600 flex items-center transition ml-2">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Daftar WO
            </a>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            {{-- Success Alert --}}
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl shadow-sm flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-lg rounded-2xl p-6">

                {{-- Header & Filter --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Tabel History</h3>

                    <form method="GET" action="{{ route('workorders.history') }}"
                          class="flex flex-wrap items-center gap-2">

                        <input type="date" name="start_date"
                               value="{{ request('start_date') }}"
                               class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-40
                                      focus:ring-indigo-500 focus:border-indigo-500" />

                        <input type="date" name="end_date"
                               value="{{ request('end_date') }}"
                               class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-40
                                      focus:ring-indigo-500 focus:border-indigo-500" />

                        <input type="text" name="q" value="{{ request('q') }}"
                               placeholder="Cari judul atau note..."
                               class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-48
                                      focus:ring-indigo-500 focus:border-indigo-500" />

                        <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm hover:bg-indigo-700 transition">
                            Filter
                        </button>

                        @if(request('start_date') || request('end_date') || request('q'))
                            <a href="{{ route('workorders.history') }}"
                               class="px-4 py-2 bg-gray-200 text-gray-600 rounded-lg text-sm hover:bg-gray-300 transition">
                                Reset
                            </a>
                        @endif

                        <a href="{{ route('workorders.history.export', [
                            'start_date' => request('start_date'),
                            'end_date' => request('end_date'),
                            'q' => request('q')]) }}" 
                        class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            Export CSV
                        </a>



                    </form>
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto rounded-lg border border-gray-200">
                    <table class="min-w-full text-left">
                        <thead>
                            <tr class="bg-gray-100 text-xs uppercase tracking-wide text-gray-600">
                                <th class="px-4 py-3">#</th>
                                <th class="px-4 py-3">WO ID</th>
                                <th class="px-4 py-3">Judul</th>
                                <th class="px-4 py-3">Kategori</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Catatan</th>
                                <th class="px-4 py-3">Oleh</th>
                                <th class="px-4 py-3">Waktu</th>
                                <th class="px-4 py-3 text-right"></th>
                            </tr>
                        </thead>

                        <tbody class="text-gray-800 text-sm">
                            @foreach($histories as $h)
                                <tr class="border-t hover:bg-gray-50 transition">
                                    <td class="px-4 py-3">{{ $h->id }}</td>

                                    <td class="px-4 py-3">
                                        <a href="{{ route('workorders.show', $h->work_order_id) }}"
                                           class="text-indigo-600 hover:underline">
                                            #{{ $h->work_order_id }}
                                        </a>
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ optional($h->workOrder)->title ?? '-' }}
                                    </td>

                                    {{-- Kategori --}}
                                    <td class="px-4 py-3">
                                        {{ optional($h->workOrder)->category ?? '-' }}
                                    </td>

                                    <td class="px-4 py-3">
                                        @php $s = strtolower($h->status); @endphp

                                        @if(str_contains($s, 'done') || $s === 'completed')
                                            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full">Done</span>

                                        @elseif(str_contains($s, 'in progress'))
                                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full">In Progress</span>

                                        @elseif(str_contains($s, 'request'))
                                            <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full">Request</span>

                                        @else
                                            <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full">
                                                {{ $h->status }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ \Illuminate\Support\Str::limit($h->note, 80) }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ optional($h->user)->name ?? 'System' }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $h->created_at->format('d M Y, H:i') }}
                                    </td>

                                    <td class="px-4 py-3 text-right">
                                        <a href="{{ route('workorders.show', $h->work_order_id) }}"
                                           class="text-indigo-600 hover:underline">
                                            Lihat WO
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-4">
                    {{ $histories->withQueryString()->links() }}
                </div>

                @if($histories->count() == 0)
                    <p class="text-center text-gray-500 py-6 italic">
                        Belum ada riwayat.
                    </p>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
