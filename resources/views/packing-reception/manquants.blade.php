@extends('layouts.master')
@section('css')
<style>
    input[type="radio"] {
        margin-right: 6px;
        margin-left: 8px;
    }

    label.mb-0 {
        display: flex;
        align-items: center;
    }
    .info-box {
        border: 2px solid #dee2e6;
        padding: 12px 18px;
        border-radius: 8px;
        background-color: #f8f9fa;
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        font-size: 15px;
    }

    .info-box div {
        font-weight: 500;
    }
    .table thead th {
        font-weight: 800 !important;     /* gras fort */
        font-size: 10px !important;      /* plus grand */
        color: #212529 !important;       /* texte foncé */
        background-color: #b4b0b0 !important; /* gris clair optionnel */
        vertical-align: middle !important;
        padding-top: 10px !important;
        padding-bottom: 10px !important;
        text-transform: uppercase;       /* optionnel : tout en majuscules */
    }
    .table td {
        font-size: 13px !important;  /* Optionnel : texte un peu plus petit */
        padding-top: 2px !important;
        padding-bottom: 2px !important;
        height: 36px !important; /* limite la hauteur */
        vertical-align: middle !important;
    }
    .table input.form-control {
        padding: 2px 6px !important;
        font-size: 13px !important;
        height: 28px !important; /* réduit la hauteur de l’input */
        width: 100% !important;
        border-radius: 0 !important;
        box-shadow: none !important;
    }
    .table td:nth-child(3), .table th:nth-child(3) {
        min-width: 300px;
        max-width: 400px;
        white-space: normal;
        word-wrap: break-word;
    }
    .btn-declarer {
        margin-right: 10px !important;
    }
    .status-filter {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    padding: 12px 24px;
    border: 1px solid #e0e0e0;
    border-radius: 4px;
    background-color: #ffffff;
    margin: 20px 0 20px 15px;
    font-size: 14px;
    color: #1b2e4b;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    width: fit-content;
}

.status-filter span {
    display: flex;
    align-items: center;
    font-weight: bold;
    margin-right: 10px;
}

.status-filter label {
    display: flex;
    align-items: center;
    gap: 5px;
    font-weight: 500;
    margin: 0;
    cursor: pointer;
}
.status-filter {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    padding: 12px 24px;
    border: 1px solid #e0e0e0;
    border-radius: 4px;
    background-color: #ffffff;
    margin: 20px 0 20px 15px;
    font-size: 14px;
    color: #1b2e4b;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    width: fit-content;
}


    
        


   


</style>
@endsection


@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <h4 class="content-title mb-0">Réception - Packing List</h4>
    </div>
    <div>
        <a href="{{ route('packing-progression.index') }}" class="btn btn-secondary">← Retour</a>
    </div>
</div>
<div id="searchResults" class="mt-2 text-muted small"></div>
<div class="mb-3 d-flex" style="gap: 10px;">
    <select id="searchColumn" class="form-control" style="max-width: 200px;">
        <option value="">🔎 Tous les champs</option>
        <option value="pal_no">PAL N°</option>
        <option value="pal_kgs">PAL KGS</option>
        <option value="designation">DÉSIGNATION</option>
        <option value="quantity">QUANTITÉ</option>
        <option value="boxes">BOXES</option>
        <option value="pieces">PIÈCES</option>
        <option value="reste">RESTE</option>
        <option value="reception">RÉCEPTION</option>
    </select>

    <input type="text" id="searchInput" class="form-control" placeholder="Rechercher...">
</div>

