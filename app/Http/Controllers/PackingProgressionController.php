<?php

namespace App\Http\Controllers;

use App\Models\PackingList;
use App\Models\PackingListItem;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Models\Product;


class PackingProgressionController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->get('status');

        $query = PackingList::orderBy('created_at', 'desc');

        if ($statusFilter) {
            $query->where('status', $statusFilter);
        }

        // Charger tous les items + leurs réceptions pour chaque packing list
        $packingLists = $query->with('items.receptions')->get();

        // 🔁 Mise à jour du statut de chaque packing list
        foreach ($packingLists as $packingList) {
            $packingList->updateStatus(); // <- méthode que tu as mise dans le modèle
        }

        return view('packing-progression.index', compact('packingLists', 'statusFilter'));
    }

}

