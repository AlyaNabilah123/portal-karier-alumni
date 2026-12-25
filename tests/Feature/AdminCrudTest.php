<?php

namespace Tests\Feature;

use App\Models\Alumni;
use App\Models\JobVacancy;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    private function createJob(bool $published = true, ?string $deadline = null): JobVacancy
    {
        return JobVacancy::query()->create([
            'title' => 'Lowongan '.$published.' '.($deadline ?? 'tanpa-batas'),
            'company' => 'PT Contoh Nusantara',
            'location' => 'Jakarta',
            'type' => 'Penuh Waktu',
            'description' => 'Deskripsi lowongan fiktif.',
            'deadline' => $deadline,
            'is_published' => $published,
        ]);
    }

    private function createAlumni(StudyProgram $program, bool $visible = true): Alumni
    {
        return Alumni::query()->create([
            'name' => 'Alumni Fiktif '.$program->id.' '.($visible ? 'Tampil' : 'Sembunyi'),
            'study_program_id' => $program->id,
            'graduation_year' => 2022,
            'occupation' => 'Staf Administrasi',
            'company' => 'PT Contoh Nusantara',
            'is_visible' => $visible,
        ]);
    }

    public function test_guest_cannot_access_admin_management_pages(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/lowongan')->assertRedirect(route('admin.login'));
        $this->get('/admin/alumni')->assertRedirect(route('admin.login'));
    }

    public function test_dashboard_displays_counts_of_active_jobs_alumni_and_posts(): void
    {
        $this->createJob(true, now()->addMonth()->toDateString());
        $this->createJob(true, now()->subDay()->toDateString());
        $this->createJob(false, now()->addMonth()->toDateString());
        $program = StudyProgram::query()->create(['name' => 'Teknik Informatika', 'degree' => 'S1', 'description' => 'Fiktif']);
        $this->createAlumni($program);
        $this->createAlumni($program, false);
        foreach (range(1, 3) as $index) {
            Post::query()->create([
                'category' => 'berita',
                'title' => 'Berita '.$index,
                'slug' => 'berita-'.$index,
                'content' => 'Isi berita fiktif.',
                'published_at' => now()->toDateString(),
            ]);
        }

        $this->actingAs($this->admin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee('Lowongan Aktif')
            ->assertSee('Total Alumni Terdata')
            ->assertSee('Berita &amp; Pengumuman', false)
            ->assertViewHas('activeJobsCount', 1)
            ->assertViewHas('alumniCount', 2)
            ->assertViewHas('postsCount', 3);
    }

    public function test_admin_can_create_edit_and_delete_job_vacancy(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.jobs.index'))
            ->assertOk()
            ->assertSee('Kelola Lowongan')
            ->assertSee('Tambah Lowongan');

        $payload = [
            'title' => 'Analis Data Junior',
            'company' => 'PT Bank Artha Nusantara Tbk',
            'location' => 'Jakarta Selatan',
            'type' => 'Penuh Waktu',
            'description' => 'Mengolah data operasional perbankan.',
            'apply_url' => 'https://contoh-perusahaan.test/karir',
            'deadline' => now()->addMonth()->toDateString(),
            'is_published' => '1',
        ];

        $this->actingAs($admin)
            ->post(route('admin.jobs.store'), $payload)
            ->assertRedirect(route('admin.jobs.index'))
            ->assertSessionHas('status', 'Lowongan berhasil ditambahkan.');

        $job = JobVacancy::query()->where('title', 'Analis Data Junior')->firstOrFail();
        $this->assertDatabaseHas('job_vacancies', ['id' => $job->id, 'is_published' => true]);

        $this->actingAs($admin)
            ->get(route('admin.jobs.index'))
            ->assertOk()
            ->assertSee('Analis Data Junior')
            ->assertSee('Konfirmasi Hapus');

        $this->actingAs($admin)
            ->get(route('admin.jobs.edit', $job))
            ->assertOk()
            ->assertSee('action="'.route('admin.jobs.update', $job).'"', false)
            ->assertSee('value="Analis Data Junior"', false)
            ->assertSee('Simpan Perubahan');

        $this->actingAs($admin)
            ->put(route('admin.jobs.update', $job), [...$payload, 'title' => 'Analis Data Senior', 'is_published' => '0'])
            ->assertRedirect(route('admin.jobs.index'))
            ->assertSessionHas('status', 'Lowongan berhasil diperbarui.');

        $this->assertDatabaseHas('job_vacancies', ['id' => $job->id, 'title' => 'Analis Data Senior', 'is_published' => false]);

        $this->actingAs($admin)
            ->delete(route('admin.jobs.destroy', $job))
            ->assertRedirect(route('admin.jobs.index'))
            ->assertSessionHas('status', 'Lowongan berhasil dihapus.');

        $this->assertDatabaseMissing('job_vacancies', ['id' => $job->id]);
    }

    public function test_job_vacancy_validation_messages_are_in_indonesian(): void
    {
        $this->actingAs($this->admin())
            ->from(route('admin.jobs.index'))
            ->post(route('admin.jobs.store'), [
                'title' => '',
                'type' => 'Tidak Valid',
                'apply_url' => 'bukan-tautan',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.jobs.index'))
            ->assertSessionHasErrors([
                'title' => 'Posisi lowongan wajib diisi.',
                'company' => 'Nama perusahaan wajib diisi.',
                'description' => 'Deskripsi dan kualifikasi wajib diisi.',
                'type' => 'Jenis pekerjaan tidak valid.',
                'apply_url' => 'Tautan lamar harus berupa URL yang valid.',
            ]);
    }

    public function test_admin_can_manage_alumni_and_toggle_profile_visibility(): void
    {
        $admin = $this->admin();
        $studyProgram = StudyProgram::query()->create(['name' => 'Teknik Informatika', 'degree' => 'S1', 'description' => 'Fiktif']);

        $this->actingAs($admin)
            ->get(route('admin.alumni.index'))
            ->assertOk()
            ->assertSee('Kelola Alumni')
            ->assertSee('Tambah Alumni');

        $payload = [
            'name' => 'Nadia Putri, S.Ds.',
            'study_program_id' => $studyProgram->id,
            'graduation_year' => 2023,
            'occupation' => 'Product Designer',
            'company' => 'PT Edukasi Cerdas Nusantara',
            'photo' => 'https://contoh.test/nadia.jpg',
            'is_visible' => '1',
        ];

        $this->actingAs($admin)
            ->post(route('admin.alumni.store'), $payload)
            ->assertRedirect(route('admin.alumni.index'))
            ->assertSessionHas('status', 'Data alumni berhasil ditambahkan.');

        $alumni = Alumni::query()->where('name', 'Nadia Putri, S.Ds.')->firstOrFail();

        $this->get(route('alumni.index'))->assertSee('Nadia Putri, S.Ds.');

        $this->actingAs($admin)
            ->get(route('admin.alumni.index'))
            ->assertOk()
            ->assertSee('Nadia Putri, S.Ds.')
            ->assertSee('Konfirmasi Hapus')
            ->assertSee('Ditampilkan');

        $this->actingAs($admin)
            ->get(route('admin.alumni.edit', $alumni))
            ->assertOk()
            ->assertSee('action="'.route('admin.alumni.update', $alumni).'"', false)
            ->assertSee('value="Nadia Putri, S.Ds."', false)
            ->assertSee('Simpan Perubahan');

        $this->actingAs($admin)
            ->put(route('admin.alumni.update', $alumni), [...$payload, 'is_visible' => '0'])
            ->assertRedirect(route('admin.alumni.index'))
            ->assertSessionHas('status', 'Data alumni berhasil diperbarui.');

        $this->assertDatabaseHas('alumni', ['id' => $alumni->id, 'is_visible' => false]);
        $this->get(route('alumni.index'))->assertDontSee('Nadia Putri, S.Ds.');

        $this->actingAs($admin)
            ->delete(route('admin.alumni.destroy', $alumni))
            ->assertRedirect(route('admin.alumni.index'))
            ->assertSessionHas('status', 'Data alumni berhasil dihapus.');

        $this->assertDatabaseMissing('alumni', ['id' => $alumni->id]);
    }

    public function test_alumni_validation_messages_are_in_indonesian(): void
    {
        $this->actingAs($this->admin())
            ->from(route('admin.alumni.index'))
            ->post(route('admin.alumni.store'), [
                'name' => '',
                'study_program_id' => 999,
                'graduation_year' => 1800,
                'photo' => 'bukan-tautan',
                'is_visible' => '1',
            ])
            ->assertRedirect(route('admin.alumni.index'))
            ->assertSessionHasErrors([
                'name' => 'Nama lengkap alumni wajib diisi.',
                'study_program_id' => 'Program studi tidak ditemukan.',
                'graduation_year' => 'Tahun lulus harus antara 1950 sampai '. (now()->year + 1) .'.',
                'photo' => 'URL foto harus berupa tautan yang valid.',
            ]);
    }
}
