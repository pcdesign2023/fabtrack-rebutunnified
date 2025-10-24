<?php

namespace App\Http\Controllers;

use App\Models\PackingList;
use App\Models\PackingListItem;
use Illuminate\Http\Request;
use App\Models\Mesure; // Import du modèle Mesure


class PackingLogistiqueController extends Controller
{
    public function index(Request $request)
{
    // Récupération de la recherche
    $searchTerm = $request->get('search', '');
    
    // Requête principale avec tri par date de création (plus récent en premier)
    $query = PackingList::query()->orderBy('created_at', 'desc');

    // Filtre par recherche dans 'proforma', 'client', 'date'
    if ($searchTerm) {
        $query->where(function ($q) use ($searchTerm) {
            $q->where('proforma', 'like', "%$searchTerm%")
            ->orWhere('client', 'like', "%$searchTerm%")
            ->orWhereDate('date', 'like', "%$searchTerm%");
        });
    }

    // Récupérer TOUTES les fiches logistiques (sans pagination pour le moment)
    $packingLists = $query->get(); // ← Changé de paginate(10) à get()

    // Retourner à la vue avec les résultats
    return view('packing-logistique.index', compact('packingLists'));
}
    public function create($packingListId)
    {
        // Récupérer la PackingList et ses items
        $packingList = PackingList::with('items')->findOrFail($packingListId);

        // Récupérer les numéros de palettes uniques
        $uniquePalNumbers = $packingList->items->pluck('pal_no')->unique()->sort();

        return view('packing-logistique.create', compact('packingList', 'uniquePalNumbers'));
    }
    

    public function store(Request $request)
    {
        // Validation des données
        //dd($request->pal_number);

        $request->validate([
            'pal_number' => 'required|array',
            'pal_number.*' => 'required|string|max:255',
            'weight_pf' => 'nullable|array',
            'weight_empty' => 'nullable|array',
            'height' => 'nullable|array',
            'width' => 'nullable|array',
            'length' => 'nullable|array',
            'vrac_volume' => 'nullable|array',
        ]);

        $packingListId = $request->input('packing_list_id');

        foreach ($request->pal_number as $index => $palNumber) {
            Mesure::create([
                'packing_list_id' => $packingListId,
                'pal_number' => $palNumber,
                'weight_pf' => $request->input('weight_pf')[$index] ?? null,
                'weight_empty' => $request->input('weight_empty')[$index] ?? null,
                'vrac' => null, // Not used in UI anymore
                'height' => $request->input('height')[$index] ?? null,
                'width' => $request->input('width')[$index] ?? null,
                'length' => 1.20, // Valeur fixe pour la longueur
                'vrac_volume' => $request->input('vrac_volume')[$index] ?? null,
            ]);
        }

        return redirect()->route('packing-logistique.index')->with('success', 'Mesures ajoutées avec succès.');
    }



   public function show($id)
{
    // Récupérer la fiche logistique avec ses mesures associées
    $packingList = PackingList::with('mesures')->findOrFail($id);

    // Récupérer les numéros distincts de palettes depuis la table packing_list_items pour la fiche logistique actuelle
    $distinctPalNumbers = PackingListItem::where('packing_list_id', $id)
                                         ->distinct()
                                         ->pluck('pal_no');
    

    $packingList = PackingList::findOrFail($id);
    $mesures = $packingList->mesures;
    $totalGross = $mesures->sum('weight_pf');
    $totalEmpty = $mesures->sum('weight_empty');
    $totalNet = $totalGross - $totalEmpty;
    $totalVolume = $mesures->sum('vrac_volume');

    // Récupérer les mesures associées à la fiche logistique
    $mesures = $packingList->mesures;

    // Calcul de "Vrac 80x120" côté backend (si souhaité)
    foreach ($mesures as $mesure) {
        $mesure->vrac_volume = $mesure->height * $mesure->width * $mesure->length;
        $mesure->save();  // Sauvegarder si nécessaire
    }

    // Retourner à la vue show avec les données nécessaires
    return view('packing-logistique.show', compact('packingList', 'mesures', 'distinctPalNumbers', 'totalGross', 'totalNet', 'totalVolume'));
}


