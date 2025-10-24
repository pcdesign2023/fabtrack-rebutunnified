<?php

namespace App\Http\Controllers;
use App\Models\PackingList;
use App\Models\Reception;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\PackingListItem;


class PackingReceptionController extends Controller
{
    /** Affiche la page Réception d’une packing-list */
    /* public function show(string $id): View
    {
        $packingList = PackingList::with([
            'items.receptions'
        ])->findOrFail($id);
        

        return view('packing-reception.show', compact('packingList'));
    } */
   public function show(string $id): View
{
    $packingList = PackingList::with(['items' => function($query) {
        //$query->orderBy('pal_no'); // Tri des items par pal_no
         $query->orderBy('order')->orderBy('pal_no'); // Tri des items par order puis pal_no
    }, 'items.receptions'])->findOrFail($id);

    return view('packing-reception.show', compact('packingList'));
}


    public function store(Request $request)
    {
        $data = $request->validate([
            'packing_list_item_id' => 'required|exists:packing_list_items,id',
            'pal_no'               => 'required|integer',
            'datetime'             => 'required|date',
            'boxes_received'       => 'required|integer|min:1',
            'pieces_received'      => 'nullable|integer|min:0',
        ]);

        // Enregistrement de la réception
        Reception::create([
            'packing_list_item_id' => $data['packing_list_item_id'],
            'pal_no'               => $data['pal_no'],
            'datetime'             => $data['datetime'],
            'boxes_received'       => $data['boxes_received'],
            'pieces_received'      => $data['pieces_received'] ?? 0,
        ]);

        // Mise à jour du statut de la packing list associée
        $item = \App\Models\PackingListItem::find($data['packing_list_item_id']);
        $item->packingList->load('items.receptions'); // pour éviter les requêtes multiples
        $item->packingList->updateStatus();

        return back()->with('success', 'Déclaration enregistrée ✔️');
    }

    /* public function saveKgs(Request $request, $id)
    {
        foreach ($request->input('pal_kgs', []) as $itemId => $kgs) {
            \App\Models\PackingListItem::where('id', $itemId)->update([
                'pal_kgs' => $kgs,
            ]);
        }

        return back()->with('success', 'Modifications enregistrées avec succès.');
    } */
   public function saveKgs(Request $request, $id)
    {
        foreach ($request->input('pal_kgs', []) as $itemId => $kgs) {
            $statutPal = $request->input("statut_pal.$itemId", '_'); // valeur par défaut "_"

            \App\Models\PackingListItem::where('id', $itemId)->update([
                'pal_kgs' => $kgs,
                'statut_pal' => $statutPal,
            ]);
        }

        return back()->with('success', 'Modifications enregistrées avec succès.');
    }

        public function historique(PackingListItem $item)
    {
        return view('packing-reception.historique', [
            'receptions'   => $item->receptions,
            'pal_no'       => $item->pal_no,
            'designation'  => $item->designation,
        ]);

    }
    public function manquants(string $id): View
        {
            //$packingList = PackingList::with('items.receptions')->findOrFail($id);
$packingList = PackingList::with(['items' => function($query) {
                $query->orderBy('order')->orderBy('pal_no');
            }, 'items.receptions'])->findOrFail($id);
            // Filtrer les items dont le statut n'est PAS "réalisé"
            $itemsManquants = $packingList->items->filter(function ($item) {
                $piecesParBox = $item->pieces ?? 1;
                $recu = $item->receptions->sum(function ($r) use ($piecesParBox) {
                    return ($r->boxes_received ?? 0) * $piecesParBox + ($r->pieces_received ?? 0);
                });

                $reste = max(($item->quantity ?? 0) - $recu, 0);

                if ($item->receptions->every(fn($r) => ($r->boxes_received ?? 0) === 0 && ($r->pieces_received ?? 0) === 0)) {
                    return true; // planifié
                } elseif ($reste > 0) {
                    return true; // en cours
                }

                return false; // réalisé
            });

            return view('packing-reception.manquants', [
                'packingList' => $packingList,
                'items'       => $itemsManquants,
            ]);
        }

        public function updatePersonnes(Request $request)
        {
            $request->validate([
                'packing_list_item_id' => 'required|exists:packing_list_items,id',
                'persons.0' => 'required|string|max:255',
                'persons.1' => 'nullable|string|max:255',
                'persons.2' => 'nullable|string|max:255',
            ]);

            $reception = Reception::where('packing_list_item_id', $request->packing_list_item_id)
                                ->latest()
                                ->first();

            if ($reception) {
                $reception->update([
                    'persons' => array_filter($request->persons),
                ]);
            }

            return back()->with('success', 'Personnes mises à jour.');
        }
        public function getReceptions(PackingListItem $item)
        {
            $receptions = $item->receptions->map(function ($reception) {
                return [
                    'id' => $reception->id,
                    'datetime' => $reception->datetime,
                    'boxes_received' => $reception->boxes_received,
                    'pieces_received' => $reception->pieces_received,
                ];
            });

            return response()->json([
                'receptions' => $receptions
            ]);
        }
        public function update(Request $request, Reception $reception)
{
     $reception = Reception::with(['packingListItem.packingList.items.receptions'])
                         ->findOrFail($reception->id);

    $data = $request->validate([
        'datetime'             => 'required|date',
        'boxes_received'       => 'required|integer|min:0',
        'pieces_received'      => 'nullable|integer|min:0',
    ]);

    // Mettre à jour la réception
    $reception->update([
        'datetime'             => $data['datetime'],
        'boxes_received'       => $data['boxes_received'],
        'pieces_received'      => $data['pieces_received'] ?? 0,
    ]);

    // Mettre à jour le statut de la packing list
    $reception->packingListItem->packingList->load('items.receptions');
    $reception->packingListItem->packingList->updateStatus();

    return back()->with('success', 'Réception modifiée avec succès ✔️');
}







}
