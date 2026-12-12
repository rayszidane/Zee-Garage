<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        CompanyProfile::truncate();

        CompanyProfile::create([
            'nama_perusahaan' => 'Zee Garage',
            'tagline' => 'Performa Maksimal, Perawatan Total untuk Kendaraan Anda',
            'telepon' => '+62 811-9876-001',
            'email' => 'cs@zeegarage.co.id',
            'logo' => null,
            'alamat' => 'Jl. BSD Grand Boulevard Kav. Commercial No. 01, BSD City, Tangerang Selatan',
            'jam_operasional' => 'Senin - Sabtu: 08.00 - 18.00 WIB',
            'tentang' => 'Zee Garage berawal dari semangat para antusias otomotif dan teknisi mesin yang ingin menghadirkan layanan perawatan kendaraan bermotor tanpa rasa khawatir. Kami mengedepankan keterbukaan estimasi biaya, alat uji diagnostik terkomputerisasi, serta kecepatan pengerjaan di seluruh cabang resmi kami.',
            'visi' => 'Menjadi jaringan bengkel modern dan pusat performance tuning nomor satu di Indonesia yang terpercaya melalui inovasi diagnostik komputerisasi presisi, integritas tinggi, dan kepuasan pelanggan seutuhnya.',
            'misi' => "Menyediakan servis standar dealer resmi dengan biaya transparan dan terjangkau.\nMenjamin kualitas teknisi melalui sertifikasi berkala EFI, remap, dan perawatan EV.\nMenjamin ketersediaan suku cadang 100% asli dan fasilitas servis yang nyaman.",
        ]);
    }
}
