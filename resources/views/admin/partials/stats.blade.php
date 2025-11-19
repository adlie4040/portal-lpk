<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-6">

    {{-- Total --}}
    <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow">
        <p class="text-gray-500 text-sm">Total Pendaftar</p>
        <h2 class="text-3xl font-bold mt-2">{{ $stats['total'] }}</h2>
    </div>

    {{-- Baru Bulan Ini --}}
    <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow">
        <p class="text-gray-500 text-sm">Pendaftar Baru (Bulan Ini)</p>
        <h2 class="text-3xl font-bold mt-2">{{ $stats['new'] }}</h2>
    </div>

    {{-- Aktif --}}
    <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow">
        <p class="text-gray-500 text-sm">Status Aktif</p>
        <h2 class="text-3xl font-bold mt-2">{{ $stats['active'] }}</h2>
    </div>

    {{-- Ditolak --}}
    <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow">
        <p class="text-gray-500 text-sm">Ditolak</p>
        <h2 class="text-3xl font-bold mt-2">{{ $stats['rejected'] }}</h2>
    </div>

</div>
