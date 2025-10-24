<?php
namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Product;
use App\Models\Quality;
use App\Http\Controllers\Auth;
use App\Models\Chaine;
use App\Models\FabOrder;
use App\Models\DefaultEntry;
use App\Models\Anomaly;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\DB;
use App\Models\ConformityDetail;

class QualityController extends Controller
{

    public function index()
    {
        $user = auth()->user(); // Get the authenticated user
        
        // Base query with required joins
        $fabOrdersQuery = FabOrder::select([
            'fab_orders.id',
            'fab_orders.OFID',
            'fab_orders.saleOrderId',
            'fab_orders.Pf_Qty',
            'fab_orders.Tester_qty',
            'fab_orders.Set_qty',
            'fab_orders.chaineID',
            'fab_orders.Prod_ID',
            'fab_orders.client_id',
            'p.product_name', 
            'p.ref_id',
            'c.designation as client_designation',
            'ch.id as chaine_id',
            DB::raw('IFNULL(SUM(cd.Qty_NC), 0) as totalQtyC')
        ])
        ->leftJoin('products as p', 'fab_orders.Prod_ID', '=', 'p.id')
        ->leftJoin('clients as c', 'fab_orders.client_id', '=', 'c.id')
        ->leftJoin('chaine as ch', 'fab_orders.chaineID', '=', 'ch.id')
        ->leftJoin('conformity_details as cd', 'fab_orders.ID', '=', 'cd.fk_OFID')
        ->groupBy('fab_orders.id', 'fab_orders.OFID', 'fab_orders.saleOrderId', 'fab_orders.Pf_Qty', 
                 'fab_orders.Tester_qty', 'fab_orders.Set_qty', 'fab_orders.chaineID', 
                 'fab_orders.Prod_ID', 'fab_orders.client_id', 'p.product_name', 'p.ref_id', 
                 'c.designation', 'ch.id');
        
        // Role-based filtering
        if (in_array($user->role_id, [1, 3])) {
            // Admin (1) & QualityResp (3) can see all orders
            $fabOrders = $fabOrdersQuery->paginate(25);
        } elseif ($user->role_id == 3) {
            // Quality Agent (3) only sees orders where their Chaine has them as responsable_QLTY
            $fabOrders = $fabOrdersQuery
                ->whereExists(function ($query) use ($user) {
                    $query->select(DB::raw(1))
                          ->from('chaine')
                          ->whereColumn('chaine.id', 'fab_orders.chaineID')
                          ->where('chaine.responsable_QLTY_id', $user->id);
                })
                ->paginate(25);
        } else {
            // No orders for unauthorized users
            $fabOrders = collect();
        }

        // Load minimal required data for dropdowns
        $anomalies = Anomaly::select('AnoID', 'Libele')->get();
        $chaines = Chaine::select('id', 'Num_chaine as name')
                    ->with(['chef' => function($query) {
                        $query->select('id', 'name');
                    }])
                    ->get();
        $clients = Client::select('id', 'designation')->get();
        
        // Get users with Chef de Chaine role
        $chefRole = Role::where('label', 'Chef de Chaine')->first();
        $chefs = [];
        
        if ($chefRole) {
            $chefs = User::where('role_id', $chefRole->id)
                        ->select('id', 'name')
                        ->get();
        }
        
        // Pass productRefId for JavaScript use if available
        $productRefIds = $fabOrders->pluck('ref_id')->filter()->unique()->values();

        $pendingQualityCount = Quality::whereHas('fabOrder', function ($query) {
            $query->where('Statut_of', 'pending');
        })->count();

        return view('quality.index', compact('fabOrders', 'clients', 'chaines', 'productRefIds', 
                                             'anomalies', 'pendingQualityCount', 'chefs'));
    }

