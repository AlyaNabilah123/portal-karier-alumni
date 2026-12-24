<?php

namespace Database\Seeders;

use App\Models\JobVacancy;
use Illuminate\Database\Seeder;

class JobVacancySeeder extends Seeder
{
    public function run(): void
    {
        $jobs = [
            [
                'title' => 'Analis Data Junior',
                'company' => 'PT Bank Artha Nusantara Tbk',
                'location' => 'Jakarta Selatan',
                'type' => 'Penuh Waktu',
                'description' => "Bertanggung jawab mengolah dan menganalisis data operasional perbankan untuk mendukung pengambilan keputusan bisnis.\n\nKualifikasi:\n- Lulusan S1 Statistik, Informatika, atau bidang terkait\n- Menguasai SQL dan dasar Python\n- Memiliki kemampuan analitis yang baik\n- Bersedia bekerja di Jakarta Selatan",
                'apply_url' => 'https://contoh-perusahaan.test/lowongan/analis-data-junior',
                'deadline' => '2027-02-26',
                'is_published' => true,
            ],
            [
                'title' => 'Software Engineer (Backend)',
                'company' => 'PT Sinar Aplikasi Mandiri',
                'location' => 'Jakarta Selatan',
                'type' => 'Penuh Waktu',
                'description' => "Mengembangkan dan memelihara layanan backend untuk aplikasi produk digital perusahaan.\n\nKualifikasi:\n- Lulusan S1 Teknik Informatika/Sistem Informasi\n- Memahami REST API dan basis data relasional\n- Terbiasa dengan Git dan kolaborasi tim\n- Pengalaman magang di bidang terkait menjadi nilai tambah",
                'apply_url' => 'https://contoh-perusahaan.test/lowongan/backend-engineer',
                'deadline' => '2027-04-02',
                'is_published' => true,
            ],
            [
                'title' => 'Magang Desain Produk UI/UX',
                'company' => 'PT Niaga Kreasi Digital',
                'location' => 'Bandung (Hibrida)',
                'type' => 'Magang',
                'description' => "Mendukung tim produk dalam riset pengguna, pembuatan wireframe, dan prototipe antarmuka.\n\nKualifikasi:\n- Mahasiswa tingkat akhir atau lulusan baru DKV/Informatika\n- Mengenal dasar desain antarmuka dan pengalaman pengguna\n- Mampu menggunakan Figma\n- Bersedia mengikuti program magang 6 bulan",
                'apply_url' => 'https://contoh-perusahaan.test/lowongan/magang-uiux',
                'deadline' => '2027-03-12',
                'is_published' => true,
            ],
            [
                'title' => 'Staf Akuntansi',
                'company' => 'PT Cipta Sejahtera Logistik',
                'location' => 'Surabaya',
                'type' => 'Penuh Waktu',
                'description' => "Melakukan pencatatan transaksi harian, rekonsiliasi, dan penyusunan laporan keuangan bulanan.\n\nKualifikasi:\n- Lulusan S1 Akuntansi\n- Memahami prinsip akuntansi dasar dan perpajakan\n- Teliti dan mampu bekerja dengan tenggat waktu\n- Menguasai Microsoft Excel",
                'apply_url' => 'https://contoh-perusahaan.test/lowongan/staf-akuntansi',
                'deadline' => '2027-01-20',
                'is_published' => true,
            ],
        ];

        foreach ($jobs as $job) {
            JobVacancy::query()->updateOrCreate(
                ['title' => $job['title'], 'company' => $job['company']],
                $job
            );
        }
    }
}
