<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'category' => 'berita',
                'title' => 'Campus Hiring Akhir Tahun 2026 Hadirkan 38 Perusahaan Mitra',
                'content' => 'Lebih dari 1.200 mahasiswa tingkat akhir dan alumni mengikuti sesi wawancara langsung serta seminar persiapan karier dalam acara Campus Hiring Akhir Tahun 2026. Kegiatan ini mempertemukan talenta kampus dengan 38 perusahaan mitra dari berbagai sektor industri.',
                'image' => '/images/news_career_fair.jpg',
                'published_at' => '2026-12-14',
            ],
            [
                'category' => 'berita',
                'title' => 'Lokakarya Penyusunan CV ATS untuk Mahasiswa Tingkat Akhir',
                'content' => 'Pusat Karier menyelenggarakan lokakarya penyusunan CV berformat ATS yang diikuti oleh 240 peserta dari delapan fakultas secara luring. Peserta mendapatkan pendampingan langsung dari praktisi rekrutmen.',
                'image' => '/images/news_career_fair.jpg',
                'published_at' => '2026-12-02',
            ],
            [
                'category' => 'berita',
                'title' => 'Penandatanganan Kerja Sama Magang Industri Sektor Energi',
                'content' => 'Universitas Nusantara Jaya menandatangani kerja sama magang dengan mitra industri sektor energi. Program ini membuka 45 kuota magang bersertifikat bagi mahasiswa semester 6.',
                'image' => '/images/news_career_fair.jpg',
                'published_at' => '2026-11-21',
            ],
            [
                'category' => 'pengumuman',
                'title' => 'Pendaftaran Tracer Study Alumni Angkatan 2025–2026',
                'content' => 'Alumni dimohon mengisi survei penelusuran lulusan paling lambat 15 Februari 2027. Data tracer study digunakan untuk peningkatan mutu layanan karier dan akademik kampus.',
                'image' => null,
                'published_at' => '2026-12-18',
            ],
            [
                'category' => 'pengumuman',
                'title' => 'Jadwal Layanan Konseling Karier Individu Semester Genap',
                'content' => 'Konseling tatap muka dibuka setiap Selasa dan Kamis pukul 09.00–15.00 WIB. Mahasiswa dapat mendaftar melalui layanan administrasi Pusat Karier.',
                'image' => null,
                'published_at' => '2026-12-05',
            ],
            [
                'category' => 'pengumuman',
                'title' => 'Pemutakhiran Data Profil Direktori Alumni',
                'content' => 'Alumni dapat mengajukan pembaruan instansi dan jabatan terkini melalui layanan administrasi alumni agar informasi pada direktori tetap akurat.',
                'image' => null,
                'published_at' => '2026-11-19',
            ],
        ];

        foreach ($posts as $post) {
            $post['slug'] = Str::slug($post['title']);
            Post::query()->updateOrCreate(['slug' => $post['slug']], $post);
        }
    }
}
