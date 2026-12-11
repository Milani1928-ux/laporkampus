<?php

namespace App\Http\Controllers\Pelapor;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreComplaintRequest;
use App\Http\Requests\StoreComplaintResponseRequest;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\ComplaintLog;
use App\Models\ComplaintResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    /**
     * Display the reporter's dashboard with personal ticket statistics and history.
     */
    public function dashboard(Request $request): View
    {
        $userId = Auth::id();
        $baseQuery = Complaint::where('user_id', $userId);

        $stats = [
            'total' => (clone $baseQuery)->count(),
            'pending' => (clone $baseQuery)->where('status', Complaint::STATUS_PENDING)->count(),
            'in_progress' => (clone $baseQuery)->where('status', Complaint::STATUS_IN_PROGRESS)->count(),
            'resolved' => (clone $baseQuery)->where('status', Complaint::STATUS_RESOLVED)->count(),
        ];

        $statusFilter = $request->query('status');
        $complaints = Complaint::with('category')
            ->where('user_id', $userId)
            ->when(
                $statusFilter && array_key_exists($statusFilter, Complaint::STATUS_META),
                fn ($query) => $query->where('status', $statusFilter)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pelapor.dashboard', compact('stats', 'complaints', 'statusFilter'));
    }

    /**
     * Show the form to submit a new complaint.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('pelapor.complaints.create', compact('categories'));
    }

    /**
     * Store a new complaint and record the initial pending status log inside a transaction.
     */
    public function store(StoreComplaintRequest $request): RedirectResponse
    {
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('complaints', 'public');
        }

        $complaint = DB::transaction(function () use ($request, $attachmentPath): Complaint {
            $created = Complaint::create([
                'ticket_number' => Complaint::generateTicketNumber(),
                'user_id' => Auth::id(),
                'category_id' => $request->integer('category_id'),
                'title' => $request->string('title')->toString(),
                'location' => $request->string('location')->toString(),
                'description' => $request->string('description')->toString(),
                'attachment' => $attachmentPath,
                'status' => Complaint::STATUS_PENDING,
            ]);

            ComplaintLog::create([
                'complaint_id' => $created->id,
                'user_id' => Auth::id(),
                'old_status' => null,
                'new_status' => Complaint::STATUS_PENDING,
                'note' => 'Laporan pengaduan baru dikirim oleh pelapor.',
            ]);

            return $created;
        });

        return redirect()
            ->route('pelapor.complaints.show', $complaint)
            ->with('success', "Pengaduan berhasil dikirim dengan nomor tiket {$complaint->ticket_number}.");
    }

    /**
     * Show full complaint details, status timeline, and discussion thread to the owner.
     */
    public function show(Complaint $complaint): View
    {
        $this->authorizeOwner($complaint);

        $complaint->load([
            'category',
            'user',
            'logs' => fn ($query) => $query->with('user')->latest(),
            'responses' => fn ($query) => $query->with('user')->oldest(),
        ]);

        return view('pelapor.complaints.show', compact('complaint'));
    }

    /**
     * Allow the reporter to post a follow-up reply while the ticket is still open.
     */
    public function reply(StoreComplaintResponseRequest $request, Complaint $complaint): RedirectResponse
    {
        $this->authorizeOwner($complaint);

        if (in_array($complaint->status, [Complaint::STATUS_RESOLVED, Complaint::STATUS_REJECTED], true)) {
            return back()->with('error', 'Diskusi ditutup karena tiket pengaduan sudah berstatus Selesai atau Ditolak.');
        }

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
            ->route('pelapor.complaints.show', $complaint)
            ->with('success', 'Balasan pesan Anda berhasil dikirim.');
    }

    /**
     * Display a print-ready proof of complaint submission.
     */
    public function print(Complaint $complaint): View
    {
        $this->authorizeOwner($complaint);

        $complaint->load([
            'category',
            'user',
            'logs' => fn ($query) => $query->with('user')->oldest(),
            'responses' => fn ($query) => $query->with('user')->oldest(),
        ]);

        return view('pelapor.complaints.print', compact('complaint'));
    }

    /**
     * Ensure the authenticated reporter owns the requested complaint.
     */
    private function authorizeOwner(Complaint $complaint): void
    {
        if ($complaint->user_id !== Auth::id()) {
            abort(403, 'Anda tidak diperbolehkan mengakses tiket pengaduan milik pengguna lain.');
        }
    }
}
