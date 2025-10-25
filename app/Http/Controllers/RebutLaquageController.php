<?php

namespace App\Http\Controllers;

use App\Models\RebutLaquage;
use App\Models\Laquage;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RebutLaquageController extends Controller
{
    /**
     * Afficher la liste des ordres de fabrication pour déclaration rebut
     */
    public function index()
    {
        // Récupérer tous les ordres de laquage avec leurs informations
        $ordres = Laquage::select([
            'OFID',
            'client',
            'commande',
            'quantite_planifie',
            'created_at'
        ])
        ->distinct()
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($ordre) {
            // Calculer le total des rebuts pour cet OFID
            $totalRebut = RebutLaquage::where('OFID', $ordre->OFID)->sum('quantite');
            $ordre->total_rebut = $totalRebut;
            return $ordre;
        });

        return view('laquage-rebut.index', compact('ordres'));
    }

    /**
     * Enregistrer une nouvelle déclaration de rebut
     */
    public function store(Request $request)
    {
        $request->validate([
            'OFID' => 'required|string',
            'quantite' => 'required|integer|min:1',
            'composant' => 'required|in:P1,P2,P3',
            'defaut' => 'required|in:Poudre,Temperature,Casse',
            'commentaire' => 'nullable|string|max:500'
        ], [
            'OFID.required' => 'L\'OFID est requis',
            'quantite.required' => 'La quantité est requise',
            'quantite.min' => 'La quantité doit être supérieure à 0',
            'composant.required' => 'Le composant est requis',
            'composant.in' => 'Le composant doit être P1, P2 ou P3',
            'defaut.required' => 'Le défaut est requis',
            'defaut.in' => 'Le défaut doit être Poudre, Temperature ou Casse',
            'commentaire.max' => 'Le commentaire ne peut pas dépasser 500 caractères'
        ]);

        try {
            RebutLaquage::create([
                'OFID' => $request->OFID,
                'date_declaration' => Carbon::now()->toDateString(),
                'quantite' => $request->quantite,
                'composant' => $request->composant,
                'defaut' => $request->defaut,
                'commentaire' => $request->commentaire
            ]);

            return redirect()->route('laquage-rebut.index')
                ->with('success', 'Déclaration de rebut enregistrée avec succès');

        } catch (\Exception $e) {
            return redirect()->route('laquage-rebut.index')
                ->with('error', 'Erreur lors de l\'enregistrement: ' . $e->getMessage());
        }
    }

    /**
     * Récupérer l'historique des rebuts pour un OFID
     */
    public function history($ofid)
    {
        try {
            $rebuts = RebutLaquage::where('OFID', $ofid)
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($rebut) {
                    return [
                        'id' => $rebut->id,
                        'OFID' => $rebut->OFID,
                        'date_declaration' => $rebut->date_declaration,
                        'created_at' => $rebut->created_at->format('d/m/Y H:i'),
                        'quantite' => $rebut->quantite,
                        'composant' => $rebut->composant,
                        'defaut' => $rebut->defaut,
                        'commentaire' => $rebut->commentaire
                    ];
                });

            return response()->json($rebuts);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors du chargement de l\'historique'], 500);
        }
    }

    /**
     * Modifier une déclaration de rebut
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantite' => 'required|integer|min:1',
            'composant' => 'required|in:P1,P2,P3',
            'defaut' => 'required|in:Poudre,Temperature,Casse',
            'commentaire' => 'nullable|string|max:500'
        ], [
            'quantite.required' => 'La quantité est requise',
            'quantite.min' => 'La quantité doit être supérieure à 0',
            'composant.required' => 'Le composant est requis',
            'composant.in' => 'Le composant doit être P1, P2 ou P3',
            'defaut.required' => 'Le défaut est requis',
            'defaut.in' => 'Le défaut doit être Poudre, Temperature ou Casse',
            'commentaire.max' => 'Le commentaire ne peut pas dépasser 500 caractères'
        ]);

        try {
            $rebut = RebutLaquage::findOrFail($id);
            
            $rebut->update([
                'quantite' => $request->quantite,
                'composant' => $request->composant,
                'defaut' => $request->defaut,
                'commentaire' => $request->commentaire
            ]);

            return redirect()->route('laquage-rebut.index')
                ->with('success', 'Déclaration de rebut modifiée avec succès');

        } catch (\Exception $e) {
            return redirect()->route('laquage-rebut.index')
                ->with('error', 'Erreur lors de la modification: ' . $e->getMessage());
        }
    }

    /**
     * Supprimer une déclaration de rebut
     */
    public function destroy($id)
    {
        try {
            $rebut = RebutLaquage::findOrFail($id);
            $rebut->delete();

            return response()->json([
                'success' => true,
                'message' => 'Déclaration de rebut supprimée avec succès'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
            ], 500);
        }
    }
}