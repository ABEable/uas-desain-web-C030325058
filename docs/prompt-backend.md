# Prompt implementasi backend

Implementasikan kebutuhan `docs/PRD.md` pada Laravel 13. Buat migration untuk `tour_packages` dan data portal, model dengan casts/relasi yang sesuai, autentikasi session, validasi request, slug unik, pagination, CRUD paket dan galeri, serta CRUD pengguna khusus admin.

Gunakan role `admin` dan `editor`: editor diizinkan mengelola paket tetapi harus mendapat HTTP 403 pada semua route manajemen pengguna. Data draft tidak boleh tampil publik. Validasi gambar upload dan simpan melalui Laravel public disk; jangan membuat endpoint tanpa otorisasi. Tambahkan seed data demonstrasi tanpa credential produksi. Buat minimal lima feature test termasuk pembuktian editor menerima 403. Jalankan `php artisan test`.
