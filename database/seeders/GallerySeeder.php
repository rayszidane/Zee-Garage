<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        Gallery::truncate();

        $galleries = [
            [
                'judul' => 'Workshop & Pit Servis Modern BSD City',
                'kategori' => 'Workshop',
                'deskripsi' => 'Area servis utama dengan lift hidrolik kapasitas tinggi dan pencahayaan standar dealership.',
                'gambar' => 'images/seed/cabang-1.jpg',
                'status' => 'Tampil',
            ],
            [
                'judul' => 'Kalibrasi & Diagnostik Mesin Presisi',
                'kategori' => 'Dyno Tuning',
                'deskripsi' => 'Pengecekan sensor dan kalibrasi performa mesin menggunakan scanner komputerisasi.',
                'gambar' => 'images/seed/workshop-11.jpg',
                'status' => 'Tampil',
            ],
            [
                'judul' => 'Perawatan Kaki-Kaki & Big Brake Kit',
                'kategori' => 'Kaki-Kaki',
                'deskripsi' => 'Instalasi sistem pengereman performa tinggi dan penyetelan suspensi presisi.',
                'gambar' => 'images/seed/cabang-5.jpg',
                'status' => 'Tampil',
            ],
            [
                'judul' => 'Detailing & Nano Ceramic Coating Studio',
                'kategori' => 'Detailing',
                'deskripsi' => 'Ruang bebas debu khusus untuk poles bodi dan aplikasi proteksi cat Nano Ceramic 9H+.',
                'gambar' => 'images/seed/cabang-8.jpg',
                'status' => 'Tampil',
            ],
        ];

        foreach ($galleries as $gallery) {
            Gallery::create($gallery);
        }
    }
}
