<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\ComplaintLog;
use App\Models\ComplaintResponse;
use App\Models\User;
use Illuminate\Database\Seeder;

class ComplaintSeeder extends Seeder
{
    /**
     * Seed 6 realistic campus complaints covering all 4 statuses with responses and logs.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@laporkampus.test')->firstOrFail();
        $petugas = User::where('email', 'petugas@laporkampus.test')->firstOrFail();
        $milani = User::where('email', 'milani@laporkampus.test')->firstOrFail();
        $rizky = User::where('email', 'mahasiswa@laporkampus.test')->firstOrFail();

        $categories = Category::pluck('id', 'name');
        $dateCode = now()->format('Ymd');

        $samples = [
            [
                'ticket_number' => "ADU-{$dateCode}-0001",
                'user_id' => $milani->id,
                'category_id' => $categories['Fasilitas Ruang Kelas'],
                'title' => 'AC Ruang V.402 Tidak Dingin dan Mengeluarkan Suara Bising',
                'location' => 'Gedung Viktor Lantai 4, Ruang V.402',
                'description' => 'Unit AC bagian depan sebelah papan tulis hanya mengeluarkan angin panas dan berbunyi cukup keras sejak pagi hari sehingga mengganggu konsentrasi perkuliahan.',
                'status' => Complaint::STATUS_IN_PROGRESS,
                'created_at' => now()->subDays(2),
                'logs' => [
                    [
                        'user_id' => $milani->id,
                        'old_status' => null,
                        'new_status' => Complaint::STATUS_PENDING,
                        'note' => 'Laporan pengaduan baru dibuat oleh pelapor.',
                        'created_at' => now()->subDays(2),
                    ],
                    [
                        'user_id' => $petugas->id,
                        'old_status' => Complaint::STATUS_PENDING,
                        'new_status' => Complaint::STATUS_IN_PROGRESS,
                        'note' => 'Teknisi sarana prasarana dijadwalkan memeriksa kompresor dan filter AC ruang V.402.',
                        'created_at' => now()->subDay(),
                    ],
                ],
                'responses' => [
                    [
                        'user_id' => $petugas->id,
                        'message' => 'Terima kasih atas laporannya. Tim teknisi sudah menerima tiket ini dan sedang melakukan pengecekan unit AC di Gedung Viktor.',
                        'created_at' => now()->subDay(),
                    ],
                ],
            ],
            [
                'ticket_number' => "ADU-{$dateCode}-0002",
                'user_id' => $rizky->id,
                'category_id' => $categories['Jaringan & Wi-Fi'],
                'title' => 'Koneksi Wi-Fi Kampus Terputus di Perpustakaan Pusat',
                'location' => 'Perpustakaan Pusat Lantai 2, Zona Baca Timur',
                'description' => 'Sinyal Wi-Fi sering terputus setiap 5 menit dan perangkat tidak memperoleh alamat IP sejak pukul 09.00 WIB.',
                'status' => Complaint::STATUS_RESOLVED,
                'created_at' => now()->subDays(4),
                'logs' => [
                    [
                        'user_id' => $rizky->id,
                        'old_status' => null,
                        'new_status' => Complaint::STATUS_PENDING,
                        'note' => 'Laporan pengaduan baru dibuat oleh pelapor.',
                        'created_at' => now()->subDays(4),
                    ],
                    [
                        'user_id' => $petugas->id,
                        'old_status' => Complaint::STATUS_PENDING,
                        'new_status' => Complaint::STATUS_IN_PROGRESS,
                        'note' => 'Tim jaringan sedang memeriksa perangkat access point lantai 2.',
                        'created_at' => now()->subDays(3),
                    ],
                    [
                        'user_id' => $petugas->id,
                        'old_status' => Complaint::STATUS_IN_PROGRESS,
                        'new_status' => Complaint::STATUS_RESOLVED,
                        'note' => 'Access point telah dikonfigurasi ulang dan koneksi kembali stabil.',
                        'created_at' => now()->subDays(2),
                    ],
                ],
                'responses' => [
                    [
                        'user_id' => $petugas->id,
                        'message' => 'Kami telah melakukan pembaruan konfigurasi pada access point Zona Baca Timur. Silakan dicoba kembali.',
                        'created_at' => now()->subDays(2),
                    ],
                    [
                        'user_id' => $rizky->id,
                        'message' => 'Sudah dicoba kembali dan koneksi Wi-Fi sekarang lancar. Terima kasih.',
                        'created_at' => now()->subDays(2)->addHours(2),
                    ],
                ],
            ],
            [
                'ticket_number' => "ADU-{$dateCode}-0003",
                'user_id' => $milani->id,
                'category_id' => $categories['Layanan Akademik & Lab'],
                'title' => 'Proyektor Lab Komputer 3 Buram dan Kabel HDMI Longgar',
                'location' => 'Gedung Laboratorium Lantai 3, Lab Komputer 3',
                'description' => 'Tampilan proyektor di depan kelas tampak buram pada sisi kanan dan kabel HDMI sering terputus ketika tersenggol meja dosen.',
                'status' => Complaint::STATUS_PENDING,
                'created_at' => now()->subHours(10),
                'logs' => [
                    [
                        'user_id' => $milani->id,
                        'old_status' => null,
                        'new_status' => Complaint::STATUS_PENDING,
                        'note' => 'Laporan pengaduan baru dibuat oleh pelapor.',
                        'created_at' => now()->subHours(10),
                    ],
                ],
                'responses' => [],
            ],
            [
                'ticket_number' => "ADU-{$dateCode}-0004",
                'user_id' => $rizky->id,
                'category_id' => $categories['Kebersihan & Sanitasi'],
                'title' => 'Keran Air Wastafel Toilet Lantai 1 Bocor',
                'location' => 'Gedung B Lantai 1, Toilet Sayap Barat',
                'description' => 'Keran air wastafel sebelah kiri tidak dapat ditutup rapat sehingga air terus menetes membasahi lantai.',
                'status' => Complaint::STATUS_PENDING,
                'created_at' => now()->subHours(5),
                'logs' => [
                    [
                        'user_id' => $rizky->id,
                        'old_status' => null,
                        'new_status' => Complaint::STATUS_PENDING,
                        'note' => 'Laporan pengaduan baru dibuat oleh pelapor.',
                        'created_at' => now()->subHours(5),
                    ],
                ],
                'responses' => [],
            ],
            [
                'ticket_number' => "ADU-{$dateCode}-0005",
                'user_id' => $milani->id,
                'category_id' => $categories['Kebersihan & Sanitasi'],
                'title' => 'Tempat Sampah Terpilah di Koridor Lantai 2 Penuh',
                'location' => 'Gedung A Lantai 2, Koridor Depan Ruang 205',
                'description' => 'Tempat sampah organik dan anorganik sudah penuh sejak kemarin sore dan mulai menimbulkan bau kurang sedap.',
                'status' => Complaint::STATUS_RESOLVED,
                'created_at' => now()->subDays(3),
                'logs' => [
                    [
                        'user_id' => $milani->id,
                        'old_status' => null,
                        'new_status' => Complaint::STATUS_PENDING,
                        'note' => 'Laporan pengaduan baru dibuat oleh pelapor.',
                        'created_at' => now()->subDays(3),
                    ],
                    [
                        'user_id' => $admin->id,
                        'old_status' => Complaint::STATUS_PENDING,
                        'new_status' => Complaint::STATUS_RESOLVED,
                        'note' => 'Petugas kebersihan telah mengosongkan dan membersihkan tempat sampah di koridor lantai 2.',
                        'created_at' => now()->subDays(2),
                    ],
                ],
                'responses' => [
                    [
                        'user_id' => $admin->id,
                        'message' => 'Area koridor lantai 2 sudah dibersihkan oleh tim kebersihan kampus dan kantong sampah telah diganti.',
                        'created_at' => now()->subDays(2),
                    ],
                ],
            ],
            [
                'ticket_number' => "ADU-{$dateCode}-0006",
                'user_id' => $rizky->id,
                'category_id' => $categories['Fasilitas Ruang Kelas'],
                'title' => 'Permintaan Penggantian Helm Pribadi yang Tertukar di Parkiran',
                'location' => 'Area Parkir Motor Gedung Utama',
                'description' => 'Mohon pihak sarana prasarana mengganti helm pribadi saya yang tertukar di area parkir mahasiswa.',
                'status' => Complaint::STATUS_REJECTED,
                'created_at' => now()->subDays(5),
                'logs' => [
                    [
                        'user_id' => $rizky->id,
                        'old_status' => null,
                        'new_status' => Complaint::STATUS_PENDING,
                        'note' => 'Laporan pengaduan baru dibuat oleh pelapor.',
                        'created_at' => now()->subDays(5),
                    ],
                    [
                        'user_id' => $petugas->id,
                        'old_status' => Complaint::STATUS_PENDING,
                        'new_status' => Complaint::STATUS_REJECTED,
                        'note' => 'Penggantian barang pribadi berada di luar cakupan perbaikan fasilitas kampus. Pelapor diarahkan ke Pos Keamanan untuk pengecekan CCTV.',
                        'created_at' => now()->subDays(4),
                    ],
                ],
                'responses' => [
                    [
                        'user_id' => $petugas->id,
                        'message' => 'Untuk kehilangan atau tertukarnya perlengkapan pribadi, silakan datang langsung ke Pos Keamanan Utama dengan membawa KTM untuk pengecekan rekaman CCTV.',
                        'created_at' => now()->subDays(4),
                    ],
                ],
            ],
        ];

        foreach ($samples as $sample) {
            $complaint = Complaint::firstOrCreate(
                ['ticket_number' => $sample['ticket_number']],
                [
                    'user_id' => $sample['user_id'],
                    'category_id' => $sample['category_id'],
                    'title' => $sample['title'],
                    'location' => $sample['location'],
                    'description' => $sample['description'],
                    'status' => $sample['status'],
                    'created_at' => $sample['created_at'],
                    'updated_at' => $sample['created_at'],
                ]
            );

            if ($complaint->wasRecentlyCreated) {
                foreach ($sample['logs'] as $log) {
                    ComplaintLog::create([
                        'complaint_id' => $complaint->id,
                        'user_id' => $log['user_id'],
                        'old_status' => $log['old_status'],
                        'new_status' => $log['new_status'],
                        'note' => $log['note'],
                        'created_at' => $log['created_at'],
                        'updated_at' => $log['created_at'],
                    ]);
                }

                foreach ($sample['responses'] as $response) {
                    ComplaintResponse::create([
                        'complaint_id' => $complaint->id,
                        'user_id' => $response['user_id'],
                        'message' => $response['message'],
                        'created_at' => $response['created_at'],
                        'updated_at' => $response['created_at'],
                    ]);
                }
            }
        }
    }
}
