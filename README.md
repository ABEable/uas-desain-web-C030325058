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

Tahap pembuatan akun/layanan Google Stitch, Supabase, GitHub, dan Vercel memerlukan akun pemilik proyek dan dilakukan terpisah.
