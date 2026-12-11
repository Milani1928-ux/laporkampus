<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\ComplaintLog;
use App\Models\ComplaintResponse;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSchemaAndRelationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeders_populate_all_tables_and_eloquent_relations_work(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 4);
        $this->assertDatabaseCount('categories', 4);
        $this->assertDatabaseCount('complaints', 6);
        $this->assertGreaterThan(0, ComplaintResponse::count());
        $this->assertGreaterThan(0, ComplaintLog::count());

        $complaint = Complaint::with(['user', 'category', 'responses.user', 'logs.user'])->firstOrFail();

        $this->assertInstanceOf(User::class, $complaint->user);
        $this->assertInstanceOf(Category::class, $complaint->category);
        $this->assertTrue($complaint->logs->isNotEmpty());
        $this->assertTrue($complaint->user->complaints->contains($complaint));
        $this->assertTrue($complaint->category->complaints->contains($complaint));

        $log = $complaint->logs->first();
        $this->assertInstanceOf(Complaint::class, $log->complaint);
        $this->assertInstanceOf(User::class, $log->user);
        $this->assertTrue($log->user->complaintLogs->contains($log));

        $response = ComplaintResponse::with(['complaint', 'user'])->firstOrFail();
        $this->assertInstanceOf(Complaint::class, $response->complaint);
        $this->assertInstanceOf(User::class, $response->user);
        $this->assertTrue($response->user->complaintResponses->contains($response));
    }

    public function test_ticket_number_generator_and_foreign_key_constraints(): void
    {
        $this->seed(DatabaseSeeder::class);

        $dateCode = now()->format('Ymd');
        $this->assertSame("ADU-{$dateCode}-0007", Complaint::generateTicketNumber());

        $categoryInUse = Category::has('complaints')->firstOrFail();
        $this->expectException(QueryException::class);
        $categoryInUse->delete();
    }

    public function test_deleting_complaint_cascades_to_responses_and_logs(): void
    {
        $this->seed(DatabaseSeeder::class);

        $complaint = Complaint::has('responses')->has('logs')->firstOrFail();
        $complaintId = $complaint->id;

        $complaint->delete();

        $this->assertDatabaseMissing('complaints', ['id' => $complaintId]);
        $this->assertDatabaseMissing('complaint_responses', ['complaint_id' => $complaintId]);
        $this->assertDatabaseMissing('complaint_logs', ['complaint_id' => $complaintId]);
    }
}
