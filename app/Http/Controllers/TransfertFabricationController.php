<?php

namespace App\Http\Controllers;

use App\Models\TransfertFabrication;
use App\Models\FabOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TransfertFabricationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Filter to show only records created today
        $today = now()->startOfDay();
        $tomorrow = now()->addDay()->startOfDay();
        
        $transferts = TransfertFabrication::whereBetween('created_at', [$today, $tomorrow])
                                         ->orderBy('created_at', 'desc')
                                         ->get();
        
        // Get sale orders for the dropdown - simplified to show only saleOrderId
        $saleOrders = FabOrder::select('saleOrderId')
                              ->distinct()
                              ->whereNotNull('saleOrderId')
                              ->where('saleOrderId', '!=', '')
                              ->orderBy('saleOrderId')
                              ->get();
        
        // Get current date for display
        $currentDate = now()->format('d/m/Y');
        
        return view('transfert-fabrication.index', compact('transferts', 'saleOrders', 'currentDate'));
    }

    /**
     * Get sale orders for AJAX requests
     */
    public function getSaleOrders(Request $request)
    {
        try {
            $search = $request->input('search', '');
            
            Log::info('Fetching sale orders', ['search' => $search]);
            
            $query = FabOrder::select('saleOrderId')
                            ->distinct()
                            ->whereNotNull('saleOrderId')
                            ->where('saleOrderId', '!=', '');
            
            if (!empty($search)) {
                $query->where('saleOrderId', 'like', "%{$search}%");
            }
            
            $saleOrders = $query->orderBy('saleOrderId')
                               ->limit(50)
                               ->get()
                               ->map(function($order) {
                                   return [
                                       'id' => $order->saleOrderId,
                                       'text' => $order->saleOrderId
                                   ];
                               });
            
            Log::info('Sale orders fetched successfully', ['count' => $saleOrders->count()]);
            
            return response()->json($saleOrders);
            
        } catch (\Exception $e) {
            Log::error('Error fetching sale orders', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json(['error' => 'Erreur lors du chargement des commandes'], 500);
        }
    }

    /**
     * Get all products from products table (no duplicates)
     */
    public function getAllProducts(Request $request)
    {
        try {
            $search = $request->input('search', '');
            
            Log::info('Fetching all products', ['search' => $search]);
            
            $query = \App\Models\Product::select('product_name')
                                       ->whereNotNull('product_name')
                                       ->where('product_name', '!=', '')
                                       ->distinct();
            
            if (!empty($search)) {
                $query->where('product_name', 'like', "%{$search}%");
            }
            
            $products = $query->orderBy('product_name')
                              ->get()
                              ->map(function($product) {
                                  return [
                                      'id' => $product->product_name,
                                      'text' => $product->product_name
                                  ];
                              });
            
            Log::info('All products fetched successfully', ['count' => $products->count()]);
            
            return response()->json($products);
            
        } catch (\Exception $e) {
            Log::error('Error fetching all products', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json(['error' => 'Erreur lors du chargement des produits'], 500);
        }
    }

    /**
     * Get products by sale order ID (legacy method - kept for backward compatibility)
     */
    public function getProductsBySaleOrder(Request $request)
    {
        try {
            $saleOrderId = $request->input('saleOrderId');
            
            if (empty($saleOrderId)) {
                return response()->json(['error' => 'Sale Order ID is required'], 400);
            }
            
            Log::info('Fetching products for sale order', ['saleOrderId' => $saleOrderId]);
            
            $products = FabOrder::where('saleOrderId', $saleOrderId)
                              ->whereNotNull('prod_name')
                              ->where('prod_name', '!=', '')
                              ->select('prod_name')
                              ->distinct()
                              ->orderBy('prod_name')
                              ->get()
                              ->map(function($order) {
                                  return [
                                      'id' => $order->prod_name,
                                      'text' => $order->prod_name
                                  ];
                              });
            
            Log::info('Products fetched successfully', ['count' => $products->count()]);
            
            return response()->json($products);
            
        } catch (\Exception $e) {
            Log::error('Error fetching products', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json(['error' => 'Erreur lors du chargement des produits'], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Get sale orders with client information for the dropdown
        $saleOrders = FabOrder::select('saleOrderId')
                              ->distinct()
                              ->whereNotNull('saleOrderId')
                              ->where('saleOrderId', '!=', '')
                              ->orderBy('saleOrderId')
                              ->get()
                              ->map(function($order) {
                                  // Get the latest record for this sale order with client info
                                  $latestOrder = FabOrder::where('saleOrderId', $order->saleOrderId)
                                                        ->with('client:id,name,designation')
                                                        ->orderBy('id', 'desc')
                                                        ->first();
                                  
                                  return (object) [
                                      'saleOrderId' => $order->saleOrderId,
                                      'client_designation' => $latestOrder && $latestOrder->client ? ($latestOrder->client->designation ?? $latestOrder->client->name ?? '') : ''
                                  ];
                              });
        
        // Check if user has Agent logistique role for default status
        $isAgentLogistique = auth()->user() && auth()->user()->role && auth()->user()->role->label === 'Agent logistique';
        
        return view('transfert-fabrication.create', compact('saleOrders', 'isAgentLogistique'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $userRole = auth()->user()->role->label;
        
        $validated = $request->validate([
            'Num_comm' => 'required|string|max:255',
            'client' => 'required|string|max:255',
            'product' => 'required|string|max:255',
            'Qty_Box' => 'required|integer|min:0',
            'unit_perbox' => 'nullable|integer|min:0',
            'qty_unit' => 'required|integer|min:0',
            'total_qty' => 'nullable|integer|min:0',
            'Num_pal' => 'required|integer|min:0',
            'mouvement' => 'required|string|max:255',
            'statut' => 'required|string|max:255',
            'comment' => 'nullable|string|max:1000',
        ]);
        
        // Validate mouvement based on user role
        if ($userRole === 'Agent logistique' && $validated['mouvement'] !== 'A->M') {
            return back()->withInput()->withErrors(['mouvement' => 'Les agents logistiques ne peuvent créer que des transferts A->M.']);
        }
        
        if ($userRole === 'Agent magasin' && $validated['mouvement'] !== 'M->A') {
            return back()->withInput()->withErrors(['mouvement' => 'Les agents magasin ne peuvent créer que des transferts M->A.']);
        }

        try {
            // Check for duplicate submission within the last 30 seconds
            $recentTransfert = TransfertFabrication::where('Num_comm', $validated['Num_comm'])
                ->where('client', $validated['client'])
                ->where('product', $validated['product'])
                ->where('Num_pal', $validated['Num_pal'])
                ->where('mouvement', $validated['mouvement'])
                ->where('created_by', auth()->user()->name ?? 'System')
                ->where('created_at', '>=', now()->subSeconds(30))
                ->first();
            
            if ($recentTransfert) {
                Log::warning('Duplicate transfert fabrication submission prevented', [
                    'user' => auth()->user()->name,
                    'data' => $validated
                ]);
                
                return redirect()->route('transfert-fabrication.index')
                               ->with('warning', 'Un transfert identique a déjà été créé récemment. Vérifiez la liste des transferts.');
            }
            
            // Add user tracking
            $validated['created_by'] = auth()->user()->name ?? 'System';
            $validated['updated_by'] = auth()->user()->name ?? 'System';
            
            TransfertFabrication::create($validated);
            
            Log::info('Transfert fabrication created successfully', $validated);
            
            return redirect()->route('transfert-fabrication.index')
                           ->with('success', 'Transfert de fabrication créé avec succès!');
        } catch (\Exception $e) {
            Log::error('Error creating transfert fabrication', [
                'error' => $e->getMessage(),
                'data' => $validated
            ]);
            
            return back()->withInput()->withErrors(['error' => 'Erreur lors de la création du transfert.']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(TransfertFabrication $transfertFabrication)
    {
        return view('transfert-fabrication.show', compact('transfertFabrication'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TransfertFabrication $transfertFabrication)
    {
        // Get sale orders for the dropdown
        $saleOrders = FabOrder::with('client')
            ->select('saleOrderId', 'client_id')
            ->distinct()
            ->orderBy('saleOrderId')
            ->get()
            ->map(function($order) {
                return (object) [
                    'saleOrderId' => $order->saleOrderId,
                    'client_designation' => $order->client ? $order->client->designation : 'N/A'
                ];
            });

        return view('transfert-fabrication.edit', compact('transfertFabrication', 'saleOrders'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TransfertFabrication $transfertFabrication)
    {
        $userRole = auth()->user()->role->label;
        $canEditAll = true;
        $canEditStatusOnly = false;
        
        // If status is "Récéptionné", no editing allowed for anyone
        if ($transfertFabrication->statut === 'Récéptionné') {
            $canEditAll = false;
            $canEditStatusOnly = false;
        }
        // If status is "Envoyé", check if user is the creator or the other agent
        elseif ($transfertFabrication->statut === 'Envoyé') {
            // Check if current user is the creator
            $isCreator = ($transfertFabrication->created_by === auth()->user()->name);
            
            if ($isCreator) {
                // Creator can edit everything
                $canEditAll = true;
                $canEditStatusOnly = false;
            } else {
                // Other agent can only edit status
                $canEditAll = false;
                $canEditStatusOnly = true;
            }
        }
        
        // If user cannot edit at all, redirect with error
        if (!$canEditAll && !$canEditStatusOnly) {
            return redirect()->route('transfert-fabrication.index')
                           ->with('error', 'Vous n\'êtes pas autorisé à modifier ce transfert.');
        }
        
        // Define validation rules based on permissions
        $validationRules = [];
        
        if ($canEditAll) {
            // User can edit all fields
            $validationRules = [
                'Num_comm' => 'required|string|max:255',
                'client' => 'required|string|max:255',
                'product' => 'required|string|max:255',
                'Qty_Box' => 'required|integer|min:0',
                'unit_perbox' => 'nullable|integer|min:0',
                'qty_unit' => 'required|integer|min:0',
                'total_qty' => 'nullable|integer|min:0',
                'Num_pal' => 'required|integer|min:0',
                'mouvement' => 'required|string|max:255',
                'statut' => 'required|string|max:255',
                'comment' => 'nullable|string|max:1000',
            ];
        } else {
            // User can only edit status
            $validationRules = [
                'statut' => 'required|string|max:255',
            ];
        }
        
        $validated = $request->validate($validationRules);

        try {
            // Add user tracking for updates
            $validated['updated_by'] = auth()->user()->name ?? 'System';
            
            // Only update fields that user is allowed to edit
            if ($canEditAll) {
                $transfertFabrication->update($validated);
            } else {
                // Only update status
                $transfertFabrication->update([
                    'statut' => $validated['statut'],
                    'updated_by' => $validated['updated_by']
                ]);
            }
            
            Log::info('Transfert fabrication updated successfully', [
                'id' => $transfertFabrication->id,
                'data' => $validated
            ]);
            
            return redirect()->route('transfert-fabrication.index')
                           ->with('success', 'Transfert de fabrication mis à jour avec succès!');
        } catch (\Exception $e) {
            Log::error('Error updating transfert fabrication', [
                'id' => $transfertFabrication->id,
                'error' => $e->getMessage(),
                'data' => $validated
            ]);
            
            return back()->withInput()->withErrors(['error' => 'Erreur lors de la mise à jour du transfert.']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TransfertFabrication $transfertFabrication)
    {
        try {
            $transfertFabrication->delete();
            
            Log::info('Transfert fabrication deleted successfully', [
                'id' => $transfertFabrication->id
            ]);
            
            return redirect()->route('transfert-fabrication.index')
                           ->with('success', 'Transfert de fabrication supprimé avec succès!');
        } catch (\Exception $e) {
            Log::error('Error deleting transfert fabrication', [
                'id' => $transfertFabrication->id,
                'error' => $e->getMessage()
            ]);
            
            return back()->withErrors(['error' => 'Erreur lors de la suppression du transfert.']);
        }
    }

    /**
     * Check status changes for real-time updates
     */
    public function statusCheck()
    {
        try {
            // Get all transferts with their current status
            $transferts = TransfertFabrication::select('id', 'statut', 'updated_at')
                ->orderBy('updated_at', 'desc')
                ->get()
                ->map(function($transfer) {
                    return [
                        'id' => $transfer->id,
                        'statut' => $transfer->statut,
                        'updated_at' => $transfer->updated_at->toISOString()
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $transferts,
                'timestamp' => now()->toISOString()
            ]);
        } catch (\Exception $e) {
            Log::error('Error checking transfert statuses', [
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de la vérification des statuts'
            ], 500);
        }
    }

    /**
     * Display the Rapport Fabrication page
     */
    public function rapport()
    {
        $transferts = TransfertFabrication::orderBy('created_at', 'desc')->get();
        
        return view('transfert-fabrication.rapport', compact('transferts'));
    }

    /**
     * Process Excel data with grouping logic
     */
    public function processExcelData(Request $request)
    {
        try {
            // Get date filter from request
            $dateFilter = $request->input('date_filter');
            
            // Build query with optional date filter
            $query = TransfertFabrication::query();
            
            if ($dateFilter) {
                $query->whereDate('created_at', $dateFilter);
            }
            
            $transferts = $query->orderBy('created_at', 'desc')->get();
            
            // Group data by Client, Produit, and Commande
            $groupedData = [];
            
            foreach ($transferts as $transfert) {
                $key = $transfert->client . '|' . $transfert->product . '|' . $transfert->Num_comm;
                
                if (!isset($groupedData[$key])) {
                    $groupedData[$key] = [
                        'Commande' => $transfert->Num_comm,
                        'Client' => $transfert->client,
                        'Produit' => $transfert->product,
                        'Quantité Boîtes' => 0,
                        'Unité/Boîte' => 0,
                        'Quantité Unités' => 0,
                        'Total Quantité' => 0,
                        'Date' => $transfert->created_at->format('d/m/Y'),
                        'count' => 0
                    ];
                }
                
                // Sum the quantities
                $groupedData[$key]['Quantité Boîtes'] += $transfert->Qty_Box ?? 0;
                $groupedData[$key]['Unité/Boîte'] += $transfert->unit_perbox ?? 0;
                $groupedData[$key]['Quantité Unités'] += $transfert->qty_unit ?? 0;
                $groupedData[$key]['Total Quantité'] += $transfert->total_qty ?? ($transfert->Qty_Box * $transfert->qty_unit);
                $groupedData[$key]['count']++;
            }
            
            // Convert to array and remove the count field
            $processedData = array_map(function($item) {
                unset($item['count']);
                return $item;
            }, $groupedData);
            
            // Sort by Client, then Produit, then Commande
            usort($processedData, function($a, $b) {
                $clientCompare = strcmp($a['Client'], $b['Client']);
                if ($clientCompare !== 0) return $clientCompare;
                
                $produitCompare = strcmp($a['Produit'], $b['Produit']);
                if ($produitCompare !== 0) return $produitCompare;
                
                return strcmp($a['Commande'], $b['Commande']);
            });
            
            return response()->json([
                'success' => true,
                'data' => $processedData,
                'total_groups' => count($processedData),
                'original_records' => $transferts->count(),
                'date_filter' => $dateFilter,
                'date_range' => $this->getDateRange($transferts)
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error processing Excel data: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors du traitement des données: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get date range information from transferts
     */
    private function getDateRange($transferts)
    {
        if ($transferts->isEmpty()) {
            return null;
        }

        $dates = $transferts->pluck('created_at')->sort();
        $minDate = $dates->first();
        $maxDate = $dates->last();

        return [
            'min_date' => $minDate->format('d/m/Y'),
            'max_date' => $maxDate->format('d/m/Y'),
            'min_datetime' => $minDate->format('d/m/Y H:i'),
            'max_datetime' => $maxDate->format('d/m/Y H:i')
        ];
    }

    /**
     * Export processed data to Excel
     */
    public function exportProcessedExcel(Request $request)
    {
        try {
            // Get processed data
            $response = $this->processExcelData($request);
            $data = json_decode($response->getContent(), true);
            
            if (!$data['success']) {
                return response()->json($data, 500);
            }
            
            $processedData = $data['data'];
            
            // Generate filename with timestamp
            $filename = 'rapport_fabrication_grouped_' . now()->format('Y-m-d_H-i-s') . '.xlsx';
            
            // Get date information for export
            $dateInfo = $data['date_range'];
            $dateFilter = $data['date_filter'];
            
            // Use Laravel Excel to export
            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\TransfertFabricationGroupedExport($processedData, $dateInfo, $dateFilter),
                $filename
            );
            
        } catch (\Exception $e) {
            Log::error('Error exporting Excel: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de l\'export Excel: ' . $e->getMessage()
            ], 500);
        }
    }

}
