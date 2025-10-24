<?php

namespace App\Http\Controllers;

use App\Models\RebutHorsProd;
use App\Models\Product;
use App\Models\DefaultEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RebutHorsProdController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rebuts = RebutHorsProd::orderBy('created_at', 'desc')->get();
        return view('rebut-hors-prod.index', compact('rebuts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Get unique product names
        $products = Product::select('product_name')
                          ->distinct()
                          ->whereNotNull('product_name')
                          ->where('product_name', '!=', '')
                          ->orderBy('product_name')
                          ->get()
                          ->pluck('product_name');

        // Get unique default entries labels
        $defauts = DefaultEntry::select('label')
                              ->distinct()
                              ->whereNotNull('label')
                              ->where('label', '!=', '')
                              ->orderBy('label')
                              ->get()
                              ->pluck('label');

        return view('rebut-hors-prod.create', compact('products', 'defauts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'component_name' => 'required|string|max:255',
            'quantité' => 'required|integer|min:1',
            'defaut' => 'required|string|max:255',
            'demandeur' => 'required|string|max:255',
            'commentaire' => 'nullable|string|max:1000'
        ]);

        try {
            RebutHorsProd::create([
                'Produit' => $request->product_name,
                'composant' => $request->component_name,
                'qty' => $request->quantité,
                'defaut' => $request->defaut,
                'comment' => $request->commentaire,
                'created_by' => auth()->user()->name ?? 'System',
                'demandeur' => $request->demandeur,
                'status' => true,
                'updated_by' => null
            ]);

            Log::info('Rebut hors production created successfully', [
                'product' => $request->product_name,
                'component' => $request->component_name,
                'qty' => $request->quantité,
                'created_by' => auth()->user()->name ?? 'System'
            ]);

            return redirect()->route('rebut-hors-prod.index')
                           ->with('success', 'Rebut hors production créé avec succès!');

        } catch (\Exception $e) {
            Log::error('Error creating rebut hors production', [
                'error' => $e->getMessage(),
                'data' => $request->all()
            ]);

            return back()->withInput()
                        ->withErrors(['error' => 'Erreur lors de la création du rebut.']);
        }
    }

    /**
     * Get components for a specific product
     */
    public function getComponents(Request $request)
    {
        $productName = $request->input('product_name');
        
        if (empty($productName)) {
            return response()->json([]);
        }

        try {
            $components = Product::where('product_name', $productName)
                                ->whereNotNull('component_name')
                                ->where('component_name', '!=', '')
                                ->select('component_name')
                                ->distinct()
                                ->orderBy('component_name')
                                ->get()
                                ->pluck('component_name');

            return response()->json($components);

        } catch (\Exception $e) {
            Log::error('Error fetching components', [
                'product_name' => $productName,
                'error' => $e->getMessage()
            ]);

            return response()->json(['error' => 'Erreur lors du chargement des composants'], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(RebutHorsProd $rebutHorsProd)
    {
        return view('rebut-hors-prod.show', compact('rebutHorsProd'));
    }

    /**
     * Validate (lock) the specified resource.
     */
    public function validateEntry(RebutHorsProd $rebutHorsProd)
    {
        try {
            if ($rebutHorsProd->isLocked()) {
                return redirect()->route('rebut-hors-prod.index')
                               ->with('error', 'Cette entrée est déjà verrouillée.');
            }

            $rebutHorsProd->lock();

            Log::info('Rebut hors production validated (locked)', [
                'id' => $rebutHorsProd->id,
                'validated_by' => auth()->user()->name ?? 'System'
            ]);

            return redirect()->route('rebut-hors-prod.index')
                           ->with('success', 'Rebut validé et verrouillé avec succès.');

        } catch (\Exception $e) {
            Log::error('Error validating rebut hors production', [
                'id' => $rebutHorsProd->id,
                'error' => $e->getMessage()
            ]);

            return redirect()->route('rebut-hors-prod.index')
                           ->with('error', 'Erreur lors de la validation du rebut.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RebutHorsProd $rebutHorsProd)
    {
        // Check if entry is locked
        if ($rebutHorsProd->isLocked()) {
            return redirect()->route('rebut-hors-prod.index')
                           ->with('error', 'Cette entrée est verrouillée et ne peut pas être modifiée.');
        }

        // Get unique product names
        $products = Product::select('product_name')
                          ->distinct()
                          ->whereNotNull('product_name')
                          ->where('product_name', '!=', '')
                          ->orderBy('product_name')
                          ->get()
                          ->pluck('product_name');

        // Get unique default entries labels
        $defauts = DefaultEntry::select('label')
                              ->distinct()
                              ->whereNotNull('label')
                              ->where('label', '!=', '')
                              ->orderBy('label')
                              ->get()
                              ->pluck('label');

        return view('rebut-hors-prod.edit', compact('rebutHorsProd', 'products', 'defauts'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RebutHorsProd $rebutHorsProd)
    {
        // Check if entry is locked
        if ($rebutHorsProd->isLocked()) {
            return redirect()->route('rebut-hors-prod.index')
                           ->with('error', 'Cette entrée est verrouillée et ne peut pas être modifiée.');
        }

        $request->validate([
            'product_name' => 'required|string|max:255',
            'component_name' => 'required|string|max:255',
            'quantité' => 'required|integer|min:1',
            'defaut' => 'required|string|max:255',
            'demandeur' => 'required|string|max:255',
            'commentaire' => 'nullable|string|max:1000'
        ]);

        try {
            $rebutHorsProd->update([
                'Produit' => $request->product_name,
                'composant' => $request->component_name,
                'qty' => $request->quantité,
                'defaut' => $request->defaut,
                'comment' => $request->commentaire,
                'demandeur' => $request->demandeur,
                'updated_by' => auth()->user()->name ?? 'System'
            ]);

            Log::info('Rebut hors production updated successfully', [
                'id' => $rebutHorsProd->id,
                'updated_by' => auth()->user()->name ?? 'System'
            ]);

            return redirect()->route('rebut-hors-prod.index')
                           ->with('success', 'Rebut hors production mis à jour avec succès!');

        } catch (\Exception $e) {
            Log::error('Error updating rebut hors production', [
                'id' => $rebutHorsProd->id,
                'error' => $e->getMessage()
            ]);

            return back()->withInput()
                        ->withErrors(['error' => 'Erreur lors de la mise à jour du rebut.']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RebutHorsProd $rebutHorsProd)
    {
        // Check if entry is locked
        if ($rebutHorsProd->isLocked()) {
            return redirect()->route('rebut-hors-prod.index')
                           ->with('error', 'Cette entrée est verrouillée et ne peut pas être supprimée.');
        }

        try {
            $rebutHorsProd->delete();

            Log::info('Rebut hors production deleted successfully', [
                'id' => $rebutHorsProd->id,
                'deleted_by' => auth()->user()->name ?? 'System'
            ]);

            return redirect()->route('rebut-hors-prod.index')
                           ->with('success', 'Rebut hors production supprimé avec succès!');

        } catch (\Exception $e) {
            Log::error('Error deleting rebut hors production', [
                'id' => $rebutHorsProd->id,
                'error' => $e->getMessage()
            ]);

            return back()->withErrors(['error' => 'Erreur lors de la suppression du rebut.']);
        }
    }

    /**
     * Get data for DataTables (server-side processing)
     */
    public function data(Request $request)
    {
        $query = RebutHorsProd::query();

        // Apply date filters if provided
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        return datatables()->of($query)
            ->addColumn('actions', function ($rebut) {
                $actions = '';
                
                // Validate button (only for unlocked entries)
                if ($rebut->status) {
                    $actions .= '<form action="' . route('rebut-hors-prod.validate', $rebut) . '" method="POST" style="display:inline;" onsubmit="return confirm(\'Êtes-vous sûr de vouloir valider et verrouiller ce rebut ?\')">';
                    $actions .= csrf_field();
                    $actions .= '<button type="submit" class="btn btn-sm btn-success me-1" title="Valider"><i class="fa fa-check"></i></button>';
                    $actions .= '</form>';
                }
                
                // Edit button (only for unlocked entries)
                if ($rebut->status) {
                    $actions .= '<a href="' . route('rebut-hors-prod.edit', $rebut) . '" class="btn btn-sm btn-warning me-1" title="Modifier"><i class="fa fa-edit"></i></a>';
                } else {
                    $actions .= '<button class="btn btn-sm btn-secondary me-1" title="Verrouillé" disabled><i class="fa fa-lock"></i></button>';
                }
                
                // Delete button (only for unlocked entries)
                if ($rebut->status) {
                    $actions .= '<form action="' . route('rebut-hors-prod.destroy', $rebut) . '" method="POST" style="display:inline;" onsubmit="return confirm(\'Êtes-vous sûr de vouloir supprimer ce rebut ?\')">';
                    $actions .= csrf_field();
                    $actions .= method_field('DELETE');
                    $actions .= '<button type="submit" class="btn btn-sm btn-danger" title="Supprimer"><i class="fa fa-trash"></i></button>';
                    $actions .= '</form>';
                }
                
                return $actions;
            })
            ->editColumn('created_at', function ($rebut) {
                return $rebut->created_at->format('d/m/Y H:i');
            })
            ->editColumn('comment', function ($rebut) {
                return $rebut->comment ? (strlen($rebut->comment) > 50 ? substr($rebut->comment, 0, 50) . '...' : $rebut->comment) : 'Aucun commentaire';
            })
            ->rawColumns(['actions'])
            ->make(true);
    }

    /**
     * Export all data
     */
    public function exportAll(Request $request)
    {
        $query = RebutHorsProd::query();

        // Apply date filters if provided
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $rebuts = $query->orderBy('created_at', 'desc')->get();

        $format = $request->get('format', 'excel');

        if ($format === 'copy') {
            $data = "ID\tProduit\tComposant\tQuantité\tDéfaut\tDemandeur\tCommentaire\tCréé par\tDate de Création\n";
            foreach ($rebuts as $rebut) {
                $data .= $rebut->id . "\t";
                $data .= $rebut->Produit . "\t";
                $data .= $rebut->composant . "\t";
                $data .= $rebut->qty . "\t";
                $data .= $rebut->defaut . "\t";
                $data .= $rebut->demandeur . "\t";
                $data .= ($rebut->comment ?: 'Aucun commentaire') . "\t";
                $data .= $rebut->created_by . "\t";
                $data .= $rebut->created_at->format('d/m/Y H:i') . "\n";
            }
            return response($data)->header('Content-Type', 'text/plain');
        }

        if ($format === 'print') {
            $html = '<table class="table table-bordered">';
            $html .= '<thead><tr>';
            $html .= '<th>ID</th><th>Produit</th><th>Composant</th><th>Quantité</th><th>Défaut</th>';
            $html .= '<th>Demandeur</th><th>Commentaire</th><th>Créé par</th><th>Date de Création</th>';
            $html .= '</tr></thead><tbody>';
            
            foreach ($rebuts as $rebut) {
                $html .= '<tr>';
                $html .= '<td>' . $rebut->id . '</td>';
                $html .= '<td>' . $rebut->Produit . '</td>';
                $html .= '<td>' . $rebut->composant . '</td>';
                $html .= '<td>' . $rebut->qty . '</td>';
                $html .= '<td>' . $rebut->defaut . '</td>';
                $html .= '<td>' . $rebut->demandeur . '</td>';
                $html .= '<td>' . ($rebut->comment ?: 'Aucun commentaire') . '</td>';
                $html .= '<td>' . $rebut->created_by . '</td>';
                $html .= '<td>' . $rebut->created_at->format('d/m/Y H:i') . '</td>';
                $html .= '</tr>';
            }
            
            $html .= '</tbody></table>';
            return response($html)->header('Content-Type', 'text/html');
        }

        // Default to Excel format
        $filename = 'rebuts_hors_production_' . date('Y-m-d_H-i-s') . '.csv';
        
        $csv = "ID,Produit,Composant,Quantité,Défaut,Demandeur,Commentaire,Créé par,Date de Création\n";
        foreach ($rebuts as $rebut) {
            $csv .= $rebut->id . ",";
            $csv .= '"' . $rebut->Produit . '",';
            $csv .= '"' . $rebut->composant . '",';
            $csv .= $rebut->qty . ",";
            $csv .= '"' . $rebut->defaut . '",';
            $csv .= '"' . $rebut->demandeur . '",';
            $csv .= '"' . ($rebut->comment ?: 'Aucun commentaire') . '",';
            $csv .= '"' . $rebut->created_by . '",';
            $csv .= '"' . $rebut->created_at->format('d/m/Y H:i') . '"' . "\n";
        }
        
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}