@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <div class="info-box mb-4">
            <div><strong>Proforma :</strong> {{ $packingList->proforma }}</div>
            <div><strong>Client :</strong> {{ $packingList->client }}</div>
            <div><strong>Container :</strong> {{ $packingList->container }}</div>
            <div><strong>Date :</strong> {{ $packingList->date->format('d/m/Y') }}</div>
        </div>

        <form method="POST" action="{{ route('packing-reception.save-kgs', $packingList->id) }}">
            @csrf
            <div class="status-filter">
 
                <span>📌 <strong>Statut :</strong></span>

                <label>
                    <input type="checkbox" name="status_filter" value="planifie"> Planifié
                </label>
                <label>
                    <input type="checkbox" name="status_filter" value="en_cours"> En cours
                </label>
            </div>




            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>PAL N°</th>
                            <th>PAL KGS</th>
                            <th>DÉSIGNATION</th>
                            <th>QUANTITÉ</th>
                            <th>BOXES</th>
                            <th>PIÈCES</th>
                            <th>RESTE(pièces)</th>
                            <th>RESTE(Boxes)</th>
                            <th>RÉCEPTION(pièces)</th>
                            <th>STATUT</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($items as $item)

                        @php
                            $piecesParBox = $item->pieces ?? 1;
                            $boxesPlanned = $item->boxes ?? 0;

                            if ($boxesPlanned <= 0 || $piecesParBox <= 0) {
                                // Si aucun box n'est défini, on n'affiche rien
                                $reste = '';
                                $reste_boxes = '';
                                $recuTotal = '';
                            } else {
                                // total reçu = (boxes reçus * pièces) + pièces reçues
                                $totalRecus = $item->receptions->sum(function ($r) use ($piecesParBox) {
                                    $boxes  = $r->boxes_received ?? 0;
                                    $pieces = $r->pieces_received ?? 0;
                                    return ($boxes * $piecesParBox) + $pieces;
                                });

                                // reste en pièces = quantité - total reçu
                                $reste = max(($item->quantity ?? 0) - $totalRecus, 0);

                                // reste en boxes = reste / pièces, arrondi vers le haut
                                $reste_boxes = ceil($reste / $piecesParBox);

                                // réception totale
                                $recuTotal = $totalRecus;
                            }

                            // statut
                            if ($item->receptions->every(fn($r) => ($r->boxes_received ?? 0) === 0 && ($r->pieces_received ?? 0) === 0)) {
                                $status = 'planifié';
                            } elseif ($reste === 0) {
                                $status = 'réalisé';
                            } else {
                                $status = 'en cours';
                            }

                            switch ($status) {
                                case 'planifié': $statusSlug = 'planifie'; break;
                                case 'réalisé' : $statusSlug = 'realise';  break;
                                default        : $statusSlug = 'en_cours';
                            }
                        @endphp


                        <tr data-pal="{{ $item->pal_no }}" data-status="{{ $statusSlug }}">

                            <td>{{ $item->pal_no }}</td>
                            <td>
                                <input type="number"
                                    step="0.01"
                                    name="pal_kgs[{{ $item->id }}]"
                                    class="form-control form-control-sm"
                                    style="max-width: 80px;"
                                    value="{{ $item->pal_kgs }}">
                            </td>

                            <td>{{ $item->designation }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ $item->boxes }}</td>
                            <td>{{ $item->pieces }}</td>
                            <td>{{ $reste }}</td>
                            <td>{{$reste_boxes}}</td>
                            <td>{{ $recuTotal }}</td>

                            <td>
                                <span class="badge
                                    {{ $status == 'planifié' ? 'badge-secondary'
                                    : ($status == 'réalisé' ? 'badge-success' : 'badge-warning') }}">
                                    {{ $status }}
                                </span>
                            </td>


                            <td class="d-flex align-items-center">
                                <button type="button"
                                    class="btn btn-sm btn-primary btn-declarer"
                                    data-item-id="{{ $item->id }}"
                                    data-pal-no="{{ $item->pal_no }}"
                                    data-designation="{{ $item->designation }}">
                                    Déclarer
                                </button>
                                <button type="button"
                                    class="btn btn-sm btn-info btn-historique"
                                    data-item-id="{{ $item->id }}">
                                    Historique
                                </button>
                                <button type="button"
                                    class="btn btn-sm btn-warning btn-edit-personnes ml-1"
                                    data-item-id="{{ $item->id }}"
                                    data-pal-no="{{ $item->pal_no }}"
                                    data-persons="{{ json_encode($item->latestReception?->persons ?? []) }}">
                                    👤
                                </button>
                            </td>

                        </tr>
                        @endforeach
                    </tbody>
                    

                </table>
            </div>
            <div class="mt-3 text-right">
                <button type="submit" class="btn btn-success">💾 Enregistrer les modifications</button>
            </div>

        </form>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="declarationModal" tabindex="-1">
  <div class="modal-dialog">
     {{-- 1️⃣  UN SEUL formulaire, avec action + method --}}
     <form id="declarationForm"
           action="{{ route('reception-declaration.store') }}"
           method="POST">
        @csrf

        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Déclaration de réception</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                {{-- champs cachés --}}
                <input type="hidden" name="packing_list_item_id" id="modal_item_id">
                <input type="hidden" name="pal_no"               id="modal_pal_no">

                <div class="mb-2">
                    <strong>Palette N° :</strong> <span id="display_pal_no"></span><br>
                    <strong>Désignation :</strong> <span id="display_designation"></span>
                </div>

                {{-- Date/heure --}}
                <div class="form-group">
                    <label>Date et heure de réception</label>
                    <input type="datetime-local" name="datetime" class="form-control" required>
                </div>
                {{-- Boxes / Pièces --}}
                <div class="form-group">
                    <label>Boxes réceptionnées</label>
                    <input type="number" name="boxes_received" class="form-control" min="0" required>
                </div>

                <div class="form-group">
                    <label>Pièces réceptionnées (optionnel)</label>
                    <input type="number" name="pieces_received" class="form-control" min="0">
                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
            </div>
        </div>
     </form>
  </div>
