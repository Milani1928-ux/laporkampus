<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Display the filterable complaint recapitulation page.
     */
    public function index(Request $request): View
    {
        $filters = $this->extractFilters($request);
        $baseQuery = $this->buildFilteredQuery($filters);

        $summary = $this->buildSummaryCounts($baseQuery);
        $complaints = (clone $baseQuery)->latest()->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('reports.index', compact('filters', 'summary', 'complaints', 'categories'));
    }

    /**
     * Export the filtered complaint recapitulation as a PDF document.
     */
    public function exportPdf(Request $request): Response
    {
        $filters = $this->extractFilters($request);
        $baseQuery = $this->buildFilteredQuery($filters);

        $summary = $this->buildSummaryCounts($baseQuery);
        $complaints = (clone $baseQuery)->latest()->get();

        $selectedCategory = $filters['category_id']
            ? Category::find($filters['category_id'])?->name
            : 'Semua Kategori';

        $selectedStatus = $filters['status']
            ? Complaint::labelForStatus($filters['status'])
            : 'Semua Status';

        $pdf = Pdf::loadView('reports.pdf', [
            'filters' => $filters,
            'summary' => $summary,
            'complaints' => $complaints,
            'selectedCategory' => $selectedCategory,
            'selectedStatus' => $selectedStatus,
            'printedBy' => Auth::user()?->name ?? 'Administrator',
            'printedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-pengaduan-laporkampus-' . now()->format('Ymd-His') . '.pdf');
    }

    /**
     * Extract validated report filter values from the request.
     *
     * @return array{start_date: ?string, end_date: ?string, category_id: ?int, status: ?string}
     */
    private function extractFilters(Request $request): array
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'status' => ['nullable', 'string'],
        ], [
            'start_date.date' => 'Format tanggal awal tidak valid.',
            'end_date.date' => 'Format tanggal akhir tidak valid.',
            'end_date.after_or_equal' => 'Tanggal akhir harus sama atau setelah tanggal awal.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
        ]);

        $status = $validated['status'] ?? null;
        if ($status !== null && ! array_key_exists($status, Complaint::STATUS_META)) {
            $status = null;
        }

        return [
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
            'category_id' => isset($validated['category_id']) ? (int) $validated['category_id'] : null,
            'status' => $status,
        ];
    }

    /**
     * Build the base complaint query applying all active report filters.
     *
     * @param  array{start_date: ?string, end_date: ?string, category_id: ?int, status: ?string}  $filters
     */
    private function buildFilteredQuery(array $filters): Builder
    {
        return Complaint::with(['user', 'category'])
            ->when($filters['start_date'], fn (Builder $q, string $date) => $q->whereDate('created_at', '>=', $date))
            ->when($filters['end_date'], fn (Builder $q, string $date) => $q->whereDate('created_at', '<=', $date))
            ->when($filters['category_id'], fn (Builder $q, int $catId) => $q->where('category_id', $catId))
            ->when($filters['status'], fn (Builder $q, string $status) => $q->where('status', $status));
    }

    /**
     * Compute status summary counts for the given filtered query.
     *
     * @return array{total: int, pending: int, in_progress: int, resolved: int, rejected: int}
     */
    private function buildSummaryCounts(Builder $baseQuery): array
    {
        return [
            'total' => (clone $baseQuery)->count(),
            'pending' => (clone $baseQuery)->where('status', Complaint::STATUS_PENDING)->count(),
            'in_progress' => (clone $baseQuery)->where('status', Complaint::STATUS_IN_PROGRESS)->count(),
            'resolved' => (clone $baseQuery)->where('status', Complaint::STATUS_RESOLVED)->count(),
            'rejected' => (clone $baseQuery)->where('status', Complaint::STATUS_REJECTED)->count(),
        ];
    }
}
