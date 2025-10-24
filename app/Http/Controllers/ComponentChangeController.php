<?php

namespace App\Http\Controllers;

use App\Models\ComponentChange;
use App\Models\FabOrder;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ComponentChangeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('web');
    }

    public function index()
    {
        $changes = ComponentChange::with(['fabOrder', 'originalProduct', 'newProduct'])->get();
        $fabOrders = FabOrder::select('OFID', 'saleOrderId', 'prod_name')->get();
        $products = Product::whereNotNull('component_name')
                         ->whereNotNull('component_code')
                         ->get();
        return view('component-changes.index', compact('changes', 'fabOrders', 'products'));
    }
    public function searchOF(Request $request)
    {
        $query = $request->input('query');

        $results = FabOrder::where('OFID', 'LIKE', "%{$query}%")
            ->with('product') 
            ->limit(15)
            ->get()
            ->map(function ($order) {
                return [
                    'OFID' => $order->OFID,
                    'saleOrderId' => $order->saleOrderId,
                    'prod_name' => $order->prod_name,
                ];
            });

        return response()->json($results);
    }

    


    public function store(Request $request)
    {
        $request->validate([
            'of_id' => 'required|string',
            'commande' => 'required|string',
            'nom_du_produit' => 'required|string',
            'original_product_id' => 'required|exists:products,component_code',
            'new_product_id' => 'required|exists:products,component_code|different:original_product_id',
            'comment' => 'nullable|string'
        ]);

        try {
            // Vérifier si les produits existent
            $originalProduct = Product::where('component_code', $request->original_product_id)->first();
            $newProduct = Product::where('component_code', $request->new_product_id)->first();

            if (!$originalProduct || !$newProduct) {
                return redirect()->back()->with('error', 'Un ou plusieurs composants n\'existent pas');
            }
            
            ComponentChange::create([
                'of_id' => $request->of_id,
                'commande' => $request->commande,
                'nom_du_produit' => trim($request->nom_du_produit),
                'original_product_id' => $request->original_product_id,
                'new_product_id' => $request->new_product_id,
                'comment' => $request->comment
            ]);

            return redirect()->back()->with('success', 'Changement de composant ajouté avec succès');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'of_id' => 'required|string',
            'commande' => 'required|string',
            'nom_du_produit' => 'required|string',
            'original_product_id' => 'required|exists:products,component_code',
            'new_product_id' => 'required|exists:products,component_code|different:original_product_id',
            'comment' => 'nullable|string'
        ]);

        try {
            $component = ComponentChange::findOrFail($id);
            $component->update([
                'of_id' => $request->of_id,
                'commande' => $request->commande,
                'nom_du_produit' => trim($request->nom_du_produit),
                'original_product_id' => $request->original_product_id,
                'new_product_id' => $request->new_product_id,
                'comment' => $request->comment
            ]);

            return redirect()->route('component-changes.index')->with('success', 'Composant mis à jour avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }


    public function destroy(ComponentChange $componentChange)
    {
        $componentChange->delete();
        return redirect()->back()->with('success', 'Changement de composant supprimé avec succès');
    }

    public function getProductsByOF($ofId)
    {
        try {
            // Récupérer l'OF avec son produit
            $fabOrder = FabOrder::with('product')->where('OFID', $ofId)->first();
            if (!$fabOrder) {
                return response()->json(['error' => 'OF non trouvé'], 404);
            }

            // Récupérer le produit principal et tous ses composants associés
            $originalProducts = Product::where(function($query) use ($fabOrder) {
                // Le produit principal de l'OF
                $query->where('id', $fabOrder->Prod_ID)
                      // Les composants qui ont le même code de référence que le produit principal
                      ->orWhere('ref_id', $fabOrder->product->ref_id);
            })
            ->whereNotNull('component_name')
            ->whereNotNull('component_code')
            ->get();

            // Récupérer tous les autres produits disponibles
            $availableProducts = Product::whereNotIn('id', $originalProducts->pluck('id'))
                                      ->whereNotNull('component_name')
                                      ->whereNotNull('component_code')
                                      ->get();

            return response()->json([
                'original_products' => $originalProducts,
                'available_products' => $availableProducts
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Une erreur est survenue lors de la récupération des produits'], 500);
        }
    }

    public function getCommandeByOF($ofId)
    {
        try {
            $fabOrder = FabOrder::where('OFID', $ofId)->first();

            if (!$fabOrder) {
                return response()->json(['error' => 'OF non trouvé'], 404);
            }

            return response()->json([
                'commande' => $fabOrder->saleOrderId
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Une erreur est survenue lors de la récupération de la commande'], 500);
        }
    }

    public function getProdNameByOF($ofId)
    {
        try {
            $fabOrder = FabOrder::where('OFID', $ofId)->first();

            if (!$fabOrder) {
                return response()->json(['error' => 'OF non trouvé'], 404);
            }

            return response()->json([
                'prod_name' => $fabOrder->prod_name
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Une erreur est survenue lors de la récupération du nom du produit'], 500);
        }
    }

    public function autocompleteOF(Request $request)
    {
        $query = $request->input('q');
        $results = FabOrder::where('OFID', 'LIKE', "%{$query}%")
            ->limit(15)
            ->get(['OFID as id', 'OFID as text']);
        return response()->json(['results' => $results]);
    }

    public function autocompleteComponent(Request $request)
    {
        $search = $request->input('q');
        $ofId = $request->input('of_id');
        $type = $request->input('type'); // 'original' or 'new'
        $nomDuProduit = $request->input('nom_du_produit');

        // Try to find the OF, but don't fail if not found
        $fabOrder = null;
        if ($ofId) {
            $fabOrder = FabOrder::with('product')->whereRaw('TRIM(OFID) = ?', [trim($ofId)])->first();
        }

        if ($type === 'original' && $nomDuProduit) {
            // Return all components for the selected product name
            $products = Product::where('product_name', $nomDuProduit)
                ->where(function($query) use ($search) {
                    $query->where('component_name', 'LIKE', "%{$search}%")
                          ->orWhere('component_code', 'LIKE', "%{$search}%");
                })
                ->whereNotNull('component_name')
                ->whereNotNull('component_code')
                ->select('component_code', 'component_name')
                ->distinct()
                ->limit(20)
                ->get();
        } else {
            $products = Product::where(function($query) use ($search) {
                    $query->where('component_name', 'LIKE', "%{$search}%")
                          ->orWhere('component_code', 'LIKE', "%{$search}%");
                })
                ->whereNotNull('component_name')
                ->whereNotNull('component_code')
                ->select('component_code', 'component_name')
                ->distinct()
                ->limit(20)
                ->get();
        }

        return response()->json([
            'results' => $products->map(function ($product) {
                return [
                    'component_code' => $product->component_code,
                    'component_name' => $product->component_name
                ];
            })
        ]);
    }


} 