<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Work Order Saya') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6">

                <table class="min-w-full border">
                    <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 border">Judul</th>
                        <th class="px-4 py-2 border">Prioritas</th>
                        <th class="px-4 py-2 border">Status</th>
                        <th class="px-4 py-2 border">Due Date</th>
                        <th class="px-4 py-2 border">Aksi</th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach ($assignedWorkOrders as $wo)
                        <tr>
                            <td class="px-4 py-2 border">{{ $wo->title }}</td>
                            <td class="px-4 py-2 border">{{ $wo->priority }}</td>
                            <td class="px-4 py-2 border">{{ $wo->status }}</td>
                            <td class="px-4 py-2 border">{{ $wo->due_date }}</td>

                            <td class="px-4 py-2 border">
                                <a href="{{ route('workorders.show', $wo->id) }}"
                                   class="text-indigo-600 hover:underline">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>

                </table>

            </div>
        </div>
    </div>
</x-app-layout>
