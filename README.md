# Portal Politeknik Pariwisata Nusantara

Aplikasi ujian praktik berbasis Laravel 13 untuk portal institusi dan katalog paket wisata edukasi/galeri.

## Menjalankan lokal

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Siapkan database MySQL lokal, lalu isi `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` pada `.env`. Untuk menjalankan cepat tanpa MySQL, gunakan SQLite (`DB_CONNECTION=sqlite`) dan buat file `database/database.sqlite`.

```powershell
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Akun demo lokal

- Admin: `admin@polpar.test` / `Password123!`
- Editor: `editor@polpar.test` / `Password123!`

Akun tersebut hanya untuk lingkungan lokal. Ganti atau hapus sebelum deployment.

## Tes dan build

```powershell
php artisan test
npm run build
```

## Fitur

- Publik: beranda institusi, berita/pengumuman, program studi, fasilitas, katalog dan detail paket.
- Admin/editor: dashboard dan CRUD paket wisata/galeri.
- Admin saja: CRUD pengguna dan role.
- Dokumen tugas: [`docs/PRD.md`](docs/PRD.md) dan prompt di `docs/`.

## Deploy Vercel

- Produksi: <https://uas-desain-web-c030325058-ten.vercel.app>
- Konfigurasi: [`vercel.json`](vercel.json) dan [`api/index.php`](api/index.php) memakai runtime komunitas `vercel-php@0.9.0` (PHP 8.5). `composer install` dijalankan otomatis oleh runtime saat build, sedangkan `public/build` di-commit agar aset Vite tersedia.
- Database: karena filesystem Vercel read-only, `api/index.php` menyalin `database/seed.sqlite` ke `/tmp/database.sqlite` saat cold start. Perubahan data dari dashboard admin hanya bertahan selama instance serverless hidup; untuk produksi nyata gunakan database eksternal (mis. Supabase/PostgreSQL sesuai PRD).
- Upload gambar pada Vercel disimpan di `/tmp/storage/public` dan disajikan lewat route `/storage/{path}`; file hilang saat instance dingin. Solusi permanen: pindahkan disk `public` ke Supabase Storage atau S3.
- Deploy ulang dari komputer: `vercel link` (project `uas-desain-web-c030325058`) lalu `vercel deploy --prod --yes`.
