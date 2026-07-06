<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class InventoryReportExport implements FromView, ShouldAutoSize, WithEvents
{
    private $inventories;
    private $summary;
    private $filters;
    private $generatedAt;

    public function __construct($inventories, $summary, $filters, $generatedAt)
    {
        $this->inventories = $inventories;
        $this->summary = $summary;
        $this->filters = $filters;
        $this->generatedAt = $generatedAt;
    }

    public function view(): View
    {
        return view('exports.inventory_report', [
            'inventories' => $this->inventories,
            'summary' => $this->summary,
            'filters' => $this->filters,
            'generatedAt' => $this->generatedAt
        ]);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                /** @var Worksheet $sheet */
                $sheet = $event->sheet->getDelegate();
                
                // Set auto filter for the table headers (row 15)
                $highestRow = $sheet->getHighestRow();
                $sheet->setAutoFilter("A15:I{$highestRow}");

                // Format currency column (I) from row 16 downwards
                $sheet->getStyle("I16:I{$highestRow}")
                      ->getNumberFormat()
                      ->setFormatCode('"Rp"#,##0');
                      
                // Format Total Nilai summary (C11)
                $sheet->getStyle("B11")
                      ->getNumberFormat()
                      ->setFormatCode('"Rp"#,##0');

                // Rata kiri untuk nilai ringkasan
                $sheet->getStyle('B10:B13')
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT);
            },
        ];
    }
}
