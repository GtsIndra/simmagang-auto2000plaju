<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;
use Carbon\Carbon;

class UserAttendanceExport implements FromArray, ShouldAutoSize, WithEvents
{
    protected $user;
    protected $startDate;
    protected $endDate;
    protected $rows;
    protected $headerRowIndex;

    public function __construct($user, $startDate, $endDate, $rows, $headerRowIndex = 1)
    {
        $this->user = $user;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->rows = $rows;
        $this->headerRowIndex = $headerRowIndex;
    }


    public function array(): array
    {
        // Return rows (each row must match headings)
        return $this->rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $h = (int) $this->headerRowIndex;

                // Title row (assumed row 1) - merge and style
                $sheet->mergeCells('A1:F1');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

                // Header styling (header row index) - columns A..F
                $headerRange = 'A'.$h.':F'.$h;
                $sheet->getStyle($headerRange)->getFont()->setBold(true);
                $sheet->getStyle($headerRange)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF1E40AF');
                $sheet->getStyle($headerRange)->getFont()->getColor()->setARGB('FFFFFFFF');

                // Borders for table from header row to last row
                $highestRow = $sheet->getHighestRow();
                $tableRange = 'A'.$h.':F'.$highestRow;
                $sheet->getStyle($tableRange)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->getColor()->setARGB('FF000000');

                // Column alignment: center for Tanggal (A), Hari (B), Jam Masuk (D), Jam Pulang (E), Status (F)
                $sheet->getStyle('A'.($h+1).':A'.$highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('B'.($h+1).':B'.$highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('D'.($h+1).':E'.$highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('F'.($h+1).':F'.$highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Name column left align
                $sheet->getStyle('C'.($h+1).':C'.$highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                // Auto filter
                $sheet->setAutoFilter('A'.$h.':F'.$h);

                // Freeze pane (keep header visible)
                $sheet->freezePane('A'.($h+1));

                // Apply status color mapping per row
                for ($r = $h+1; $r <= $highestRow; $r++) {
                    $cell = 'F'.$r;
                    $val = strtoupper(trim((string)$sheet->getCell($cell)->getValue()));
                    if ($val === '') continue;
                    $color = null;
                    switch ($val) {
                        case 'HADIR': $color = 'FF22C55E'; break; // green
                        case 'TERLAMBAT': $color = 'FFF59E0B'; break; // orange
                        case 'IZIN': $color = 'FF2563EB'; break; // blue
                        case 'SAKIT': $color = 'FF7C3AED'; break; // purple
                        case 'TIDAK HADIR': $color = 'FFEF4444'; break; // red
                        case 'LIBUR': $color = 'FF6B7280'; break; // gray
                        default: $color = 'FF6B7280'; break;
                    }
                    $sheet->getStyle($cell)->getFont()->getColor()->setARGB('FFFFFFFF');
                    $sheet->getStyle($cell)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB($color);
                }
            }
        ];
    }
}
