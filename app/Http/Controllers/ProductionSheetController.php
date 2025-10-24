<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductionSheet;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Carbon\Carbon;
use App\Models\Product;
use App\Models\Client;



class ProductionSheetController extends Controller
{
    
   public function index(Request $request)
    {
        $query = ProductionSheet::query();

        // Filtre par statut - s'assurer que c'est toujours un tableau
        if ($request->has('status')) {
            $statuses = $request->get('status');
            
            // Convertir en tableau si ce n'est pas déjà le cas
            if (!is_array($statuses)) {
                $statuses = [$statuses];
            }
            
            // Filtrer les valeurs vides
            $statuses = array_filter($statuses);
            
            if (!empty($statuses)) {
                $query->whereIn('status', $statuses);
            }
        }

        $sheets = $query->latest()->get();

        return view('production_sheets.index', compact('sheets'));
    }

     public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
           // 'reference' => 'required|string',
            'pal_no' => 'required|string',
            'designation' => 'required|string',
            'nbre_caisses' => 'required|integer',
            'pc' => 'required|integer',
            'client' => 'required|string',
            'chef' => 'required|string',
            'status' => 'required|in:Livrer,Valider,Refuser',
            'commentaire' => 'nullable|string',
            'avec_lilial' => 'nullable|boolean',
            'sans_lilial' => 'nullable|boolean',
        ]);

        $validated['avec_lilial'] = $request->has('avec_lilial');
        $validated['sans_lilial'] = $request->has('sans_lilial');

        ProductionSheet::create($validated);

        return redirect()->route('production-sheet.index')->with('success', 'Fiche enregistrée avec succès.');
    } 


    public function destroy($id)
    {
        $sheet = ProductionSheet::findOrFail($id);
        $sheet->delete();

        return response()->json(['success' => true, 'message' => 'Fiche supprimée avec succès.']);
    }
    public function update(Request $request, $id)
    {
        // Log pour débugger
        logger('=== DÉBUT UPDATE ===');
        logger('ID reçu: ' . $id);
        logger('Données reçues:', $request->all());
        logger('Method: ' . $request->method());

        try {
            $validated = $request->validate([
                'date' => 'required|date',
                //'reference' => 'required|string',
                'pal_no' => 'required|string',
                'designation' => 'required|string',
                'nbre_caisses' => 'required|integer',
                'pc' => 'required|integer',
                'client' => 'required|string',
                'chef' => 'required|string',
                'status' => 'required|in:Livrer,Valider,Refuser',
                'commentaire' => 'nullable|string',
            ]);

            logger('Validation réussie');

            // Gestion correcte des checkboxes
            $validated['avec_lilial'] = $request->has('avec_lilial') ? 1 : 0;
            $validated['sans_lilial'] = $request->has('sans_lilial') ? 1 : 0;

            logger('Données après traitement checkboxes:', $validated);

            $sheet = ProductionSheet::findOrFail($id);
            logger('Fiche trouvée: ' . $sheet->id);

            $sheet->update($validated);
            logger('✅ Fiche mise à jour avec succès');

            return redirect()->route('production-sheet.index')->with('success', 'Fiche mise à jour avec succès.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            logger('❌ Erreur de validation:', $e->errors());
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            logger('❌ Erreur générale: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

public function exportAll(Request $request)
{
    try {
        // Date ciblée (par défaut : aujourd'hui)
        $date = $request->input('filter_date', now()->toDateString());

        // Groupement par désignation, client, lilial, avec filtre sur la date
        $sheets = ProductionSheet::selectRaw('
                DATE(date) as export_date,
                designation,
                client,
                avec_lilial,
                sans_lilial,
                SUM(nbre_caisses) as total_caisses,
                SUM(pc) as total_pc,
                SUM(nbre_caisses * pc) as quantite_total,
                status
            ')
            ->whereDate('date', $date)
            ->groupByRaw('DATE(date), designation, client, avec_lilial, sans_lilial, status')
            ->get();

        // Création Excel
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Entêtes
        $headers = ['Date', 'Désignation', 'Client', 'Avec Lilial', 'Sans Lilial', 'Total Caisses', 'Total P/C', 'Quantité', 'Statut'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col.'1', $header);
            $col++;
        }

        // Données
        $row = 2;
        foreach ($sheets as $data) {
            $sheet->setCellValue('A'.$row, \Carbon\Carbon::parse($data->export_date)->format('d/m/Y'));
            $sheet->setCellValue('B'.$row, $data->designation);
            $sheet->setCellValue('C'.$row, $data->client);
            $sheet->setCellValue('D'.$row, $data->avec_lilial ? 'Oui' : 'Non');
            $sheet->setCellValue('E'.$row, $data->sans_lilial ? 'Oui' : 'Non');
            $sheet->setCellValue('F'.$row, $data->total_caisses);
            $sheet->setCellValue('G'.$row, $data->total_pc);
            $sheet->setCellValue('H'.$row, $data->quantite_total);
            $sheet->setCellValue('I'.$row, ucfirst($data->status));
            $row++;
        }

        // Auto-size des colonnes
        foreach (range('A', 'I') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Nom du fichier
        $filename = 'Export_Production_' . now()->format('Ymd_His') . '.xlsx';

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);

    } catch (\Exception $e) {
        \Log::error('Erreur export Excel : ' . $e->getMessage());
        return response()->json(['error' => 'Erreur lors de l\'exportation'], 500);
    }
}



public function getProducts(Request $request)
{
    // Vérifier que le texte du produit est fourni
    $searchTerm = $request->input('searchTerm');

    // Récupérer les produits distincts dont le nom correspond à la recherche
    $products = Product::where('product_name', 'like', '%' . $searchTerm . '%')
                      ->distinct()
                      ->limit(10) // Limiter à 10 résultats pour de meilleures performances
                      ->get(['product_name']); // Sélectionner uniquement le nom du produit

    // Retourner les produits au format JSON
    return response()->json($products);
}
public function getClients(Request $request)
{
      
    // Vérifier que le texte de recherche est fourni
    $searchTerm = $request->input('searchTerm');

    // Récupérer les clients dont le nom correspond à la recherche
    $clients = Client::where('name', 'like', '%' . $searchTerm . '%')
                    ->limit(10) // Limiter à 10 résultats pour de meilleures performances
                    ->get();

    // Retourner les clients au format JSON
    return response()->json($clients);
}
public function getChefs(Request $request)
{
    $searchTerm = $request->input('searchTerm');

    $users = \App\Models\User::where('name', 'like', '%' . $searchTerm . '%')->limit(10)->get();

    return response()->json($users);
}






}
