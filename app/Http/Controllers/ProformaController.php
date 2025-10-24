<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proforma;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class ProformaController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            $proformas = Proforma::select(['id', 'proforma', 'reference', 'date', 'time', 'proforma_path', 'instructions_path']);
            
            return DataTables::of($proformas)
            ->editColumn('date', fn($p) => \Carbon\Carbon::parse($p->date)->format('Y-m-d'))
            ->addColumn('actions', function ($p) {
                $downloadProforma = $p->proforma_path
                    ? '<a href="'.route('proforma.download', $p->id).'" class="btn btn-sm btn-primary">Proforma 📥</a>'
                    : '<span class="text-muted">Pas de proforma</span>';

                $downloadInstructions = $p->instructions_path
                    ? '<a href="'.route('proforma.download.instructions', $p->id).'" class="btn btn-sm btn-secondary ml-1">Instructions 📥</a>'
                    : '';

                $delete = '<button data-id="'.$p->id.'" class="btn btn-sm btn-danger btn-delete ml-1">Supprimer</button>';

                return $downloadProforma . $downloadInstructions . ' ' . $delete;
            })
            ->rawColumns(['actions'])
            ->make(true);
        }

        return view('proforma.index');
    }

    public function download($id)
    {
        $proforma = Proforma::findOrFail($id);

        if (!$proforma->proforma_path || !Storage::disk('public')->exists($proforma->proforma_path)) {
            abort(404);
        }

        return response()->download(storage_path('app/public/' . $proforma->proforma_path));
    }

    public function downloadInstructions($id)
    {
        $proforma = Proforma::findOrFail($id);

        if (!$proforma->instructions_path || !Storage::disk('public')->exists($proforma->instructions_path)) {
            abort(404);
        }

        return response()->download(storage_path('app/public/' . $proforma->instructions_path));
    }

    public function store(Request $request)
    {
        $request->validate([
            'proforma' => 'required|string|max:255',
            'reference' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required',
            'excel_file' => 'required|file|mimes:xlsx,xls|max:10240',
            'instructions_file' => 'nullable|file|max:10240'
        ]);

        $file = $request->file('excel_file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('proformas', $fileName, 'public');

        $instructionsPath = null;
        if ($request->hasFile('instructions_file')) {
            $instructions = $request->file('instructions_file');
            $instructionsName = time() . '_instructions_' . $instructions->getClientOriginalName();
            $instructionsPath = $instructions->storeAs('proformas', $instructionsName, 'public');
        }

        Proforma::create([
            'proforma' => $request->proforma,
            'reference' => $request->reference,
            'date' => $request->date,
            'time' => $request->time,
            'proforma_path' => $filePath,
            'instructions_path' => $instructionsPath,
        ]);

        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        $proforma = Proforma::findOrFail($id);

        if ($proforma->proforma_path && Storage::disk('public')->exists($proforma->proforma_path)) {
            Storage::disk('public')->delete($proforma->proforma_path);
        }

        if ($proforma->instructions_path && Storage::disk('public')->exists($proforma->instructions_path)) {
            Storage::disk('public')->delete($proforma->instructions_path);
        }

        $proforma->delete();

        return response()->json(['success' => true, 'message' => 'Proforma supprimé avec succès.']);
    }
}
