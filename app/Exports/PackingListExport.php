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
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;

/* … keep the rest of your use-statements … */

class PackingListExport implements FromArray, WithHeadings, WithTitle, WithEvents, WithColumnWidths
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
                $style->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                // Alignement centré
                $style->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // "CONTAINER : H.C"  (value in red)
                //$sheet->setCellValue('D4', 'CONTAINER :');
                //$sheet->setCellValue('E4', $this->packingList->container);
                $sheet->setCellValue('D4', '');
                $sheet->setCellValue('E4', '');
                $sheet->getStyle('D4')->getFont()->setBold(true);

                $sheet->getStyle('E4')->getFont()->getColor()->setRGB('FF0000');

                // Sub-titles
                //$sheet->mergeCells('E5:K5')->setCellValue('E5', 'PACKING LIST AVANT CHARGEMENT');
                //$sheet->getStyle('E5')->getFont()->setBold(true);

                $sheet->mergeCells('G8:I8')->setCellValue('G8', 'PROFORMA N° : ' . $this->packingList->proforma);
                $sheet->getStyle('G8')->getFont()->setBold(true);

                $sheet->mergeCells('G9:H9')->setCellValue('G9', 'DATE: ' . $this->packingList->date?->format('d/m/Y'));
                $sheet->getStyle('G9')->getFont()->setBold(true);

                /* ---------------- B) ADD COMPANY LOGO ---------------- */
                $this->addCompanyLogo($sheet);

                // Client / delivery address reference
                $sheet->mergeCells('A4:b4')
                      ->setCellValue('A4', ('Delivery Address:'));
                $sheet->getStyle('A4')->getFont()->setBold(true);
                // Client / Invoicing Address reference
                $sheet->mergeCells('G4:H4')
                      ->setCellValue('G4', ('Invoicing Address:'));
                $sheet->getStyle('G4')->getFont()->setBold(true);
                // SET INVOICING ADRESS MANUALLY 
                $sheet->mergeCells('G5:I7')
                ->setCellValue('G5', ($this->packingList->clientModel->delivery_address ?? ''));
            $sheet->getStyle('G5')
                ->getFont()->setBold(true);
            $sheet->getStyle('G5')
                ->getAlignment()->setWrapText(true);
