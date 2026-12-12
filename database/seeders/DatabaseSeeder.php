<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@zeegarage.com'],
            [
                'name' => 'Admin Zee Garage',
                'password' => Hash::make('password123'),
            ]
        );

        $this->call([
            CompanyProfileSeeder::class,
            GarageSeeder::class,
            ArticleSeeder::class,
            ServiceSeeder::class,
            GallerySeeder::class,
        ]);
    }
}
