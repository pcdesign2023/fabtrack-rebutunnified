<?php

namespace App\Imports;

use App\Models\FabOrder;
use App\Models\Product;
use App\Models\Client;
use App\Models\Chaine;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Carbon\Carbon;

class FabOrdersImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        $importedCount = 0;
        $errors = [];

        foreach ($rows as $index => $row) {
            try {
                // Skip empty rows
                if (empty($row['of']) && empty($row['reference'])) {
                    continue;
                }

                // Normalize keys and handle different possible column names
                $normalizedRow = $this->normalizeRow($row);

                // Validate required fields
                $validator = Validator::make($normalizedRow, [
                    'of' => 'required|string|unique:fab_orders,OFID',
                    'reference' => 'required|string',
                    'chaine' => 'required',
                    'commande' => 'required|string',
                    'client' => 'required|string',
                ]);

                if ($validator->fails()) {
                    $errors[] = "Row " . ($index + 2) . ": " . implode(', ', $validator->errors()->all());
                    continue;
                }

                // Lookup related models
                $product = Product::where('ref_id', $normalizedRow['reference'])->first();
                $client = Client::where('name', $normalizedRow['client'])->first();
                $chaine = Chaine::where('Num_chaine', (string) $normalizedRow['chaine'])->first();

                // Check for missing relations
                if (!$product) {
                    $errors[] = "Row " . ($index + 2) . ": Product with reference '{$normalizedRow['reference']}' not found";
                    continue;
                }

                if (!$client) {
                    $errors[] = "Row " . ($index + 2) . ": Client '{$normalizedRow['client']}' not found";
                    continue;
                }

                if (!$chaine) {
                    $errors[] = "Row " . ($index + 2) . ": Chaine '{$normalizedRow['chaine']}' not found";
                    continue;
                }

                // Parse quantities - handle comma-separated numbers
                $pfQty = $this->parseQuantity($normalizedRow['pf_qte'] ?? 0);
                $setQty = $this->parseQuantity($normalizedRow['set_qte'] ?? 0);
                $tesQty = $this->parseQuantity($normalizedRow['tes_qte'] ?? 0);

                // Convert Excel date
                $dateFabrication = $this->parseDate($normalizedRow['date_planif'] ?? null);

                // Create the record
                FabOrder::create([
                    'OFID' => $normalizedRow['of'],
                    'Prod_ID' => $product->id,
                    'prod_ref' => $normalizedRow['reference'],
                    'prod_name' => $product->product_name,
                    'chaineID' => $chaine->id,
                    'client_id' => $client->id,
                    'saleOrderId' => $normalizedRow['commande'],
                    'Lot_Set' => $normalizedRow['lot'] ?? null,
                    'Pf_Qty' => $pfQty,
                    'Set_qty' => $setQty,
                    'Tester_qty' => $tesQty,
                    'Sf_Qty' => 0, // Default value if not in Excel
                    'instruction' => $client->instruction ?? null,
                    'comment' => $normalizedRow['commentaire'] ?? null,
                    'date_fabrication' => $dateFabrication,
                    'Statut_of' => 'Planifié', // Default status
                ]);

                $importedCount++;

                Log::info('Successfully imported FabOrder', [
                    'OFID' => $normalizedRow['of'],
                    'Reference' => $normalizedRow['reference'],
                    'Row' => $index + 2
                ]);

            } catch (\Exception $e) {
                $errors[] = "Row " . ($index + 2) . ": " . $e->getMessage();
                Log::error('Import error on row ' . ($index + 2), [
                    'error' => $e->getMessage(),
                    'row' => $row->toArray()
                ]);
            }
        }

        // Store import results in session
        session([
            'import_results' => [
                'imported' => $importedCount,
                'errors' => $errors,
                'total_rows' => $rows->count()
            ]
        ]);

        Log::info('Import completed', [
            'imported' => $importedCount,
            'errors' => count($errors),
            'total_rows' => $rows->count()
        ]);
    }

    private function normalizeRow($row)
    {
        $normalized = [];
        
        // Map possible column names to our expected keys
        $columnMappings = [
            'of' => ['of', 'OF', 'ordre de fabrication'],
            'reference' => ['reference', 'Reference', 'ref_id'],
            'chaine' => ['chaine', 'Chaine', 'chain'],
            'commande' => ['commande', 'Commande', 'order'],
            'client' => ['client', 'Client'],
            'date_planif' => ['date_planif', 'Date-Planif', 'date_planification'],
            'pf_qte' => ['pf_qte', 'PF-QTE', 'pf_quantity'],
            'set_qte' => ['set_qte', 'SET-QTE', 'set_quantity'],
            'tes_qte' => ['tes_qte', 'TES-Qte', 'tes_quantity'],
            'lot' => ['lot', 'Lot'],
            'commentaire' => ['commentaire', 'Commentaire', 'comment']
        ];

        foreach ($columnMappings as $key => $possibleNames) {
            foreach ($possibleNames as $name) {
                if (isset($row[$name])) {
                    $normalized[$key] = $row[$name];
                    break;
                }
            }
        }

        return $normalized;
    }

    private function parseQuantity($value)
    {
        if (empty($value)) {
            return 0;
        }

        // Handle comma-separated numbers (e.g., "96,00" -> 96)
        if (is_string($value)) {
            $value = str_replace(',', '.', $value);
        }

        return (float) $value;
    }

    private function parseDate($value)
    {
        if (empty($value)) {
            return null;
        }

        try {
            // Try to parse as Excel numeric date first
            if (is_numeric($value)) {
                $carbonDate = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject(floatval($value));
                return \Carbon\Carbon::instance($carbonDate)->format('Y-m-d H:i:s');
            }
            
            // Try different date formats
            $formats = ['d/m/Y', 'Y-m-d', 'd-m-Y', 'm/d/Y'];
            foreach ($formats as $format) {
                try {
                    return \Carbon\Carbon::createFromFormat($format, $value)->format('Y-m-d H:i:s');
                } catch (\Exception $e) {
                    continue;
                }
            }
            
            return null;
        } catch (\Exception $e) {
            Log::warning('Date parsing failed', ['value' => $value, 'error' => $e->getMessage()]);
            return null;
        }
    }
}
