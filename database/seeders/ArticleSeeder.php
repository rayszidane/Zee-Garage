<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        Article::truncate();

        $articles = [
            [
                'judul' => 'Kapan Waktu Terbaik Melakukan Tune-Up & Carbon Clean?',
                'slug' => 'waktu-terbaik-tune-up-carbon-clean',
                'kategori' => 'Tips Perawatan',
                'ringkasan' => 'Penumpukan kerak karbon di ruang bakar dapat menurunkan efisiensi bahan bakar dan membuat tarikan mesin terasa berat.',
                'konten' => "Setiap kendaraan yang beroperasi di jalanan macet perkotaan sangat rentan mengalami penumpukan kerak karbon di ruang bakar. Untuk menjaga performa mesin tetap responsif dan konsumsi bahan bakar tetap irit, disarankan melakukan Tune-Up & Carbon Clean setiap 10.000 km atau minimal 6 bulan sekali.\n\nDi Zee Garage, proses pembersihan dilakukan dengan cairan khusus dan scanner diagnostik komputerisasi sehingga aman bagi sensor dan komponen internal mesin.",
                'gambar' => 'images/seed/cabang-2.jpg',
                'status' => 'Published',
            ],
            [
                'judul' => 'Mengenal Manfaat 4WD Dyno Tuning & ECU Remap untuk Harian',
                'slug' => 'manfaat-4wd-dyno-tuning-ecu-remap',
                'kategori' => 'Performance Tuning',
                'ringkasan' => 'Kalibrasi ulang ECU tidak hanya untuk mobil balap, tetapi juga membuat respons throttle mobil harian jauh lebih halus dan efisien.',
                'konten' => "Banyak pemilik mobil mengira ECU Remap hanya ditujukan untuk kebutuhan lintasan balap. Padahal, optimasi mapping bahan bakar dan pengapian sesuai kualitas BBM di Indonesia dapat meningkatkan torsi pada putaran bawah hingga menengah.\n\nDengan mesin Dyno Test 4WD di Zee Garage BSD City, hasil tenaga dan air-fuel ratio diukur secara presisi dan aman untuk penggunaan harian.",
                'gambar' => 'images/seed/cabang-1.jpg',
                'status' => 'Published',
            ],
            [
                'judul' => 'Perawatan Sistem Pengereman & Kaki-Kaki Sebelum Perjalanan Jauh',
                'slug' => 'perawatan-pengereman-kaki-kaki-perjalanan-jauh',
                'kategori' => 'Tips Berkendara',
                'ringkasan' => 'Pemeriksaan ketebalan kampas rem, minyak rem, serta spooring 3D wajib dilakukan sebelum menempuh perjalanan antarkota.',
                'konten' => "Keselamatan berkendara jarak jauh sangat bergantung pada kondisi sistem pengereman dan suspensi. Getaran pada setir saat kecepatan tinggi atau bunyi saat melewati jalan bergelombang merupakan tanda kaki-kaki memerlukan pengecekan segera.\n\nSeluruh cabang Zee Garage dilengkapi alat Spooring 3D dan inspeksi suspensi 24 titik untuk memastikan kenyamanan dan keamanan kendaraan Anda.",
                'gambar' => 'images/seed/cabang-3.jpg',
                'status' => 'Published',
            ],
            [
                'judul' => 'Pembukaan Layanan EV & Hybrid Diagnostic di Cabang Puri Indah',
                'slug' => 'layanan-ev-hybrid-diagnostic-puri-indah',
                'kategori' => 'Info Cabang',
                'ringkasan' => 'Zee Garage Puri Indah kini menyediakan pit khusus pengecekan baterai tegangan tinggi, inverter, dan sistem pendingin kendaraan listrik.',
                'konten' => "Menjawab pertumbuhan pesat kendaraan listrik dan hybrid di Jabodetabek, Zee Garage Puri Indah resmi menghadirkan fasilitas diagnostik khusus EV & Hybrid yang ditangani teknisi bersertifikasi high-voltage safety.",
                'gambar' => 'images/seed/cabang-6.jpg',
                'status' => 'Published',
            ],
        ];

        foreach ($articles as $article) {
            Article::create($article);
        }
    }
}
