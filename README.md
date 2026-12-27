# Portal Pusat Karier dan Alumni

UAS Praktik IMK, Project 24. Alya Nabilah (C030325109), TI 3B.

Website: https://portal-karier-alumni.vercel.app

## Fitur
Lowongan kerja, direktori alumni, berita, pengumuman, dan halaman admin (CRUD).

## Teknologi
Laravel 13, Blade, Tailwind CSS, Alpine.js. MySQL (lokal), PostgreSQL Supabase dan Vercel (online).
Pustaka: lihat `libraries.txt`. Diagram dan dokumen: folder `docs/`.

## Menjalankan di lokal
Perlu PHP 8.3, Composer, Node.js, dan MySQL.

1. `composer install` dan `npm install`
2. Salin `.env.example` menjadi `.env`, lalu atur database dan akun admin.
3. `php artisan key:generate`
4. `php artisan migrate --seed`
5. `php artisan serve` dan `npm run dev`
