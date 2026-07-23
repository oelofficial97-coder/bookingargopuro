<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JalurPendakian;
use App\Services\DashboardService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(private readonly DashboardService $dashboardService) {}

    public function index(Request $request): View
    {
        $filters = $this->filters($request);

        return view('admin.reports.index', [
            'jalur' => JalurPendakian::query()->orderBy('nama_jalur')->get(),
            'filters' => $filters,
            ...$this->dashboardService->getReport($filters),
        ]);
    }

    public function pdf(Request $request): Response
    {
        $filters = $this->filters($request);
        $report = $this->dashboardService->getReport($filters);

        return Pdf::loadView('pdf.report', $report + ['filters' => $filters])
            ->setPaper('a4', 'landscape')
            ->download('laporan-pendakian-'.now()->format('Ymd-His').'.pdf');
    }

    private function filters(Request $request): array
    {
        return $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'jalur_id' => ['nullable', 'integer', 'exists:jalur_pendakian,id'],
        ]);
    }
}
