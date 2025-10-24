<?php

namespace App\Http\Controllers;

use App\Models\RebutLaquage;
use App\Models\RebutHorsProd;
use App\Models\SerigraphieRebut;
use App\Models\ConformityDetail;
use App\Models\Product;
use App\Models\DefaultEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UnifiedRebutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('unified-rebut.index');
    }

    /**
     * Get data for DataTables (server-side processing)
     */
    public function data(Request $request)
    {
        $query = $this->buildUnifiedQuery();

        // Apply date filters if provided
        if ($request->has('start_date') && $request->start_date) {
            $query->where('date_declaration', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->where('date_declaration', '<=', $request->end_date);
        }

        // Apply type filter if provided
        if ($request->has('rebut_type') && $request->rebut_type) {
            $query->where('rebut_type', $request->rebut_type);
        }

        return datatables()->of($query)
            ->addColumn('checkbox', function ($rebut) {
                // Show checkbox for all unlocked entries
                if (isset($rebut->status) && $rebut->status) {
                    return '<input type="checkbox" class="row-checkbox" value="' . (int)$rebut->id . '" data-type="' . $rebut->rebut_type . '">';
                }
                return '';
            })
            ->addColumn('actions', function ($rebut) {
                $actions = '';
                
                // Validate button for all unlocked entries
                if (isset($rebut->status) && $rebut->status) {
                    $actions .= '<button class="btn btn-sm btn-success me-1 validate-single" title="Valider" data-id="' . (int)$rebut->id . '" data-type="' . $rebut->rebut_type . '"><i class="fa fa-check"></i></button>';
                    
                    // Edit button for hors_prod only
                    if (isset($rebut->rebut_type) && $rebut->rebut_type === 'hors_prod') {
                        $actions .= '<a href="' . route('rebut-hors-prod.edit', (int)$rebut->source_id) . '" class="btn btn-sm btn-warning me-1" title="Modifier"><i class="fa fa-edit"></i></a>';
                    }
                } else {
                    // Locked entry
                    $actions .= '<button class="btn btn-sm btn-secondary me-1" title="Verrouillé" disabled><i class="fa fa-lock"></i></button>';
                }
                
                return $actions;
            })
            ->editColumn('date_display', function ($rebut) {
                return isset($rebut->date_display) ? (string)$rebut->date_display : '';
            })
            ->editColumn('comment', function ($rebut) {
                $comment = isset($rebut->comment) ? (string)$rebut->comment : '';
                return $comment ? (strlen($comment) > 50 ? substr($comment, 0, 50) . '...' : $comment) : 'Aucun commentaire';
            })
            ->editColumn('quantity', function ($rebut) {
                return isset($rebut->quantity) ? (int)$rebut->quantity : 0;
            })
            ->editColumn('component', function ($rebut) {
                return isset($rebut->component) ? (string)$rebut->component : '';
            })
            ->editColumn('defect', function ($rebut) {
                return isset($rebut->defect) ? (string)$rebut->defect : '';
            })
            ->editColumn('OFID', function ($rebut) {
                return isset($rebut->OFID) ? (string)$rebut->OFID : 'N/A';
            })
            ->editColumn('status', function ($rebut) {
                if (!isset($rebut->status)) {
                    return '<span class="badge bg-secondary">N/A</span>';
                }
                return $rebut->status ? '<span class="badge bg-success">Déverrouillé</span>' : '<span class="badge bg-danger">Verrouillé</span>';
            })
            ->rawColumns(['actions', 'checkbox', 'status'])
            ->make(true);
    }

    /**
     * Build unified query from all rebut models
     */
    private function buildUnifiedQuery()
    {
        try {
            // Check which tables exist and build query accordingly
            $tables = [];
            
            // Check if rebut_laquage exists
            try {
                \DB::table('rebut_laquage')->limit(1)->get();
                $tables[] = 'laquage';
            } catch (\Exception $e) {
                // Table doesn't exist, skip
            }
            
            // Check if rebut_hors_prod exists
            try {
                \DB::table('rebut_hors_prod')->limit(1)->get();
                $tables[] = 'hors_prod';
            } catch (\Exception $e) {
                // Table doesn't exist, skip
            }
            
            // Check if serigraphie_rebuts exists
            try {
                \DB::table('serigraphie_rebuts')->limit(1)->get();
                $tables[] = 'serigraphie';
            } catch (\Exception $e) {
                // Table doesn't exist, skip
            }
            
            // Check if conformity_details exists
            try {
                \DB::table('conformity_details')->limit(1)->get();
                $tables[] = 'conformity';
            } catch (\Exception $e) {
                // Table doesn't exist, skip
            }
            
            // If no tables exist, return empty result
            if (empty($tables)) {
                return \DB::table('rebut_hors_prod')->whereRaw('1 = 0'); // Empty result set
            }
            
            // Build query based on existing tables
            $queryParts = [];
            
            if (in_array('laquage', $tables)) {
                $queryParts[] = 'SELECT 
                    id,
                    OFID,
                    date_declaration,
                    quantite as quantity,
                    composant as component,
                    defaut as defect,
                    commentaire as comment,
                    "laquage" as rebut_type,
                    "rebut_laquage" as source_table,
                    id as source_id,
                    date_declaration as date_display,
                    status,
                    NULL as created_by,
                    updated_by
                FROM rebut_laquage';
            }
            
            if (in_array('hors_prod', $tables)) {
                $queryParts[] = 'SELECT 
                    id,
                    NULL as OFID,
                    created_at as date_declaration,
                    qty as quantity,
                    composant as component,
                    defaut as defect,
                    comment,
                    "hors_prod" as rebut_type,
                    "rebut_hors_prod" as source_table,
                    id as source_id,
                    created_at as date_display,
                    status,
                    created_by,
                    updated_by
                FROM rebut_hors_prod';
            }
            
            if (in_array('serigraphie', $tables)) {
                $queryParts[] = 'SELECT 
                    sr.id,
                    sr.OFID,
                    sr.date_declaration,
                    sr.quantite as quantity,
                    COALESCE(p.component_name, CAST(sr.composant_id AS CHAR)) as component,
                    COALESCE(de.label, CAST(sr.defaut_id AS CHAR)) as defect,
                    sr.commentaire as comment,
                    "serigraphie" as rebut_type,
                    "serigraphie_rebuts" as source_table,
                    sr.id as source_id,
                    sr.date_declaration as date_display,
                    sr.status,
                    NULL as created_by,
                    sr.updated_by
                FROM serigraphie_rebuts sr
                LEFT JOIN products p ON p.id = sr.composant_id
                LEFT JOIN default_entries de ON de.id = sr.defaut_id';
            }
            
            if (in_array('conformity', $tables)) {
                $queryParts[] = 'SELECT 
                    cd.id,
                    cd.OFID,
                    cd.created_at as date_declaration,
                    cd.Qty_NC as quantity,
                    COALESCE(p.component_name, cd.Component) as component,
                    COALESCE(de.label, cd.`default`) as defect,
                    cd.Comment as comment,
                    "conformity" as rebut_type,
                    "conformity_details" as source_table,
                    cd.id as source_id,
                    cd.created_at as date_display,
                    cd.status,
                    NULL as created_by,
                    cd.updated_by
                FROM conformity_details cd
                LEFT JOIN products p ON p.id = cd.Component
                LEFT JOIN default_entries de ON de.id = cd.`default`';
            }
            
            if (empty($queryParts)) {
                return \DB::table('rebut_hors_prod')->whereRaw('1 = 0'); // Empty result set
            }
            
            $fullQuery = '(' . implode(' UNION ALL ', $queryParts) . ') as unified_rebuts';
            
            return \DB::table(\DB::raw($fullQuery))
                ->orderBy('date_display', 'desc');
                
        } catch (\Exception $e) {
            \Log::error('UnifiedRebutController buildUnifiedQuery error: ' . $e->getMessage());
            // Return empty result set on error
            return \DB::table('rebut_hors_prod')->whereRaw('1 = 0');
        }
    }

    /**
     * Get edit route based on rebut type
     */
    private function getEditRoute($type, $id)
    {
        switch ($type) {
            case 'laquage':
                // For laquage rebuts, we don't have a direct edit route, so return null
                return null;
            case 'serigraphie':
                // For serigraphie rebuts, we don't have a direct edit route, so return null
                return null;
            case 'conformity':
                // For conformity details, we don't have a direct edit route, so return null
                return null;
            default:
                return null;
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // This would need to be implemented based on the specific rebut type
        // For now, redirect to the appropriate controller
        return redirect()->back()->with('info', 'Redirection vers la vue détaillée appropriée.');
    }

    /**
     * Validate a single entry
     */
    public function validateSingle(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'type' => 'required|string|in:laquage,hors_prod,serigraphie,conformity'
        ]);

        try {
            $model = $this->getModelByType($request->type);
            $entry = $model::find($request->id);

            if (!$entry) {
                return response()->json(['success' => false, 'message' => 'Entrée non trouvée.'], 404);
            }

            if ($entry->isLocked()) {
                return response()->json(['success' => false, 'message' => 'Cette entrée est déjà verrouillée.'], 400);
            }

            $entry->lock();
            $entry->update(['updated_by' => auth()->user()->name ?? 'System']);

            \Log::info('Single validation successful', [
                'id' => $request->id,
                'type' => $request->type,
                'user' => auth()->user()->name ?? 'System'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Entrée validée avec succès.'
            ]);

        } catch (\Exception $e) {
            \Log::error('Single validation failed', [
                'error' => $e->getMessage(),
                'id' => $request->id,
                'type' => $request->type,
                'user' => auth()->user()->name ?? 'System'
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la validation: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk validate entries
     */
    public function bulkValidate(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'required|integer'
        ]);

        $validatedCount = 0;
        $errors = [];

        try {
            \DB::beginTransaction();

            foreach ($request->ids as $id) {
                try {
                    // Try to find the entry in any of the models
                    $entry = null;
                    $model = null;

                    // Check each model
                    $models = [
                        'laquage' => \App\Models\RebutLaquage::class,
                        'hors_prod' => \App\Models\RebutHorsProd::class,
                        'serigraphie' => \App\Models\SerigraphieRebut::class,
                        'conformity' => \App\Models\ConformityDetail::class
                    ];

                    foreach ($models as $type => $modelClass) {
                        $entry = $modelClass::find($id);
                        if ($entry) {
                            $model = $modelClass;
                            break;
                        }
                    }

                    if ($entry && $entry->isUnlocked()) {
                        $entry->lock();
                        $entry->update(['updated_by' => auth()->user()->name ?? 'System']);
                        $validatedCount++;
                    }
                } catch (\Exception $e) {
                    $errors[] = "Erreur pour l'ID $id: " . $e->getMessage();
                }
            }

            \DB::commit();

            \Log::info('Bulk validation successful', [
                'ids' => $request->ids,
                'validated_count' => $validatedCount,
                'user' => auth()->user()->name ?? 'System'
            ]);

            return response()->json([
                'success' => true,
                'validated' => $validatedCount,
                'message' => "Validation en masse réussie. $validatedCount entrée(s) validée(s).",
                'errors' => $errors
            ]);

        } catch (\Exception $e) {
            \DB::rollBack();

            \Log::error('Bulk validation failed', [
                'error' => $e->getMessage(),
                'ids' => $request->ids,
                'user' => auth()->user()->name ?? 'System'
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la validation en masse: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get model class by type
     */
    private function getModelByType($type)
    {
        $models = [
            'laquage' => \App\Models\RebutLaquage::class,
            'hors_prod' => \App\Models\RebutHorsProd::class,
            'serigraphie' => \App\Models\SerigraphieRebut::class,
            'conformity' => \App\Models\ConformityDetail::class
        ];

        return $models[$type] ?? null;
    }

    /**
     * Get rebut types for filter dropdown
     */
    public function getRebutTypes()
    {
        return response()->json([
            ['value' => 'laquage', 'label' => 'Rebut Laquage'],
            ['value' => 'hors_prod', 'label' => 'Rebut Hors Production'],
            ['value' => 'serigraphie', 'label' => 'Rebut Sérigraphie'],
            ['value' => 'conformity', 'label' => 'Détail Conformité']
        ]);
    }

    /**
     * Export all data
     */
    public function exportAll(Request $request)
    {
        $query = $this->buildUnifiedQuery();

        // Apply filters
        if ($request->has('start_date') && $request->start_date) {
            $query->where('date_declaration', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->where('date_declaration', '<=', $request->end_date);
        }

        if ($request->has('rebut_type') && $request->rebut_type) {
            $query->where('rebut_type', $request->rebut_type);
        }

        $rebuts = $query->get();

        $filename = 'rebuts_unifies_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Type',
            'OFID',
            'Date',
            'Quantité',
            'Composant',
            'Défaut',
            'Commentaire',
            'Statut',
            'Créé par',
            'Modifié par'
        ];

        $csv = implode(',', $headers) . "\n";

        foreach ($rebuts as $rebut) {
            $row = [
                '"' . $this->getTypeLabel($rebut->rebut_type) . '"',
                '"' . ($rebut->OFID ?: 'N/A') . '"',
                '"' . $rebut->date_display . '"',
                $rebut->quantity,
                '"' . str_replace('"', '""', $rebut->component) . '"',
                '"' . str_replace('"', '""', $rebut->defect) . '"',
                '"' . str_replace('"', '""', $rebut->comment ?? '') . '"',
                '"' . ($rebut->status ? 'Déverrouillé' : ($rebut->status === false ? 'Verrouillé' : 'N/A')) . '"',
                '"' . str_replace('"', '""', $rebut->created_by ?? 'N/A') . '"',
                '"' . str_replace('"', '""', $rebut->updated_by ?? 'N/A') . '"'
            ];
            $csv .= implode(',', $row) . "\n";
        }
        
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Get type label
     */
    private function getTypeLabel($type)
    {
        $labels = [
            'laquage' => 'Rebut Laquage',
            'hors_prod' => 'Rebut Hors Production',
            'serigraphie' => 'Rebut Sérigraphie',
            'conformity' => 'Détail Conformité'
        ];

        return $labels[$type] ?? $type;
    }
}
