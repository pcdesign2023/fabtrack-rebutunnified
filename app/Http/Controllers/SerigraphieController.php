<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SerigraphieDeclaration;
use Illuminate\Support\Facades\DB;
use App\Models\SeriQuality;
use App\Models\Product;
use App\Models\SerigraphieRebut;

use App\Models\DefaultEntry;
class SerigraphieController extends Controller
{
    public function index()
    {
        $data = DB::table('ofplanning')
            ->leftJoin(DB::raw('(
            SELECT OFID, SUM(qte_fab) as total_qte_fab
            FROM serigraphie_declaration
            GROUP BY OFID
        ) as serigraphie_summary'), 'ofplanning.OFID', '=', 'serigraphie_summary.OFID')
            ->select(
                'ofplanning.OFID',
                'ofplanning.commande',
                'ofplanning.prod_des',
                'ofplanning.client',
                'ofplanning.statut',
                'ofplanning.qte_reel',
                'ofplanning.qte_plan',
                'ofplanning.created_at',
                DB::raw('COALESCE(serigraphie_summary.total_qte_fab, 0) as qte_fab')
            )
            ->groupBy(
                'ofplanning.OFID',
                'ofplanning.commande',
                'ofplanning.prod_des',
                'ofplanning.client',
                'ofplanning.statut',
                'ofplanning.qte_reel',
                'ofplanning.qte_plan',
                'ofplanning.created_at',
                'serigraphie_summary.total_qte_fab'
            )
            ->orderBy('ofplanning.created_at', 'desc')
            ->get();

        return view('serigraphie.index', compact('data'));
    }
    public function updateDeclaration(Request $request, $id)
    {
        $record = SerigraphieDeclaration::findOrFail($id);
        $record->update($request->only(['date_debut', 'date_fin', 'qte_fab', 'Comment','Mat_quality','Mat_prod']));
        return response()->json(['success' => true]);
    }

    public function deleteDeclaration($id)
    {
        SerigraphieDeclaration::destroy($id);
        return response()->json(['success' => true]);
    }
    public function create($encodedOFID)
    {
        $OFID = base64_decode($encodedOFID);

        $planning = DB::table('ofplanning')->where('OFID', $OFID)->first();
        if (!$planning) {
            return redirect()->route('serigraphie.index')->with('error', 'OF introuvable.');
        }
        $components = DB::table('products')
            ->where('product_name', $planning->prod_des)
            ->pluck('component_name');

        // Set the current status in the form
        $currentStatus = $planning->statut;

        return view('serigraphie.form', compact('planning', 'components', 'currentStatus'));
    }


   /* public function store(Request $request)
    {
        $validated = $request->validate([
            'OFID' => 'required|string',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date',
            'qte_fab' => 'required|integer|min:0',
            'Comment' => 'nullable|string',
        ]);

        $planning = DB::table('ofplanning')->where('OFID', $validated['OFID'])->first();

        DB::table('serigraphie_declaration')->insert([
            'OFID' => $validated['OFID'],
            'commande' => $planning->commande ?? null,
            'product' => $planning->prod_des ?? null,
            'client' => $planning->client ?? null,
            'date_debut' => $validated['date_debut'],
            'date_fin' => $validated['date_fin'],
            'qte_fab' => $validated['qte_fab'],
            'Comment' => $validated['Comment'],

            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('serigraphie.index')->with('success', 'Nouvelle déclaration ajoutée.');
    }*/


    public function store(Request $request)
    {
        $validated = $request->validate([
            'OFID' => 'required|string',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date',
            'qte_fab' => 'required|integer|min:0',
            'Mat_prod' => 'required|integer|min:0',
            'Mat_quality' => 'required|integer|min:0',
            'Comment' => 'nullable|string',
            'statut' => 'required|string|in:Planifié,En cours,Réalisé,Suspendu,Clotûré',
        ]);

        $of = DB::table('ofplanning')->where('OFID', $request->OFID)->first();
        if (!$of) {
            return redirect()->route('serigraphie.index')->with('error', 'OF introuvable.');
        }

        // Update the planning table with new status
        DB::table('ofplanning')
            ->where('OFID', $request->OFID)
            ->update(['statut' => $request->statut]);

        SerigraphieDeclaration::create([
            'OFID' => $request->OFID,
            'commande' => $of->commande,
            'client' => $of->client,
            'product' => $of->prod_des,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'qte_fab' => $request->qte_fab,
            'Mat_prod' => $request->Mat_prod,
            'Mat_quality' => $request->Mat_quality,
            'Comment' => $request->Comment,
        ]);

        if ($request->has('qty_nc')) {
            foreach ($request->qty_nc as $i => $qty) {
                SeriQuality::create([
                    'ofid' => $request->OFID,
                    'qty_nc' => $qty,
                    'default' => $request->default[$i] ?? null,
                    'comment' => $request->comment[$i] ?? null,
                ]);
            }
        }

        return redirect()->route('serigraphie.index')->with('success', 'Déclaration enregistrée.');
    }
    
    /**
 * Récupérer les composants pour un produit
 */
public function getComponents(Request $request)
{
    try {
        $productName = $request->get('product_name');
        
        // Récupérer les composants depuis votre table Product
        $components = Product::where('product_name', $productName)
            ->select('id', 'component_name', 'component_code')
            ->get();
            
        return response()->json($components);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Erreur lors du chargement des composants'], 500);
    }
}

/**
 * Récupérer la liste des défauts
 */
/**
 * Récupérer la liste des défauts (Alternative)
 */
public function getDefauts()
{
    try {
        // Récupérer tous les défauts
        $allDefauts = DefaultEntry::select('id', 'label')
            ->orderBy('label')
            ->get();
            
        // Supprimer les doublons basés sur le label
        $defauts = $allDefauts->unique('label')->values();
            
        return response()->json($defauts);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Erreur lors du chargement des défauts'], 500);
    }
}

/**
 * Enregistrer un rebut
 */
public function storeRebut(Request $request)
{
    $validated = $request->validate([
        'OFID' => 'required|string',
        'date_declaration' => 'required|date',
        'quantite' => 'required|integer|min:1',
        'composant_id' => 'nullable|integer', // Changé de exists:components,id
        'defaut_id' => 'nullable|integer',    // Changé de exists:default_entries,id
        'commentaire' => 'nullable|string',
    ]);

    try {
        // Vérifier que l'OFID existe dans ofplanning
        $planning = DB::table('ofplanning')->where('OFID', $validated['OFID'])->first();
        if (!$planning) {
            return response()->json([
                'success' => false,
                'message' => 'OFID introuvable.'
            ], 404);
        }

        SerigraphieRebut::create($validated);
        
        return response()->json([
            'success' => true,
            'message' => 'Rebut enregistré avec succès.'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de l\'enregistrement: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Récupérer les rebuts par OFID
 */
/**
 * Récupérer les rebuts par OFID (Version améliorée)
 */
/**
 * Récupérer les rebuts par OFID
 */
public function getRebutsByOFID($encodedOFID)
{
    try {
        // Décoder l'OFID comme pour les autres méthodes
        $ofid = base64_decode($encodedOFID);
        
        // Log pour debug
        \Log::info('getRebutsByOFID - OFID encodé: ' . $encodedOFID);
        \Log::info('getRebutsByOFID - OFID décodé: ' . $ofid);
        
        $rebuts = SerigraphieRebut::with(['composant', 'defaut'])
            ->where('OFID', $ofid)
            ->orderBy('date_declaration', 'desc')
            ->get();
        
        \Log::info('Rebuts trouvés: ' . $rebuts->count());
            
        return response()->json($rebuts);
    } catch (\Exception $e) {
        \Log::error('Erreur getRebutsByOFID: ' . $e->getMessage());
        
        return response()->json([
            'error' => 'Erreur lors du chargement des rebuts',
            'message' => $e->getMessage()
        ], 500);
    }
}

/**
 * Supprimer un rebut
 */
public function deleteRebut($id)
{
    try {
        SerigraphieRebut::destroy($id);
        return response()->json(['success' => true]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}



}
