<div class="mt-10 p-6 bg-white dark:bg-gray-800 rounded-xl shadow">

    <h3 class="font-semibold mb-4">Pendaftar Terbaru</h3>

    <table class="w-full text-left border-collapse">
        <thead>
            <tr>
                <th class="py-2 border-b">Nama</th>
                <th class="py-2 border-b">Status</th>
                <th class="py-2 border-b">Tanggal Daftar</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($recent as $item)
                <tr>
                    <td class="py-2 border-b">{{ $item->nama }}</td>
                    <td class="py-2 border-b">{{ $item->status }}</td>
                    <td class="py-2 border-b">{{ $item->tanggal_daftar_formatted }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>
