<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Work Order
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            {{-- Menampilkan Error Validasi --}}
            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow rounded-lg p-6">
                
                <form method="POST" action="{{ route('workorders.update', $workOrder->id) }}">
                    @csrf
                    @method('PUT')

                    {{-- 1. JUDUL --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul Work Order</label>
                        <input type="text" name="title" 
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200"
                            value="{{ old('title', $workOrder->title) }}" required>
                    </div>

                    {{-- 2. GRID (PRIORITAS & DUE DATE) --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        
                        {{-- Prioritas --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Prioritas</label>
                            <select name="priority" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200">
                                <option value="Low" {{ old('priority', $workOrder->priority) == 'Low' ? 'selected' : '' }}>Low</option>
                                <option value="Medium" {{ old('priority', $workOrder->priority) == 'Medium' ? 'selected' : '' }}>Medium</option>
                                <option value="High" {{ old('priority', $workOrder->priority) == 'High' ? 'selected' : '' }}>High</option>
                            </select>
                        </div>

                        {{-- Due Date --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Batas Waktu (Due Date)</label>
                            <input type="date" name="due_date" 
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200"
                                {{-- Format date agar bisa dibaca input type="date" (Y-m-d) --}}
                                value="{{ old('due_date', \Carbon\Carbon::parse($workOrder->due_date)->format('Y-m-d')) }}" required>
                        </div>
                    </div>

                    {{-- 3. DESKRIPSI --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Masalah</label>
                        <textarea name="description" rows="4" 
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200"
                            required>{{ old('description', $workOrder->description) }}</textarea>
                    </div>

                    <hr class="my-6 border-gray-200">

                    {{-- 4. PILIH TEKNISI (CHECKBOX) --}}
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-800 mb-3">Tugaskan Teknisi</label>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-gray-50 p-4 rounded-lg border border-gray-200">
                            @foreach($technicians as $tech)
                                @php
                                    // Cek apakah teknisi ini sudah ada di WO ini sebelumnya
                                    // Kita gunakan contains() pada collection relations
                                    $isChecked = $workOrder->technicians->contains($tech->id);
                                    
                                    // Untuk handle old input jika validasi gagal
                                    if(old('technicians')) {
                                        $isChecked = in_array($tech->id, old('technicians'));
                                    }
                                @endphp

                                <label class="flex items-center space-x-3 p-2 bg-white border rounded cursor-pointer hover:bg-gray-50 transition">
                                    <input type="checkbox" name="technicians[]" value="{{ $tech->id }}" 
                                        class="rounded text-indigo-600 focus:ring-indigo-500 h-5 w-5"
                                        {{ $isChecked ? 'checked' : '' }}>
                                    
                                    <div class="text-sm">
                                        <div class="font-medium text-gray-900">{{ $tech->name }}</div>
                                        {{-- Tampilkan beban kerja (jumlah WO status In Progress) --}}
                                        <div class="text-xs text-gray-500">
                                            Sedang mengerjakan: <span class="font-bold text-orange-600">{{ $tech->workOrders->count() }}</span> WO aktif
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        <p class="text-xs text-gray-500 mt-2">* Anda bisa memilih lebih dari satu teknisi (tim).</p>
                    </div>

                    {{-- BUTTONS --}}
                    <div class="flex items-center justify-end gap-3 mt-6">
                        <a href="{{ route('workorders.show', $workOrder->id) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                            Batal
                        </a>
                        <button type="submit" class="px-6 py-2 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 shadow transition">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>