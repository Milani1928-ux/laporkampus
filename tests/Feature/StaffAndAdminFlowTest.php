<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StaffAndAdminFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_and_petugas_can_access_dashboards_and_filter_complaints(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@laporkampus.test')->firstOrFail();
        $petugas = User::where('email', 'petugas@laporkampus.test')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Ringkasan Operasional LaporKampus');

        $this->actingAs($petugas)
            ->get('/petugas/dashboard')
            ->assertOk()
            ->assertSee('Panel Tindak Lanjut Petugas');

        $this->actingAs($petugas)
            ->get('/complaints?status=pending')
            ->assertOk()
            ->assertSee('Proyektor Lab Komputer 3');
    }

    public function test_petugas_can_update_status_and_send_response_with_attachment(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $petugas = User::where('email', 'petugas@laporkampus.test')->firstOrFail();
        $complaint = Complaint::where('status', Complaint::STATUS_PENDING)->firstOrFail();

        $this->actingAs($petugas)
            ->patch(route('complaints.status', $complaint), [
                'status' => Complaint::STATUS_IN_PROGRESS,
                'note' => 'Teknisi sedang menuju lokasi untuk perbaikan.',
            ])
            ->assertRedirect(route('complaints.show', $complaint))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('complaints', [
            'id' => $complaint->id,
            'status' => Complaint::STATUS_IN_PROGRESS,
        ]);

        $this->assertDatabaseHas('complaint_logs', [
            'complaint_id' => $complaint->id,
            'user_id' => $petugas->id,
            'old_status' => Complaint::STATUS_PENDING,
            'new_status' => Complaint::STATUS_IN_PROGRESS,
            'note' => 'Teknisi sedang menuju lokasi untuk perbaikan.',
        ]);

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $proofFile = UploadedFile::fake()->createWithContent('perbaikan.png', $pngBytes);

        $this->actingAs($petugas)
            ->post(route('complaints.respond', $complaint), [
                'message' => 'Perbaikan telah selesai dilakukan dan unit diuji coba.',
                'attachment' => $proofFile,
            ])
            ->assertRedirect(route('complaints.show', $complaint))
            ->assertSessionHas('success');

        $responseRecord = $complaint->responses()->latest()->firstOrFail();
        $this->assertNotNull($responseRecord->attachment);
        Storage::disk('public')->assertExists($responseRecord->attachment);
    }

    public function test_admin_can_crud_categories_and_cannot_delete_category_in_use(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@laporkampus.test')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Keamanan & Parkir',
                'description' => 'Area parkir dan pos keamanan.',
            ])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');

        $newCategory = Category::where('name', 'Keamanan & Parkir')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $newCategory), [
                'name' => 'Keamanan & Tata Tertib',
                'description' => 'Pembaruan deskripsi kategori.',
            ])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $newCategory))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');

        $usedCategory = Category::has('complaints')->firstOrFail();
        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $usedCategory))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $usedCategory->id]);
    }

    public function test_admin_can_manage_users_toggle_status_and_reset_password(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@laporkampus.test')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Petugas Baru',
                'identity_number' => 'PTG-002',
                'email' => 'petugas2@laporkampus.test',
                'role' => User::ROLE_PETUGAS,
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $staff = User::where('email', 'petugas2@laporkampus.test')->firstOrFail();

        $this->actingAs($admin)
            ->patch(route('admin.users.toggle-status', $staff))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $this->assertFalse($staff->fresh()->is_active);

        $this->actingAs($admin)
            ->patch(route('admin.users.reset-password', $staff), [
                'password' => 'barupass99',
                'password_confirmation' => 'barupass99',
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('barupass99', $staff->fresh()->password));
    }

    public function test_admin_and_petugas_can_view_reports_and_download_pdf(): void
    {
        $this->seed(DatabaseSeeder::class);
        $petugas = User::where('email', 'petugas@laporkampus.test')->firstOrFail();
        $pelapor = User::where('email', 'milani@laporkampus.test')->firstOrFail();

        $this->actingAs($pelapor)->get('/reports')->assertStatus(403);
        $this->actingAs($pelapor)->get('/reports/export-pdf')->assertStatus(403);

        $this->actingAs($petugas)
            ->get('/reports')
            ->assertOk()
            ->assertSee('Rekapitulasi Pengaduan');

        $pdfResponse = $this->actingAs($petugas)
            ->get('/reports/export-pdf?status=resolved');

        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF-', $pdfResponse->getContent());
    }
}
