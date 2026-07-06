<?php

namespace App\Services;

use App\Http\Resources\Api\V1\InventoryResource;
use App\Repositories\Contracts\ReportRepositoryInterface;
use App\Exports\InventoryReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportService
{
    public function __construct(
        private readonly ReportRepositoryInterface $reportRepository
    ) {}

    /**
     * Get inventory report data and summary based on filters.
     *
     * @param array $filters
     * @param int $perPage
     * @return array
     */
    public function getInventoryReport(array $filters, int $perPage = 15): array
    {
        $summary = $this->reportRepository->getInventoryReportSummary($filters);
        $paginator = $this->reportRepository->getInventoryReport($filters, $perPage);
        
        $resourceCollection = InventoryResource::collection($paginator);
        $resourceResponse = $resourceCollection->response()->getData(true);

        return [
            'summary' => $summary,
            'report' => [
                'data' => $resourceResponse['data'],
                'meta' => $resourceResponse['meta'],
                'links' => $resourceResponse['links'],
            ],
        ];
    }

    /**
     * Export inventory report to Excel.
     *
     * @param array $filters
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportInventoryReportExcel(array $filters)
    {
        $summary = $this->reportRepository->getInventoryReportSummary($filters);
        $inventories = $this->reportRepository->getInventoryReportAll($filters);
        
        $generatedAt = Carbon::now()->timezone('Asia/Jakarta')->format('d M Y H:i:s');
        
        return Excel::download(
            new InventoryReportExport($inventories, $summary, $filters, $generatedAt),
            'Laporan_Inventaris_' . date('Ymd_His') . '.xlsx'
        );
    }

    /**
     * Export inventory report to PDF.
     *
     * @param array $filters
     * @return \Illuminate\Http\Response
     */
    public function exportInventoryReportPdf(array $filters)
    {
        $summary = $this->reportRepository->getInventoryReportSummary($filters);
        $inventories = $this->reportRepository->getInventoryReportAll($filters);
        
        $generatedAt = Carbon::now()->timezone('Asia/Jakarta')->format('d M Y H:i:s');
        
        $pdf = Pdf::loadView('exports.inventory_report_pdf', [
            'inventories' => $inventories,
            'summary'     => $summary,
            'filters'     => $filters,
            'generatedAt' => $generatedAt
        ])->setPaper('a4', 'landscape');
        
        return $pdf->download('Laporan_Inventaris_' . date('Ymd_His') . '.pdf');
    }
}
