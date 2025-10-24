<?php
namespace App\Http\Controllers;
use App\Imports\FabOrdersImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\FabOrder;
use App\Models\Product;
use App\Models\User;
use App\Models\Role;
use App\Models\Chaine;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;

class FabOrderController extends Controller
{

    public function index()
    {
        // Only load chaines for filters, not all fab orders
        $chaines = Chaine::with('chef')->get();
        return view('fab_orders.index', compact('chaines'));
    }
       /**
     * Get unique clients for dropdown filter
     */
    public function getClients()
    {
        $clients = FabOrder::with('client')
            ->whereIn('Statut_of', ['En cours', 'Planifié', 'Réalisé', 'Cloturé', 'Suspendu'])
            ->whereNotNull('client_id')
            ->get()
            ->pluck('client.designation')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return response()->json($clients);
    }


    /**
     * Get fab orders data for DataTables (server-side processing)
     */
    public function getData(Request $request)
    {
        try {
            $query = FabOrder::with(['product:id,ref_id,product_name', 'client:id,designation', 'chaine:id,Num_chaine'])
                ->leftJoin('products', 'fab_orders.Prod_ID', '=', 'products.id')
                ->leftJoin('clients', 'fab_orders.client_id', '=', 'clients.id')
                ->leftJoin('chaine', 'fab_orders.chaineID', '=', 'chaine.id')
                ->whereIn('fab_orders.Statut_of', ['En cours', 'Planifié', 'Réalisé', 'Cloturé', 'Suspendu'])
                ->select('fab_orders.*');

        // Global search
        if ($request->has('search') && !empty($request->search['value'])) {
            $searchValue = $request->search['value'];
            $query->where(function($q) use ($searchValue) {
                $q->where('fab_orders.OFID', 'like', "%{$searchValue}%")
                  ->orWhere('fab_orders.saleOrderId', 'like', "%{$searchValue}%")
                  ->orWhere('products.product_name', 'like', "%{$searchValue}%")
                  ->orWhere('products.ref_id', 'like', "%{$searchValue}%")
                  ->orWhere('clients.designation', 'like', "%{$searchValue}%");
            });
        }

        // Status filter (from checkboxes)
        if ($request->has('status_filter') && !empty($request->status_filter)) {
            $statuses = explode(',', $request->status_filter);
            $query->whereIn('fab_orders.Statut_of', $statuses);
        }

        // Chaine filter
        if ($request->has('chaine_filter') && !empty($request->chaine_filter)) {
            $query->where('fab_orders.chaineID', $request->chaine_filter);
        }

        // Client filter
        if ($request->has('client_filter') && !empty($request->client_filter)) {
            $query->where('clients.designation', $request->client_filter);
        }

        // Column-specific search
        if ($request->has('columns')) {
            foreach ($request->columns as $column) {
                if (!empty($column['search']['value'])) {
                    $searchValue = $column['search']['value'];
                    switch ($column['data']) {
                        case 0: // Client
                            $query->where('clients.designation', 'like', "%{$searchValue}%");
                            break;
                        case 1: // Sale Order
                            $query->where('fab_orders.saleOrderId', 'like', "%{$searchValue}%");
                            break;
                        case 2: // OFID
                            $query->where('fab_orders.OFID', 'like', "%{$searchValue}%");
                            break;
                        case 3: // Product
                            $query->where('products.product_name', 'like', "%{$searchValue}%");
                            break;
                    }
                }
            }
        }

        // Ordering
        if ($request->has('order')) {
            $orderColumn = $request->order[0]['column'];
            $orderDir = $request->order[0]['dir'];
            
            $columns = [
                0 => 'clients.designation',
                1 => 'fab_orders.saleOrderId',
                2 => 'fab_orders.OFID',
                3 => 'products.product_name',
                4 => 'fab_orders.chaineID',
                5 => 'fab_orders.Orderprod',
                6 => 'fab_orders.date_fabrication',
                7 => 'fab_orders.Pf_Qty',
                8 => 'fab_orders.Tester_qty',
                9 => 'fab_orders.Set_qty',
                10 => 'fab_orders.Statut_of'
            ];
            
            if (isset($columns[$orderColumn])) {
                $query->orderBy($columns[$orderColumn], $orderDir);
            }
        } else {
            $query->orderBy('fab_orders.creation_date_Of', 'desc');
        }

        // Get total records count
        $totalRecords = FabOrder::whereIn('Statut_of', ['En cours', 'Planifié', 'Réalisé', 'Cloturé', 'Suspendu'])->count();
        $filteredRecords = $query->count();

        // Pagination
        $start = $request->start ?? 0;
        $length = $request->length ?? 50;
        $fabOrders = $query->skip($start)->take($length)->get();

        // Format data for DataTables
        $data = $fabOrders->map(function($fabOrder) {
            $totalQty = ($fabOrder->Pf_Qty ?? 0) + ($fabOrder->Tester_qty ?? 0) + ($fabOrder->Set_qty ?? 0);
            
            return [
                'DT_RowId' => 'row_' . $fabOrder->id,
                'client' => $fabOrder->client->designation ?? 'N/A',
                'saleOrderId' => $fabOrder->saleOrderId,
                'OFID' => $fabOrder->OFID,
                'product_name' => $fabOrder->product->product_name ?? 'N/A',
                'product_ref' => $fabOrder->product->ref_id ?? 'N/A',
                'chaineID' => $fabOrder->chaineID,
                'Orderprod' => $fabOrder->Orderprod ?? '',
                'date_fabrication' => $fabOrder->date_fabrication ? 
                    \Carbon\Carbon::parse($fabOrder->date_fabrication)->locale('fr')->translatedFormat('d M ') : 
                    'Non fourni',
                'Pf_Qty' => $fabOrder->Pf_Qty,
                'Tester_qty' => $fabOrder->Tester_qty,
                'Set_qty' => $fabOrder->Set_qty,
                'total_qty' => $totalQty,
                'Statut_of' => $fabOrder->Statut_of,
                'actions' => $fabOrder->id
            ];
        });

            return response()->json([
                'draw' => intval($request->draw),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $filteredRecords,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            \Log::error('FabOrders DataTable Error: ' . $e->getMessage());
            return response()->json([
                'draw' => intval($request->draw),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => 'An error occurred while loading data'
            ], 500);
        }
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xls,xlsx',
        ]);

        try {
            Excel::import(new FabOrdersImport, $request->file('excel_file'));

            // Get import results from session
            $importResults = session('import_results', [
                'imported' => 0,
                'errors' => [],
                'total_rows' => 0
            ]);

            // Prepare success/error messages
            $message = "Import terminé. {$importResults['imported']} ordres importés avec succès.";
            
            if (!empty($importResults['errors'])) {
                $message .= " Erreurs: " . count($importResults['errors']) . " lignes avec problèmes.";
                
                // Store errors in session for display
                session()->flash('import_errors', $importResults['errors']);
            }

            return redirect()->route('fab_orders.index')
                ->with('success', $message)
                ->with('import_details', $importResults);

        } catch (\Exception $e) {
            Log::error('Import failed', [
                'error' => $e->getMessage(),
                'file' => $request->file('excel_file')->getClientOriginalName()
            ]);

            return redirect()->route('fab_orders.index')
                ->with('error', 'Erreur lors de l\'import: ' . $e->getMessage());
        }
    }
    public function create()
    {
        $products = Product::selectRaw('MIN(id) as id, product_name,ref_id')
            ->groupBy('product_name','ref_id')
            ->get();
        $chaines = Chaine::all();
        $users = User::all();
        $clients = Client::all();
        return view('fab_orders.create', compact('products', 'chaines','users', 'clients'));
    }
    public function updateStatus($OFID)
    {
        $decodedOFID = urldecode($OFID); // Decode the OFID from the URL

        $fabOrder = FabOrder::where('OFID', $decodedOFID)->first();

        if (!$fabOrder) {
            return response()->json(['error' => 'FabOrder not found.'], 404);
        }

        // ✅ Update the status to "Réalisé"
        $fabOrder->update(['Statut_of' => 'Réalisé']);

        return response()->json(['success' => 'Statut updated successfully.', 'new_status' => 'Réalisé']);
    }
    public function store(Request $request)
    {
        \Log::info('Store method triggered');

        DB::beginTransaction();
        try {
            $totalCreated = 0;
            $errors = [];

            // Loop through all request fields and save orders one by one
            foreach ($request->all() as $key => $value) {
                if (str_starts_with($key, 'OFID_')) {
                    $index = explode('_', $key)[1]; // Get form index

                    // Validate individually using the old rules
                    $validator = Validator::make([
                        'OFID' => $request->input("OFID_$index"),
                        'Prod_ID' => $request->input("Prod_ID_$index"),
                        'client_id' => $request->input("client_id_$index"),
                        'saleOrderId' => $request->input("saleOrderId_$index"),
                        'date_fabrication' => $request->input("date_fabrication_$index"),
                        'prod_name' => $request->input("prod_name_$index"),
                        'prod_ref' => $request->input("prod_ref_$index"),

                    ], [
                        'OFID' => 'required|string|unique:fab_orders,OFID',
                        'Prod_ID' => 'required|exists:products,id',
                        'client_id' => 'required|exists:clients,id',
                        'saleOrderId' => 'required|string',
                        'date_fabrication' => 'required|date',
                        'prod_name' => 'required|string|max:250',
                        'prod_ref' => 'required|string|max:250',
                    ]);

                    if ($validator->fails()) {
                        $errors["Formulaire #$index"] = $validator->errors()->all();

                            \Log::error("Validation failed for form #$index", $validator->errors()->toArray()); // 👈 Add this
                            $errors["Formulaire #$index"] = $validator->errors()->all();
                        continue; // Skip if validation fails
                    }

                    // Save one by one
                    FabOrder::create([
                        'OFID' => $request->input("OFID_$index"),
                        'Prod_ID' => $request->input("Prod_ID_$index"),
                        'prod_name' => $request->input("prod_name_$index"),
                        'prod_ref' => $request->input("prod_ref_$index"),
                        'chaineID' => $request->input("chaineID_$index"),
                        'client_id' => $request->input("client_id_$index"),
                        'saleOrderId' => $request->input("saleOrderId_$index"),
                        'Lot_Set' => $request->input("Lot_Set_$index"),
                        'Pf_Qty' => $request->input("Pf_Qty_$index") ?? 0,
                        'Set_qty' => $request->input("Set_qty_$index") ?? 0,
                        'Tester_qty' => $request->input("Tester_qty_$index") ?? 0,
                        'Sf_Qty' => $request->input("Sf_Qty_$index") ?? 0,
                        'date_fabrication' => $request->input("date_fabrication_$index"),
                        'Comment' => $request->input("Comment_$index"),
                        'instruction' => $request->input("instruction_$index"),

                    ]);
                    $totalCreated++;
                }
            }

            if (!empty($errors)) {
                // Show validation errors and return to the form
                return redirect()->back()->withErrors($errors)->withInput();
            }

            DB::commit();
            return redirect()->route('fab_orders.index')->with('success', "$totalCreated Ordres de fabrication créés avec succès.");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erreur lors de la création des ordres: ' . $e->getMessage());
        }
    }

