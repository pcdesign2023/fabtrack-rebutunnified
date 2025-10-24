<?php

declare(strict_types=1);

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Maatwebsite\Excel\Concerns\WithColumnWidths;

class TransfertFabricationGroupedExport implements FromArray, WithHeadings, WithTitle, WithEvents, WithColumnWidths
{
    protected $data;
    protected $dateInfo;
    protected $dateFilter;

    public function __construct(array $data, $dateInfo = null, $dateFilter = null)
    {
        $this->data = $data;
        $this->dateInfo = $dateInfo;
        $this->dateFilter = $dateFilter;
    }

    public function array(): array
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'Commande',
            'Client',
            'Produit',
            'Quantité Boîtes',
            'Unité/Boîte',
            'Quantité Unités',
            'Total Quantité',
            'Date'
        ];
    }

    public function title(): string
    {
        return 'Rapport Fabrication Groupé';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 15, // Commande
            'B' => 20, // Client
            'C' => 40, // Produit
            'D' => 15, // Quantité Boîtes
            'E' => 15, // Unité/Boîte
            'F' => 15, // Quantité Unités
            'G' => 15, // Total Quantité
            'H' => 12, // Date
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // Get the sheet
                $sheet = $event->sheet->getDelegate();
                
                // Style the header row
                $headerRange = 'A1:H1';
                $sheet->getStyle($headerRange)->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF'],
                        'size' => 12
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '4472C4']
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => '000000']
                        ]
                    ]
                ]);

                // Style data rows
                $dataRange = 'A2:H' . (count($this->data) + 1);
                $sheet->getStyle($dataRange)->applyFromArray([
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'CCCCCC']
                        ]
                    ]
                ]);

                // Style quantity columns (D, E, F, G) with number format
                $quantityColumns = ['D', 'E', 'F', 'G'];
                foreach ($quantityColumns as $column) {
                    $sheet->getStyle($column . '2:' . $column . (count($this->data) + 1))
                          ->getNumberFormat()
                          ->setFormatCode('#,##0');
                }

                // Add total row
                $totalRow = count($this->data) + 3;
                $sheet->setCellValue('A' . $totalRow, 'TOTAL');
                $sheet->setCellValue('D' . $totalRow, '=SUM(D2:D' . (count($this->data) + 1) . ')');
                $sheet->setCellValue('E' . $totalRow, '=SUM(E2:E' . (count($this->data) + 1) . ')');
                $sheet->setCellValue('F' . $totalRow, '=SUM(F2:F' . (count($this->data) + 1) . ')');
                $sheet->setCellValue('G' . $totalRow, '=SUM(G2:G' . (count($this->data) + 1) . ')');

                // Style total row
                $totalRange = 'A' . $totalRow . ':H' . $totalRow;
                $sheet->getStyle($totalRange)->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF']
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '70AD47']
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => '000000']
                        ]
                    ]
                ]);

                // Add summary information
                $summaryRow = $totalRow + 2;
                $sheet->setCellValue('A' . $summaryRow, 'Résumé:');
                $sheet->setCellValue('B' . $summaryRow, 'Données groupées par Client, Produit et Commande');
                $sheet->setCellValue('A' . ($summaryRow + 1), 'Colonnes exclues:');
                $sheet->setCellValue('B' . ($summaryRow + 1), 'N° Palette, Commentaire');
                
                // Add date information
                if ($this->dateFilter) {
                    $sheet->setCellValue('A' . ($summaryRow + 2), 'Filtre date:');
                    $sheet->setCellValue('B' . ($summaryRow + 2), \Carbon\Carbon::parse($this->dateFilter)->format('d/m/Y'));
                } elseif ($this->dateInfo) {
                    $sheet->setCellValue('A' . ($summaryRow + 2), 'Période:');
                    $sheet->setCellValue('B' . ($summaryRow + 2), $this->dateInfo['min_date'] . ' - ' . $this->dateInfo['max_date']);
                }
                
                $sheet->setCellValue('A' . ($summaryRow + 3), 'Généré le:');
                $sheet->setCellValue('B' . ($summaryRow + 3), now()->format('d/m/Y H:i:s'));

                // Style summary
                $summaryEndRow = $this->dateFilter ? $summaryRow + 3 : $summaryRow + 3;
                $summaryRange = 'A' . $summaryRow . ':B' . $summaryEndRow;
                $sheet->getStyle($summaryRange)->applyFromArray([
                    'font' => [
                        'size' => 10,
                        'italic' => true
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'F2F2F2']
                    ]
                ]);
            }
        ];
    }
}
