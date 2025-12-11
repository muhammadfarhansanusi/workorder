<table>
    <thead>
        <tr>
            <th>#</th>
            <th>WO ID</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Catatan</th>
            <th>Oleh</th>
            <th>Tanggal</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($histories as $h)
            <tr>
                <td>{{ $h->id }}</td>
                <td>{{ $h->work_order_id }}</td>
                <td>{{ optional($h->workOrder)->title }}</td>
                <td>{{ optional($h->workOrder)->category }}</td>
                <td>{{ $h->status }}</td>
                <td>{{ $h->note }}</td>
                <td>{{ optional($h->user)->name ?? 'System' }}</td>
                <td>{{ $h->created_at }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
