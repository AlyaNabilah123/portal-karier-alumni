# PRD: Portal Pusat Karier dan Alumni

**Penyusun:** Alya Nabilah (C030325109), absen 24
**Mata kuliah:** WEB, Semester III. **Dosen:** Arifin Noor Asyikin

## 1. Latar belakang dan tujuan
Lewat portal ini, mahasiswa dan alumni bisa mencari info lowongan kerja dan melihat data alumni di satu tempat. Admin juga bisa mengubah isinya sendiri tanpa harus mengedit kode.

## 2. Pengguna dan hak akses

| Peran | Login | Hak |
|---|---|---|
| Pengunjung (mahasiswa, alumni, umum) | Tidak | Melihat halaman publik, mencari dan menyaring lowongan serta alumni |
| Admin | Ya | Semua hak pengunjung, ditambah mengelola (CRUD) isi portal |

Tidak ada pendaftaran akun publik. Akun admin dibuat lewat seeder, dengan password dari `.env`.

## 3. Fitur publik
1. Hero: judul portal dan tombol "Lihat Lowongan".
2. Sambutan kepala pusat karier.
3. Berita dan pengumuman.
4. Visi dan misi.
5. Program studi.
6. Fasilitas layanan karier.
7. **Lowongan kerja:** daftar, pencarian (posisi/perusahaan), filter jenis pekerjaan, halaman detail. Lowongan yang lewat batas lamaran tidak ditampilkan.
8. **Direktori alumni:** daftar, pencarian nama, filter program studi dan tahun lulus.
9. Footer: alamat, kontak, tautan.

## 4. Fitur admin
- Login dan logout.
- Dashboard berisi jumlah lowongan aktif, alumni, dan berita.
- **CRUD lowongan kerja.**
- **CRUD alumni**, termasuk pilihan untuk menampilkan atau menyembunyikan profil.
- CRUD berita, pengumuman, program studi, dan fasilitas.
- Ubah sambutan serta visi-misi.

## 5. Data

| Tabel | Kolom utama |
|---|---|
| users | id, name, email, password |
| jobs* | id, title, company, location, type, description, apply_url, deadline, is_published |
| alumni | id, name, study_program_id, graduation_year, occupation, company, photo, is_visible |
| study_programs | id, name, degree, description |
| posts | id, category (berita/pengumuman), title, slug, content, image, published_at |
| facilities | id, name, description, image |
| pages | id, key (sambutan/visi/misi), content |

Relasi: satu program studi memiliki banyak alumni.

\*Nama `jobs` sudah dipakai Laravel untuk antrean (queue), jadi tabel lowongan saya beri nama `job_vacancies` (model `JobVacancy`).

## 6. Privasi
Direktori alumni hanya menampilkan nama, program studi, tahun lulus, pekerjaan, instansi, dan foto. Nomor telepon, alamat, dan email tidak disimpan. Data contoh memakai data fiktif.

## 7. Kebutuhan teknis
- Laravel 13, Blade, Tailwind CSS, Alpine.js.
- MySQL untuk lokal; PostgreSQL (Supabase) dan Vercel untuk online.
- Tampilan rapi pada lebar 360 px dan 1366 px.
- `.env`, API key, dan password tidak diunggah ke GitHub.
- Foto dan gambar diisi berupa tautan (URL), bukan unggahan berkas, karena penyimpanan berkas di Vercel tidak permanen.

## 8. Kriteria selesai
- [ ] Semua bagian di fitur publik tampil.
- [ ] Pencarian dan filter lowongan serta alumni berfungsi.
- [ ] CRUD lowongan dan alumni berfungsi, dengan validasi input.
- [ ] Halaman admin tidak bisa dibuka tanpa login.
- [ ] Alumni yang disembunyikan tidak muncul di halaman publik.
- [ ] Tidak ada tampilan yang terpotong pada 360 px dan 1366 px.
- [ ] Versi online dapat dibuka.

## 9. Di luar lingkup
Melamar langsung di portal, unggah CV, akun alumni, dan notifikasi email.
