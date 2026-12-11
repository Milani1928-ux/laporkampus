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
                'description' => 'Kerusakan kursi, meja, papan tulis, proyektor, layar, dan perlengkapan ruang kuliah.',
            ],
            [
                'name' => 'Sarana Kebersihan & Sanitasi',
                'description' => 'Kondisi toilet, ketersediaan air bersih, tempat sampah, serta kebersihan koridor dan taman.',
            ],
            [
                'name' => 'Jaringan Internet & TI',
                'description' => 'Gangguan Wi-Fi kampus, perangkat komputer laboratorium, serta layanan sistem informasi.',
            ],
            [
                'name' => 'Kelistrikan & Pendingin Ruangan',
                'description' => 'Kerusakan AC, kipas angin, lampu penerangan, sakelar, dan stop kontak.',
            ],
            [
                'name' => 'Keamanan & Parkir',
                'description' => 'Pengelolaan area parkir, penerangan jalan malam hari, CCTV, dan ketertiban lingkungan kampus.',
            ],
            [
                'name' => 'Layanan Administrasi & Akademik',
                'description' => 'Pelayanan loket tata usaha, perpustakaan, administrasi perkuliahan, dan kemahasiswaan.',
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
