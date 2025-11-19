<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use App\Models\User;
use App\Models\ProgramPelatihan;
use App\Models\Pengajar;
use App\Models\Kelas;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'staff']);
        Role::firstOrCreate(['name' => 'siswa']);

        // 2. User admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
            ]
        );
        $admin->assignRole('admin');

        // 3. User staff
        $staff = User::firstOrCreate(
            ['email' => 'staff@example.com'],
            [
                'name' => 'Staff',
                'password' => Hash::make('password'),
            ]
        );
        $staff->assignRole('staff');

        // 4. Program pelatihan
        $program = ProgramPelatihan::firstOrCreate([
            'nama_program' => 'Program Dasar Bahasa Jepang',
        ], [
            'deskripsi' => 'Program pelatihan dasar bahasa Jepang',
            'durasi_jam' => 120,
            'status' => 'aktif',
        ]);

        // 5. Pengajar
       $pengajar = Pengajar::firstOrCreate(
            ['nama' => 'Sensei Hiroshi'],
            [
                'keahlian' => 'Bahasa Jepang Dasar',
                'status' => 'aktif',
            ]
        );

        // 6. Kelas
        Kelas::firstOrCreate([
            'nama_kelas' => 'Kelas A - Jepang Dasar'
        ], [
            'program_id' => $program->id,
            'pengajar_id' => $pengajar->id,
            'tanggal_mulai' => now(),
            'tanggal_selesai' => now()->addMonths(3),
            'status' => 'aktif',
        ]);
    }
}
