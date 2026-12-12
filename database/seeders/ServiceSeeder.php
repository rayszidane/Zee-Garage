<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        Service::truncate();

        $services = [
            [
                'nama_layanan' => 'Servis Berkala & Tune-Up Carbon Clean',
                'jenis' => 'Perawatan Berkala',
                'harga' => 650000,
                'fasilitas' => 'Oli Full Sintetik 4L, Filter Oli OEM, Pembersihan Ruang Bakar, Scan OBD-II, General Check-up 24 Titik',
                'gambar' => 'images/seed/cabang-3.jpg',
                'status' => 'Aktif',
            ],
            [
                'nama_layanan' => '4WD Dyno Tuning & ECU Remap Stage 1',
                'jenis' => 'Tuning & Remap',
                'harga' => 3500000,
                'fasilitas' => 'Dyno Run Before-After, Custom Mapping ECU, Optimasi AFR & Ignition, Printout Grafik Horsepower & Torsi',
                'gambar' => 'images/seed/cabang-1.jpg',
                'status' => 'Aktif',
            ],
            [
                'nama_layanan' => 'Spooring 3D, Balancing & Cek Kaki-Kaki',
                'jenis' => 'Kaki-Kaki & Rem',
                'harga' => 350000,
                'fasilitas' => 'Hunter 3D Alignment, Balancing 4 Roda, Nitrogen Tyre Fill, Inspeksi Bushing, Ball Joint & Shockbreaker',
                'gambar' => 'images/seed/cabang-5.jpg',
                'status' => 'Aktif',
            ],
            [
                'nama_layanan' => 'Nano Ceramic Coating 9H+ & Interior Detailing',
                'jenis' => 'Detailing & Coating',
                'harga' => 2800000,
                'fasilitas' => '3-Step Paint Correction, Coating 3 Layer 9H+, Deep Interior Cleaning, Engine Bay Dressing, Garansi Kilap 2 Tahun',
                'gambar' => 'images/seed/cabang-8.jpg',
                'status' => 'Aktif',
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
