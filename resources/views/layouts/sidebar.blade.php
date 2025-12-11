<!-- Sidebar Admin -->
<ul class="space-y-2">

    <li>
        <a href="{{ route('workorders.index_admin') }}"
           class="flex items-center justify-between px-4 py-2 hover:bg-gray-200 rounded-lg">

            <span class="text-gray-800 font-medium">Work Orders</span>

            {{-- Badge Pending --}}
            @if (isset($pendingCount) && $pendingCount > 0)
                <span class="bg-yellow-500 text-white text-xs px-2 py-1 rounded-full">
                    {{ $pendingCount }}
                </span>
            @endif

        </a>
    </li>

    <!-- menu lain -->
</ul>
