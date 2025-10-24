<?php

namespace App\Http\Controllers;

use App\Models\Laquage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class LaquageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Laquage::query();

        // Filtre par status
        if ($request->has('status') && is_array($request->status)) {
            $query->whereIn('status', $request->status);
        }

        // Recherche globale
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('client', 'like', "%{$search}%")
                  ->orWhere('commande', 'like', "%{$search}%")
                  ->orWhere('OFID', 'like', "%{$search}%")
                  ->orWhere('designation', 'like', "%{$search}%")
                  ->orWhere('ordre', 'like', "%{$search}%");
            });
        }

        // Récupérer les laquages avec les quantités fabriquées
        $laquages = $query->leftJoin('declarations_laquage', 'laquage.id', '=', 'declarations_laquage.laquage_id')
            ->select('laquage.*', 
                DB::raw('SUM(COALESCE(declarations_laquage.quantite_fabriquee, 0)) as quantite_fabriquee_total'))
            ->groupBy('laquage.id', 'laquage.ordre', 'laquage.client', 'laquage.commande', 'laquage.OFID', 
                     'laquage.designation', 'laquage.date_production', 'laquage.quantite_planifie', 'laquage.status', 
                     'laquage.created_at', 'laquage.updated_at')
            ->orderBy('laquage.ordre', 'asc') // Trier par ordre
            ->orderBy('laquage.created_at', 'desc')
            ->get();

        // Calculer le taux de réalisation pour chaque laquage
        $laquages->each(function($laquage) {
            $laquage->taux_realisation = $laquage->quantite_planifie > 0 
                ? round(($laquage->quantite_fabriquee_total / $laquage->quantite_planifie) * 100, 2)
                : 0;
        });
        
        // Récupérer toutes les commandes pour le dropdown
        $commandes = DB::table('planning')
            ->select('N_commande')
            ->distinct()
            ->whereNotNull('N_commande')
            ->orderBy('N_commande')
            ->get();

        return view('laquage.index', compact('laquages', 'commandes'));
    }

    /**
     * Générer le prochain OFID
     */
    private function generateNextOFID()
    {
        // Récupérer le dernier OFID en convertissant en entier pour un tri correct
        $lastLaquage = Laquage::whereNotNull('OFID')
            ->where('OFID', '!=', '')
            ->orderByRaw('CAST(OFID AS UNSIGNED) DESC')
            ->first();
        
        if (!$lastLaquage || empty($lastLaquage->OFID)) {
            return '0001'; // Premier OFID
        }
        
        // Extraire le numéro et l'incrémenter
        $lastNumber = (int) $lastLaquage->OFID;
        $nextNumber = $lastNumber + 1;
        
        // Formater avec des zéros devant (4 chiffres)
        return str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Générer le prochain numéro d'ordre
     */
    private function generateNextOrdre()
    {
        $lastOrdre = Laquage::max('ordre');
        return $lastOrdre ? $lastOrdre + 1 : 1;
    }

    /**
     * Récupérer les détails d'une commande
     */
    public function getCommandeDetails(Request $request)
    {
        // Retourner seulement l'OFID généré
        return response()->json([
            'ofid' => $this->generateNextOFID()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Générer automatiquement l'OFID seulement
        $ofid = $this->generateNextOFID();
        
        $validator = Validator::make($request->all(), [
            'ordre' => 'nullable|integer|min:1',
            'client' => 'required|string|max:255',
            'commande' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'date_production' => 'required|date',
            'quantite_planifie' => 'required|integer|min:1',
            'status' => 'required|in:' . implode(',', Laquage::getValidStatuses())
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $data = $validator->validated();
            $data['OFID'] = $ofid; // Ajouter l'OFID généré
            
            Laquage::create($data);
            
            return redirect()->route('laquage.index')
                ->with('success', 'Ordre de production ajouté avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'ajout : ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Laquage $laquage)
    {
        $validator = Validator::make($request->all(), [
            'ordre' => 'nullable|integer|min:1',
            'client' => 'required|string|max:255',
            'commande' => 'required|string|max:255',
            'OFID' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'date_production' => 'required|date',
            'quantite_planifie' => 'required|integer|min:1',
            'status' => 'required|in:' . implode(',', Laquage::getValidStatuses())
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $laquage->update($validator->validated());
            
            return redirect()->route('laquage.index')
                ->with('success', 'Ordre de production modifié avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la modification : ' . $e->getMessage());
        }
    }

    /**
     * Update order quickly via AJAX
     */
    public function updateOrdre(Request $request, Laquage $laquage)
    {
        $validator = Validator::make($request->all(), [
            'ordre' => 'nullable|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Valeur invalide'
            ], 400);
        }

        try {
            $laquage->update(['ordre' => $request->ordre]);
            
            return response()->json([
                'success' => true,
                'message' => 'Ordre mis à jour avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour'
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Laquage $laquage)
    {
        try {
            $laquage->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Ordre de production supprimé avec succès.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression : ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Search products for laquage dropdown
     */
    public function searchProducts(Request $request)
    {
        $searchTerm = $request->get('searchTerm', '');
        
        $products = DB::table('products')
            ->where('product_name', 'like', '%' . $searchTerm . '%')
            ->select('product_name', 'component_code as ofid')
            ->limit(10)
            ->get();
        
        // Debug pour voir ce qu'on récupère
        \Log::info('Products search result:', ['term' => $searchTerm, 'count' => $products->count(), 'data' => $products->toArray()]);
            
        return response()->json($products);
    }

    /**
     * Search clients for laquage dropdown
     */
    public function searchClients(Request $request)
    {
        $searchTerm = $request->get('searchTerm', '');
        
        $clients = DB::table('clients')
            ->where('name', 'like', '%' . $searchTerm . '%')
            ->select('name')
            ->limit(10)
            ->get();
            
        return response()->json($clients);
    }

    /**
     * Search orders for laquage dropdown
     */
    public function searchOrders(Request $request)
    {
        $searchTerm = $request->get('searchTerm', '');
        
        $orders = DB::table('fab_orders')
            ->where('OFID', 'like', '%' . $searchTerm . '%')
            ->orWhere('prod_name', 'like', '%' . $searchTerm . '%')
            ->orWhere('saleOrderId', 'like', '%' . $searchTerm . '%')
            ->select('OFID', 'prod_name', 'saleOrderId as commande')
            ->limit(10)
            ->get();
            
        return response()->json($orders);
    }
}