    /**
     * Handle DataTables AJAX request for faster data loading
     */
    public function getQualityData(Request $request)
    {
        $user = auth()->user();
        
        // Start building the query with optimized joins
        $query = FabOrder::select([
            'fab_orders.id',
            'fab_orders.OFID',
            'fab_orders.saleOrderId',
            'fab_orders.Pf_Qty',
            'fab_orders.Tester_qty',
            'fab_orders.Set_qty',
            'p.product_name',
            'p.ref_id',
            'c.designation as client_designation',
            DB::raw('COALESCE(ch.Num_chaine, "N/A") as chaine_name'),
            'u.id as chef_id',
            'u.name as chef_name',
            DB::raw('IFNULL(SUM(cd.Qty_NC), 0) as totalQtyC')
        ])
        ->leftJoin('products as p', 'fab_orders.Prod_ID', '=', 'p.id')
        ->leftJoin('clients as c', 'fab_orders.client_id', '=', 'c.id')
        ->leftJoin('chaine as ch', 'fab_orders.chaineID', '=', 'ch.id')
        ->leftJoin('users as u', 'ch.chef_de_chaine_id', '=', 'u.id')
        ->leftJoin('conformity_details as cd', 'fab_orders.ID', '=', 'cd.fk_OFID')
        ->groupBy('fab_orders.id', 'fab_orders.OFID', 'fab_orders.saleOrderId', 'fab_orders.Pf_Qty', 
                'fab_orders.Tester_qty', 'fab_orders.Set_qty', 'p.product_name', 'p.ref_id', 
                'c.designation', 'ch.Num_chaine', 'u.id', 'u.name');
        
        // Role-based filtering
        if (!in_array($user->role_id, [1, 3])) {
            if ($user->role_id == 3) {
                // Quality Agent (3) only sees orders where they are responsible
                $query->whereExists(function ($subquery) use ($user) {
                    $subquery->select(DB::raw(1))
                            ->from('chaine')
                            ->whereColumn('chaine.id', 'fab_orders.chaineID')
                            ->where('chaine.responsable_QLTY_id', $user->id);
                });
            } else {
                // Return empty for unauthorized users
                return response()->json([
                    'draw' => $request->input('draw', 1),
                    'recordsTotal' => 0,
                    'recordsFiltered' => 0,
                    'data' => []
                ]);
            }
        }
        
        // Handle chef filter
        if ($request->has('chef_id') && !empty($request->input('chef_id'))) {
            $chefId = $request->input('chef_id');
            $query->where('ch.chef_de_chaine_id', $chefId);
        }
         // Handle client filter
        if ($request->has('client_name') && !empty($request->input('client_name'))) {
            $query->where('c.designation', $request->input('client_name'));
        }
        // Handle search
        if ($request->has('search') && !empty($request->input('search.value'))) {
            $searchValue = $request->input('search.value');
            $query->where(function($q) use ($searchValue) {
                $q->where('fab_orders.OFID', 'like', "%{$searchValue}%")
                  ->orWhere('c.designation', 'like', "%{$searchValue}%")
                  ->orWhere('fab_orders.saleOrderId', 'like', "%{$searchValue}%")
                  ->orWhere('p.product_name', 'like', "%{$searchValue}%");
            });
        }
        
        // Get total count
        $recordsTotal = $query->count(DB::raw('DISTINCT fab_orders.id'));
        
        // Apply ordering
        if ($request->has('order')) {
            $order = $request->input('order.0');
            $columnIndex = $order['column'];
            $columnName = $request->input("columns.{$columnIndex}.data");
            
            // Map frontend column names to actual DB columns
            $columnMap = [
                'OFID' => 'fab_orders.OFID',
                'client_designation' => 'c.designation',
                'saleOrderId' => 'fab_orders.saleOrderId',
                'product_name' => 'p.product_name',
                'Pf_Qty' => 'fab_orders.Pf_Qty'
            ];
            
            if (isset($columnMap[$columnName])) {
                $query->orderBy($columnMap[$columnName], $order['dir']);
            }
        } else {
            // Default ordering
            $query->orderBy('fab_orders.id', 'desc');
        }
        
        // Apply pagination
        $start = $request->input('start', 0);
        $length = $request->input('length', 100);
        $query->skip($start)->take($length);
        
        // Get filtered count
        $recordsFiltered = $recordsTotal;
        
        // Get data
        $data = $query->get();
        
        // Process data for display
        $processedData = $data->map(function($item) {
            // Calculate conformity percentage
            $pf = (float)($item->Pf_Qty ?? 0);
            $tester = (float)($item->Tester_qty ?? 0);
            $set = (float)($item->Set_qty ?? 0);
            $nc = (float)($item->totalQtyC ?? 0);
            $total = $pf + $tester + $set;
            $conformity = $total > 0 ? (($total - $nc) / $total) * 100 : 0;
            
            return [
                'id' => $item->id,
                'OFID' => $item->OFID,
                'client_designation' => $item->client_designation ?? 'N/A',
                'saleOrderId' => $item->saleOrderId,
                'chef_id' => $item->chef_id,
                'chef_name' => $item->chef_name,
                'product_name' => $item->product_name ?? 'N/A',
                'Pf_Qty' => $item->Pf_Qty ?? 'Not Provided',
                'Tester_qty' => $item->Tester_qty ?? 'Not Provided',
                'Set_qty' => $item->Set_qty ?? 'Not Provided',
                'conformity' => number_format($conformity, 2) . '%',
                'ref_id' => $item->ref_id
            ];
        });
        
        return response()->json([
            'draw' => $request->input('draw', 1),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $processedData
        ]);
    }

    public function store(Request $request)
    {

    }