    public function update(Request $request, $id)
{
    $request->validate([
        'pal_number' => 'required|array',
        'pal_number.*' => 'required|string|max:255',
        'weight_pf' => 'nullable|array',
        'weight_empty' => 'nullable|array',
        'height' => 'nullable|array',
        'width' => 'nullable|array',
        'length' => 'nullable|array',
        'vrac_volume' => 'nullable|array',
        'mesure_ids' => 'nullable|array',
        'deleted_mesures' => 'nullable|string',
    ]);

    try {
        // Get all existing mesures for this packing list
        $allExistingMesures = Mesure::where('packing_list_id', $id)->get()->keyBy('id');
        
        // Get the mesure_ids array from the request
        $mesureIds = $request->input('mesure_ids', []);
        
        // Process each row in the request
        foreach ($request->pal_number as $index => $palNumber) {
            $mesureId = $mesureIds[$index] ?? null;
            
            if ($mesureId && $allExistingMesures->has($mesureId)) {
                // Update existing mesure
                $mesure = $allExistingMesures->get($mesureId);
                $mesure->update([
                    'pal_number' => $palNumber,
                    'weight_pf' => $request->input('weight_pf')[$index] ?? null,
                    'weight_empty' => $request->input('weight_empty')[$index] ?? null,
                    'vrac' => null, // Not used in UI anymore
                    'height' => $request->input('height')[$index] ?? null,
                    'width' => $request->input('width')[$index] ?? null,
                    'length' => 1.20,  // Longueur fixe
                    'vrac_volume' => $request->input('vrac_volume')[$index] ?? null,
                ]);
            } else {
                // Create new mesure for new palette numbers
                Mesure::create([
                    'packing_list_id' => $id,
                    'pal_number' => $palNumber,
                    'weight_pf' => $request->input('weight_pf')[$index] ?? null,
                    'weight_empty' => $request->input('weight_empty')[$index] ?? null,
                    'vrac' => null, // Not used in UI anymore
                    'height' => $request->input('height')[$index] ?? null,
                    'width' => $request->input('width')[$index] ?? null,
                    'length' => 1.20,  // Longueur fixe
                    'vrac_volume' => $request->input('vrac_volume')[$index] ?? null,
                ]);
            }
        }
        
        return redirect()->route('packing-logistique.index')->with('success', 'Mesures mises à jour avec succès.');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
    }
}



    public function edit($id)
    {
        // Récupérer la fiche logistique avec ses mesures associées
        $packingList = PackingList::with('mesures')->findOrFail($id);
        $totalGrossWeight = $packingList->mesures->sum('weight_pf');
        $totalNetWeight = $totalGrossWeight - $packingList->mesures->sum('weight_empty');
        $totalVolume = $packingList->mesures->sum('vrac_volume');
        // Récupérer les numéros distincts de palettes depuis la table packing_list_items pour la fiche logistique actuelle
        $distinctPalNumbers = PackingListItem::where('packing_list_id', $id)
                                            ->distinct()
                                            ->pluck('pal_no');

        // Assurez-vous de récupérer les mesures
        $mesures = $packingList->mesures;

        // Passer les données à la vue
        return view('packing-logistique.edit', compact('packingList', 'mesures', 'distinctPalNumbers', 'totalGrossWeight', 'totalNetWeight', 'totalVolume'));
    }




    public function deleteMesure($id)
    {
        try {
            $mesure = Mesure::findOrFail($id);
            $mesure->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Mesure supprimée avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
    $packingList = PackingList::findOrFail($id);  // Trouver la fiche logistique par ID
    $packingList->mesures()->delete(); // Supprimer l'enregistrement

    return redirect()->route('packing-logistique.index')->with('success', 'Fiche logistique supprimée avec succès.');
    }











}

