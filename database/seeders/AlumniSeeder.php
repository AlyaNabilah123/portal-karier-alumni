<?php

namespace Database\Seeders;

use App\Models\Alumni;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class AlumniSeeder extends Seeder
{
    public function run(): void
    {
        $programs = StudyProgram::query()->pluck('id', 'name');

        $alumni = [
            [
                'name' => 'Andi Pratama',
                'study_program' => 'Teknik Informatika',
                'graduation_year' => 2022,
                'occupation' => 'Software Engineer',
                'company' => 'PT Sinar Aplikasi Mandiri',
                'photo' => '/images/alumni_1.jpg',
                'is_visible' => true,
            ],
            [
                'name' => 'Siti Nurhaliza',
                'study_program' => 'Sistem Informasi',
                'graduation_year' => 2021,
                'occupation' => 'Analis Sistem',
                'company' => 'PT Bank Artha Nusantara Tbk',
                'photo' => '/images/alumni_2.jpg',
                'is_visible' => true,
            ],
            [
                'name' => 'Bima Aditya',
                'study_program' => 'Manajemen Keuangan',
                'graduation_year' => 2020,
                'occupation' => 'Analis Keuangan',
                'company' => 'PT Cipta Sejahtera Logistik',
                'photo' => '/images/alumni_3.jpg',
                'is_visible' => true,
            ],
            [
                'name' => 'Nadia Putri',
                'study_program' => 'Desain Komunikasi Visual',
                'graduation_year' => 2023,
                'occupation' => 'Desainer UI/UX',
                'company' => 'PT Niaga Kreasi Digital',
                'photo' => '/images/alumni_4.jpg',
                'is_visible' => true,
            ],
        ];

        foreach ($alumni as $item) {
            $studyProgramId = $programs[$item['study_program']] ?? null;
            if (! $studyProgramId) {
                continue;
            }

            Alumni::query()->updateOrCreate(
                ['name' => $item['name'], 'graduation_year' => $item['graduation_year']],
                [
                    'name' => $item['name'],
                    'study_program_id' => $studyProgramId,
                    'graduation_year' => $item['graduation_year'],
                    'occupation' => $item['occupation'],
                    'company' => $item['company'],
                    'photo' => $item['photo'],
                    'is_visible' => $item['is_visible'],
                ]
            );
        }
    }
}
