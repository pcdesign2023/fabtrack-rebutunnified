<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
use App\Models\Fabrication;
use App\Models\ConformityDetail;
use App\Models\FabOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FabricationController extends Controller
{
    /**
     * Store a newly created fabrication record.
     */
    public function store(Request $request)
    {
        $request->validate([
            'OFID' => 'required|exists:fab_orders,OFID',
            'Lot_Jus' => 'nullable|string',
            'Valid_date' => 'nullable|date',
            'effectif_Reel' => 'nullable|integer',
            'date_fabrication' => 'nullable|date',
            'End_Fab_date' => 'nullable|date',
            'date_fabrication' => 'nullable|date',
            'Pf_Qty' => 'nullable|integer|min:0',
            'Sf_Qty' => 'nullable|integer|min:0',
            'Set_qty' => 'nullable|integer|min:0',
            'Tester_qty' => 'nullable|integer|min:0',
            'Comment_chaine' => 'nullable|string',
            'End_Fab_date' => 'nullable|string',
        ]);

        // ✅ Ensure numeric fields have default values (0 if NULL)
        Fabrication::create([
            'OFID' => $request->input('OFID'),
            'Lot_Jus' => $request->input('Lot_Jus'),
            'Valid_date' => $request->input('Valid_date'),
            'effectif_Reel' => $request->input('effectif_Reel', 0), // Default to 0 if NULL
            'date_fabrication' => $request->input('date_fabrication'),
            'End_Fab_date' => $request->input('End_Fab_date'),
            'Pf_Qty' => $request->input('Pf_Qty', 0), // Default to 0 if NULL
            'Sf_Qty' => $request->input('Sf_Qty', 0), // Default to 0 if NULL
            'Set_qty' => $request->input('Set_qty', 0), // Default to 0 if NULL
            'Tester_qty' => $request->input('Tester_qty', 0), // Default to 0 if NULL
            'Comment_chaine' => $request->input('Comment_chaine'),
            'created_by' => auth()->user()->name,
        ]);
        // ✅ Update the corresponding FabOrder `Statut_of` field to "En cours"
        FabOrder::where('OFID', $request->input('OFID'))->update(['Statut_of' => 'En cours']);

        DB::commit();

        return redirect()->route('fab_chain.index')->with('success', 'Déclaration enregistré avec success 👍.');
    }
    public function updateHistory(Request $request, $id)
    {
        $request->validate([
            'Lot_Jus' => 'nullable|string|max:255',
            'Valid_date' => 'nullable|date',
            'effectif_Reel' => 'nullable|string|max:255',
            'Comment_chaine' => 'nullable|string|max:1000',
            'Pf_Qty' => 'nullable|numeric|min:0',
            'Sf_Qty' => 'nullable|numeric|min:0',
            'Set_qty' => 'nullable|numeric|min:0',
            'Tester_qty' => 'nullable|numeric|min:0',
            'date_fabrication' => 'nullable|date_format:Y-m-d\TH:i',
            'End_Fab_date' => 'nullable|date_format:Y-m-d\TH:i',
        ]);

        $record = Fabrication::findOrFail($id);

        $record->Lot_Jus = $request->Lot_Jus;
        $record->Valid_date = $request->Valid_date;
        $record->effectif_Reel = $request->effectif_Reel;
        $record->Comment_chaine = $request->Comment_chaine;
        $record->Pf_Qty = $request->Pf_Qty;
        $record->Sf_Qty = $request->Sf_Qty;
        $record->Set_qty = $request->Set_qty;
        $record->Tester_qty = $request->Tester_qty;
        $record->date_fabrication = $request->date_fabrication;
        $record->End_Fab_date = $request->End_Fab_date;
        $record->updated_by = auth()->user()->name;
        $record->save();

        return redirect()->back()->with('success', 'Historique mis à jour avec succès.');
    }
    public function getHistory($OFID)
{
    $decodedOFID = base64_decode($OFID); // Decode Base64-encoded OFID
    $history = Fabrication::where('OFID', $decodedOFID)->get();

    return response()->json($history);
}
    public function deleteById($id)
    {
        try {
            // Find the fabrication record
            $fabrication = Fabrication::find($id);

            // Check if the record exists
            if (!$fabrication) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Fabrication record not found.'
                ], 404);
            }

            // Delete the record
            $fabrication->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Fabrication record deleted successfully.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while deleting the record: ' . $e->getMessage()
            ], 500);
        }
    }


    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:fabrication,id',
            'Lot_Jus' => 'nullable|string|max:255',
            'Valid_date' => 'nullable|date',
            'effectif_Reel' => 'nullable|integer|min:0',
            'date_fabrication' => 'nullable|date_format:Y-m-d\TH:i',
            'Pf_Qty' => 'nullable|integer|min:0',
            'Sf_Qty' => 'nullable|integer|min:0',
            'Set_qty' => 'nullable|integer|min:0',
            'Tester_qty' => 'nullable|integer|min:0',
            'Comment_chaine' => 'nullable|string',
        ]);

        // Find the fabrication record
        $fabrication = Fabrication::findOrFail($request->id);

        // Update the record with updated_by field
        $updateData = $request->all();
        $updateData['updated_by'] = auth()->user()->name;
        $fabrication->update($updateData);

        return redirect()->route('fabrication.history')->with('success', 'Fabrication record updated successfully.');
    }



    public function history()
    {
        $fabrications = Fabrication::all(); // Fetch all fabrication records

        return view('fab_orders.history', compact('fabrications')); // Pass data to the history view
    }

    public function comparison()
    {
        try {
            $total = Fabrication::count(); // Get total fabrication orders

            $comparisons = FabOrder::leftJoinSub(
                Fabrication::select(
                    'OFID',
                    DB::raw('SUM(Pf_Qty) as fabrication_Pf_Qty'),
                    DB::raw('SUM(Sf_Qty) as fabrication_Sf_Qty'),
                    DB::raw('SUM(Set_qty) as fabrication_Set_qty'),
                    DB::raw('SUM(Tester_qty) as fabrication_Tester_qty')
                )->groupBy('OFID'),
                'fabrication',
                'fab_orders.OFID',
                '=',
                'fabrication.OFID'
            )
                ->leftJoin('clients', 'clients.id', '=', 'fab_orders.client_id')
                ->select(
                    'fab_orders.OFID',
                    'fab_orders.statut_of',
                    'fab_orders.saleOrderId',
                    'clients.designation as client_name',
                    DB::raw('SUM(fab_orders.Pf_Qty) as fab_orders_Pf_Qty'),
                    DB::raw('SUM(fab_orders.Sf_Qty) as fab_orders_Sf_Qty'),
                    DB::raw('SUM(fab_orders.Set_qty) as fab_orders_Set_qty'),
                    DB::raw('SUM(fab_orders.Tester_qty) as fab_orders_Tester_qty'),
                    DB::raw('MIN(COALESCE(fabrication.fabrication_Pf_Qty, 0)) as fabrication_Pf_Qty'),
                    DB::raw('MIN(COALESCE(fabrication.fabrication_Sf_Qty, 0)) as fabrication_Sf_Qty'),
                    DB::raw('MIN(COALESCE(fabrication.fabrication_Set_qty, 0)) as fabrication_Set_qty'),
                    DB::raw('MIN(COALESCE(fabrication.fabrication_Tester_qty, 0)) as fabrication_Tester_qty')
                )
                ->groupBy('fab_orders.OFID', 'fab_orders.saleOrderId', 'clients.designation', 'fab_orders.statut_of')
                ->get();

            // If no data found, initialize empty collection
            if ($comparisons->isEmpty()) {
                $comparisons = collect([]);
            }

            return view('fab_orders.comparison', compact('comparisons', 'total'));

        } catch (\Exception $e) {
            \Log::error('Error in comparison method: ' . $e->getMessage());
            return view('fab_orders.comparison', [
                'comparisons' => collect([]),
                'total' => 0,
                'error' => 'Une erreur est survenue lors de la récupération des données.'
            ]);
        }
    }
    public function comparison_sale_order()
    {
        $total = Fabrication::count();

        // First, get all fab orders grouped by saleOrderId with their statuses
        $ordersWithStatuses = FabOrder::select(
            'saleOrderId',
            'Statut_of',
            'clients.designation as client_name',
            DB::raw('SUM(fab_orders.Pf_Qty) as fab_orders_Pf_Qty'),
            DB::raw('SUM(fab_orders.Sf_Qty) as fab_orders_Sf_Qty'),
            DB::raw('SUM(fab_orders.Set_qty) as fab_orders_Set_qty'),
            DB::raw('SUM(fab_orders.Tester_qty) as fab_orders_Tester_qty')
        )
        ->leftJoin('clients', 'clients.id', '=', 'fab_orders.client_id')
        ->groupBy('saleOrderId', 'Statut_of', 'clients.designation')
        ->get()
        ->groupBy('saleOrderId');

        // Get fabrication quantities
        $fabricationQuantities = Fabrication::select(
                'OFID',
                DB::raw('SUM(Pf_Qty) as fabrication_Pf_Qty'),
                DB::raw('SUM(Sf_Qty) as fabrication_Sf_Qty'),
                DB::raw('SUM(Set_qty) as fabrication_Set_qty'),
                DB::raw('SUM(Tester_qty) as fabrication_Tester_qty')
        )
        ->groupBy('OFID')
        ->get()
        ->keyBy('OFID');

        // Process the data to create final comparisons array
        $comparisons = collect();
        
        foreach ($ordersWithStatuses as $saleOrderId => $orderGroup) {
            $allStatuses = $orderGroup->pluck('Statut_of')->unique();
            
            // Determine the overall status for the sale order
            $overallStatus = $this->determineOverallStatus($allStatuses);
            
            // Sum up quantities for this sale order
            $comparison = new \stdClass();
            $comparison->saleOrderId = $saleOrderId;
            $comparison->client_name = $orderGroup->first()->client_name;
            $comparison->Statut_of = $overallStatus;
            
            // Initialize quantities
            $comparison->fab_orders_Pf_Qty = $orderGroup->sum('fab_orders_Pf_Qty');
            $comparison->fab_orders_Sf_Qty = $orderGroup->sum('fab_orders_Sf_Qty');
            $comparison->fab_orders_Set_qty = $orderGroup->sum('fab_orders_Set_qty');
            $comparison->fab_orders_Tester_qty = $orderGroup->sum('fab_orders_Tester_qty');
            
            // Get fabrication quantities for all OFs in this sale order
            $ofIds = FabOrder::where('saleOrderId', $saleOrderId)->pluck('OFID');
            
            $comparison->fabrication_Pf_Qty = 0;
            $comparison->fabrication_Sf_Qty = 0;
            $comparison->fabrication_Set_qty = 0;
            $comparison->fabrication_Tester_qty = 0;
            
            foreach ($ofIds as $ofId) {
                if (isset($fabricationQuantities[$ofId])) {
                    $comparison->fabrication_Pf_Qty += $fabricationQuantities[$ofId]->fabrication_Pf_Qty ?? 0;
                    $comparison->fabrication_Sf_Qty += $fabricationQuantities[$ofId]->fabrication_Sf_Qty ?? 0;
                    $comparison->fabrication_Set_qty += $fabricationQuantities[$ofId]->fabrication_Set_qty ?? 0;
                    $comparison->fabrication_Tester_qty += $fabricationQuantities[$ofId]->fabrication_Tester_qty ?? 0;
                }
            }
            
            $comparisons->push($comparison);
        }

        return view('fab_orders.comparison-sale-order', compact('comparisons', 'total'));
    }

    /**
     * Determine the overall status for a sale order based on its OFs' statuses
     */
    private function determineOverallStatus($statuses)
    {
        $statusArray = $statuses->toArray();
        
        // If there's only one status, that's the overall status
        if (count($statusArray) === 1) {
            return $statusArray[0];
        }
        
        // If any OF is "En cours", the overall status is "En cours"
        if (in_array('En cours', $statusArray)) {
            return 'En cours';
        }
        
        // Check if all OFs are in the same final state
        if (count(array_diff($statusArray, ['Cloturé'])) === 0) {
            return 'Cloturé';
        }
        
        if (count(array_diff($statusArray, ['Réalisé'])) === 0) {
            return 'Réalisé';
        }
        
        if (count(array_diff($statusArray, ['Suspendu'])) === 0) {
            return 'Suspendu';
        }
        
        if (count(array_diff($statusArray, ['Planifié'])) === 0) {
            return 'Planifié';
        }
        
        // If we get here, there's a mix of statuses, so it's "En cours"
        return 'En cours';
    }

    public function showChart()
    {
        $data = DB::table(DB::raw('(
        WITH ConformityData AS (
            SELECT
                DATE(created_at) AS creation_date,
                fk_OFID,
                SUM(Qty_NC) AS total_Qty_NC
            FROM conformity_details
            GROUP BY DATE(created_at), fk_OFID
        ),
        FabricationData AS (
            SELECT
                f.id AS fk_OFID,
                SUM(fb.Pf_Qty) AS total_Pf_Qty,
                SUM(fb.Sf_Qty) AS total_Sf_Qty,
                SUM(fb.Set_Qty) AS total_Set_Qty,
                SUM(fb.Tester_qty) AS total_Tester_qty
            FROM fab_orders f
            LEFT JOIN fabrication fb ON f.OFID = fb.OFID
            GROUP BY f.id
        )
        SELECT
            c.creation_date,
            SUM(c.total_Qty_NC) AS total_Qty_NC,
            COALESCE(SUM(fb.total_Pf_Qty + fb.total_Sf_Qty + fb.total_Set_Qty + fb.total_Tester_qty), 0) AS total_quantity,
            ROUND(
                (SUM(c.total_Qty_NC) / NULLIF(SUM(fb.total_Pf_Qty + fb.total_Sf_Qty + fb.total_Set_Qty + fb.total_Tester_qty), 0)) * 100, 2
            ) AS nc_percentage
        FROM ConformityData c
        LEFT JOIN FabricationData fb ON c.fk_OFID = fb.fk_OFID
        GROUP BY c.creation_date
        ORDER BY c.creation_date ASC
    ) as aggregated_data'))
            ->get();

        $dates = [];
        $percentages = [];

        foreach ($data as $row) {
            $dates[] = Carbon::parse($row->creation_date)->format('d/m/Y');
            $percentages[] = $row->nc_percentage;
        }

        return view('quality.chart', compact('dates', 'percentages'));
    }

    public function generateAnomalyCharts(Request $request)
    {
        // Step 1: Generate dynamic column names for anomalies
        $columnQuery = "SELECT GROUP_CONCAT(DISTINCT
                    CONCAT('MAX(CASE WHEN anomaly_name = \'', libele, '\' THEN total_Qty_NC ELSE 0 END) AS `', libele, '`'))
                AS columns
                FROM anomalies;";

        $columnResult = DB::select($columnQuery);
        $dynamicColumns = $columnResult[0]->columns ?? '';

        // Step 2: Construct the final dynamic SQL query for anomalies
        $finalQuery = "WITH ConformityData AS (
                        SELECT
                            DATE(created_at) AS creation_date,
                            fk_OFID,
                            SUM(Qty_NC) AS total_Qty_NC
                        FROM conformity_details
                        GROUP BY DATE(created_at), fk_OFID
                   ),
                   FabricationData AS (
                        SELECT
                            f.id AS fk_OFID,
                            SUM(fb.Pf_Qty) AS total_Pf_Qty,
                            SUM(fb.Sf_Qty) AS total_Sf_Qty,
                            SUM(fb.Set_Qty) AS total_Set_Qty,
                            SUM(fb.Tester_qty) AS total_Tester_qty
                        FROM fab_orders f
                        LEFT JOIN fabrication fb ON f.OFID = fb.OFID
                        GROUP BY f.id
                   )
                   SELECT
                        c.creation_date,
                        SUM(c.total_Qty_NC) AS total_Qty_NC,
                        COALESCE(SUM(fb.total_Pf_Qty + fb.total_Sf_Qty + fb.total_Set_Qty + fb.total_Tester_qty), 0) AS total_quantity,
                        ROUND(
                            (SUM(c.total_Qty_NC) / NULLIF(SUM(fb.total_Pf_Qty + fb.total_Sf_Qty + fb.total_Set_Qty + fb.total_Tester_qty), 0)) * 100, 2
                        ) AS nc_percentage
                   FROM ConformityData c
                   LEFT JOIN FabricationData fb ON c.fk_OFID = fb.fk_OFID
                   GROUP BY c.creation_date
                   ORDER BY c.creation_date ASC;";

        // Step 3: Execute the query for conformity percentages
        $conformityData = DB::select($finalQuery);

        $conformityDates = [];
        $conformityPercentages = [];

        foreach ($conformityData as $row) {
            $conformityDates[] = $row->creation_date;
            $conformityPercentages[] = round($row->nc_percentage, 2); // Round to 2 decimal places
        }

        // Step 4: Fetch anomaly data
        $anomalyQuery = "WITH ConformityData AS (
                        SELECT
                            DATE(c.created_at) AS creation_date,
                            a.libele AS anomaly_name,
                            SUM(c.Qty_NC) AS total_Qty_NC
                        FROM conformity_details c
                        JOIN anomalies a ON c.AnoId = a.AnoID
                        GROUP BY DATE(c.created_at), a.libele
                   )
                   SELECT
                        creation_date, $dynamicColumns,
                        SUM(total_Qty_NC) AS Total
                   FROM ConformityData
                   GROUP BY creation_date
                   ORDER BY creation_date ASC;";

        $anomalyDataRaw = DB::select($anomalyQuery);

        $dates = [];
        $anomalyData = [];

        foreach ($anomalyDataRaw as $row) {
            $dates[] = $row->creation_date;
            foreach ($row as $key => $value) {
                if ($key !== 'creation_date' && $key !== 'Total') {
                    $anomalyData[$key][] = $value;
                }
            }
        }

        return view('quality.chart', compact('dates', 'anomalyData', 'conformityDates', 'conformityPercentages'));
    }
