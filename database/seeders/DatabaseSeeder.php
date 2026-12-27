<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\TourPackage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@polpar.test'],
            ['name' => 'Administrator', 'role' => 'admin', 'password' => Hash::make('Password123!')],
        );
        User::updateOrCreate(
            ['email' => 'editor@polpar.test'],
            ['name' => 'Editor Kampus', 'role' => 'editor', 'password' => Hash::make('Password123!')],
        );

        $packages = [
            [
                'title' => 'Jejak Rempah dan Cerita Kota Tua',
                'category' => 'Budaya',
                'duration_days' => 2,
                'price' => 850000,
                'location' => 'Kota Tua, Jakarta',
                'summary' => 'Menyusuri jejak perdagangan rempah melalui bangunan, museum, dan kisah para pelaku sejarah.',
                'description' => 'Perjalanan belajar dua hari yang mengajak peserta membaca sejarah kota dari sudut pandang perdagangan, arsitektur, dan kehidupan masyarakat. Peserta akan berdiskusi dengan pemandu lokal, mengamati bangunan bersejarah, dan membuat catatan interpretasi destinasi.',
                'highlights' => ['Tur interpretatif bersama pemandu lokal', 'Lokakarya cerita dan interpretasi destinasi', 'Kunjungan ke museum dan bangunan bersejarah'],
                'cover_image' => 'https://images.unsplash.com/photo-1518005020951-eccb494ad742?auto=format&fit=crop&w=1200&q=85',
            ],
            [
                'title' => 'Ekowisata Mangrove untuk Masa Depan',
                'category' => 'Alam',
                'duration_days' => 1,
                'price' => 425000,
                'location' => 'Kepulauan Seribu',
                'summary' => 'Belajar tentang ekosistem pesisir, konservasi mangrove, dan wisata yang bertanggung jawab.',
                'description' => 'Sehari di kawasan pesisir untuk mengenal peran mangrove sebagai pelindung alam dan ruang hidup masyarakat. Aktivitas meliputi observasi ekosistem, dialog dengan pengelola konservasi, serta refleksi mengenai pariwisata berkelanjutan.',
                'highlights' => ['Observasi keanekaragaman pesisir', 'Pengalaman menanam mangrove', 'Diskusi bersama komunitas konservasi'],
                'cover_image' => 'https://images.unsplash.com/photo-1518837695005-2083093ee35b?auto=format&fit=crop&w=1200&q=85',
            ],
            [
                'title' => 'Dapur Nusantara dan Warisan Rasa',
                'category' => 'Kuliner',
                'duration_days' => 1,
                'price' => 550000,
                'location' => 'Yogyakarta',
                'summary' => 'Mengenal cerita di balik bahan, teknik memasak, dan tradisi kuliner Jawa.',
                'description' => 'Peserta mengeksplorasi pasar tradisional, mengenal bahan pangan lokal, dan mengikuti lokakarya memasak bersama pelaku kuliner. Setiap sesi membahas hubungan makanan dengan sejarah serta identitas masyarakat.',
                'highlights' => ['Eksplorasi pasar dan bahan lokal', 'Lokakarya bersama praktisi kuliner', 'Cerita budaya di balik hidangan'],
                'cover_image' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=1200&q=85',
            ],
            [
                'title' => 'Desa Wisata: Tumbuh Bersama Komunitas',
                'category' => 'Komunitas',
                'duration_days' => 3,
                'price' => 1250000,
                'location' => 'Magelang, Jawa Tengah',
                'summary' => 'Mengamati pengelolaan desa wisata dan belajar merancang pengalaman yang berpihak pada warga.',
                'description' => 'Program tinggal bersama komunitas selama tiga hari untuk memahami praktik pariwisata berbasis masyarakat. Peserta terlibat dalam diskusi kelompok, pemetaan pengalaman wisata, dan evaluasi dampak sederhana.',
                'highlights' => ['Dialog dengan kelompok sadar wisata', 'Pemetaan potensi dan cerita desa', 'Praktik merancang pengalaman wisata'],
                'cover_image' => 'https://images.unsplash.com/photo-1518005020951-eccb494ad742?auto=format&fit=crop&w=1200&q=85',
            ],
            [
                'title' => 'Membaca Lanskap dan Geowisata',
                'category' => 'Alam',
                'duration_days' => 2,
                'price' => 990000,
                'location' => 'Bandung, Jawa Barat',
                'summary' => 'Mengenal lanskap alam melalui observasi lapangan, keselamatan, dan interpretasi geowisata.',
                'description' => 'Kegiatan lapangan yang menggabungkan interpretasi lanskap, prinsip keselamatan perjalanan, dan komunikasi konservasi. Rute disusun bersama pemandu berpengalaman dengan memperhatikan kapasitas lingkungan.',
                'highlights' => ['Latihan observasi dan interpretasi', 'Prinsip keselamatan aktivitas luar ruang', 'Etika kunjungan kawasan alam'],
                'cover_image' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1200&q=85',
            ],
        ];

        foreach ($packages as $index => $package) {
            $package['slug'] = Str::slug($package['title']);
            $package['is_featured'] = $index < 3;
            $package['is_published'] = true;
            $package['published_at'] = now()->subDays($index + 1);
            $package['user_id'] = $admin->id;
            $package['gallery_images'] = [
                'https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&fit=crop&w=1200&q=85',
                'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1200&q=85',
            ];
            TourPackage::updateOrCreate(['slug' => $package['slug']], $package);
        }

        foreach ([
            ['name' => 'Manajemen Destinasi Pariwisata', 'degree' => 'D4 Sarjana Terapan', 'description' => 'Merancang destinasi yang bertanggung jawab, inklusif, dan berdaya saing.'],
            ['name' => 'Pengelolaan Perhotelan', 'degree' => 'D4 Sarjana Terapan', 'description' => 'Mengembangkan keterampilan layanan dan operasional perhotelan modern.'],
            ['name' => 'Usaha Perjalanan Wisata', 'degree' => 'D3 Ahli Madya', 'description' => 'Membangun pengalaman perjalanan yang aman, menarik, dan bermakna.'],
            ['name' => 'Seni Kuliner', 'degree' => 'D3 Ahli Madya', 'description' => 'Menggabungkan kreativitas kuliner, pengelolaan dapur, dan warisan rasa.'],
        ] as $index => $program) {
            StudyProgram::updateOrCreate(['name' => $program['name']], $program + ['sort_order' => $index + 1]);
        }

        foreach ([
            ['name' => 'Laboratorium layanan wisata', 'description' => 'Ruang simulasi untuk praktik pelayanan dan pengelolaan perjalanan.'],
            ['name' => 'Dapur praktik', 'description' => 'Fasilitas memasak profesional untuk belajar teknik dan manajemen kuliner.'],
            ['name' => 'Perpustakaan & ruang kolaborasi', 'description' => 'Ruang belajar bersama dengan koleksi pariwisata dan kebudayaan.'],
        ] as $index => $facility) {
            Facility::updateOrCreate(['name' => $facility['name']], $facility + ['sort_order' => $index + 1]);
        }

        News::updateOrCreate(
            ['slug' => 'mahasiswa-belajar-bersama-pemandu-lokal'],
            [
                'title' => 'Mahasiswa belajar bersama pemandu lokal',
                'excerpt' => 'Kegiatan kunjungan lapangan mempertemukan mahasiswa dengan praktik interpretasi dan pelayanan destinasi.',
                'body' => 'Mahasiswa berdiskusi bersama pemandu lokal untuk memahami bagaimana cerita sebuah tempat disampaikan kepada pengunjung.',
                'published_at' => now()->subDays(3),
            ],
        );
        News::updateOrCreate(
            ['slug' => 'kolaborasi-kampus-dan-komunitas'],
            [
                'title' => 'Kampus dan komunitas rancang pengalaman wisata berkelanjutan',
                'excerpt' => 'Kolaborasi ini menjadi ruang belajar untuk mengembangkan pariwisata yang memberi manfaat bagi masyarakat.',
                'body' => 'Kegiatan kolaboratif mengajak mahasiswa dan komunitas mengembangkan gagasan perjalanan yang menghargai budaya dan lingkungan.',
                'published_at' => now()->subDays(8),
            ],
        );

        Announcement::updateOrCreate(
            ['title' => 'Pendaftaran kunjungan kampus semester genap'],
            [
                'body' => 'Sekolah dan komunitas dapat mengajukan kunjungan edukasi kampus melalui email halo@polpar-nusantara.ac.id.',
                'published_at' => now()->subDays(1),
                'expires_at' => now()->addMonths(2)->toDateString(),
            ],
        );
    }
}
