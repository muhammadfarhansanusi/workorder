<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buat Work Order Baru') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow rounded-lg">

                <form action="{{ route('workorders.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="{{ $nextId }}">

                    <!-- INFO WORK ORDER BARU -->
                    <div class="mb-6 p-4 bg-indigo-50 border-l-4 border-indigo-600 rounded">
                        <p class="text-lg font-semibold text-indigo-700">
                            ID Work Order Baru: 
                            <span class="font-bold">{{ $nextId }}</span>
                        </p>
                    </div>

                    <!-- Title -->
                    <div class="mb-4">
                        <label class="block font-medium text-gray-700 mb-1">Judul</label>
                        <input type="text" 
                               name="title" 
                               value="{{ old('title') }}"
                               class="w-full border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"
                               required>
                        @error('title')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label class="block font-medium text-gray-700 mb-1">Deskripsi</label>
                        <textarea name="description"
                                  rows="4"
                                  class="w-full border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"
                                  required>{{ old('description') }}</textarea>
                        @error('description')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- CATEGORY -->
                    <select name="category" class="w-full border-gray-300 rounded-lg ..." required>
                        <option value="">-- Pilih Kategori --</option>

                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>
                                {{ $cat }}
                            </option>
                        @endforeach
                    </select>


                    <!-- PRIORITY + CREATED DATE + DUE DATE -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

                        <!-- Priority -->
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">Prioritas</label>
                            <select name="priority"
                                    class="w-full border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"
                                    required>
                                <option value="">-- Pilih --</option>
                                <option value="Low" {{ old('priority') == 'Low' ? 'selected' : '' }}>Low</option>
                                <option value="Medium" {{ old('priority') == 'Medium' ? 'selected' : '' }}>Medium</option>
                                <option value="High" {{ old('priority') == 'High' ? 'selected' : '' }}>High</option>
                            </select>
                        </div>

                        <!-- Created At -->
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">Tanggal Dibuat</label>
                            <input type="datetime-local" 
                                   name="created_at"
                                   class="w-full border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <!-- Due Date -->
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">Batas Waktu</label>
                            <input type="date"
                                   name="due_date"
                                   value="{{ old('due_date') }}"
                                   class="w-full border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"
                                   required>
                        </div>
                    </div>

                    <!-- MULTI TECHNICIANS -->
                    <div class="mb-6">
                        <label class="block font-medium text-gray-700 mb-2">
                            Pilih Teknisi (bisa lebih dari 1)
                        </label>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">

                            @foreach ($technicians as $tech)
                                @php
                                    $activeJobs = $tech->workOrders->count();
                                    $isBusy = $activeJobs > 0;
                                @endphp

                                <label class="relative flex items-start gap-3 p-3 rounded-xl border transition-all
                                              {{ $isBusy 
                                                    ? 'bg-gray-100 border-gray-200 opacity-60 cursor-not-allowed' 
                                                    : 'bg-white border-gray-200 hover:border-indigo-500 hover:shadow-md cursor-pointer' }}">
                                    
                                    <input type="checkbox"
                                           name="technicians[]"
                                           value="{{ $tech->id }}"
                                           class="mt-1 rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-600"
                                           {{ $isBusy ? 'disabled' : '' }}
                                           {{ in_array($tech->id, old('technicians', [])) ? 'checked' : '' }}>

                                    <div class="flex-1">
                                        <p class="font-semibold text-gray-800">{{ $tech->name }}</p>
                                        <p class="text-xs font-medium {{ $isBusy ? 'text-red-500' : 'text-green-600' }}">
                                            {{ $isBusy ? 'Sedang Menangani ' . $activeJobs . ' Tugas' : 'Tersedia' }}
                                        </p>
                                    </div>
                                </label>
                            @endforeach

                        </div>

                        @error('technicians')
                            <p class="text-red-500 text-sm mt-1">Harap pilih minimal satu teknisi.</p>
                        @enderror

                        @if ($technicians->isEmpty())
                            <p class="text-gray-500 text-sm italic mt-2">Belum ada data teknisi.</p>
                        @endif
                    </div>

                    <!-- ACTION BUTTONS -->
                    <div class="mt-8 border-t pt-4 flex justify-end gap-2">
                        <a href="{{ route('workorders.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                            Batal
                        </a>

                        <button type="submit"
                                class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 shadow-lg transition">
                            Buat Work Order
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