    public function edit(FabOrder $fabOrder)
    {
        $products = Product::selectRaw('MIN(id) as id, product_name,ref_id')
            ->groupBy('product_name','ref_id')
            ->get();        $chaines = Chaine::all();
        $clients = Client::all();

        return view('fab_orders.edit', compact('fabOrder', 'products', 'chaines', 'clients'));
    }
    public function update(Request $request, FabOrder $fabOrder)
    {
        $request->validate([
            'OFID' => 'required|unique:fab_orders,OFID,' . $fabOrder->id,
            'Prod_ID' => 'required|exists:products,id',
            'chaineID' => 'required|exists:chaine,id',
            'saleOrderId' => 'required',
            'date_fabrication' => 'required|date',
            'client_id' => 'required|exists:clients,id',
            'Pf_Qty' => 'nullable|integer|min:0',
            'Sf_Qty' => 'nullable|integer|min:0',
            'Set_qty' => 'nullable|integer|min:0',
            'Tester_qty' => 'nullable|integer|min:0',
            'Lot_Set' => 'nullable|string',
            'instruction' => 'nullable|string',
            'Statut_of' => 'nullable|string',
        ]);

        $fabOrder->update($request->all());

        return redirect()->route('fab_orders.index')->with('success', 'Fabrication Order updated successfully.');
    }

