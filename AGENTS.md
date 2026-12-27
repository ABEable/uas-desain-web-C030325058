# Panduan agen proyek

## Konteks

Portal Laravel 13 untuk Politeknik Pariwisata Nusantara. Modul khusus yang wajib dijaga adalah katalog paket wisata edukasi dan galeri (`tour_packages`).

## Stack dan konvensi

- PHP 8.3+, Laravel 13, Blade, Tailwind CSS v4, Alpine.js, MySQL lokal; PostgreSQL/Supabase adalah target lanjutan.
- Gunakan controller, model, migration, validation Laravel; semua input divalidasi di server.
- Jangan menampilkan data paket draft di halaman publik. Slug harus unik.
- `admin` memiliki akses penuh; `editor` hanya dashboard dan CRUD paket. Manajemen pengguna harus tetap admin-only (editor 403).
- Jangan menambahkan credential, `.env`, API key, atau password produksi ke source control.
- Pertahankan tampilan Indonesia, responsif mulai 360 px, dan aksesibilitas label/form.

## Validasi sebelum selesai

- Jalankan `php artisan test`.
- Jalankan `npm run build`.
- Untuk perubahan PHP, jalankan `vendor\\bin\\pint --test` atau format file yang berubah dengan Pint.
- Perbarui `docs/PRD.md` jika perubahan mengubah perilaku fitur atau akses.

## Batasan layanan eksternal

Jangan membuat akun, mengunggah data, mengubah pengaturan Supabase, atau melakukan deployment tanpa permintaan dan persetujuan eksplisit pemilik akun.
