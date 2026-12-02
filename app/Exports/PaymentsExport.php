<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PaymentsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $payments;

    public function __construct($payments)
    {
        $this->payments = $payments;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return $this->payments;
    }

    /**
    * Define the headings for the Excel file
    */
    public function headings(): array
    {
        return [
            'Facture N°',
            'Versement (FG)',
            'Total payé (FG)',
            'Reste à payer (FG)',
            'Payé par',
            'Note',
            'Date paiement'
        ];
    }

    /**
    * Map the data for each row
    */
    public function map($payment): array
    {
        return [
            $payment->numeroFacture ?? $payment->facture->numero_facture ?? '-',
            number_format($payment->versement, 0, ',', ' '),
            number_format($payment->total_paye, 0, ',', ' '),
            number_format($payment->reste, 0, ',', ' '),
            ucfirst($payment->paid_by),
            $payment->note ?? '-',
            \Carbon\Carbon::parse($payment->created_at)->format('d/m/Y H:i')
        ];
    }

    /**
    * Apply styles to the spreadsheet
    */
    public function styles(Worksheet $sheet)
    {
        // Get the last row and column
        $lastRow = $sheet->getHighestRow();
        $lastColumn = $sheet->getHighestColumn();

        // Style the header row
        $sheet->getStyle('A1:G1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 12,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1A3E60'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Style the data rows
        $sheet->getStyle('A2:G' . $lastRow)->applyFromArray([
            'alignment' => [
                'vertical' => Alignment::VERTICAL_TOP,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'E2E8F0'],
                ],
            ],
        ]);

        // Align numeric columns to the right
        $sheet->getStyle('B2:D' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        
        // Format the date column
        $sheet->getStyle('G2:G' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

        // Apply zebra striping for better readability
        for ($row = 2; $row <= $lastRow; $row++) {
            if ($row % 2 == 0) {
                $sheet->getStyle('A' . $row . ':G' . $row)->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'F9FCFF'],
                    ],
                ]);
            }
        }

        // Add a summary row after the data
        $summaryRow = $lastRow + 2;
        
        // Calculate totals
        $totalVersement = $this->payments->sum('versement');
        $totalPaye = $this->payments->sum('total_paye');
        $totalReste = $this->payments->sum('reste');
        
        // Add summary section
        $sheet->setCellValue('E' . $summaryRow, 'Total des versements :');
        $sheet->setCellValue('G' . $summaryRow, number_format($totalVersement, 0, ',', ' ') . ' FG');
        
        $sheet->setCellValue('E' . ($summaryRow + 1), 'Total payé :');
        $sheet->setCellValue('G' . ($summaryRow + 1), number_format($totalPaye, 0, ',', ' ') . ' FG');
        
        $sheet->setCellValue('E' . ($summaryRow + 2), 'Total restant dû :');
        $sheet->setCellValue('G' . ($summaryRow + 2), number_format($totalReste, 0, ',', ' ') . ' FG');
        
        // Style the summary section
        $sheet->getStyle('E' . $summaryRow . ':G' . ($summaryRow + 2))->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F8FAFC'],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'E2E8F0'],
                ],
            ],
        ]);
        
        // Align summary values to the right
        $sheet->getStyle('G' . $summaryRow . ':G' . ($summaryRow + 2))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        
        // Set the summary labels to be bold
        $sheet->getStyle('E' . $summaryRow . ':E' . ($summaryRow + 2))->getFont()->setBold(true);
        
        // Freeze the header row
        $sheet->freezePane('A2');
        
        return $sheet;
    }
}