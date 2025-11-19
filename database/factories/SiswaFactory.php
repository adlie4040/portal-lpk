<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Siswa;
use Illuminate\Support\Str;

class SiswaFactory extends Factory
{
    protected $model = Siswa::class;

    public function definition(): array
    {
        $nama = $this->faker->name();
        return [
            // jika kamu punya kolom user_id, bisa diisi dari seeder saat create
            'user_id' => null,
            'nis' => 'NIS' . $this->faker->unique()->numerify('#####'),
            'id_ktp' => $this->faker->numerify('###############'),
            'nama' => $nama,
            'email' => $this->faker->unique()->safeEmail(),
            'no_hp' => $this->faker->phoneNumber(),
            'tanggal_lahir' => $this->faker->date('Y-m-d', '-18 years'),
            'umur' => $this->faker->numberBetween(18, 40),
            'jenis_kelamin' => $this->faker->randomElement(['Laki-laki', 'Perempuan']),
            'alamat' => $this->faker->address(),
            'status' => $this->faker->randomElement(['Aktif','Ditolak','Menunggu']),
            'catatan' => null,
            'tanggal_daftar' => $this->faker->dateTimeBetween('-1 years', 'now')->format('Y-m-d'),
        ];
    }
}
