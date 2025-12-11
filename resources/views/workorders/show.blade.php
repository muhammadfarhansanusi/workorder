<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                Work Order {{ $workOrder->custom_id ?? $workOrder->id }}
            </h2>

            {{-- ACTION BUTTONS GROUP --}}
            <div class="flex items-center gap-3">
                
                {{-- Tombol Export Excel --}}
                <a href="{{ route('workorders.export', $workOrder->id) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 active:bg-green-900 focus:outline-none focus:border-green-900 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Export Excel
                </a>

                {{-- Tombol Kembali (Existing) --}}
                <a href="{{ route('workorders.index') }}" class="text-sm text-gray-500 hover:text-indigo-600 flex items-center transition ml-2">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            {{-- ALERT MESSAGES --}}
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 shadow-sm rounded-r-lg flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 shadow-sm rounded-r-lg">
                    <strong>Terdapat Kesalahan:</strong> {{ $errors->first() }}
                </div>
            @endif


            {{-- MAIN LAYOUT GRID --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- KOLOM KIRI (UTAMA: Deskripsi, Catatan, Action) --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- CARD 1: DETAIL UTAMA --}}
                    <div class="bg-white shadow-lg rounded-2xl overflow-hidden border border-gray-100">
                        {{-- Card Header --}}
                        <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-start bg-gradient-to-r from-gray-50 to-white">
                            <div>
                                <h3 class="text-xl font-bold text-gray-800">{{ $workOrder->title }}</h3>
                                <p class="text-sm text-gray-500 mt-1">Dibuat pada {{ $workOrder->created_at->format('d F Y, H:i') }}</p>
                            </div>
                            
                            {{-- Edit & Delete Buttons (Admin Only) --}}
                            @if(auth()->user()->role === 'admin')
                                <div class="flex space-x-2">
                                    <a href="{{ route('workorders.edit', $workOrder->id) }}" class="p-2 text-yellow-600 bg-yellow-50 hover:bg-yellow-100 rounded-lg transition" title="Edit WO">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </a>
                                    <form action="{{ route('workorders.destroy', $workOrder->id) }}" method="POST" onsubmit="return confirm('Hapus permanen Work Order ini?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2 text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition" title="Hapus WO">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>

                        {{-- Card Body --}}
                        <div class="p-6">
                            
                            {{-- Deskripsi --}}
                            <div class="mb-6">
                                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Deskripsi Pekerjaan</h4>
                                <div class="text-gray-700 leading-relaxed bg-gray-50 p-4 rounded-xl border border-gray-100">
                                    {!! nl2br(e($workOrder->description)) !!}
                                </div>
                            </div>

                            {{-- === LOGIKA TAMPILAN CATATAN TEKNISI (Highlight Box) === --}}
                            {{-- Kita cek resolution_note (Permanen) atau status_note (Pending) --}}
                            @php
                                $displayNote = $workOrder->pending_status ? $workOrder->status_note : $workOrder->resolution_note;
                                $isPending = $workOrder->pending_status ? true : false;
                                
                                // Styling dinamis: Kuning jika pending, Biru jika tersimpan
                                $boxColor = $isPending ? 'bg-orange-50 border-orange-400' : 'bg-blue-50 border-blue-400';
                                $textColor = $isPending ? 'text-orange-800' : 'text-blue-800';
                                $iconColor = $isPending ? 'text-orange-500' : 'text-blue-500';
                                $label   = $isPending ? 'Catatan Pengajuan (Pending)' : 'Catatan Penyelesaian (Tersimpan)';
                            @endphp

                            @if($displayNote)
                                <div class="mt-6 animate-fade-in-up">
                                    <div class="flex items-center mb-2">
                                        <svg class="w-5 h-5 mr-2 {{ $iconColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                                        <h4 class="text-sm font-bold {{ $textColor }}">{{ $label }}</h4>
                                    </div>
                                    
                                    <div class="p-5 {{ $boxColor }} border-l-4 rounded-r-xl shadow-sm relative">
                                        <p class="italic text-gray-700 relative z-10">
                                            "{{ $displayNote }}"
                                        </p>
                                        
                                        {{-- Tampilkan nama pengirim jika ada di history --}}
                                        @if($workOrder->requested_by_technician)
                                            @php $techName = \App\Models\User::find($workOrder->requested_by_technician)->name ?? 'Teknisi'; @endphp
                                            <div class="mt-3 flex justify-end items-center">
                                                <div class="text-xs text-gray-500 font-medium bg-white px-2 py-1 rounded shadow-sm border">
                                                    Oleh: {{ $techName }}
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                        </div>
                    </div>


                    {{-- CARD 2: ACTION ZONE (APPROVAL / REQUEST) --}}

                    {{-- Tombol Tandai Selesai (ADMIN saja) --}}
                    @if(auth()->user()->role === 'admin' && $workOrder->status !== 'Done')
                        <form action="{{ route('workorders.finish', $workOrder->id) }}" method="POST"
                            onsubmit="return confirm('Tandai Work Order ini sebagai selesai?')">
                            @csrf @method('PATCH')
                            <button class="mt-4 w-full px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl shadow-md font-semibold">
                                ✔ Tandai Selesai
                            </button>
                        </form>
                    @endif

                    
                    {{-- A. JIKA ADA REQUEST PENDING --}}
                    @if($workOrder->pending_status)
                        <div class="bg-white shadow-lg rounded-2xl overflow-hidden border border-orange-200">
                            <div class="bg-orange-50 px-6 py-4 border-b border-orange-100 flex items-center">
                                <span class="relative flex h-3 w-3 mr-3">
                                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                                  <span class="relative inline-flex rounded-full h-3 w-3 bg-orange-500"></span>
                                </span>
                                <h3 class="text-lg font-bold text-orange-800">Persetujuan Diperlukan</h3>
                            </div>
                            
                            <div class="p-6">
                                <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                                    <div>
                                        <p class="text-gray-600">Teknisi mengajukan perubahan status menjadi:</p>
                                        <div class="text-2xl font-black text-gray-800 mt-1 uppercase tracking-wide">
                                            {{ $workOrder->pending_status }}
                                        </div>
                                    </div>

                                    @if(auth()->user()->role === 'admin')
                                        <div class="flex gap-3 w-full sm:w-auto">
                                            <form method="POST" action="{{ route('admin.workorders.reject', $workOrder->id) }}" class="flex-1">
                                                @csrf @method('PATCH')
                                                <button class="w-full px-6 py-3 bg-white border border-gray-300 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 transition shadow-sm">
                                                    Tolak
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.workorders.approve', $workOrder->id) }}" class="flex-1">
                                                @csrf @method('PATCH')
                                                <button class="w-full px-6 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition transform hover:-translate-y-0.5">
                                                    Setujui
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <div class="bg-orange-100 text-orange-700 px-4 py-2 rounded-lg font-medium text-sm">
                                            Menunggu konfirmasi Admin
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                    {{-- B. JIKA TIDAK ADA REQUEST (FORM TEKNISI) --}}
                    @elseif(auth()->user()->role === 'technician')
                        <div class="bg-white shadow-lg rounded-2xl overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100">
                                <h3 class="text-lg font-bold text-gray-800">Update Progres</h3>
                            </div>
                            <div class="p-6 bg-gray-50">
                                <form method="POST" action="{{ route('workorders.requestStatus', $workOrder->id) }}">
                                    @csrf @method('PATCH')
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                        <div class="md:col-span-1">
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Status Baru</label>
                                            <select name="pending_status" required class="w-full border-gray-300 rounded-xl shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                <option value="">-- Pilih --</option>
                                                <option value="Open" {{ $workOrder->status == 'Open' ? 'disabled' : '' }}>Open</option>
                                                <option value="In Progress" {{ $workOrder->status == 'In Progress' ? 'disabled' : '' }}>In Progress</option>
                                                <option value="Done" {{ $workOrder->status == 'Done' ? 'disabled' : '' }}>Done</option>
                                                <option value="Reject" {{ $workOrder->status == 'Reject' ? 'disabled' : '' }}>Reject</option>
                                            </select>
                                        </div>
                                        <div class="md:col-span-2">
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Catatan Pengerjaan</label>
                                            <textarea name="status_note" rows="1" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Contoh: Menunggu sparepart..."></textarea>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <button type="submit" class="px-6 py-2 bg-gray-800 text-white font-semibold rounded-xl hover:bg-black transition shadow-md">
                                            Kirim Update
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                </div>


                {{-- KOLOM KANAN (SIDEBAR: META INFO) --}}
                <div class="space-y-6">

                    {{-- Card Status & Priority --}}
                    <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100">
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Informasi Work Order</h4>

                        {{-- Tanggal Dibuat --}}
                        <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-100">
                            <span class="text-gray-600 font-medium">Tanggal Dibuat</span>
                            <div class="text-right">
                                <p class="font-bold text-gray-800">
                                    {{ $workOrder->created_at->format('d M Y') }}
                                </p>
                                <p class="text-xs text-gray-400">
                                    {{ $workOrder->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>

                        {{-- Status --}}
                        <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-100">
                            <span class="text-gray-600 font-medium">Status Saat Ini</span>
                            @php
                                $statusColor = match($workOrder->status) {
                                    'Done' => 'bg-green-100 text-green-700 border-green-200',
                                    'In Progress' => 'bg-blue-100 text-blue-700 border-blue-200',
                                    default => 'bg-gray-100 text-gray-700 border-gray-200'
                                };
                            @endphp
                            <span class="px-3 py-1 rounded-full text-sm font-bold border {{ $statusColor }}">
                                {{ $workOrder->status }}
                            </span>
                        </div>

                        {{-- Priority --}}
                        <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-100">
                            <span class="text-gray-600 font-medium">Prioritas</span>
                            @php
                                $priorityColor = match($workOrder->priority) {
                                    'High' => 'bg-red-50 text-red-600 border-red-100',
                                    'Medium' => 'bg-yellow-50 text-yellow-600 border-yellow-100',
                                    'Low' => 'bg-green-50 text-green-600 border-green-100',
                                };
                            @endphp
                            <span class="flex items-center px-3 py-1 rounded-full text-sm font-bold border {{ $priorityColor }}">
                                @if($workOrder->priority == 'High')
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                @endif
                                {{ $workOrder->priority }}
                            </span>
                        </div>

                        {{-- Due Date --}}
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600 font-medium">Deadline</span>
                            <div class="text-right">
                                <p class="font-bold text-gray-800">
                                    {{ \Carbon\Carbon::parse($workOrder->due_date)->format('d M Y') }}
                                </p>
                                <p class="text-xs text-gray-400">
                                    {{ \Carbon\Carbon::parse($workOrder->due_date)->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                    </div>


                    {{-- Card Teknisi --}}
                    <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Tim Teknisi</h4>
                            <span class="bg-indigo-100 text-indigo-700 text-xs font-bold px-2 py-0.5 rounded-full">{{ $workOrder->technicians->count() }} Orang</span>
                        </div>
                        
                        @if($workOrder->technicians->count() > 0)
                            <div class="space-y-3">
                                @foreach($workOrder->technicians as $tech)
                                    <div class="flex items-center p-2 rounded-lg hover:bg-gray-50 transition">
                                        <div class="flex-shrink-0 h-10 w-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold shadow-md">
                                            {{ substr($tech->name, 0, 1) }}
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-gray-900">{{ $tech->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $tech->email }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-4 bg-gray-50 rounded-lg border border-dashed border-gray-300">
                                <p class="text-sm text-gray-500 italic">Belum ada teknisi assigned.</p>
                            </div>
                        @endif
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>