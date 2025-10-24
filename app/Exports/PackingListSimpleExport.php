<?php

declare(strict_types=1);

namespace App\Exports;

use App\Models\PackingList;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
/* … keep the rest of your use-statements … */

class PackingListSimpleExport implements FromArray, WithHeadings, WithTitle, WithEvents
{
    protected PackingList $packingList;

    public function __construct(PackingList $packingList)
    {
        $this->packingList = $packingList;
    }

    /* ---------------------------------------------------------------------------------
     | 1.  HEADINGS
     |----------------------------------------------------------------------------------
     | WithHeadings should only return the second header line – the one Excel will treat
     | as the "real" table header.  The first header line (the group labels you see in
     | row 10 of the screenshot) is built later in the AfterSheet event.
     */
    public function headings(): array
    {
        //return ['PAL N°', 'PAL KGS', 'DESIGNATION', 'DESIGNATION', 'QUANTITY', 'NBR BOXES', 'BOXES', 'X', 'NBR PIECES', 'PIECES'];
        return [];
    }
    
 
    /* ---------------------------------------------------------------------------------
     | 2.  AFTER-SHEET EVENT
     |--------------------------------------------------------------------------------*/
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet;
                $rowHeaderTop = 10;        // first header line  (group titles)
                $rowHeaderBot = $rowHeaderTop + 1;   // second header line (sub-titles)

                /* ---------------- A) TOP-OF-PAGE TITLES ---------------- */
                // BIG "PACKING LIST"
                // Titre PACKING LIST (ligne 2)
                $sheet->mergeCells('E2:K2')->setCellValue('E2', 'PACKING LIST');
                $style = $sheet->getStyle('E2');
                $style->getFont()
                    ->setName('Arial Black')
                    ->setSize(28)
                    ->setBold(true)
                    ->getColor()->setRGB('808080'); // Gris
                $style->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Alignement centré
                $style->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // "CONTAINER : H.C"  (value in red)
                $sheet->setCellValue('D4', 'CONTAINER :');
                $sheet->setCellValue('E4', $this->packingList->container);
                $sheet->getStyle('D4')->getFont()->setBold(true);

                $sheet->getStyle('E4')->getFont()->getColor()->setRGB('FF0000');

                // Sub-titles
                $sheet->mergeCells('E5:K5')->setCellValue('E5', 'PACKING LIST AVANT CHARGEMENT');
                $sheet->getStyle('E5')->getFont()->setBold(true);

                $sheet->mergeCells('E6:K6')->setCellValue('E6', 'PROFORMA N° : ' . $this->packingList->proforma);
                $sheet->getStyle('E6')->getFont()->setBold(true);

                $sheet->mergeCells('I8:K8')->setCellValue('I8', 'DATE: ' . $this->packingList->date?->format('d/m/Y'));
                $sheet->getStyle('I8')->getFont()->setBold(true);

                // Client / palette reference
                $sheet->mergeCells('A5:C5')
                      ->setCellValue('A5', ($this->packingList->client ?? ''));
                $sheet->getStyle('A5')->getFont()->setBold(true);
            

                /* ---------------- B) TABLE HEADER LINES ---------------- */
                // First we insert an extra line so Excel places the headings returned
                // by headings() on row 11 (i.e. $rowHeaderBot).
                $sheet->insertNewRowBefore($rowHeaderTop, 1);

                 // Group heading "CONDITIONNEMENT" - décalé vers la droite
                $sheet->mergeCells("F{$rowHeaderTop}:J{$rowHeaderTop}")
                ->setCellValue("F{$rowHeaderTop}", "CONDITIONNEMENT");

                // Merge vertical headers so they span two rows
                foreach (['A','B'] as $col) {
                    $sheet->mergeCells("{$col}{$rowHeaderTop}:{$col}{$rowHeaderBot}");
                }

                // DESIGNATION prend maintenant les colonnes C et D
                $sheet->mergeCells("C{$rowHeaderTop}:D{$rowHeaderTop}")
                      ->setCellValue("C{$rowHeaderTop}", "DESIGNATION");
                $sheet->mergeCells("C{$rowHeaderBot}:D{$rowHeaderBot}");

                // QUANTITY est maintenant en colonne E
                $sheet->mergeCells("E{$rowHeaderTop}:E{$rowHeaderBot}")
                      ->setCellValue("E{$rowHeaderTop}", "QUANTITY");