</div>
<!-- Modal Historique -->
<div class="modal fade" id="historiqueModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Historique des réceptions</h5>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body" id="historiqueContent">
            Chargement...
        </div>
    </div>
  </div>
</div>
<!-- Modal Personnes -->
<div class="modal fade" id="personnesModal" tabindex="-1">
  <div class="modal-dialog">
    <form id="personnesForm" method="POST" action="{{ route('reception.update-personnes') }}">
        @csrf
        <input type="hidden" name="packing_list_item_id" id="personnes_item_id">

        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modifier les personnes</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <div class="mb-2">
                    <strong>Palette N° :</strong> <span id="personnes_pal_no_display"></span>
                </div>

                <div class="form-group">
                    <label>Personne 1 (obligatoire)</label>
                    <input type="text" name="persons[]" class="form-control" id="personne1" required>
                </div>
                <div class="form-group">
                    <label>Personne 2</label>
                    <input type="text" name="persons[]" class="form-control" id="personne2">
                </div>
                <div class="form-group">
                    <label>Personne 3</label>
                    <input type="text" name="persons[]" class="form-control" id="personne3">
                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
            </div>
        </div>
    </form>
  </div>
</div>


@section('js')
<script>
    function updateReste(row) {
        const quantity = parseInt(row.querySelector('td:nth-child(4)').textContent) || 0;
        const boxes    = parseInt(row.querySelector('td:nth-child(5) input')?.value) || 0;
        const pieces   = parseInt(row.querySelector('td:nth-child(6) input')?.value) || 0;
        row.querySelector('td:nth-child(7)').textContent = quantity - (boxes * pieces);
    }

    // Activer le recalcul quand on modifie les champs
    document.querySelectorAll('input[name^="pal_kgs"], input[name$="[boxes]"], input[name$="[pieces]"]').forEach(input => {
        input.addEventListener('input', function () {
            const row = this.closest('tr');
            updateReste(row);
        });
    });
