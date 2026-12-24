<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'key' => 'sambutan',
                'content' => "Selamat datang di Portal Pusat Karier dan Alumni Universitas Nusantara Jaya. Kami berkomitmen mendampingi setiap mahasiswa dan lulusan agar siap menghadapi dunia kerja melalui informasi lowongan terpercaya, pelatihan kompetensi, serta kolaborasi erat bersama jejaring alumni di berbagai sektor industri.",
            ],
            [
                'key' => 'visi',
                'content' => 'Menjadi pusat layanan karier dan jejaring alumni perguruan tinggi yang unggul dalam menjembatani talenta berintegritas dengan dunia kerja global.',
            ],
            [
                'key' => 'misi',
                'content' => "Menyediakan informasi lowongan kerja dan magang yang terverifikasi serta relevan dengan program studi.\nMenyelenggarakan pelatihan soft skill, simulasi wawancara, dan konseling karier berkala.\nMembangun ekosistem kolaborasi berkelanjutan antara alumni, mahasiswa, dan mitra industri.",
            ],
        ];

        foreach ($pages as $page) {
            Page::query()->updateOrCreate(['key' => $page['key']], $page);
        }
    }
}
