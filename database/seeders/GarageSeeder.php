<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Garage;

class GarageSeeder extends Seeder
{
    /**
     * Run the database seeds (Minimal 10 data sesuai ketentuan tugas).
     */
    public function run(): void
    {
        Garage::truncate();

        $garages = [
            [
                'nama_cabang' => 'Zee Garage BSD City',
                'kota' => 'Tangerang Selatan',
                'alamat' => 'Jl. BSD Grand Boulevard Kav. Commercial No. 01, BSD City',
                'telepon' => '0811-9876-001',
                'jam_operasional' => '07.30 - 20.00 WIB',
                'spesialisasi' => 'Supercar & ECU Remapping',
                'gambar' => 'images/seed/cabang-1.jpg',
                'status' => 'Aktif',
            ],
            [
                'nama_cabang' => 'Zee Garage Bintaro',
                'kota' => 'Tangerang Selatan',
                'alamat' => 'Jl. Bintaro Utama Sektor 7 No. 25, Bintaro Jaya',
                'telepon' => '0811-9876-002',
                'jam_operasional' => '08.00 - 18.00 WIB',
                'spesialisasi' => 'Suspensi & Big Brake Kit',
                'gambar' => 'images/seed/cabang-2.jpg',
                'status' => 'Aktif',
            ],
            [
                'nama_cabang' => 'Zee Garage Pamulang',
                'kota' => 'Tangerang Selatan',
                'alamat' => 'Jl. Surya Kencana No. 88, Pamulang Barat (Dekat UNPAM)',
                'telepon' => '0811-9876-003',
                'jam_operasional' => '08.00 - 17.30 WIB',
                'spesialisasi' => 'Tune-up & Servis Berkala',
                'gambar' => 'images/seed/cabang-3.jpg',
                'status' => 'Aktif',
            ],
            [
                'nama_cabang' => 'Zee Garage Kebayoran Baru',
                'kota' => 'Jakarta Selatan',
                'alamat' => 'Jl. Radio Dalam Raya No. 45, Kebayoran Baru',
                'telepon' => '0811-9876-004',
                'jam_operasional' => '08.00 - 19.00 WIB',
                'spesialisasi' => 'Spesialis Mobil Eropa (BMW & Mercy)',
                'gambar' => 'images/seed/cabang-4.jpg',
                'status' => 'Aktif',
            ],
            [
                'nama_cabang' => 'Zee Garage Kelapa Gading',
                'kota' => 'Jakarta Utara',
                'alamat' => 'Jl. Boulevard Barat Raya Blok LC7 No. 12',
                'telepon' => '0811-9876-005',
                'jam_operasional' => '08.00 - 18.00 WIB',
                'spesialisasi' => 'JDM Tuning & Custom Exhaust',
                'gambar' => 'images/seed/cabang-5.jpg',
                'status' => 'Aktif',
            ],
            [
                'nama_cabang' => 'Zee Garage Puri Indah',
                'kota' => 'Jakarta Barat',
                'alamat' => 'Jl. Puri Lingkar Luar No. 10B, Kembangan Selatan',
                'telepon' => '0811-9876-006',
                'jam_operasional' => '08.00 - 18.00 WIB',
                'spesialisasi' => 'Servis EV & Mobil Hybrid',
                'gambar' => 'images/seed/cabang-6.jpg',
                'status' => 'Aktif',
            ],
            [
                'nama_cabang' => 'Zee Garage Cibubur',
                'kota' => 'Depok',
                'alamat' => 'Jl. Alternatif Cibubur Km. 4 No. 16',
                'telepon' => '0811-9876-007',
                'jam_operasional' => '08.00 - 17.30 WIB',
                'spesialisasi' => 'SUV & 4x4 Offroad',
                'gambar' => 'images/seed/cabang-7.jpg',
                'status' => 'Aktif',
            ],
            [
                'nama_cabang' => 'Zee Garage Dago',
                'kota' => 'Bandung',
                'alamat' => 'Jl. Ir. H. Juanda No. 235, Dago',
                'telepon' => '0811-9876-008',
                'jam_operasional' => '08.30 - 18.30 WIB',
                'spesialisasi' => 'Body Works & Nano Ceramic Coating',
                'gambar' => 'images/seed/cabang-8.jpg',
                'status' => 'Aktif',
            ],
            [
                'nama_cabang' => 'Zee Garage Semarang',
                'kota' => 'Semarang',
                'alamat' => 'Jl. Sultan Agung No. 108, Gajahmungkur',
                'telepon' => '0811-9876-009',
                'jam_operasional' => '08.00 - 17.30 WIB',
                'spesialisasi' => 'Overhaul Mesin & Ganti Oli Express',
                'gambar' => 'images/seed/cabang-9.jpg',
                'status' => 'Aktif',
            ],
            [
                'nama_cabang' => 'Zee Garage Surabaya',
                'kota' => 'Surabaya',
                'alamat' => 'Jl. Mayjen Sungkono No. 192',
                'telepon' => '0811-9876-010',
                'jam_operasional' => '08.00 - 19.00 WIB',
                'spesialisasi' => 'Performance Tuning & Dyno',
                'gambar' => 'images/seed/cabang-10.jpg',
                'status' => 'Aktif',
            ],
        ];

        foreach ($garages as $garage) {
            Garage::create($garage);
        }
    }
}