                // Make "PAL" & "KGS" display on two lines -> wrap text
                $sheet->setCellValue("A{$rowHeaderTop}", "PAL\nN°")
                      ->setCellValue("B{$rowHeaderTop}", "PAL\nKGS");
                $sheet->getStyle("A{$rowHeaderTop}:B{$rowHeaderTop}")
                      ->getFont()->getColor()->setRGB('FF0000');      // red text
                $sheet->getStyle("A{$rowHeaderTop}:B{$rowHeaderBot}")
                      ->getAlignment()->setWrapText(true);

                // Style pour DESIGNATION et QUANTITY
                $sheet->getStyle("C{$rowHeaderTop}:E{$rowHeaderTop}")->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => '000000']
                    ],
                    'alignment' => [
                         'horizontal' => Alignment::HORIZONTAL_LEFT,
                        'vertical'   => Alignment::VERTICAL_CENTER,
                        'wrapText'   => true
                    ]
                ]);

                // Style général pour tous les headers
                $sheet->getStyle("A{$rowHeaderTop}:J{$rowHeaderBot}")->applyFromArray([
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical'   => Alignment::VERTICAL_CENTER,
                    ],
                    'font' => ['bold' => true],
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                        'top' => ['borderStyle' => Border::BORDER_MEDIUM]
                    ]
                ]);

                // Supprimer la bordure verticale entre C et D pour DESIGNATION
                $sheet->getStyle("C{$rowHeaderTop}:C{$rowHeaderBot}")->getBorders()->getRight()->setBorderStyle(Border::BORDER_NONE);
                $sheet->getStyle("D{$rowHeaderTop}:D{$rowHeaderBot}")->getBorders()->getLeft()->setBorderStyle(Border::BORDER_NONE);

                /* ---------------- C) DATA RANGE STYLING ---------------- */
                // Get the actual data rows with empty lines between palette groups
                $dataRows = $this->getDataRowsWithEmptyLines();
                $firstDataRow = $rowHeaderBot + 1;
                $lastDataRow  = $firstDataRow + count($dataRows) - 1;

                if ($lastDataRow >= $firstDataRow) {
                    // Apply general styling to all data cells
                    $sheet->getStyle("A{$firstDataRow}:J{$lastDataRow}")
                          ->applyFromArray([
                              'alignment' => [
                                  'horizontal' => Alignment::HORIZONTAL_CENTER,
                                  'vertical'   => Alignment::VERTICAL_CENTER,
                              ],
                              'borders' => [
                                  'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                              ],
                          ]);
                    
                    // Override alignment for DESIGNATION columns (C and D) to be left-aligned
                    $sheet->getStyle("C{$firstDataRow}:D{$lastDataRow}")
                          ->getAlignment()
                          ->setHorizontal(Alignment::HORIZONTAL_LEFT);
                    
                    // Supprimer la bordure verticale entre C et D dans les données
                    for ($row = $firstDataRow; $row <= $lastDataRow; $row++) {
                        $sheet->getStyle("C{$row}")->getBorders()->getRight()->setBorderStyle(Border::BORDER_NONE);
                        $sheet->getStyle("D{$row}")->getBorders()->getLeft()->setBorderStyle(Border::BORDER_NONE);
                    }
                }

                // Fusionner les cellules de PAL N° et PAL KGS pour les valeurs répétées
                $currentPal = null;
                $startRow = $firstDataRow;

                for ($row = $firstDataRow; $row <= $lastDataRow + 1; $row++) {
                    $palValue = $sheet->getCell("A{$row}")->getValue();

                    if ($palValue !== $currentPal) {
                        if ($row - 1 > $startRow) {
                            $sheet->mergeCells("A{$startRow}:A" . ($row - 1));
                        }

                        $currentPal = $palValue;
                        $startRow = $row;
                    }
                }

                
                /* ---------------- E) SUMMARY  BLOCK  ---------------- */
                $summaryRow      = $lastDataRow + 2;
                $items           = $this->packingList->items;

                $totalPieces      = $items->sum('quantity');
                $totalBoxes       = $items->sum('boxes');
                $totalPallets = $items->whereNotNull('pal_no')->where('pal_no', '!=', 0)->unique('pal_no')->count();

                $totalNetWeight   = $items->sum('pal_kgs');
                $totalGrossWeight = $totalNetWeight;

                // Ligne 1 : TOTAL NET WEIGHT
                $sheet->mergeCells("A{$summaryRow}:C{$summaryRow}")
                    ->setCellValue("A{$summaryRow}", 'TOTAL NET WEIGHT');
                $sheet->setCellValue("E{$summaryRow}", 'KGS');
                $sheet->mergeCells("F{$summaryRow}:I{$summaryRow}")
                    ->setCellValue("F{$summaryRow}", 'TOTAL NUMBER OF PIECES');
                $sheet->setCellValue("J{$summaryRow}", $totalPieces);

                // Ligne 2 : TOTAL GROSS WEIGHT
                $row = $summaryRow + 1;

                $sheet->mergeCells("A{$row}:C{$row}")
                    ->setCellValue("A{$row}", 'TOTAL GROSS WEIGHT');

                $sheet->setCellValue("E{$row}", '');

                $sheet->mergeCells("F{$row}:I{$row}")
                    ->setCellValue("F{$row}", 'TOTAL NUMBER OF BOXES');

                $sheet->setCellValue("J{$row}", $totalBoxes);

                // Ligne 3 : CONTAINER
                $row = $summaryRow + 2;

                $sheet->mergeCells("A{$row}:C{$row}")
                    ->setCellValue("A{$row}", 'CONTAINER');

                $sheet->setCellValue("E{$row}", '');

                $sheet->mergeCells("F{$row}:I{$row}")
                    ->setCellValue("F{$row}", 'TOTAL NUMBER OF PALLETS');

                $sheet->setCellValue("J{$row}", $totalPallets);

                // Style du bloc summary
                $sheet->getStyle("A{$summaryRow}:J" . ($summaryRow+2))->applyFromArray([
                    'font' => ['bold' => true],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical'   => Alignment::VERTICAL_CENTER,
                    ],
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                    ],
                ]);

                /* ---------------- F) WEIGHT SETS BLOCK ---------------- */
                $weightSetsRow = $summaryRow + 4; // Start after summary block with some space
                
                // Check if there are weight sets to display
                if ($this->packingList->weightSets && $this->packingList->weightSets->count() > 0) {
                    // Weight Sets title
                    $sheet->mergeCells("A{$weightSetsRow}:J{$weightSetsRow}")
                        ->setCellValue("A{$weightSetsRow}", 'WEIGHT SETS / Value');
                    
                    // Style the title
                    $sheet->getStyle("A{$weightSetsRow}:J{$weightSetsRow}")->applyFromArray([
                        'font' => [
                            'size' => 12,
                            'bold' => true,
                        ],
                        'alignment' => [
                            'horizontal' => Alignment::HORIZONTAL_CENTER,
                            'vertical' => Alignment::VERTICAL_CENTER,
                        ],
                    ]);
                    
                    // Weight Sets table headers
                    $headerRow = $weightSetsRow + 1;
                    $sheet->setCellValue("A{$headerRow}", 'Item');
                    $sheet->setCellValue("B{$headerRow}", 'Qty');
                    $sheet->setCellValue("C{$headerRow}", 'Total Weight (kg)');
                    $sheet->setCellValue("D{$headerRow}", 'Total Value (€)');
                    
                    // Style headers
                    $sheet->getStyle("A{$headerRow}:D{$headerRow}")->applyFromArray([
                        'font' => ['bold' => true],
                        'alignment' => [
                            'horizontal' => Alignment::HORIZONTAL_CENTER,
                            'vertical' => Alignment::VERTICAL_CENTER,
                        ],
                        'borders' => [
                            'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                        ],
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => 'F8F9FA'],
                        ],
                    ]);
                    
                    // Weight Sets data rows
                    $dataRow = $headerRow + 1;
                    foreach ($this->packingList->weightSets as $weightSet) {
                        $sheet->setCellValue("A{$dataRow}", $weightSet->Item);
                        $sheet->setCellValue("B{$dataRow}", $weightSet->Qty);
                        $sheet->setCellValue("C{$dataRow}", number_format($weightSet->Total_weight, 3));
                        $sheet->setCellValue("D{$dataRow}", number_format($weightSet->Total_Value, 2));
                        
                        // Style data row
                        $sheet->getStyle("A{$dataRow}:D{$dataRow}")->applyFromArray([
                            'alignment' => [
                                'horizontal' => Alignment::HORIZONTAL_CENTER,
                                'vertical' => Alignment::VERTICAL_CENTER,
                            ],
                            'borders' => [
                                'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                            ],
                        ]);
                        
                        $dataRow++;
                    }
                }

                /* ---------------- D) GENERAL CLEAN-UP ---------------- */
                foreach (range('A', 'K') as $col) {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }

                $currentPalNo = null;
                $startRow = $firstDataRow;

                for ($row = $firstDataRow; $row <= $lastDataRow + 1; $row++) {
                    $rawPal = $sheet->getCell("A{$row}")->getValue();

                    if ($rawPal !== null && $rawPal !== '') {
                        $palValue = $rawPal;
                    }

                    if (!isset($palValue) || $palValue !== $currentPalNo || $row === $lastDataRow + 1) {
                        if ($currentPalNo !== null && $row - 1 >= $startRow) {
                            for ($r = $startRow; $r <= $row - 1; $r++) {
                                if (empty($sheet->getCell("A{$r}")->getValue()) && empty($sheet->getCell("C{$r}")->getValue())) {
                                    continue;
                                }

                                $top = ($r === $startRow) ? Border::BORDER_THIN : Border::BORDER_NONE;
                                $bottom = ($r === $row - 1) ? Border::BORDER_THIN : Border::BORDER_NONE;

                                foreach (range('A', 'J') as $col) {
                                    $sheet->getStyle("{$col}{$r}")->getBorders()->applyFromArray([
                                        'top'    => ['borderStyle' => $top],
                                        'bottom' => ['borderStyle' => $bottom],
                                        'left'   => ['borderStyle' => Border::BORDER_THIN],
                                        'right'  => ['borderStyle' => Border::BORDER_THIN],
                                    ]);
                                }
                                
                                // Supprimer la bordure verticale entre C et D
                                $sheet->getStyle("C{$r}")->getBorders()->getRight()->setBorderStyle(Border::BORDER_NONE);
                                $sheet->getStyle("D{$r}")->getBorders()->getLeft()->setBorderStyle(Border::BORDER_NONE);
                            }
                        }

                        $currentPalNo = $palValue ?? null;
                        $startRow = $row;
                    }
                }
            },
        ];
    }

    /**
     * Generate data rows with empty lines between different palette groups
     */
    private function getDataRowsWithEmptyLines(): array
    {
        $sortedItems = $this->packingList->items
            ->sortBy('order')
            ->sortBy('pal_no')
            ->values();

        $dataRows = [];
        $previousPalNo = null;
        $vracRows = [];

        foreach ($sortedItems as $item) {
            $currentPalNo = $item->pal_no;
            
            if ($currentPalNo == 0) {
                $vracRows[] = [
                    'Vrac',         // PAL N° (A)
                    $item->pal_kgs ?? '', // PAL KGS (B)
                    $item->designation ?? '', // DESIGNATION (C)
                    '', // DESIGNATION continue (D)
                    $item->quantity ?? '',   // QUANTITY (E)
                    $item->boxes ?? '',  // NBR BOXES (F)
                    'BOXES',           // BOXES (G)
                    'X',                // X (H)
                    $item->pieces ?? '', // NBR PIECES (I)
                    'PIECES'            // PIECES (J)
                ];
                continue;
            }

            if ($previousPalNo !== null && $currentPalNo !== $previousPalNo) {
                $dataRows[] = ['','','','','','','','','',''];
            }

            $designation = trim($item->designation ?? '');

            $boxesLabel  = $designation !== '' ? ' BOXES'  : '';
            $piecesLabel = $designation !== '' ? ' PIECES' : '';
            $xLabel      = $designation !== '' ? 'X'       : '';
            
            $dataRows[] = [
                $item->pal_no ?? '',   // PAL N° (A)
                $item->pal_kgs ?? '',   // PAL KGS (B)
                $designation,              // DESIGNATION (C)
                '',                        // DESIGNATION continue (D) - vide pour l'instant
                $item->quantity ?? '',   // QUANTITY (E)
                $item->boxes ?? '',   // NBR BOXES (F)
                $boxesLabel,               // BOXES (G)
                $xLabel,                   // X (H)
                $item->pieces ?? '',   // NBR PIECES (I)
                $piecesLabel               // PIECES (J)
            ];

            $previousPalNo = $currentPalNo;
        }

        $dataRows = array_merge($dataRows, $vracRows);

        return $dataRows;
    }

    public function array(): array
    {
        // Add empty rows for the header information - maintenant avec 10 colonnes
        $headerRows = array_fill(0, 10, ['','','','','','','','','','']);
        
        $dataRows = $this->getDataRowsWithEmptyLines();

        return array_merge($headerRows, $dataRows);
    }

    public function title(): string
    {
        return 'Packing List';
    }
}