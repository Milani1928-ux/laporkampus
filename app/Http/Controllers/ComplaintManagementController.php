<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreComplaintResponseRequest;
use App\Http\Requests\UpdateComplaintStatusRequest;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\ComplaintLog;
use App\Models\ComplaintResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ComplaintManagementController extends Controller
{
    /**
     * Display a filterable list of all complaints for Admin and Petugas.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $categoryId = $request->query('category_id');
        $search = trim((string) $request->query('search', ''));

        $complaints = Complaint::with(['user', 'category'])
            ->when(
                $status && array_key_exists($status, Complaint::STATUS_META),
                fn ($query) => $query->where('status', $status)
            )
            ->when(
                $categoryId,
                fn ($query) => $query->where('category_id', $categoryId)
            )
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('ticket_number', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('complaints.index', compact('complaints', 'categories', 'status', 'categoryId', 'search'));
    }

    /**
     * Show full complaint details, status update form, and official response form.
     */
    public function show(Complaint $complaint): View
    {
        $complaint->load([
            'user',
            'category',
            'logs' => fn ($query) => $query->with('user')->latest(),
            'responses' => fn ($query) => $query->with('user')->oldest(),
        ]);

        return view('complaints.show', compact('complaint'));
    }

    /**
     * Update complaint status and record the audit log inside a transaction.
     */
    public function updateStatus(UpdateComplaintStatusRequest $request, Complaint $complaint): RedirectResponse
    {
        $newStatus = $request->string('status')->toString();
        $oldStatus = $complaint->status;
        $note = trim((string) $request->input('note', ''));

        if ($note === '') {
            $note = 'Status tiket diperbarui menjadi ' . Complaint::labelForStatus($newStatus) . '.';
        }

        DB::transaction(function () use ($complaint, $oldStatus, $newStatus, $note): void {
            $complaint->update(['status' => $newStatus]);

            ComplaintLog::create([
                'complaint_id' => $complaint->id,
                'user_id' => Auth::id(),
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'note' => $note,
            ]);
        });

        return redirect()
            ->route('complaints.show', $complaint)
            ->with('success', 'Status pengaduan berhasil diperbarui menjadi ' . Complaint::labelForStatus($newStatus) . '.');
    }

    /**
     * Store an official staff response with optional evidence attachment.
     */
    public function respond(StoreComplaintResponseRequest $request, Complaint $complaint): RedirectResponse
    {
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('responses', 'public');
        }

        ComplaintResponse::create([
            'complaint_id' => $complaint->id,
            'user_id' => Auth::id(),
            'message' => $request->string('message')->toString(),
            'attachment' => $attachmentPath,
        ]);

        return redirect()
            ->route('complaints.show', $complaint)
            ->with('success', 'Tanggapan resmi berhasil dikirim.');
    }
}
