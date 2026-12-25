# Prompt Admin

## Prompt 1: login
Baca `AGENTS.md`, `docs/PRD.md`, dan `design/`. Buat login dan logout admin dengan autentikasi bawaan Laravel, tanpa pendaftaran publik dan tanpa paket tambahan. Akun admin dibuat lewat seeder, email dan password diambil dari `.env` (ADMIN_EMAIL, ADMIN_PASSWORD) melalui berkas config. Lindungi semua rute `/admin`, dan batasi percobaan login.

## Prompt 2: dashboard, lowongan, alumni
Buat dashboard (jumlah lowongan aktif, alumni, berita) serta CRUD lowongan kerja dan alumni sesuai desain. Pakai controller resource dan Form Request, pesan validasi berbahasa Indonesia, konfirmasi sebelum hapus, dan pilihan tampilkan/sembunyikan profil alumni.

## Prompt 3: isi portal lainnya
Buat CRUD berita, pengumuman, program studi, dan fasilitas, serta halaman ubah sambutan dan visi-misi. Gunakan layout admin yang sama, lalu periksa tampilan pada 360 px dan 1366 px.
