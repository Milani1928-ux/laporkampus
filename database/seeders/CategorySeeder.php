<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Seed campus complaint categories.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Fasilitas Ruang Kelas',
                'description' => 'Kerusakan kursi, meja, papan tulis, proyektor, AC, lampu, serta perlengkapan ruang perkuliahan.',
            ],
            [
                'name' => 'Jaringan & Wi-Fi',
                'description' => 'Gangguan koneksi Wi-Fi kampus, akses jaringan lokal, serta layanan infrastruktur TI.',
            ],
            [
                'name' => 'Kebersihan & Sanitasi',
                'description' => 'Kondisi kebersihan toilet, ketersediaan air bersih, tempat sampah, koridor, dan area taman kampus.',
            ],
            [
                'name' => 'Layanan Akademik & Lab',
                'description' => 'Pelayanan administrasi akademik, perangkat komputer laboratorium, dan fasilitas penunjang praktikum.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}
