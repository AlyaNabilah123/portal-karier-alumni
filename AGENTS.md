# AGENTS.md: Portal Pusat Karier dan Alumni

## Acuan
Baca `docs/PRD.md` sebelum bekerja. Jangan menambah fitur di luar PRD.
Untuk tampilan, ikuti hasil ekspor Stitch di folder `design/`. Jika berbeda dengan PRD, ikuti PRD dan beri tahu saya.

## Stack
Laravel 13, Blade, Tailwind CSS, Alpine.js. MySQL di lokal, PostgreSQL (Supabase) dan Vercel untuk online.

## Aturan kode
- Ikuti konvensi Laravel: controller resource, Form Request untuk validasi, migration dan seeder.
- Pakai layout dan komponen Blade agar tidak ada kode berulang.
- Query harus jalan di MySQL dan PostgreSQL. Hindari SQL mentah khusus salah satunya.
- Tabel lowongan bernama `job_vacancies`, model `JobVacancy`.
- Foto dan gambar disimpan sebagai URL.
- Teks antarmuka berbahasa Indonesia. Data contoh fiktif.
- Tampilan harus rapi di 360 px dan 1366 px.

## Keamanan
- Jangan commit `.env`, API key, atau password.
- Semua rute admin wajib dilindungi login.

## Cara kerja
- Kerjakan satu fitur per langkah, lalu jelaskan berkas yang diubah dan alasannya.
- Tanyakan jika kebutuhan tidak jelas.