public function generateAnomalyChartSummary(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $params = [];
        $whereClause = '';

        if ($startDate && $endDate) {
            $whereClause = "WHERE DATE(c.created_at) BETWEEN ? AND ?";
            $params = [$startDate, $endDate];
        }

        $query = "
        SELECT
            a.libele AS anomaly_label,
            SUM(c.Qty_NC) AS total_Qty_NC
        FROM conformity_details c
        JOIN anomalies a ON c.AnoId = a.AnoID
        $whereClause
        GROUP BY a.libele
        ORDER BY total_Qty_NC DESC
    ";

        $results = DB::select($query, $params);

        $labels = [];
        $data = [];

        foreach ($results as $row) {
            $labels[] = $row->anomaly_label;
            $data[] = $row->total_Qty_NC;
        }

        return response()->json([
            'labels' => $labels,
            'data' => $data
        ]);
    }
    public function fetchLabelAnomalyData(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = "SELECT de.label AS anomaly_label, SUM(c.Qty_NC) AS total_Qty_NC
              FROM conformity_details c
              JOIN default_entries de ON c.AnoID = de.AnoID";

        $params = [];

        if ($startDate && $endDate) {
            $query .= " WHERE DATE(c.created_at) BETWEEN ? AND ?";
            $params = [$startDate, $endDate];
        }

        $query .= " GROUP BY de.label ORDER BY total_Qty_NC DESC";

        $results = DB::select($query, $params);

        $labels = [];
        $data = [];

        foreach ($results as $row) {
            $labels[] = $row->anomaly_label;
            $data[] = $row->total_Qty_NC;
        }

        return response()->json([
            'labels' => $labels,
            'data' => $data
        ]);
    }

    public function fetchRespDefautData(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Base SQL query
        $query = "SELECT
                DATE(c.created_at) AS creation_date,
                c.RespDefaut AS resp_defaut,
                SUM(c.Qty_NC) AS total_Qty_NC
              FROM conformity_details c";

        // Apply date filtering if both start and end dates are provided
        if ($startDate && $endDate) {
            $query .= " WHERE DATE(c.created_at) BETWEEN ? AND ?";
        }

        $query .= " GROUP BY DATE(c.created_at), c.RespDefaut
                ORDER BY creation_date ASC;";

        // Execute query with parameters if filtering is applied
        $dataRaw = $startDate && $endDate
            ? DB::select($query, [$startDate, $endDate])
            : DB::select($query);

        // Process data for JSON response
        $respDefautDates = [];
        $respDefautData = [];

        foreach ($dataRaw as $row) {
            if (!in_array($row->creation_date, $respDefautDates)) {
                $respDefautDates[] = $row->creation_date;
            }

            $respDefautData[$row->resp_defaut][] = $row->total_Qty_NC;
        }

        return response()->json([
            'respDefautDates' => $respDefautDates,
            'respDefautData' => $respDefautData
        ]);
    }
    // In FabricationController.php (or a new controller like ChartController.php)
    public function fetchConformityChart(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Handle optional date filtering
        $whereClause = "";
        $params = [];

        if ($startDate && $endDate) {
            $whereClause = "WHERE DATE(created_at) BETWEEN ? AND ?";
            $params = [$startDate, $endDate];
        }

        // SQL Query with date filtering
        $query = "WITH ConformityData AS (
                    SELECT
                        DATE(created_at) AS creation_date,
                        fk_OFID,
                        SUM(Qty_NC) AS total_Qty_NC
                    FROM conformity_details
                    $whereClause
                    GROUP BY DATE(created_at), fk_OFID
               ),
               FabricationData AS (
                    SELECT
                        f.id AS fk_OFID,
                        SUM(fb.Pf_Qty) AS total_Pf_Qty,
                        SUM(fb.Sf_Qty) AS total_Sf_Qty,
                        SUM(fb.Set_Qty) AS total_Set_Qty,
                        SUM(fb.Tester_qty) AS total_Tester_qty
                    FROM fab_orders f
                    LEFT JOIN fabrication fb ON f.OFID = fb.OFID
                    GROUP BY f.id
               )
               SELECT
                    c.creation_date,
                    SUM(c.total_Qty_NC) AS total_Qty_NC,
                    COALESCE(SUM(fb.total_Pf_Qty + fb.total_Sf_Qty + fb.total_Set_Qty + fb.total_Tester_qty), 0) AS total_quantity,
                    ROUND(
                        (SUM(c.total_Qty_NC) / NULLIF(SUM(fb.total_Pf_Qty + fb.total_Sf_Qty + fb.total_Set_Qty + fb.total_Tester_qty), 0)) * 100, 2
                    ) AS nc_percentage
               FROM ConformityData c
               LEFT JOIN FabricationData fb ON c.fk_OFID = fb.fk_OFID
               GROUP BY c.creation_date
               ORDER BY c.creation_date ASC;";

        // Execute query
        $conformityData = DB::select($query, $params);

        // Format response
        $conformityDates = [];
        $conformityPercentages = [];

        foreach ($conformityData as $row) {
            $conformityDates[] = $row->creation_date;
            $conformityPercentages[] = round($row->nc_percentage, 2);
        }

        return response()->json([
            'conformityDates' => $conformityDates,
            'conformityPercentages' => $conformityPercentages
        ]);
    }
