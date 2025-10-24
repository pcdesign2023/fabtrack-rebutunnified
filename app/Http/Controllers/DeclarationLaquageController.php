<?php

namespace App\Http\Controllers;

use App\Models\Laquage;
use App\Models\DeclarationLaquage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class DeclarationLaquageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Requête modifiée pour récupérer aussi le commentaire le plus récent
        $query = DB::table('laquage as l')
            ->leftJoin(
                DB::raw('(SELECT laquage_id, SUM(quantite_fabriquee) as total_fabriquee FROM declarations_laquage GROUP BY laquage_id) as d'),
                'l.id', '=', 'd.laquage_id'
            )
            ->leftJoin(
                DB::raw('(
                    SELECT laquage_id, commentaire, 
                           ROW_NUMBER() OVER (PARTITION BY laquage_id ORDER BY created_at DESC) as rn
                    FROM declarations_laquage 
                    WHERE commentaire IS NOT NULL AND commentaire != ""
                ) as latest_comment'),
                function($join) {
                    $join->on('l.id', '=', 'latest_comment.laquage_id')
                         ->where('latest_comment.rn', '=', 1);
                }
            )
            ->select(
                'l.id as laquage_id',
                'l.client',
                'l.commande', 
                'l.OFID',
                'l.designation',
                'l.quantite_planifie',
                'l.status',
                'l.created_at',
                'd.total_fabriquee',
                'latest_comment.commentaire'
            );

        // Filtre par status
        if ($request->has('status') && is_array($request->status)) {
            $query->whereIn('l.status', $request->status);
        }

        // Recherche globale
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('l.client', 'like', "%{$search}%")
                  ->orWhere('l.commande', 'like', "%{$search}%")
                  ->orWhere('l.OFID', 'like', "%{$search}%")
                  ->orWhere('l.designation', 'like', "%{$search}%");
            });
        }

        $declarations = $query->orderBy('l.created_at', 'desc')->get();

        return view('declaration-laquage.index', compact('declarations'));
    }

    /**
     * Store a newly created declaration.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'laquage_id' => 'required|integer|exists:laquage,id',
            'quantite_fabriquee' => 'required|integer|min:1',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
            'date_declaration' => 'required|date|before_or_equal:today',
            'commentaire' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // Debug: Log the received date
            \Log::info('Date de déclaration reçue:', [
                'date_declaration' => $request->date_declaration,
                'date_type' => gettype($request->date_declaration),
                'all_data' => $request->all()
            ]);

            // Ensure the date is properly formatted
            $dateDeclaration = $request->date_declaration;
            if (is_string($dateDeclaration)) {
                $dateDeclaration = \Carbon\Carbon::parse($dateDeclaration)->format('Y-m-d');
            }

            // Créer la déclaration avec la date sélectionnée par l'utilisateur
            DeclarationLaquage::create([
                'laquage_id' => $request->laquage_id,
                'quantite_fabriquee' => $request->quantite_fabriquee,
                'day' => $dateDeclaration, // Utiliser la date sélectionnée et formatée
                'heure_debut' => $request->heure_debut,
                'heure_fin' => $request->heure_fin,
                'commentaire' => $request->commentaire
            ]);

            // Recalculer le total et mettre à jour le statut
            $totalFabriquee = DeclarationLaquage::where('laquage_id', $request->laquage_id)
                ->sum('quantite_fabriquee');

            $laquage = Laquage::find($request->laquage_id);
            
            $newStatus = 'En cours';
            if ($totalFabriquee >= $laquage->quantite_planifie) {
                $newStatus = 'Réalisé';
            }

            $laquage->update(['status' => $newStatus]);

            DB::commit();
            
            return redirect()->route('declaration-laquage.index')
                ->with('success', 'Déclaration ajoutée avec succès.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'ajout : ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Get history of declarations for a specific laquage
     */
    public function getHistory($laquageId)
    {
        $declarations = DeclarationLaquage::where('laquage_id', $laquageId)
            ->orderBy('day', 'desc')
            ->orderBy('heure_debut', 'desc')
            ->get();
            
        return response()->json($declarations);
    }

    /**
     * Update the specified declaration.
     */
    public function update(Request $request, DeclarationLaquage $declaration)
    {
        $validator = Validator::make($request->all(), [
            'quantite_fabriquee' => 'required|integer|min:1',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
            'date_declaration' => 'required|date|before_or_equal:today',
            'status' => 'required|in:' . implode(',', Laquage::getValidStatuses()),
            'commentaire' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // Debug: Log the received date for update
            \Log::info('Date de déclaration reçue pour mise à jour:', [
                'date_declaration' => $request->date_declaration,
                'date_type' => gettype($request->date_declaration),
                'all_data' => $request->all()
            ]);

            // Ensure the date is properly formatted
            $dateDeclaration = $request->date_declaration;
            if (is_string($dateDeclaration)) {
                $dateDeclaration = \Carbon\Carbon::parse($dateDeclaration)->format('Y-m-d');
            }

            // Mettre à jour la déclaration avec les nouveaux champs
            $declaration->update([
                'quantite_fabriquee' => $request->quantite_fabriquee,
                'day' => $dateDeclaration, // Mettre à jour la date de déclaration et formatée
                'heure_debut' => $request->heure_debut,
                'heure_fin' => $request->heure_fin,
                'commentaire' => $request->commentaire
            ]);

            // LOGIQUE AUTOMATIQUE DE STATUT
            // Recalculer le total fabriqué après modification
            $totalFabriquee = DeclarationLaquage::where('laquage_id', $declaration->laquage_id)
                ->sum('quantite_fabriquee');

            $laquage = Laquage::find($declaration->laquage_id);
            
            // Déterminer le nouveau statut automatiquement
            $newStatus = 'Planifié';
            if ($totalFabriquee > 0 && $totalFabriquee < $laquage->quantite_planifie) {
                $newStatus = 'En cours';
            } elseif ($totalFabriquee >= $laquage->quantite_planifie) {
                $newStatus = 'Réalisé';
            }

            // Mettre à jour le statut automatiquement (ignorer le statut envoyé par le formulaire)
            $laquage->update(['status' => $newStatus]);

            DB::commit();
            
            return redirect()->route('declaration-laquage.index')
                ->with('success', "Déclaration modifiée avec succès. Statut automatiquement mis à jour : {$newStatus}");
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Erreur lors de la modification : ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified declaration from storage.
     */
    public function destroyDeclaration($declarationId)
    {
        try {
            DB::beginTransaction();
            
            $declaration = DeclarationLaquage::findOrFail($declarationId);
            $laquageId = $declaration->laquage_id;
            
            // Supprimer la déclaration
            $declaration->delete();
            
            // Recalculer le total et mettre à jour le statut
            $totalFabriquee = DeclarationLaquage::where('laquage_id', $laquageId)
                ->sum('quantite_fabriquee');

            $laquage = Laquage::find($laquageId);
            
            // Mettre à jour le statut
            $newStatus = 'Planifié';
            if ($totalFabriquee > 0) {
                $newStatus = 'En cours';
            }
            if ($totalFabriquee >= $laquage->quantite_planifie) {
                $newStatus = 'Réalisé';
            }

            $laquage->update(['status' => $newStatus]);
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Déclaration supprimée avec succès.'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression : ' . $e->getMessage()
            ], 500);
        }
    }
}