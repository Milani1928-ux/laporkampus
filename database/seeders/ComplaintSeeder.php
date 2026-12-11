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
     * Seed sample complaints with status logs and discussion responses.
     */
    public function run(): void
    {
        $pelaporMilani = User::where('email', 'milani@laporkampus.ac.id')->firstOrFail();
        $pelaporAhmad = User::where('email', 'pelapor@laporkampus.ac.id')->firstOrFail();
        $pelaporDewi = User::where('email', 'dewi@laporkampus.ac.id')->firstOrFail();
        $petugasBudi = User::where('email', 'petugas@laporkampus.ac.id')->firstOrFail();
        $petugasSiti = User::where('email', 'petugas2@laporkampus.ac.id')->firstOrFail();

        $categories = Category::pluck('id', 'name');
        $dateCode = now()->format('Ymd');

        $samples = [
            [
                'ticket_number' => "ADU-{$dateCode}-0001",
                'user_id' => $pelaporMilani->id,
                'category_id' => $categories['Kelistrikan & Pendingin Ruangan'],
                'title' => 'AC Ruang Kuliah V.402 Tidak Dingin dan Mengeluarkan Suara Bising',
                'location' => 'Gedung Viktor Lantai 4, Ruang V.402',
                'description' => 'Unit AC bagian depan sebelah papan tulis hanya mengeluarkan angin panas dan berbunyi cukup keras sejak pagi hari sehingga mengganggu konsentrasi perkuliahan.',
                'status' => Complaint::STATUS_IN_PROGRESS,
                'logs' => [
                    [
                        'user_id' => $pelaporMilani->id,
                        'old_status' => null,
                        'new_status' => Complaint::STATUS_PENDING,
                        'note' => 'Laporan baru dikirim oleh pelapor.',
                    ],
                    [
                        'user_id' => $petugasBudi->id,
                        'old_status' => Complaint::STATUS_PENDING,
                        'new_status' => Complaint::STATUS_IN_PROGRESS,
                        'note' => 'Teknisi sarana prasarana dijadwalkan melakukan pengecekan kompresor dan filter AC.',
                    ],
                ],
                'responses' => [
                    [
                        'user_id' => $petugasBudi->id,
                        'message' => 'Terima kasih atas laporannya. Tim teknisi sudah menerima tiket ini dan sedang menuju Gedung Viktor untuk pemeriksaan unit AC.',
                    ],
                ],
            ],
            [
                'ticket_number' => "ADU-{$dateCode}-0002",
                'user_id' => $pelaporAhmad->id,
                'category_id' => $categories['Jaringan Internet & TI'],
                'title' => 'Koneksi Wi-Fi Kampus Terputus di Area Perpustakaan Pusat',
                'location' => 'Perpustakaan Pusat Lantai 2, Zona Baca Timur',
                'description' => 'Sinyal Wi-Fi sering putus-nyambung setiap 5 menit dan tidak memperoleh alamat IP sejak pukul 09.00 WIB.',
                'status' => Complaint::STATUS_RESOLVED,
                'logs' => [
                    [
                        'user_id' => $pelaporAhmad->id,
                        'old_status' => null,
                        'new_status' => Complaint::STATUS_PENDING,
                        'note' => 'Laporan baru dikirim oleh pelapor.',
                    ],
                    [
                        'user_id' => $petugasSiti->id,
                        'old_status' => Complaint::STATUS_PENDING,
                        'new_status' => Complaint::STATUS_IN_PROGRESS,
                        'note' => 'Tim jaringan memeriksa access point lantai 2.',
                    ],
                    [
                        'user_id' => $petugasSiti->id,
                        'old_status' => Complaint::STATUS_IN_PROGRESS,
                        'new_status' => Complaint::STATUS_RESOLVED,
                        'note' => 'Access point telah di-restart dan konfigurasi DHCP diperbarui. Koneksi kembali normal.',
                    ],
                ],
                'responses' => [
                    [
                        'user_id' => $petugasSiti->id,
                        'message' => 'Kami telah melakukan perbaikan pada access point di Zona Baca Timur. Silakan dicoba kembali.',
                    ],
                    [
                        'user_id' => $pelaporAhmad->id,
                        'message' => 'Sudah dicoba dan koneksinya sekarang stabil. Terima kasih atas respons cepatnya.',
                    ],
                ],
            ],
            [
                'ticket_number' => "ADU-{$dateCode}-0003",
                'user_id' => $pelaporMilani->id,
                'category_id' => $categories['Fasilitas Ruang Kelas'],
                'title' => 'Proyektor Ruang Laboratorium Komputer 3 Buram dan Kabel HDMI Longgar',
                'location' => 'Gedung Laboratorium Lantai 3, Lab Komputer 3',
                'description' => 'Tampilan proyektor di depan kelas tampak buram pada bagian kanan dan kabel HDMI sering terputus ketika tersenggol meja dosen.',
                'status' => Complaint::STATUS_PENDING,
                'logs' => [
                    [
                        'user_id' => $pelaporMilani->id,
                        'old_status' => null,
                        'new_status' => Complaint::STATUS_PENDING,
                        'note' => 'Laporan baru dikirim oleh pelapor.',
                    ],
                ],
                'responses' => [],
            ],
            [
                'ticket_number' => "ADU-{$dateCode}-0004",
                'user_id' => $pelaporDewi->id,
                'category_id' => $categories['Sarana Kebersihan & Sanitasi'],
                'title' => 'Keran Air Wastafel Toilet Putri Lantai 1 Bocor',
                'location' => 'Gedung Rektorat Lantai 1, Toilet Putri Sayap Barat',
                'description' => 'Keran air wastafel sebelah kiri tidak dapat ditutup rapat sehingga air terus menetes ke lantai.',
                'status' => Complaint::STATUS_PENDING,
                'logs' => [
                    [
                        'user_id' => $pelaporDewi->id,
                        'old_status' => null,
                        'new_status' => Complaint::STATUS_PENDING,
                        'note' => 'Laporan baru dikirim oleh pelapor.',
                    ],
                ],
                'responses' => [],
            ],
            [
                'ticket_number' => "ADU-{$dateCode}-0005",
                'user_id' => $pelaporAhmad->id,
                'category_id' => $categories['Keamanan & Parkir'],
                'title' => 'Permintaan Penggantian Helm Pribadi yang Tertukar di Parkiran',
                'location' => 'Area Parkir Motor Belakang',
                'description' => 'Mohon pihak kampus mengganti helm pribadi saya yang tertukar di area parkir umum.',
                'status' => Complaint::STATUS_REJECTED,
                'logs' => [
                    [
                        'user_id' => $pelaporAhmad->id,
                        'old_status' => null,
                        'new_status' => Complaint::STATUS_PENDING,
                        'note' => 'Laporan baru dikirim oleh pelapor.',
                    ],
                    [
                        'user_id' => $petugasBudi->id,
                        'old_status' => Complaint::STATUS_PENDING,
                        'new_status' => Complaint::STATUS_REJECTED,
                        'note' => 'Penggantian barang pribadi berada di luar cakupan perbaikan fasilitas kampus. Pelapor diarahkan ke pos keamanan untuk pengecekan CCTV.',
                    ],
                ],
                'responses' => [
                    [
                        'user_id' => $petugasBudi->id,
                        'message' => 'Untuk kehilangan atau tertukarnya perlengkapan pribadi, silakan datang langsung ke Pos Keamanan Utama dengan membawa KTM untuk penelusuran rekaman CCTV.',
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
                    ]);
                }

                foreach ($sample['responses'] as $response) {
                    ComplaintResponse::create([
                        'complaint_id' => $complaint->id,
                        'user_id' => $response['user_id'],
                        'message' => $response['message'],
                    ]);
                }
            }
        }
    }
}
