<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Konseling Karier',
                'description' => 'Bimbingan rencana karier tatap muka bersama konselor Pusat Karier.',
                'image' => null,
            ],
            [
                'name' => 'Bursa Kerja Kampus',
                'description' => 'Rekrutmen langsung yang mempertemukan mahasiswa dan alumni dengan mitra industri.',
                'image' => null,
            ],
            [
                'name' => 'Simulasi Wawancara',
                'description' => 'Latihan wawancara kerja terpandu untuk meningkatkan kesiapan menghadapi rekrutmen.',
                'image' => null,
            ],
            [
                'name' => 'Ruang Rekrutmen',
                'description' => 'Ruang tes dan wawancara yang dapat digunakan oleh mitra perusahaan.',
                'image' => null,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::query()->updateOrCreate(['name' => $facility['name']], $facility);
        }
    }
}
