# PRD — Portal Politeknik Pariwisata Nusantara

## Ringkasan

Portal publik dan dashboard pengelola untuk institusi pendidikan vokasi pariwisata. Fitur pembeda adalah katalog **paket wisata edukasi dan galeri** (`tour_packages`) yang dapat dicari, difilter, dan dikelola oleh admin/editor.

## Tujuan dan pengguna

- Calon mahasiswa, sekolah, komunitas, dan masyarakat dapat mengenal kampus serta menemukan pengalaman wisata belajar.
- Admin mengelola seluruh akses pengguna dan konten paket wisata.
- Editor dapat membuat serta memelihara paket wisata, tetapi tidak dapat mengakses pengelolaan pengguna.

## Fitur publik

- Halaman utama: hero, sambutan, visi-misi, program studi, fasilitas, berita, pengumuman, ajakan menjelajah, dan footer.
- Katalog paket wisata dengan pencarian teks, filter kategori, pagination, status publikasi, harga, durasi, dan lokasi.
- Detail paket dengan deskripsi, poin pembelajaran, foto sampul, galeri, paket terkait, dan tautan pertanyaan melalui email.
- Halaman paket hanya menampilkan data yang dipublikasikan. Slug setiap paket unik.

## Fitur admin

- Login/logout berbasis session dan dashboard ringkas.
- CRUD paket wisata: kategori, durasi, harga, lokasi, ringkasan, deskripsi, poin pembelajaran, sampul, galeri, unggulan, dan status publikasi.
- Upload gambar disimpan pada Laravel public disk (`storage/app/public`).
- CRUD akun admin/editor; admin-only dan pengguna tidak dapat menghapus akunnya sendiri.
- Seed data mencakup paket, berita, pengumuman, program studi, fasilitas, serta akun demonstrasi.

## Hak akses

| Aksi | Guest | Editor | Admin |
|---|---:|---:|---:|
| Membaca situs dan paket terbit | Ya | Ya | Ya |
| Membuka dashboard | Tidak | Ya | Ya |
| CRUD paket wisata dan galeri | Tidak | Ya | Ya |
| CRUD akun dan mengubah role | Tidak | Tidak (403) | Ya |

## Data utama

- `users`: nama, email, password hash, role (`admin`/`editor`).
- `tour_packages`: data paket wisata, slug unik, informasi harga/perjalanan, publikasi, gambar sampul dan gallery JSON.
- `news`, `announcements`, `study_programs`, `facilities`: konten portal institusi.
- Semua data memakai timestamps. Teks dan file divalidasi pada server; hasil katalog dipaginasi.

## Kriteria selesai

1. Portal berfungsi pada lebar 360 px dan 1366 px, menggunakan Blade, Tailwind CSS, dan Alpine.js.
2. Halaman publik menampilkan semua bagian institusi, paket wisata terbit, berita, dan pengumuman.
3. Admin/editor dapat mengelola paket; pengguna guest ditolak dan editor menerima 403 pada manajemen pengguna.
4. Form login, validasi server, slug unik, upload cover dan galeri, pagination, serta seed dapat dijalankan.
5. Minimal lima feature test lulus; perubahan backend diuji melalui `php artisan test`.
6. Konfigurasi lokal dapat menggunakan MySQL. Migrasi PostgreSQL/Supabase Storage dan deployment Vercel membutuhkan akun/proyek serta variabel lingkungan milik mahasiswa.

## Di luar cakupan otomatis

Pembuatan akun/proyek Stitch, Supabase, GitHub, dan Vercel, ekspor desain, pengunggahan bukti, serta deployment tidak dilakukan tanpa kredensial, persetujuan, dan tindakan manual pemilik akun. Jangan masukkan kredensial ke repository.
