<?php

namespace App\Http\Controllers;
use App\Models\Ofplanning;
use App\Models\Client;
use App\Models\Product;
use App\Models\Planning;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;

class OfplanningController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Ofplanning::select([
                'id',
                'client',
                'commande',
                'OFID',
                'prod_des',
                'date_planifie',
                'qte_plan',
                'statut',
                'instruction'
            ])->get();

            return response()->json(['data' => $data]);
        }
        $commandes = Planning::select('N_commande')->distinct()->pluck('N_commande');

        $clients = Client::select('name')->distinct()->get();
        $products = Product::select('ref_id', 'product_name')->distinct()->get();

        return view('ofplanning.index', compact('clients', 'products', 'commandes'));
    }

    public function supchainView(Request $request)
    {
        if ($request->ajax()) {
            $data = Ofplanning::select([
                'id', 'client', 'commande', 'OFID',
                'prod_des', 'date_planifie', 'qte_plan',
                'qte_reel', 'statut', 'instruction', 'priority'
            ])->get();

            return response()->json(['data' => $data]);
        }

        $clients = Client::all();
        $products = Product::select('ref_id', 'product_name')->distinct()->get();
        $commandes = Planning::select('N_commande')->distinct()->pluck('N_commande');

        return view('ofplanning.supchain', compact('clients', 'products', 'commandes'));
    }
    public function cerigmpView(Request $request)
    {
        if ($request->ajax()) {
            $data = Ofplanning::select([
                'id', 'client', 'commande', 'OFID',
                'prod_des', 'date_planifie', 'qte_plan',
                'qte_reel', 'statut', 'instruction', 'priority'
            ])->get();

            return response()->json(['data' => $data]);
        }

        $clients = Client::all();
        $products = Product::select('ref_id', 'product_name')->distinct()->get();
        $commandes = Planning::select('N_commande')->distinct()->pluck('N_commande');

        return view('ofplanning.cerigmp', compact('clients', 'products', 'commandes'));
    }

public function import(Request $request)
    {
        $request->validate([
            'import_file' => 'required|file|mimes:xlsx',
        ]);

        $path = $request->file('import_file')->getRealPath();
        $rows = \PhpOffice\PhpSpreadsheet\IOFactory::load($path)->getActiveSheet()->toArray(null, true, true, true);

        // Skip the header
        foreach (array_slice($rows, 1) as $row) {
            $ofid = $row['C']; // Référence
            $prod_ref = $row['D']; // Produit
            $product = DB::table('products')->where('ref_id', $prod_ref)->value('product_name');

            DB::table('ofplanning')->insert([
                'OFID' => $ofid,
                'prod_ref' => $prod_ref,
                'prod_des' => $product ?? 'N/A',
                'client' => $row['A'],
                'commande' => $row['B'],
                'date_planifie' => \Carbon\Carbon::parse($row['E'])->format('Y-m-d'),
                'qte_plan' => $row['F'],
                'qte_reel' => 0,
                'statut' => 'Planifié',
                'Priority' => null,
                'qty_produced' => null,
                'instruction' => $row['G'] ?? null,
                'comment' => $row['H'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect()->route('ofplanning.index')->with('success', 'Importation réussie.');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'OFID' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('ofplanning', 'OFID')->ignore($request->id),
                ],
                'prod_ref' => 'required|string|max:255',
                'prod_des' => 'required|string|max:255',
                'client' => 'required|string|max:255',
                'commande' => 'required|string|max:255',
                'qte_plan' => 'required|integer|min:1',
                'qte_reel' => 'nullable|integer|min:0',
                'statut' => 'required|in:Planifié,En cours,Réalisé,Suspendu,Préparé',
                'priority'=> 'required|integer|min:0',
                'qty_produced'=> 'nullable|integer|min:0',
                'date_planifie' => 'required|date',
                'instruction' => 'nullable|string|max:500',
                'comment' => 'nullable|string|max:800',
            ], [
                'OFID.unique' => 'Cet OF est déjà inséré, veuillez en choisir un autre.',
            ]);
            $validated['qte_reel'] = $validated['qte_reel'] ?? 0;
            $validated['priority'] = $validated['priority'] ?? 0;
            $validated['qty_produced'] = $validated['qty_produced'] ?? 0;
            $validated['Priority'] = $validated['priority'];
            unset($validated['priority']);
            if ($request->filled('id')) {
                $of = Ofplanning::findOrFail($request->id);
                $of->update($validated);
            } else {
                Ofplanning::create($validated);
            }

            return response()->json(['message' => 'Commande enregistrée avec succès.']);
        } catch (ValidationException $e) {
            // Return validation errors as JSON
            return response()->json([
                'errors' => $e->errors(),
                'message' => 'Erreur de validation. Veuillez vérifier les champs.',
            ], 422);
        }
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $of = Ofplanning::findOrFail($id);
        return response()->json($of);
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $of = Ofplanning::findOrFail($id);
        $of->delete();

        return response()->json(['message' => 'Commande supprimée avec succès.']);
    }

}
