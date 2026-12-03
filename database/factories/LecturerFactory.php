<?php

namespace Database\Factories;

use App\Models\Lecturer;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Lecturer>
 */
class LecturerFactory extends Factory
{
    protected $model = Lecturer::class;

    public function definition(): array
    {
        $nama = $this->faker->name();

        return [
            'nidn' => $this->faker->unique()->numerify('0#########'),
            'nama' => $nama,
            'gelar_belakang' => $this->faker->randomElement(['M.Kom.', 'M.T.', 'M.Sc.']),
            'slug' => Str::slug($nama).'-'.$this->faker->unique()->numberBetween(1, 99999),
            'email_kampus' => $this->faker->unique()->safeEmail(),
            'jabatan_fungsional' => $this->faker->randomElement([
                'Asisten Ahli',
                'Lektor',
                'Lektor Kepala',
                'Guru Besar',
            ]),
            'pendidikan_terakhir' => $this->faker->randomElement(['S2', 'S3']),
            'bidang_keahlian' => $this->faker->randomElement([
                'Kecerdasan Buatan',
                'Data Science',
                'Jaringan Komputer',
                'Rekayasa Perangkat Lunak',
                'Sistem Informasi',
                'Keamanan Informasi',
            ]),
            'status' => 'aktif',
            'tanggal_bergabung' => $this->faker->dateTimeBetween('-15 years', '-1 year'),
            'bio' => $this->faker->paragraph(3),
            'is_published' => true,
        ];
    }
}