</script>
<script>
document.querySelectorAll('.btn-declarer').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('modal_item_id').value = btn.dataset.itemId;
        document.getElementById('modal_pal_no').value  = btn.dataset.palNo;
        document.getElementById('display_pal_no').textContent  = btn.dataset.palNo;
        document.getElementById('display_designation').textContent = btn.dataset.designation;
        $('#declarationModal').modal('show');
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const radios = document.querySelectorAll("input[name='status_filter']");
    const searchInput = document.getElementById("searchInput");

    function filterRows() {
        const checkedBoxes = Array.from(document.querySelectorAll("input[name='status_filter']:checked"));
        const selectedStatuses = checkedBoxes.map(cb => cb.value.toLowerCase());
        const searchValue = document.getElementById("searchInput").value.toLowerCase();
        const normalizedSearchValue = searchValue.replace(',', '.');
        const selectedColumn = document.getElementById("searchColumn").value;

        document.querySelectorAll("tbody tr").forEach(row => {
            const rowStatus = row.getAttribute("data-status").toLowerCase();
            const matchesStatus = selectedStatuses.length === 0 || selectedStatuses.includes(rowStatus);

            let matchesSearch = true;

            if (searchValue) {
                if (!selectedColumn) {
                    // Rechercher dans tout le texte de la ligne
                    const rowText = row.innerText.toLowerCase();
                    matchesSearch = rowText.includes(searchValue);
                } else {
                    // Rechercher dans une cellule spécifique
                    const colIndexMap = {
                        'pal_no': 0,
                        'pal_kgs': 1,
                        'designation': 2,
                        'quantity': 3,
                        'boxes': 4,
                        'pieces': 5,
                        'reste': 6,
                        'reception': 7,
                    };
                    const index = colIndexMap[selectedColumn];
                    const cell = row.querySelectorAll("td")[index];
                    let cellText = '';

                    if (selectedColumn === 'pal_kgs') {
                        // Lire la valeur de l’input dans la cellule
                        const input = cell.querySelector('input');
                        cellText = input?.value?.replace(',', '.')?.toLowerCase() || '';
                    } else {
                        cellText = cell?.innerText.toLowerCase() || '';
                    }

                    matchesSearch = cellText.includes(normalizedSearchValue);

                }
            }

            row.style.display = (matchesStatus && matchesSearch) ? "" : "none";
        });
    }
    // Lier les événements
    document.getElementById("searchInput").addEventListener("input", filterRows);
    document.getElementById("searchColumn").addEventListener("change", filterRows);
    document.querySelectorAll("input[name='status_filter']").forEach(radio => {
        radio.addEventListener("change", filterRows);
    });



    //Rafraîchir à chaque interaction
    radios.forEach(radio => {
    radio.addEventListener("change", filterRows);
    });

    searchInput.addEventListener("input", filterRows);

    // Initial call
    filterRows();
});
</script>
<script>
document.querySelectorAll('.btn-historique').forEach(btn => {
    btn.addEventListener('click', () => {
        const itemId = btn.dataset.itemId;

        fetch(`/packing-reception/historique/${itemId}`)
            .then(response => response.text())
            .then(html => {
                document.getElementById('historiqueContent').innerHTML = html;
                $('#historiqueModal').modal('show');
            })
            .catch(() => {
                document.getElementById('historiqueContent').innerHTML = "<p class='text-danger'>Erreur lors du chargement.</p>";
            });
    });
});
document.querySelectorAll('.btn-edit-personnes').forEach(btn => {
    btn.addEventListener('click', () => {
        const itemId = btn.dataset.itemId;
        const palNo = btn.dataset.palNo;
        const persons = JSON.parse(btn.dataset.persons || '[]');

        document.getElementById('personnes_item_id').value = itemId;
        document.getElementById('personnes_pal_no_display').textContent = palNo;
        document.getElementById('personne1').value = persons[0] || '';
        document.getElementById('personne2').value = persons[1] || '';
        document.getElementById('personne3').value = persons[2] || '';

        $('#personnesModal').modal('show');
    });
});


</script>
@endsection
@endsection