    /**
     * Handle AJAX inline update for a single field.
     */
    public function updateField(Request $request, FabOrder $fabOrder)
    {
        $request->validate([
            'field' => 'required|in:chaineID,Orderprod',
            'value' => 'nullable'
        ]);

        $fabOrder->{$request->field} = $request->value;
        $fabOrder->save();

        return response()->json(['success' => true]);
    }


    public function getProductComponents($productId): JsonResponse
    {
        // Find the product by ID
        $product = Product::where('id', $productId)->first();

        if (!$product) {
            return response()->json(['components' => []]); // Return empty if not found
        }

        // Format response to match component structure
        $components = [
            [
                'component_name' => $product->component_name ?? 'Not Provided',
                'component_code' => $product->component_code ?? 'Not Provided',
                'quantity' => 1 // Since quantity is not in DB, assume 1
            ]
        ];

        return response()->json(['components' => $components]);
    }
    public function fabChain()
    {
        // Load all fabrication orders with related 'chaine', 'chef' (user), and 'product'
        $fabOrders = FabOrder::with(['chaine.chef', 'product'])
            ->latest('creation_date_Of') // Sort by most recent first
            ->get();

        // Retrieve all Chaines with their assigned Chef (User)
        $chaines = Chaine::with('chef')->get();

        // Retrieve all Users who are assigned as Chef de Chaine
        $users = User::whereHas('chaine')->get();

        // Pass all required variables to the view
        return view('fab_chaine.index', compact('fabOrders', 'chaines', 'users'));
    }





    public function editFabChain(FabOrder $fabOrder)
    {
        return view('fab_chaine.edit_fab_chain', compact('fabOrder'));
    }

    public function updateFabChain(Request $request, FabOrder $fabOrder)
    {
        $request->validate([
            'Lot_Jus' => 'nullable|string',
            'Valid_date' => 'nullable|date',
            'instruction' => 'nullable|string',
            'Comment_chaine' => 'nullable|string',
            'Start_Prod' => 'nullable|date',
            'End_Prod' => 'nullable|date',
            'Qty_fabrique' => 'nullable|integer|min:0',
            'Statut_of' => 'required|string|max:40',
        ]);

        $fabOrder->update($request->all());

        return redirect()->route('fab_chain.index')->with('success', 'Fabrication Order updated successfully.');
    }

    public function destroy(FabOrder $fabOrder)
{
    $fabOrder->conformityDetails()->delete(); // delete children first
    $fabOrder->delete(); // then delete parent
    return redirect()->route('fab_orders.index')->with('success', 'Fab Order deleted successfully.');
}



}
