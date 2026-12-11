<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PelaporComplaintFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelapor_can_view_dashboard_and_submit_complaint_with_attachment(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $pelapor = User::where('email', 'milani@laporkampus.test')->firstOrFail();
        $category = Category::firstOrFail();

        $this->actingAs($pelapor)
            ->get('/pelapor/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Pelapor')
            ->assertSee('Buat Pengaduan Baru');

        $this->actingAs($pelapor)
            ->get('/pelapor/complaints/create')
            ->assertOk();

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $file = UploadedFile::fake()->createWithContent('bukti.png', $pngBytes);

        $response = $this->actingAs($pelapor)->post('/pelapor/complaints', [
            'category_id' => $category->id,
            'title' => 'Kursi Kuliah Rusak di Ruang 304',
            'location' => 'Gedung B Lantai 3 Ruang 304',
            'description' => 'Dua buah kursi lipat di barisan depan engselnya patah sehingga tidak aman digunakan.',
            'attachment' => $file,
        ]);

        $complaint = Complaint::where('title', 'Kursi Kuliah Rusak di Ruang 304')->firstOrFail();
        $response->assertRedirect(route('pelapor.complaints.show', $complaint));

        $this->assertMatchesRegularExpression('/^ADU-\d{8}-\d{4}$/', $complaint->ticket_number);
        $this->assertSame(Complaint::STATUS_PENDING, $complaint->status);
        $this->assertNotNull($complaint->attachment);
        Storage::disk('public')->assertExists($complaint->attachment);

        $this->assertDatabaseHas('complaint_logs', [
            'complaint_id' => $complaint->id,
            'user_id' => $pelapor->id,
            'old_status' => null,
            'new_status' => Complaint::STATUS_PENDING,
        ]);
    }

    public function test_pelapor_cannot_access_other_users_complaint(): void
    {
        $this->seed(DatabaseSeeder::class);

        $milani = User::where('email', 'milani@laporkampus.test')->firstOrFail();
        $rizky = User::where('email', 'mahasiswa@laporkampus.test')->firstOrFail();
        $rizkyComplaint = Complaint::where('user_id', $rizky->id)->firstOrFail();

        $this->actingAs($milani)
            ->get(route('pelapor.complaints.show', $rizkyComplaint))
            ->assertStatus(403);

        $this->actingAs($milani)
            ->get(route('pelapor.complaints.print', $rizkyComplaint))
            ->assertStatus(403);

        $this->actingAs($milani)
            ->post(route('pelapor.complaints.reply', $rizkyComplaint), [
                'message' => 'Percobaan akses tidak sah.',
            ])
            ->assertStatus(403);
    }

    public function test_pelapor_can_reply_on_open_ticket_and_print_proof_but_blocked_when_closed(): void
    {
        $this->seed(DatabaseSeeder::class);

        $milani = User::where('email', 'milani@laporkampus.test')->firstOrFail();
        $openTicket = Complaint::where('user_id', $milani->id)
            ->where('status', Complaint::STATUS_IN_PROGRESS)
            ->firstOrFail();

        $this->actingAs($milani)
            ->post(route('pelapor.complaints.reply', $openTicket), [
                'message' => 'Mohon dicek juga bagian remote AC karena baterainya habis.',
            ])
            ->assertRedirect(route('pelapor.complaints.show', $openTicket))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('complaint_responses', [
            'complaint_id' => $openTicket->id,
            'user_id' => $milani->id,
            'message' => 'Mohon dicek juga bagian remote AC karena baterainya habis.',
        ]);

        $this->actingAs($milani)
            ->get(route('pelapor.complaints.print', $openTicket))
            ->assertOk()
            ->assertSee($openTicket->ticket_number);

        $closedTicket = Complaint::where('user_id', $milani->id)
            ->where('status', Complaint::STATUS_RESOLVED)
            ->firstOrFail();

        $this->actingAs($milani)
            ->post(route('pelapor.complaints.reply', $closedTicket), [
                'message' => 'Balasan setelah ditutup.',
            ])
            ->assertSessionHas('error');
    }
}
