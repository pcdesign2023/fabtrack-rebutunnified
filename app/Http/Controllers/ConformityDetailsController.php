<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quality;
use App\Models\DefaultEntry;
use App\Models\ConformityDetail;
use App\Models\Anomaly;
use App\Models\Product;
use Yajra\DataTables\DataTables;

use Illuminate\Support\Facades\DB;

class ConformityDetailsController extends Controller
{
    /**
     * Display the conformity details index page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('conformity-details.index');
    }
    /**
     * Store multiple conformity details for a Quality record.
     */
     public function getData(Request $request)
{
    try {
        $query = ConformityDetail::query()
            ->select([
                'fab_orders.OFID',
                'fab_orders.saleOrderId as commande',
                'products.component_name as composant',
                'products.component_code as reference',
                'products.product_name as produit',  // Added this line
                'conformity_details.Qty_NC',
                'conformity_details.created_at'
            ])
            ->join('fab_orders', 'conformity_details.fk_OFID', '=', 'fab_orders.id')
            ->leftJoin('products', 'conformity_details.Component', '=', 'products.id');

        // Date range filter
        if ($request->has('start_date') && $request->input('start_date')) {
            $startDate = $request->input('start_date');
            $query->whereDate('conformity_details.created_at', '>=', $startDate);
        }
        
        if ($request->has('end_date') && $request->input('end_date')) {
            $endDate = $request->input('end_date');
            $query->whereDate('conformity_details.created_at', '<=', $endDate);
        }

        return DataTables::of($query)
            ->orderColumn('OFID', 'fab_orders.OFID $1')
            ->orderColumn('commande', 'fab_orders.saleOrderId $1')
            ->orderColumn('composant', 'products.component_name $1')
            ->orderColumn('reference', 'products.component_code $1')
            ->orderColumn('produit', 'products.product_name $1')  // Added this line
            ->orderColumn('Qty_NC', 'conformity_details.Qty_NC $1')
            ->filterColumn('OFID', function($query, $keyword) {
                $query->whereRaw("fab_orders.OFID like ?", ["%{$keyword}%"]);
            })
            ->filterColumn('commande', function($query, $keyword) {
                $query->whereRaw("fab_orders.saleOrderId like ?", ["%{$keyword}%"]);
            })
            ->filterColumn('composant', function($query, $keyword) {
                $query->whereRaw("products.component_name like ?", ["%{$keyword}%"]);
            })
            ->filterColumn('reference', function($query, $keyword) {
                $query->whereRaw("products.component_code like ?", ["%{$keyword}%"]);
            })
            ->filterColumn('produit', function($query, $keyword) {  // Added this line
                $query->whereRaw("products.product_name like ?", ["%{$keyword}%"]);
            })
            ->filterColumn('Qty_NC', function($query, $keyword) {
                $query->whereRaw("conformity_details.Qty_NC like ?", ["%{$keyword}%"]);
            })
            ->make(true);
    } catch (\Exception $e) {
        // Error handling...
    }
}
    public function store(Request $request)
    {
        // Debug logging
        \Log::info('Conformity Details Store - Starting method', [
            'request_data' => $request->all(),
            'user_id' => auth()->id(),
            'ip' => $request->ip()
        ]);

        try {
            // First validate the static fields
            $validator = \Validator::make($request->all(), [
                'OFID' => 'required|string',
                'fk_OFID' => 'required|integer',
                'total_NC' => 'required|integer|min:0',
                'type_product' => 'required|string|in:PF,Tester,Set',
                'responsibility' => 'required|string|in:Main d\'oeuvre,Machine,Fournisseur',
                'comment' => 'nullable|string',
                'default_list' => 'required|exists:default_entries,id',
                'details' => 'required|array|min:1',
            ]);

            if ($validator->fails()) {
                \Log::error('Conformity Details - Static fields validation failed', [
                    'errors' => $validator->errors()->toArray(),
                    'request_data' => $request->all()
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error in static fields',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Then validate each detail row
            foreach ($request->input('details', []) as $index => $detail) {
                $detailValidator = \Validator::make($detail, [
                    'category' => 'required|string',
                    'component' => 'required|string',
                    'qty_nc' => 'required|integer|min:1'
                ]);

                if ($detailValidator->fails()) {
                    \Log::error('Conformity Details - Detail row validation failed', [
                        'row_index' => $index,
                        'row_data' => $detail,
                        'errors' => $detailValidator->errors()->toArray()
                    ]);
                    return response()->json([
                        'success' => false,
                        'message' => "Validation error in detail row " . ($index + 1),
                        'errors' => $detailValidator->errors()
                    ], 422);
                }
            }

            // Verify total NC matches sum of detail quantities
            $totalDetailNC = collect($request->input('details'))->sum('qty_nc');
            if ($totalDetailNC != $request->input('total_NC')) {
                \Log::warning('Conformity Details - Total NC mismatch', [
                    'total_NC' => $request->input('total_NC'),
                    'sum_of_details' => $totalDetailNC,
                    'details' => $request->input('details')
                ]);
                return response()->json([
                    'success' => false,
                    'message' => "La somme des quantités NC ({$totalDetailNC}) ne correspond pas au Total NC ({$request->input('total_NC')})"
                ], 422);
            }

            DB::beginTransaction();

            try {
                // Get the static fields
                $staticFields = [
                    'OFID' => $request->input('OFID'),
                    'fk_OFID' => $request->input('fk_OFID'),
                    'total_NC' => $request->input('total_NC'),
                    'type_product' => $request->input('type_product'),
                    'RespDefaut' => $request->input('responsibility'),
                    'Comment' => $request->input('comment'),
                    'default' => $request->input('default_list')
                ];

                \Log::info('Conformity Details - Processing static fields', $staticFields);

                // Process each detail row
                $totalSaved = 0;
                foreach ($request->input('details') as $index => $detail) {
                    \Log::info("Processing detail row {$index}", [
                        'detail_data' => $detail
                    ]);
                    
                    $recordData = array_merge($staticFields, [
                        'AnoId' => $detail['category'],
                        'Component' => $detail['component'],
                        'Qty_NC' => $detail['qty_nc']
                    ]);

                    \Log::info("Creating record with data", [
                        'record_data' => $recordData
                    ]);
                    
                    ConformityDetail::create($recordData);
                    $totalSaved++;
                }

                DB::commit();

                \Log::info('Conformity Details - Successfully saved all records', [
                    'total_saved' => $totalSaved
                ]);

                return response()->json([
                    'success' => true,
                    'message' => $totalSaved . ' enregistrement(s) sauvegardé(s) avec succès!',
                    'redirect' => route('quality.index')
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                \Log::error('Conformity Details - Database transaction failed', [
                    'error_message' => $e->getMessage(),
                    'error_code' => $e->getCode(),
                    'error_file' => $e->getFile(),
                    'error_line' => $e->getLine(),
                    'stack_trace' => $e->getTraceAsString()
                ]);
                
                throw $e; // Re-throw to be caught by outer try-catch
            }

        } catch (\Exception $e) {
            \Log::error('Conformity Details - Unhandled exception', [
                'error_message' => $e->getMessage(),
                'error_code' => $e->getCode(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'stack_trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de l\'enregistrement: ' . $e->getMessage(),
                'error_details' => config('app.debug') ? $e->getTraceAsString() : null
            ], 500);
        }
    }
    public function fetchConformityDetails(Request $request)
    {
        // Get the OFID from the query parameter
        $ofid = $request->input('ofid');

        // Fetch records for the given OFID
        $records = DB::table('conformity_details')
            ->leftJoin('default_entries', 'conformity_details.default', '=', 'default_entries.id')
            ->leftJoin('anomalies', 'conformity_details.AnoId', '=', 'anomalies.AnoID')
            ->leftJoin('products', 'conformity_details.Component', '=', 'products.id')
            ->select(
                'conformity_details.id',
                'conformity_details.OFID',
                'conformity_details.AnoId as anomaly_id',
                'anomalies.Libele as anomaly_label',
                'conformity_details.type_product',
                'conformity_details.Qty_NC',
                'default_entries.id as default_id',
                'default_entries.label as default_label',
                'conformity_details.RespDefaut',
                'conformity_details.Comment',
                'products.id as component_id',
                'products.component_name as Component',
                'products.ref_id as ref_id'
            )
            ->where('conformity_details.OFID', $ofid)
            ->get();

        // Log the query results for debugging
        \Log::info('Conformity Details - Fetch Results', [
            'ofid' => $ofid,
            'records' => $records
        ]);

        // Return the records as JSON
        return response()->json($records);
    }
    public function update(Request $request, $id)
    {
        // Validate the request
        $request->validate([
            'total_NC' => 'required|integer|min:0',
            'type_product' => 'required|string|in:PF,Tester,Set',
            'responsibility' => 'required|string|in:Main d\'oeuvre,Machine,Fournisseur',
            'comment' => 'nullable|string',
            'default_list' => 'required|exists:default_entries,id',
            'details' => 'required|array|min:1',
            'details.0.category' => 'required|exists:anomalies,AnoID',
            'details.0.component' => 'required|exists:products,id',
            'details.0.qty_nc' => 'required|integer|min:1'
        ]);

        try {
            DB::beginTransaction();

            $conformity = ConformityDetail::findOrFail($id);
            
            // Get the first detail since we're updating a single record
            $detail = $request->input('details.0');

            // Update the record
            $conformity->update([
                'total_NC' => $request->input('total_NC'),
                'type_product' => $request->input('type_product'),
                'RespDefaut' => $request->input('responsibility'),
                'Comment' => $request->input('comment'),
                'default' => $request->input('default_list'),
                'AnoId' => $detail['category'],
                'Component' => $detail['component'],
                'Qty_NC' => $detail['qty_nc']
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Défaut mis à jour avec succès.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la mise à jour: ' . $e->getMessage()
            ], 500);
        }
    }
    public function destroy($id)
    {
        $conformity = ConformityDetail::findOrFail($id);
        $conformity->delete();

        return response()->json(['success' => true, 'message' => 'Défaut supprimé avec succès.']);
    }


    // Step 1: Modify Controller to Return Components via AJAX with Validation
// File: ConformityDetailsController.php
    public function getComponents(Request $request)
    {
        try {
            $refId = $request->get('ref_id');

            if (!$refId) {
                return response()->json(['error' => 'Missing ref_id'], 400);
            }

            $components = Product::where('ref_id', (string) $refId)
                ->select('id','component_code', 'component_name')
                ->get();

            if ($components->isEmpty()) {
                return response()->json(['error' => 'No components found'], 404);
            }

            return response()->json($components);
        } catch (\Exception $e) {
            Log::error('Error fetching components: ' . $e->getMessage());
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }
    /**
     * Load components list based on ref_id.
     */
    public function fetchComponentsByRefId(Request $request)
    {
        $refId = $request->get('ref_id');

        if (!$refId) {
            return response()->json(['error' => 'Missing ref_id'], 400);
        }

        $components = Product::where('ref_id', (string) $refId)
            ->select('id', 'component_code', 'component_name')
            ->get();

        return response()->json($components);
    }

    /**
     * Load all available anomalies.
     */
    public function fetchAnomalies()
    {
        $anomalies = Anomaly::select('AnoID', 'Libele')->get();
        return response()->json($anomalies);
    }

    /**
     * Load default entries by selected anomaly ID.
     */
    public function fetchDefaultEntriesByAnomaly($anomalyId)
    {
        if (!$anomalyId) {
            return response()->json(['error' => 'Missing anomaly ID'], 400);
        }

        $defaults = DefaultEntry::where('AnoID', $anomalyId)
            ->select('id', 'label')
            ->get();

        return response()->json($defaults);
    }

    /**
     * Load all default entries.
     */
    public function fetchAllDefaultEntries()
    {
        return DefaultEntry::all();
    }

    /**
     * Export all conformity details data based on filters
     *
     * @param Request $request
     * @return mixed
     */
    public function exportAll(Request $request)
    {
        try {
            $query = ConformityDetail::query()
                ->select([
                    'fab_orders.OFID',
                    'fab_orders.saleOrderId as commande',
                    'products.component_name as composant',
                    'products.component_code as reference',
                    'products.product_name as produit',
                    'conformity_details.Qty_NC',
                    'conformity_details.created_at'
                ])
                ->join('fab_orders', 'conformity_details.fk_OFID', '=', 'fab_orders.id')
                ->leftJoin('products', 'conformity_details.Component', '=', 'products.id');

            // Apply date range filter if provided
            if ($request->has('start_date') && $request->input('start_date')) {
                $startDate = $request->input('start_date');
                $query->whereDate('conformity_details.created_at', '>=', $startDate);
            }
            
            if ($request->has('end_date') && $request->input('end_date')) {
                $endDate = $request->input('end_date');
                $query->whereDate('conformity_details.created_at', '<=', $endDate);
            }

            $data = $query->get();

            switch ($request->input('format')) {
                case 'copy':
                    $output = $data->map(function ($item) {
                        return implode("\t", [
                            $item->OFID,
                            $item->commande,
                            $item->produit,
                            $item->composant,
                            $item->reference,
                            $item->Qty_NC
                        ]);
                    })->prepend(implode("\t", [
                        'N° OF',
                        'Commande',
                        'Produit',
                        'Composant',
                        'Reference',
                        'Quantité NC'
                    ]))->implode("\n");
                    
                    return response($output);

                case 'excel':
                    $filename = 'details_conformite_' . now()->format('Y-m-d_His') . '.xlsx';
                    return response()->streamDownload(function() use ($data) {
                        $excel = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
                        $sheet = $excel->getActiveSheet();
                        
                        // Headers
                        $sheet->setCellValue('A1', 'N° OF');
                        $sheet->setCellValue('B1', 'Commande');
                        $sheet->setCellValue('C1', 'Produit');
                        $sheet->setCellValue('D1', 'Composant');
                        $sheet->setCellValue('E1', 'Reference');
                        $sheet->setCellValue('F1', 'Quantité NC');
                        
                        // Data
                        $row = 2;
                        foreach ($data as $item) {
                            $sheet->setCellValue('A' . $row, $item->OFID);
                            $sheet->setCellValue('B' . $row, $item->commande);
                            $sheet->setCellValue('C' . $row, $item->produit);
                            $sheet->setCellValue('D' . $row, $item->composant);
                            $sheet->setCellValue('E' . $row, $item->reference);
                            $sheet->setCellValue('F' . $row, $item->Qty_NC);
                            $row++;
                        }
                        
                        // Auto-size columns
                        foreach (range('A', 'F') as $col) {
                            $sheet->getColumnDimension($col)->setAutoSize(true);
                        }
                        
                        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($excel);
                        $writer->save('php://output');
                    }, $filename, [
                        'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    ]);

                case 'print':
                    $html = '<table class="table table-bordered table-striped">';
                    $html .= '<thead><tr>';
                    $html .= '<th>N° OF</th>';
                    $html .= '<th>Commande</th>';
                    $html .= '<th>Produit</th>';
                    $html .= '<th>Composant</th>';
                    $html .= '<th>Reference</th>';
                    $html .= '<th>Quantité NC</th>';
                    $html .= '</tr></thead>';
                    $html .= '<tbody>';
                    
                    foreach ($data as $item) {
                        $html .= '<tr>';
                        $html .= '<td>' . e($item->OFID) . '</td>';
                        $html .= '<td>' . e($item->commande) . '</td>';
                        $html .= '<td>' . e($item->produit) . '</td>';
                        $html .= '<td>' . e($item->composant) . '</td>';
                        $html .= '<td>' . e($item->reference) . '</td>';
                        $html .= '<td>' . e($item->Qty_NC) . '</td>';
                        $html .= '</tr>';
                    }
                    
                    $html .= '</tbody>';
                    $html .= '<tfoot><tr>';
                    $html .= '<th colspan="5" style="text-align:right">Total:</th>';
                    $html .= '<th>' . $data->sum('Qty_NC') . '</th>';
                    $html .= '</tr></tfoot>';
                    $html .= '</table>';
                    
                    return response($html);

                default:
                    return response()->json(['error' => 'Format non supporté'], 400);
            }
        } catch (\Exception $e) {
            \Log::error('Error exporting conformity details: ' . $e->getMessage());
            return response()->json(['error' => 'Une erreur est survenue lors de l\'exportation'], 500);
        }
    }
}
