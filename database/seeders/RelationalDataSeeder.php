<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Siswa;
use App\Models\Kelas;

class RelationalDataSeeder extends Seeder
{
    public function run(): void
    {
        $siswas = Siswa::all();
        $kelasList = Kelas::all();

        // Jika tidak ada kelas, hentikan seeding untuk bagian ini
        if ($kelasList->count() === 0) {
            $this->command->warn("⚠ Tidak ada kelas — RelationalDataSeeder dilewati.");
            return;
        }

        foreach ($siswas as $siswa) {
            $kelas = $kelasList->random();

            $siswa->kelas()->attach($kelas->id, [
                'tanggal_daftar' => now(),
                'status' => 'aktif',
            ]);
        }
    }
}