    public function update(Request $request, Quality $quality)
    {
        $request->validate([
            'QtyConform' => 'required|integer|min:0',
            'QtyNConform' => 'required|integer|min:0',
            'RespDefaut' => 'required|string',
            'DateInterv' => 'nullable|date',
            'Qlty_comment' => 'nullable|string',
        ]);

        $quality->update($request->all());

        return redirect()->route('quality.index')->with('success', 'Quality ticket updated successfully.');
    }

    public function destroy(Quality $quality)
    {
        $quality->delete();
        return redirect()->route('quality.index')->with('success', 'Quality ticket deleted successfully.');
    }
    public function storeOrUpdate(Request $request)
    {
        // Remove debugging statement
        $request->validate([
            'chaineID' => 'required|exists:chaine,id',
            'OF_ID' => 'required|exists:fab_orders,id',
            'AnoID' => 'required|exists:anomalies,AnoID',
            'QtyConform' => 'required|integer|min:0',
            'fk_OFID' => 'required|integer|min:0',
            'QtyNConform' => 'required|integer|min:0',
            'RespDefaut' => 'required|string|in:Operator,Machine,Process',
            'DateInterv' => 'nullable|date',
            'Qlty_comment' => 'nullable|string',
        ]);

        // Check if quality record exists for this OF_ID
        $quality = Quality::where('OF_ID', $request->OF_ID)->first();

        if ($quality) {
            // Update existing record
            $quality->update($request->all());
        } else {
            // Create new quality record
            Quality::create([
                'chaineID' => $request->chaineID,
                'OF_ID' => $request->OF_ID,
                'fk_OFID' => $request->fk_OFID,
                'AnoID' => $request->AnoID,
                'QtyConform' => $request->QtyConform,
                'QtyNConform' => $request->QtyNConform,
                'RespDefaut' => $request->RespDefaut,
                'DateInterv' => $request->DateInterv,
                'Qlty_comment' => $request->Qlty_comment,
            ]);        
        }

        return redirect()->route('quality.index')->with('success', 'Quality ticket saved successfully.');
    }

    public function create($OFID, $fk_OFID, $ref_id)
    {
        // Get the order and product name
        $order = FabOrder::with('product')->findOrFail($fk_OFID);
        $productName = $order->product->product_name ?? 'N/A';


        $anomalies = Anomaly::all();

        // Pass OFID, fk_OFID, ref_id, anomalies, and product name to the view
        return view('quality.create', compact('OFID', 'fk_OFID', 'ref_id', 'anomalies', 'productName'));
    }

    public function storeDetails(Request $request)
    {
        // Debug log the incoming request
        \Log::info('Quality Details - Incoming Request Data', [
            'all_data' => $request->all(),
            'default_list' => $request->input('default_list'),
            'user_id' => auth()->id(),
            'ip' => $request->ip()
        ]);

        try {
            // Validate the request
            $validator = \Validator::make($request->all(), [
                'OFID' => 'required|string',
                'fk_OFID' => 'required',
                'total_NC' => 'required|integer|min:0',
                'type_product' => 'required|string|in:PF,Tester,Set',
                'responsibility' => 'required|string|in:Main d\'oeuvre,Machine,Fournisseur',
                'comment' => 'nullable|string',
                'default_list' => 'required|exists:default_entries,id',
                'details' => 'required|array|min:1',
                'details.*.category' => 'required',
                'details.*.component' => 'required',
                'details.*.qty_nc' => 'required|integer|min:1'
            ]);

            if ($validator->fails()) {
                \Log::error('Quality Details - Validation failed', [
                    'errors' => $validator->errors()->toArray(),
                    'input' => $request->all()
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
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
                    'default' => $request->input('default_list') // Already have the ID
                ];

                \Log::info('Quality Details - Processing static fields', $staticFields);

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
                    
                    $savedRecord = ConformityDetail::create($recordData);
                    \Log::info("Record created", [
                        'id' => $savedRecord->id,
                        'default_value' => $savedRecord->default
                    ]);
                    
                    $totalSaved++;
                }

                DB::commit();

                \Log::info('Quality Details - Successfully saved all records', [
                    'total_saved' => $totalSaved
                ]);

                return response()->json([
                    'success' => true,
                    'message' => $totalSaved . ' enregistrement(s) sauvegardé(s) avec succès!',
                    'redirect' => route('quality.index')
                ]);

            } catch (\Exception $e) {
                DB::rollback();
                \Log::error('Quality Details - Error during save', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de la sauvegarde: ' . $e->getMessage()
                ], 500);
            }
        } catch (\Exception $e) {
            \Log::error('Quality Details - Unexpected error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Une erreur inattendue est survenue: ' . $e->getMessage()
            ], 500);
        }
    }

}
