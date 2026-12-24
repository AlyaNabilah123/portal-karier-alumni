<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            ['name' => 'Teknik Informatika', 'degree' => 'S1', 'description' => 'Program studi yang berfokus pada pengembangan perangkat lunak, kecerdasan buatan, dan infrastruktur teknologi.'],
            ['name' => 'Sistem Informasi', 'degree' => 'S1', 'description' => 'Program studi yang memadukan ilmu komputer dan manajemen bisnis untuk solusi sistem informasi.'],
            ['name' => 'Manajemen Keuangan', 'degree' => 'S1', 'description' => 'Program studi yang mempersiapkan lulusan di bidang keuangan, perbankan, dan investasi.'],
            ['name' => 'Akuntansi', 'degree' => 'S1', 'description' => 'Program studi yang berfokus pada pelaporan keuangan, audit, dan perpajakan.'],
            ['name' => 'Teknik Sipil', 'degree' => 'S1', 'description' => 'Program studi yang mempelajari perencanaan, perancangan, dan pembangunan infrastruktur.'],
            ['name' => 'Desain Komunikasi Visual', 'degree' => 'S1', 'description' => 'Program studi yang mengembangkan kemampuan desain grafis, media digital, dan komunikasi visual.'],
        ];

        foreach ($programs as $program) {
            StudyProgram::query()->updateOrCreate(['name' => $program['name']], $program);
        }
    }
}