/////////////

               /* $sheet->mergeCells('A5:C5')
                      ->setCellValue('A5', ($this->packingList->client ?? ''));
                $sheet->getStyle('A5')->getFont()->setBold(true);*/
            // ClientAdresse
            $sheet->mergeCells('A5:C7')
                ->setCellValue('A5', ($this->packingList->clientModel->delivery_address ?? ''));
            $sheet->getStyle('A5')
                ->getFont()->setBold(true);
            $sheet->getStyle('A5')
                ->getAlignment()->setWrapText(true);

                /* ---------------- B) TABLE HEADER LINES ---------------- */
                // First we insert an extra line so Excel places the headings returned
                // by headings() on row 11 (i.e. $rowHeaderBot).
                $sheet->insertNewRowBefore($rowHeaderTop, 1);

                // Set all column headers - single row spanning both rows
                // PAL N° (A)
                $sheet->mergeCells("A{$rowHeaderTop}:A{$rowHeaderBot}")
                      ->setCellValue("A{$rowHeaderTop}", "PAL N°");
                
                // REFERENCES (B)
                $sheet->mergeCells("B{$rowHeaderTop}:B{$rowHeaderBot}")
                      ->setCellValue("B{$rowHeaderTop}", "REFERENCES");
                
                // DESIGNATION (C-D merged, spanning both header rows)
                $sheet->mergeCells("C10:D11")
                      ->setCellValue("C10", "DESIGNATION");
                
                // QTY/PCS (E)
                $sheet->mergeCells("E{$rowHeaderTop}:E{$rowHeaderBot}")
                      ->setCellValue("E{$rowHeaderTop}", "QTY/PCS");
                
                // QTY BOXES (F)
                $sheet->mergeCells("F{$rowHeaderTop}:F{$rowHeaderBot}")
                      ->setCellValue("F{$rowHeaderTop}", "QTY BOXES");
                
                // PC/B (G)
                $sheet->mergeCells("G{$rowHeaderTop}:G{$rowHeaderBot}")
                      ->setCellValue("G{$rowHeaderTop}", "PC/B");
                
                // BATCH N° (H)
                $sheet->mergeCells("H{$rowHeaderTop}:H{$rowHeaderBot}")
                      ->setCellValue("H{$rowHeaderTop}", "BATCH N°");
                
                // MANUFACTURING DATE (I)
                $sheet->mergeCells("I{$rowHeaderTop}:I{$rowHeaderBot}")
                      ->setCellValue("I{$rowHeaderTop}", "MANUFACTURING DATE");
                
                // EXPIRY DATE (J)
                $sheet->mergeCells("J{$rowHeaderTop}:J{$rowHeaderBot}")
                      ->setCellValue("J{$rowHeaderTop}", "EXPIRY DATE");

                // Apply wrap text to headers that need it
                $sheet->getStyle("I{$rowHeaderTop}")->getAlignment()->setWrapText(true);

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
                
                // Left align DESIGNATION columns
                $sheet->getStyle("C{$rowHeaderTop}:D{$rowHeaderTop}")->getAlignment()
                      ->setHorizontal(Alignment::HORIZONTAL_LEFT);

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
                    
                    // Supprimer la bordure verticale entre C et D dans les données (merged designation)
                    for ($row = $firstDataRow; $row <= $lastDataRow; $row++) {
                        $sheet->getStyle("C{$row}")->getBorders()->getRight()->setBorderStyle(Border::BORDER_NONE);
                        $sheet->getStyle("D{$row}")->getBorders()->getLeft()->setBorderStyle(Border::BORDER_NONE);
                    }
                }

                // Fusionner les cellules de PAL N° pour les valeurs répétées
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

                // Fusionner les cellules C et D pour la designation (merged designation)
                for ($row = $firstDataRow; $row <= $lastDataRow; $row++) {
                    $designationValue = $sheet->getCell("C{$row}")->getValue();
                    if (!empty($designationValue)) {
                        $sheet->mergeCells("C{$row}:D{$row}");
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
                $sheet->mergeCells("A{$summaryRow}:B{$summaryRow}")
                    ->setCellValue("A{$summaryRow}", 'TOTAL NET WEIGHT');
                $sheet->setCellValue("D{$summaryRow}", 'KGS');
                $sheet->mergeCells("E{$summaryRow}:I{$summaryRow}")
                    ->setCellValue("E{$summaryRow}", 'TOTAL NUMBER OF PIECES');
                $sheet->setCellValue("J{$summaryRow}", $totalPieces);

                // Ligne 2 : TOTAL GROSS WEIGHT
                $row = $summaryRow + 1;

                $sheet->mergeCells("A{$row}:B{$row}")
                    ->setCellValue("A{$row}", 'TOTAL GROSS WEIGHT');

                $sheet->setCellValue("D{$row}", '');

                $sheet->mergeCells("E{$row}:I{$row}")
                    ->setCellValue("E{$row}", 'TOTAL NUMBER OF BOXES');

                $sheet->setCellValue("J{$row}", $totalBoxes);

                // Ligne 3 : CONTAINER
                $row = $summaryRow + 2;

                $sheet->mergeCells("A{$row}:B{$row}")
                    ->setCellValue("A{$row}", 'CONTAINER');

                $sheet->setCellValue("D{$row}", '');

                $sheet->mergeCells("E{$row}:I{$row}")
                    ->setCellValue("E{$row}", 'TOTAL NUMBER OF PALLETS');

                $sheet->setCellValue("J{$row}", $totalPallets);

                // Ligne 4 : NAVALOCK
                $row = $summaryRow + 3;

                $sheet->mergeCells("A{$row}:B{$row}")
                    ->setCellValue("A{$row}", 'NAVALOCK');

                $sheet->setCellValue("D{$row}", '');

                $sheet->mergeCells("E{$row}:I{$row}")
                    ->setCellValue("E{$row}", '');

                $sheet->setCellValue("J{$row}", '');

                // Style du bloc summary
                $sheet->getStyle("A{$summaryRow}:J" . ($summaryRow+3))->applyFromArray([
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
                $weightSetsRow = $summaryRow + 5; // Start after summary block
                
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
                    $sheet->mergeCells("A{$weightSetsRow}:J{$weightSetsRow}")->setCellValue("A{$headerRow}", 'Item');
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
                    
                    // Update footer row position
                    $footerRow = $dataRow + 2; // Add space after weight sets table
                } else {
                    // No weight sets, keep original footer position
                    $footerRow = $summaryRow + 5;
                }

                /* ---------------- G) FOOTER BLOCK ---------------- */
                
                // Company information footer
                $sheet->mergeCells("A{$footerRow}:J" . ($footerRow + 2))
                    ->setCellValue("A{$footerRow}", 
                        "P.C. DESIGN S.A.R.L WITH CAPITAL OF 100.000 DH . R.C TANGER N°18 975 . I.F 4905798 . PATENTE N° 50279367 . I.C.E 00006601000040\n" .
                        "ILOT N° 1 - LOT N° 15, TANGER FREE ZONE, PO 90100, MOROCCO\n" .
                        "Tel : 00212 539 39 37 52 . Email: info@pcdesignperfumes.com"
                    );
                
                // Style the footer
                $sheet->getStyle("A{$footerRow}:J" . ($footerRow + 2))->applyFromArray([
                    'font' => [
                        'size' => 10,
                        'bold' => false,
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical'   => Alignment::VERTICAL_CENTER,
                        'wrapText'   => true,
                    ],
                ]);

                /* ---------------- D) GENERAL CLEAN-UP ---------------- */
                // Column widths are now handled by the WithColumnWidths interface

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
                                
                                // Supprimer la bordure verticale entre C et D (merged designation)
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
                // Get ref_id from products table using designation
                $refId = '';
                if ($item->designation) {
                    $product = \App\Models\Product::where('product_name', $item->designation)->first();
                    $refId = $product->ref_id ?? '';
                }
                
                $vracRows[] = [
                    'Vrac',                        // PAL N° (A)
                    $refId,                        // REFERENCES (B) - from products.ref_id
                    $item->designation ?? '',      // DESIGNATION (C) - merged with D
                    '',                            // Empty for merged designation (D)
                    $item->quantity ?? '',         // QTY/PCS (E)
                    $item->boxes ?? '',            // QTY BOXES (F)
                    $item->pieces ?? '',           // PC/B (G)
                    '',                            // BATCH N° (H)
                    '',                            // MANUFACTURING DATE (I)
                    ''                             // EXPIRY DATE (J)
                ];
                continue;
            }

            if ($previousPalNo !== null && $currentPalNo !== $previousPalNo) {
                $dataRows[] = ['','','','','','','','','',''];
            }

            $designation = trim($item->designation ?? '');
            
            // Get ref_id from products table using designation
            $refId = '';
            if ($designation) {
                $product = \App\Models\Product::where('product_name', $designation)->first();
                $refId = $product->ref_id ?? '';
            }
            
            $dataRows[] = [
                $item->pal_no ?? '',               // PAL N° (A)
                $refId,                            // REFERENCES (B) - from products.ref_id
                $designation,                      // DESIGNATION (C) - merged with D
                '',                                // Empty for merged designation (D)
                $item->quantity ?? '',             // QTY/PCS (E)
                $item->boxes ?? '',                // QTY BOXES (F)
                $item->pieces ?? '',               // PC/B (G)
                '',                                // BATCH N° (H)
                '',                                // MANUFACTURING DATE (I)
                ''                                 // EXPIRY DATE (J)
            ];

            $previousPalNo = $currentPalNo;
        }

        $dataRows = array_merge($dataRows, $vracRows);

        return $dataRows;
    }

    public function array(): array
    {
        // Add empty rows for the header information - maintenant avec 9 colonnes
        $headerRows = array_fill(0, 10, ['','','','','','','','','']);
        
        $dataRows = $this->getDataRowsWithEmptyLines();

        return array_merge($headerRows, $dataRows);
    }

    public function title(): string
    {
        return 'Packing List';
    }

    /**
     * Set column widths for the Excel export
     */
    public function columnWidths(): array
    {
        // Calculate dynamic width for designation column based on data
        $designationWidth = $this->calculateDesignationWidth();
        
        return [
            'A' => 6,   // PAL N° - narrow for numbers
            'B' => 15,  // REFERENCES - medium width
            'C' => $designationWidth,  // DESIGNATION (first part) - dynamic width
            'D' => 15,  // DESIGNATION (second part) - fixed width for merged cells
            'E' => 10,  // QTY/PCS - medium for quantities
            'F' => 10,  // QTY BOXES - medium for box counts
            'G' => 8,   // PC/B - medium for pieces per box
            'H' => 12,  // BATCH N° - medium width
            'I' => 12,  // MANUFACTURING DATE - medium width
            'J' => 12,  // EXPIRY DATE - medium width
        ];
    }

    /**
     * Calculate optimal width for designation column based on data content
     */
    private function calculateDesignationWidth(): int
    {
        $maxLength = 0;
        $items = $this->packingList->items;
        
        // Find the longest designation text
        foreach ($items as $item) {
            if (!empty($item->designation)) {
                $length = strlen($item->designation);
                if ($length > $maxLength) {
                    $maxLength = $length;
                }
            }
        }
        
        // Set minimum width of 20 and maximum of 50
        // Add some padding (multiply by 1.2 for better readability)
        $calculatedWidth = max(20, min(50, (int)($maxLength * 1.2)));
        
        return $calculatedWidth;
    }

    /**
     * Add company logo to the Excel sheet
     */
    private function addCompanyLogo($sheet)
    {
        try {
            // Check if logo file exists in public directory
            $logoPath = public_path('images/excelheader.PNG');
            
            if (file_exists($logoPath)) {
                $drawing = new Drawing();
                $drawing->setName('Company Logo');
                $drawing->setDescription('Company Logo');
                $drawing->setPath($logoPath);
                $drawing->setHeight(150); // Adjust height as needed
                $drawing->setWidth(300); // Adjust width as needed
                $drawing->setCoordinates('A1'); // Top left corner
                $drawing->setOffsetX(5); // Small margin from edge
                $drawing->setOffsetY(5); // Small margin from edge
                $drawing->setWorksheet($sheet->getDelegate()); // Get the actual worksheet
            } else {
                // If logo doesn't exist, you can create a text-based logo or skip
                $sheet->setCellValue('A1', 'LOGO');
                $sheet->getStyle('A1')->getFont()
                    ->setBold(true)
                    ->setSize(16)
                    ->getColor()->setRGB('0066CC');
            }
        } catch (\Exception $e) {
            // Fallback: Add text-based logo
            $sheet->setCellValue('A1', 'LOGO');
            $sheet->getStyle('A1')->getFont()
                ->setBold(true)
                ->setSize(16)
                ->getColor()->setRGB('0066CC');
        }
    }
}