// In FabricationController.php (or a new controller like ChartController.php)
    public function fetchConformityCharts(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Handle optional date filtering
        $whereClause = "";
        $params = [];

        if ($startDate && $endDate) {
            $whereClause = "WHERE DATE(created_at) BETWEEN ? AND ?";
            $params = [$startDate, $endDate];
        }

        // SQL Query with date filtering
        $query = "WITH ConformityData AS (
                    SELECT
                        DATE(created_at) AS creation_date,
                        fk_OFID,
                        SUM(Qty_NC) AS total_Qty_NC
                    FROM conformity_details
                    $whereClause
                    GROUP BY DATE(created_at), fk_OFID
               ),
               FabricationData AS (
                    SELECT
                        f.id AS fk_OFID,
                        SUM(fb.Pf_Qty) AS total_Pf_Qty,
                        SUM(fb.Sf_Qty) AS total_Sf_Qty,
                        SUM(fb.Set_Qty) AS total_Set_Qty,
                        SUM(fb.Tester_qty) AS total_Tester_qty
                    FROM fab_orders f
                    LEFT JOIN fabrication fb ON f.OFID = fb.OFID
                    GROUP BY f.id
               )
               SELECT
                    c.creation_date,
                    SUM(c.total_Qty_NC) AS total_Qty_NC,
                    COALESCE(SUM(fb.total_Pf_Qty + fb.total_Sf_Qty + fb.total_Set_Qty + fb.total_Tester_qty), 0) AS total_quantity,
                    ROUND(
                        (SUM(c.total_Qty_NC) / NULLIF(SUM(fb.total_Pf_Qty + fb.total_Sf_Qty + fb.total_Set_Qty + fb.total_Tester_qty), 0)) * 100, 2
                    ) AS nc_percentage
               FROM ConformityData c
               LEFT JOIN FabricationData fb ON c.fk_OFID = fb.fk_OFID
               GROUP BY c.creation_date
               ORDER BY c.creation_date ASC;";

        // Execute query
        $conformityData = DB::select($query, $params);

        // Format response
        $conformityDates = [];
        $conformityPercentages = [];

        foreach ($conformityData as $row) {
            $conformityDates[] = $row->creation_date;
            $conformityPercentages[] = round($row->nc_percentage, 2);
        }

        return response()->json([
            'conformityDates' => $conformityDates,
            'conformityPercentages' => $conformityPercentages
        ]);
    }
    public function updateToCloture($OFID)
    {
        try {
            $decodedOFID = urldecode($OFID);
            
            // Find the fab order
            $fabOrder = FabOrder::where('OFID', $decodedOFID)->first();
            
            if (!$fabOrder) {
                return response()->json(['success' => false, 'message' => 'OF non trouvé'], 404);
            }
            
            // Check if the status is 'Réalisé'
            //if ($fabOrder->Statut_of !== 'Réalisé') {
            //    return response()->json([
             //       'success' => false, 
            //        'message' => 'Seuls les OF avec le statut "Réalisé" peuvent être clôturés'
             //   ], 400);
           // }
            
            // Update the status to 'Cloturé'
            $fabOrder->update(['Statut_of' => 'Cloturé']);
            
            return response()->json([
                'success' => true, 
                'message' => 'OF clôturé avec succès'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Une erreur est survenue lors de la clôture'
            ], 500);
        }
    }
    public function index()
    {
        $data = DB::table('fabrication')
            ->leftJoin('fab_orders', 'fabrication.OFID', '=', 'fab_orders.OFID')
            ->leftJoin('clients', 'fab_orders.client_id', '=', 'clients.id')
            ->leftJoin('chaine', 'fab_orders.chaineID', '=', 'chaine.id')
            ->leftJoin('users', 'chaine.chef_de_chaine_id', '=', 'users.id')
            ->select(
                'fabrication.*',
                'fab_orders.prod_name',
                'fab_orders.chaineID',
                'fab_orders.saleOrderId',
                'fab_orders.statut_of',
                'clients.designation as client_name',
                'fab_orders.Pf_Qty as pf_total',
                'fab_orders.Set_qty as set_total',
                'fab_orders.Tester_qty as tester_total',
                'users.name as chef_name'
            )
            ->orderByDesc('fabrication.created_at')
            ->get()
            ->map(function ($item) {
                $item->created_date = $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('Y-m-d') : null;

                // Calculate fab_time for this record only
                if ($item->date_fabrication && $item->End_Fab_date) {
                    $start = new \DateTime($item->date_fabrication);
                    $end = new \DateTime($item->End_Fab_date);
                    $diff = $end->getTimestamp() - $start->getTimestamp();
                    $totalMinutes = $diff > 0 ? intdiv($diff, 60) : 0;
                } else {
                    $totalMinutes = 0;
                }
                $hours = intdiv($totalMinutes, 60);
                $minutes = $totalMinutes % 60;
                $item->fab_time = $hours . 'h ' . $minutes . 'min';

                // For highlighting, provide fab_date_pairs as array with one pair
                $item->fab_date_pairs = [
                    [
                        'start' => $item->date_fabrication,
                        'end' => $item->End_Fab_date,
                    ]
                ];

                return $item;
            });

        $chefs = DB::table('chaine')
            ->join('users', 'chaine.chef_de_chaine_id', '=', 'users.id')
            ->select('users.name as chef_name', 'chaine.id as chaine_id')
            ->groupBy('users.name', 'chaine.id')
            ->get();

        return view('fab_orders.suiver-fabrication', compact('data', 'chefs'));
    }

    /**
     * Display fabrication report with client information
     */
    public function report()
    {
        // Get unique clients and OFIDs for filter dropdowns (limited to recent records for performance)
        $recentClients = Fabrication::leftJoin('fab_orders', 'fabrication.OFID', '=', 'fab_orders.OFID')
            ->leftJoin('clients', 'fab_orders.client_id', '=', 'clients.id')
            ->select('clients.designation as client_designation')
            ->whereNotNull('clients.designation')
            ->distinct()
            ->orderBy('clients.designation')
            ->limit(50)
            ->pluck('client_designation');

        $recentOfids = Fabrication::select('OFID')
            ->distinct()
            ->orderBy('OFID')
            ->limit(50)
            ->pluck('OFID');

        return view('fabrication.report', compact('recentClients', 'recentOfids'));
    }

    /**
     * Get fabrication data for DataTables (server-side processing)
     */
    public function getFabricationData(Request $request)
    {
        $query = Fabrication::leftJoin('fab_orders', 'fabrication.OFID', '=', 'fab_orders.OFID')
            ->leftJoin('clients', 'fab_orders.client_id', '=', 'clients.id')
            ->select(
                'fabrication.id',
                'fabrication.OFID',
                'fab_orders.saleOrderId',
                'fabrication.Lot_Jus',
                'fabrication.Pf_Qty',
                'fabrication.Set_qty',
                'fabrication.Tester_qty',
                'fabrication.Comment_chaine',
                'fabrication.created_by',
                'fabrication.updated_by',
                'clients.designation as client_designation'
            );

        // Global search (from DataTables search input)
        if ($request->has('search') && !empty($request->search['value'])) {
            $searchValue = $request->search['value'];
            $query->where(function($q) use ($searchValue) {
                $q->where('fabrication.OFID', 'like', "%{$searchValue}%")
                  ->orWhere('fab_orders.saleOrderId', 'like', "%{$searchValue}%")
                  ->orWhere('fabrication.Lot_Jus', 'like', "%{$searchValue}%")
                  ->orWhere('clients.designation', 'like', "%{$searchValue}%")
                  ->orWhere('fabrication.Comment_chaine', 'like', "%{$searchValue}%");
            });
        }

        // Custom global search (from our search input)
        if ($request->has('global_search') && !empty($request->global_search)) {
            $searchValue = $request->global_search;
            $query->where(function($q) use ($searchValue) {
                $q->where('fabrication.OFID', 'like', "%{$searchValue}%")
                  ->orWhere('fab_orders.saleOrderId', 'like', "%{$searchValue}%")
                  ->orWhere('fabrication.Lot_Jus', 'like', "%{$searchValue}%")
                  ->orWhere('clients.designation', 'like', "%{$searchValue}%")
                  ->orWhere('fabrication.Comment_chaine', 'like', "%{$searchValue}%");
            });
        }

        // Client filter
        if ($request->has('client_filter') && !empty($request->client_filter)) {
            $query->where('clients.designation', $request->client_filter);
        }

        // OFID filter
        if ($request->has('ofid_filter') && !empty($request->ofid_filter)) {
            $query->where('fabrication.OFID', $request->ofid_filter);
        }

        // Column-specific search
        if ($request->has('columns')) {
            foreach ($request->columns as $column) {
                if (!empty($column['search']['value'])) {
                    $searchValue = $column['search']['value'];
                    switch ($column['data']) {
                        case 0: // OFID
                            $query->where('fabrication.OFID', 'like', "%{$searchValue}%");
                            break;
                        case 1: // Sale Order ID
                            $query->where('fab_orders.saleOrderId', 'like', "%{$searchValue}%");
                            break;
                        case 2: // Lot_Jus
                            $query->where('fabrication.Lot_Jus', 'like', "%{$searchValue}%");
                            break;
                        case 3: // Client
                            $query->where('clients.designation', 'like', "%{$searchValue}%");
                            break;
                        case 7: // Comment_chaine
                            $query->where('fabrication.Comment_chaine', 'like', "%{$searchValue}%");
                            break;
                    }
                }
            }
        }

        // Get total records count
        $totalRecords = Fabrication::count();
        $filteredRecords = $query->count();

        // Ordering
        if ($request->has('order')) {
            $orderColumn = $request->order[0]['column'];
            $orderDir = $request->order[0]['dir'];
            
            $columns = [
                0 => 'fabrication.OFID',
                1 => 'fab_orders.saleOrderId',
                2 => 'fabrication.Lot_Jus',
                3 => 'clients.designation',
                4 => 'fabrication.Pf_Qty',
                5 => 'fabrication.Set_qty',
                6 => 'fabrication.Tester_qty',
                7 => 'fabrication.Comment_chaine'
            ];
            
            if (isset($columns[$orderColumn])) {
                $query->orderBy($columns[$orderColumn], $orderDir);
            }
        } else {
            $query->orderBy('fabrication.created_at', 'desc');
        }

        // Pagination
        $start = $request->start ?? 0;
        $length = $request->length ?? 25;
        $fabrications = $query->skip($start)->take($length)->get();

        // Format data for DataTables
        $data = $fabrications->map(function($fabrication) {
            return [
                'DT_RowId' => 'row_' . $fabrication->id,
                'OFID' => $fabrication->OFID,
                'saleOrderId' => $fabrication->saleOrderId ?? '-',
                'Lot_Jus' => $fabrication->Lot_Jus ?? '-',
                'client_designation' => $fabrication->client_designation ?? '-',
                'Pf_Qty' => $fabrication->Pf_Qty ?? 0,
                'Set_qty' => $fabrication->Set_qty ?? 0,
                'Tester_qty' => $fabrication->Tester_qty ?? 0,
                'Comment_chaine' => $fabrication->Comment_chaine ?? '-',
                'created_by' => $fabrication->created_by ?? '-',
                'updated_by' => $fabrication->updated_by ?? '-'
            ];
        });

        return response()->json([
            'draw' => intval($request->draw),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data
        ]);
    }


}
