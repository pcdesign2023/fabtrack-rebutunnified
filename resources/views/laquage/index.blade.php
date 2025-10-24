@extends('layouts.master')

@section('css')
<style>
    .small-input { width: 90px; }
    .action-buttons i { 
        font-size: 0.9rem; /* Réduit la taille des icônes */
    }
    .action-buttons .btn {
        padding: 3px 6px !important; /* Réduit la taille des boutons d'action */
    }
    .table thead th {
        font-weight: 800 !important;
        font-size: 10px !important;
        color: #212529 !important;
        background-color: #b4b0b0 !important;
        vertical-align: middle !important;
        padding-top: 10px !important;
        padding-bottom: 10px !important;
        text-transform: uppercase;
    }
    
    .table tbody td {
        padding: 4px 6px !important; /* Réduit de 6px 8px à 4px 6px */
        vertical-align: middle !important;
        line-height: 1.1 !important; /* Réduit de 1.2 à 1.1 */
        font-size: 13px !important; /* Ajoute une taille de police plus petite */
    }
    
    .table tbody tr {
        height: 35px !important; /* Force une hauteur fixe plus petite */
    }
    
    .table tbody td .badge {
        font-size: 11px !important; /* Réduit la taille des badges */
        padding: 2px 6px !important; /* Réduit le padding des badges */
    }
    
    /* Custom styles for QP/QF without background */
    .qp-text {
        color: #000000 !important; /* Black color for QP */
        background: none !important;
        border: none !important;
        font-weight: bold !important;
        font-size: 12px !important;
        padding: 0 !important;
    }
    
    .qf-text {
        color: #007bff !important; /* Blue color for QF */
        background: none !important;
        border: none !important;
        font-weight: bold !important;
        font-size: 12px !important;
        padding: 0 !important;
    }
    
  /* Custom badge for orange color */
.badge-orange {
    color: #fff !important;
    background-color: #fd7e14 !important;
}

    
    .alert { margin-bottom: 20px; }

    .status-filter {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        padding: 12px 24px;
        border: 2px solid #b5b6b7;
        border-radius: 8px;
        background-color: #f9f9f9;
        margin: 20px 0 20px 15px;
        font-size: 14px;
        color: #1b2e4b;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        width: fit-content;
    }

    .status-filter label {
        display: flex;
        align-items: center;
        gap: 5px;
        font-weight: 500;
        margin: 0;
        cursor: pointer;
    }

    .status-filter span {
        display: flex;
        align-items: center;
        font-weight: bold;
        margin-right: 10px;
    }
</style>
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <h4 class="content-title mb-0 my-auto">Laquage - Ordres de Production</h4>
    </div>
</div>
@endsection

@section('content')
<div class="row row-sm">
    <div class="col-xl-12">
        {{-- Success/Error Alerts --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Erreurs de validation:</strong>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif

        {{-- Toolbar --}}
        <div class="d-flex justify-content-start align-items-center mb-4">
            <button type="button" class="btn btn-primary mr-2" data-toggle="modal" data-target="#createLaquageModal">
                Ajouter un ordre de production
            </button>
            <div style="width: 300px;">
                <input type="text" id="searchInput" class="form-control" placeholder=" 🔎 Rechercher...">
            </div>
        </div>

        {{-- Laquage Table --}}
        <div class="card">
            <div class="card-body table-responsive">
                <div class="status-filter">
                    <span>📌 <strong>Statut :</strong></span>
                    <label><input type="checkbox" name="status[]" value="Planifié"> Planifié</label>
                    <label><input type="checkbox" name="status[]" value="En cours"> En cours</label>
                    <label><input type="checkbox" name="status[]" value="Réalisé"> Réalisé</label>
                </div>
                <table class="table table-bordered" id="laquageTable">
                    <thead>
                        <tr>
                            <th>Ordre</th>
                            <th>Date de création</th>
                            <th>Client</th>
                            <th>Commande</th>
                            <th>OFID</th>
                            <th>Désignation</th>
                            <th>Date de production</th>
                            <th>Quantité(Planifiée/<span style="color: #007bff;">Fabriquée</span>)</th>
                            <th>Taux de réalisation</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laquages as $laquage)
                            <tr>
                                <td class="text-center">
                                    <input type="number" 
                                           value="{{ $laquage->ordre ?? '' }}" 
                                           class="form-control form-control-sm text-center ordre-input" 
                                           data-id="{{ $laquage->id }}"
                                           style="width: 80px; border: none; background: transparent;"
                                           placeholder="-"
                                           min="1">
                                </td>
                                <td>{{ $laquage->created_at ? \Carbon\Carbon::parse($laquage->created_at)->locale('fr')->translatedFormat('d M ') : 'Non fourni' }}</td>
                                <td>{{ $laquage->client }}</td>
                                <td>{{ $laquage->commande }}</td>
                                <td>{{ $laquage->OFID }}</td>
                                <td>{{ $laquage->designation }}</td>
                                <td>{{ $laquage->date_production ? \Carbon\Carbon::parse($laquage->date_production)->locale('fr')->translatedFormat('d M Y') : '-' }}</td>
                                <td class="text-center">
                                    <span class="qp-text">{{ $laquage->quantite_planifie }}</span>
                                    /
                                    <span class="qf-text">{{ $laquage->quantite_fabriquee_total ?? 0 }}</span>
                                </td>

                                <td class="text-center">
                                    @php
                                        $taux = $laquage->taux_realisation ?? 0;
                                        if ($taux >= 100) {
                                            $badgeClass = 'success';        // Green for 100% or more
                                        } elseif ($taux >= 50) {
                                            $badgeClass = 'warning';        // Yellow for 50-99%
                                        } elseif ($taux >= 1) {
                                            $badgeClass = 'orange';         // Orange for 1-49%
                                        } else {
                                            $badgeClass = 'danger';         // Red for 0%
                                        }
                                    @endphp
                                    <span class="badge badge-{{ $badgeClass }}">{{ $taux }}%</span>
                                </td>

                                @php
                                    $badge = ['Planifié' => 'secondary', 'En cours' => 'warning', 'Réalisé' => 'success'][$laquage->status] ?? 'light';
                                @endphp
                                <td><span class="badge badge-{{ $badge }}">{{ $laquage->status }}</span></td>
                                <td class="text-center action-buttons">
                                    <button class="btn btn-sm btn-warning" title="Modifier" onclick='openEditModal(@json($laquage))'><i class="fe fe-edit"></i></button>
                                    <button onclick="deleteLaquage({{ $laquage->id }})" class="btn btn-sm btn-danger" title="Supprimer"><i class="fe fe-trash"></i></button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="11" class="text-center">Aucun ordre de production enregistré.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Modal: Create --}}
        <div class="modal fade" id="createLaquageModal" tabindex="-1" role="dialog" aria-labelledby="createModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <form action="{{ route('laquage.store') }}" method="POST">@csrf
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="createModalLabel">Nouvel Ordre de Production</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Fermer"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body row">
                  <div class="form-group col-md-6">
                    <label>Ordre</label>
                    <input type="number" name="ordre" class="form-control" min="1" placeholder="Saisir le numéro d'ordre (optionnel)">
                  </div>
                  
                  <div class="form-group col-md-6" style="position: relative;">
                    <label>Client</label>
                    <input type="text" id="client_search" name="client" class="form-control" autocomplete="off" onkeyup="searchClientsLaquage(this.value)" required>
                    <ul id="client_list_laquage" class="list-group" style="display:none; position: absolute; top: 100%; left: 0; z-index: 10; width: 100%; max-height: 200px; overflow-y: auto; background-color: #fff; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); border-radius: 5px; margin-top: 5px; padding: 0; list-style-type: none; border: 1px solid #ddd;"></ul>
                  </div>
                  
                  <div class="form-group col-md-6" style="position: relative;">
                    <label>Commande</label>
                    <input type="text" name="commande" id="commande_search" class="form-control" autocomplete="off" onkeyup="searchCommandesLaquage(this.value)" onfocus="showAllCommandes()" required placeholder="Taper pour rechercher ou sélectionner...">
                    <ul id="commande_list_laquage" class="list-group" style="display:none; position: absolute; top: 100%; left: 0; z-index: 10; width: 100%; max-height: 200px; overflow-y: auto; background-color: #fff; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); border-radius: 5px; margin-top: 5px; padding: 0; list-style-type: none; border: 1px solid #ddd;"></ul>
                  </div>
                  
                  <div class="form-group col-md-6">
                    <label>OFID <small class="text-muted">(généré automatiquement)</small></label>
                    <input type="text" id="ofid_display" class="form-control" readonly style="background-color: #f8f9fa;">
                  </div>
                  
                  <div class="form-group col-md-6" style="position: relative;">
                    <label>Désignation</label>
                    <input type="text" name="designation" id="designation_search" class="form-control" autocomplete="off" onkeyup="searchProductsLaquage(this.value)" required>
                    <ul id="designation_list_laquage" class="list-group" style="display:none; position: absolute; top: 100%; left: 0; z-index: 10; width: 100%; max-height: 200px; overflow-y: auto; background-color: #fff; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); border-radius: 5px; margin-top: 5px; padding: 0; list-style-type: none; border: 1px solid #ddd;"></ul>
                  </div>
                  
                  <div class="form-group col-md-6">
                    <label>Date de production <span class="text-danger">*</span></label>
                    <input type="date" name="date_production" class="form-control" required>
                  </div>
                  
                  <div class="form-group col-md-6">
                    <label>Quantité planifiée</label>
                    <input type="number" name="quantite_planifie" class="form-control" min="1" required>
                  </div>
                  
                  <div class="form-group col-md-6">
                    <label>Statut</label>
                    <select name="status" class="form-control" required>
                        <option value="Planifié">Planifié</option>
                        <option value="En cours">En cours</option>
                        <option value="Réalisé">Réalisé</option>
                    </select>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-success">Enregistrer</button>
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                </div>
              </div>
            </form>
          </div>
        </div>

        {{-- Modal: Edit --}}
        <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg" role="document">
            <form method="POST" id="editForm">@csrf @method('PUT')
              <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modifier l'Ordre de Production</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body row">
                  <div class="form-group col-md-6">
                    <label>Ordre</label>
                    <input type="number" name="ordre" id="edit_ordre" class="form-control" min="1">
                  </div>
                  
                  <div class="form-group col-md-6" style="position: relative;">
                    <label>Client</label>
                    <input type="text" name="client" id="edit_client" class="form-control" autocomplete="off" onkeyup="searchClientsLaquageEdit(this.value)" required>
                    <ul id="edit_client_list_laquage" class="list-group" style="display:none; position: absolute; top: 100%; left: 0; z-index: 10; width: 100%; max-height: 200px; overflow-y: auto; background-color: #fff; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); border-radius: 5px; margin-top: 5px; padding: 0; list-style-type: none; border: 1px solid #ddd;"></ul>
                  </div>
                  
                  <div class="form-group col-md-6" style="position: relative;">
                    <label>Commande</label>
                    <input type="text" name="commande" id="edit_commande_search" class="form-control" autocomplete="off" onkeyup="searchCommandesLaquageEdit(this.value)" onfocus="showAllCommandesEdit()" required placeholder="Taper pour rechercher ou sélectionner...">
                    <ul id="edit_commande_list_laquage" class="list-group" style="display:none; position: absolute; top: 100%; left: 0; z-index: 10; width: 100%; max-height: 200px; overflow-y: auto; background-color: #fff; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); border-radius: 5px; margin-top: 5px; padding: 0; list-style-type: none; border: 1px solid #ddd;"></ul>
                  </div>
                  
                  <div class="form-group col-md-6">
                    <label>OFID</label>
                    <input type="text" name="OFID" id="edit_OFID" class="form-control" required>
                  </div>
                  
                  <div class="form-group col-md-6" style="position: relative;">
                    <label>Désignation</label>
                    <input type="text" name="designation" id="edit_designation" class="form-control" autocomplete="off" onkeyup="searchProductsLaquageEdit(this.value)" required>
                    <ul id="edit_designation_list_laquage" class="list-group" style="display:none; position: absolute; top: 100%; left: 0; z-index: 10; width: 100%; max-height: 200px; overflow-y: auto; background-color: #fff; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); border-radius: 5px; margin-top: 5px; padding: 0; list-style-type: none; border: 1px solid #ddd;"></ul>
                  </div>
                  
                  <div class="form-group col-md-6">
                    <label>Date de production <span class="text-danger">*</span></label>
                    <input type="date" name="date_production" id="edit_date_production" class="form-control" required>
                  </div>
                  
                  <div class="form-group col-md-6">
                    <label>Quantité planifiée</label>
                    <input type="number" name="quantite_planifie" id="edit_quantite_planifie" class="form-control" min="1" required>
                  </div>
                  
                  <div class="form-group col-md-6">
                    <label>Statut</label>
                    <select name="status" id="edit_status" class="form-control" required>
                        <option value="Planifié">Planifié</option>
                        <option value="En cours">En cours</option>
                        <option value="Réalisé">Réalisé</option>
                    </select>
                  </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                </div>
              </div>
            </form>
          </div>
        </div>

    </div>
</div>
@endsection

@section('js')
<script>
function deleteLaquage(id) {
    if (!confirm("Voulez-vous vraiment supprimer cet ordre de production ?")) return;

    fetch(`/laquage/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Erreur lors de la suppression');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de la suppression');
    })
}

// Variables globales pour les filtres
let currentSearchFilter = '';
let currentStatusFilters = [];

// Fonction combinée de filtrage
function applyFilters() {
    document.querySelectorAll('#laquageTable tbody tr').forEach(row => {
        let showRow = true;
        
        // Filtre de recherche
        if (currentSearchFilter && !row.textContent.toLowerCase().includes(currentSearchFilter)) {
            showRow = false;
        }
        
        // Filtre de statut
        if (currentStatusFilters.length > 0) {
            const statusCell = row.querySelector('td:nth-child(10)'); // Nouvelle position de la colonne statut
            if (statusCell) {
                const rowStatus = statusCell.textContent.trim();
                if (!currentStatusFilters.includes(rowStatus)) {
                    showRow = false;
                }
            }
        }
        
        row.style.display = showRow ? '' : 'none';
    });
}

// Recherche en temps réel
document.getElementById('searchInput').addEventListener('input', function () {
    currentSearchFilter = this.value.toLowerCase();
    applyFilters();
});

// Filtre par statut (sans rechargement)
document.querySelectorAll('input[name="status[]"]').forEach(input => {
    input.addEventListener('change', function () {
        currentStatusFilters = Array.from(document.querySelectorAll('input[name="status[]"]:checked')).map(cb => cb.value);
        applyFilters();
    });
});

function openEditModal(laquage) {
    const form = document.getElementById('editForm');
    form.action = `/laquage/${laquage.id}`;
    document.getElementById('edit_ordre').value = laquage.ordre || '';
    document.getElementById('edit_client').value = laquage.client || '';
    document.getElementById('edit_commande_search').value = laquage.commande || '';
    document.getElementById('edit_OFID').value = laquage.OFID || '';
    document.getElementById('edit_designation').value = laquage.designation || '';
    document.getElementById('edit_date_production').value = laquage.date_production || '';
    document.getElementById('edit_quantite_planifie').value = laquage.quantite_planifie || '';
    document.getElementById('edit_status').value = laquage.status || 'Planifié';

    $('#editModal').modal('show');
}

// Charger l'OFID au chargement de la page
document.addEventListener('DOMContentLoaded', function() {
    // Charger l'OFID initial pour le modal de création
    loadNextOFID();
});

// Fonction pour charger le prochain OFID
function loadNextOFID() {
    fetch('/laquage/commande-details')
        .then(response => response.json())
        .then(data => {
            document.getElementById('ofid_display').value = data.ofid;
        })
        .catch(error => console.error('Erreur:', error));
}

// Rafraîchir l'OFID quand on ouvre le modal de création
$('#createLaquageModal').on('show.bs.modal', function () {
    loadNextOFID();
});

// Liste des commandes disponibles (passée depuis le contrôleur)
const commandesDisponibles = @json($commandes->pluck('N_commande'));

// Fonction de recherche pour les commandes (création)
function searchCommandesLaquage(query) {
    const list = document.getElementById('commande_list_laquage');
    
    if (query.length === 0) {
        list.style.display = 'none';
        return;
    }
    
    // Filtrer les commandes selon la recherche
    const filtered = commandesDisponibles.filter(cmd => 
        cmd.toLowerCase().includes(query.toLowerCase())
    );
    
    list.innerHTML = '';
    filtered.forEach(cmd => {
        const li = document.createElement('li');
        li.style.cssText = 'padding: 8px 12px; border-bottom: 1px solid #eee; cursor: pointer; transition: background-color 0.2s ease-in-out;';
        li.textContent = cmd;
        li.onmouseover = () => li.style.backgroundColor = '#f8f9fa';
        li.onmouseout = () => li.style.backgroundColor = '';
        li.onclick = () => {
            document.getElementById('commande_search').value = cmd;
            list.style.display = 'none';
        };
        list.appendChild(li);
    });
    
    list.style.display = filtered.length ? 'block' : 'none';
}

// Afficher toutes les commandes au focus (création)
function showAllCommandes() {
    const list = document.getElementById('commande_list_laquage');
    const input = document.getElementById('commande_search');
    
    if (input.value === '') {
        list.innerHTML = '';
        commandesDisponibles.forEach(cmd => {
            const li = document.createElement('li');
            li.style.cssText = 'padding: 8px 12px; border-bottom: 1px solid #eee; cursor: pointer; transition: background-color 0.2s ease-in-out;';
            li.textContent = cmd;
            li.onmouseover = () => li.style.backgroundColor = '#f8f9fa';
            li.onmouseout = () => li.style.backgroundColor = '';
            li.onclick = () => {
                document.getElementById('commande_search').value = cmd;
                list.style.display = 'none';
            };
            list.appendChild(li);
        });
        list.style.display = 'block';
    }
}

// Fonction de recherche pour les commandes (édition)
function searchCommandesLaquageEdit(query) {
    const list = document.getElementById('edit_commande_list_laquage');
    
    if (query.length === 0) {
        list.style.display = 'none';
        return;
    }
    
    // Filtrer les commandes selon la recherche
    const filtered = commandesDisponibles.filter(cmd => 
        cmd.toLowerCase().includes(query.toLowerCase())
    );
    
    list.innerHTML = '';
    filtered.forEach(cmd => {
        const li = document.createElement('li');
        li.style.cssText = 'padding: 8px 12px; border-bottom: 1px solid #eee; cursor: pointer; transition: background-color 0.2s ease-in-out;';
        li.textContent = cmd;
        li.onmouseover = () => li.style.backgroundColor = '#f8f9fa';
        li.onmouseout = () => li.style.backgroundColor = '';
        li.onclick = () => {
            document.getElementById('edit_commande_search').value = cmd;
            list.style.display = 'none';
        };
        list.appendChild(li);
    });
    
    list.style.display = filtered.length ? 'block' : 'none';
}

// Afficher toutes les commandes au focus (édition)
function showAllCommandesEdit() {
    const list = document.getElementById('edit_commande_list_laquage');
    const input = document.getElementById('edit_commande_search');
    
    if (input.value === '') {
        list.innerHTML = '';
        commandesDisponibles.forEach(cmd => {
            const li = document.createElement('li');
            li.style.cssText = 'padding: 8px 12px; border-bottom: 1px solid #eee; cursor: pointer; transition: background-color 0.2s ease-in-out;';
            li.textContent = cmd;
            li.onmouseover = () => li.style.backgroundColor = '#f8f9fa';
            li.onmouseout = () => li.style.backgroundColor = '';
            li.onclick = () => {
                document.getElementById('edit_commande_search').value = cmd;
                list.style.display = 'none';
            };
            list.appendChild(li);
        });
        list.style.display = 'block';
    }
}

// Fonction de recherche pour les produits (création)
function searchProductsLaquage(query) {
    console.log('Recherche produits:', query); // Debug
    
    if (query.length < 2) {
        document.getElementById('designation_list_laquage').style.display = 'none';
        return;
    }
    
    fetch('/laquage/search-products?searchTerm=' + encodeURIComponent(query))
        .then(r => {
            console.log('Response status:', r.status); // Debug
            return r.json();
        })
        .then(data => {
            console.log('Data received:', data); // Debug
            
            const list = document.getElementById('designation_list_laquage');
            list.innerHTML = '';
            
            if (data && data.length > 0) {
                data.forEach(p => {
                    const li = document.createElement('li');
                    li.style.cssText = 'padding: 8px 12px; border-bottom: 1px solid #eee; cursor: pointer; transition: background-color 0.2s ease-in-out;';
                    li.textContent = p.product_name;
                    li.onmouseover = () => li.style.backgroundColor = '#f8f9fa';
                    li.onmouseout = () => li.style.backgroundColor = '';
                    li.onclick = () => {
                        document.getElementById('designation_search').value = p.product_name;
                        list.style.display = 'none';
                    };
                    list.appendChild(li);
                });
                list.style.display = 'block';
            } else {
                // Afficher un message si aucun résultat
                const li = document.createElement('li');
                li.style.cssText = 'padding: 8px 12px; color: #999; font-style: italic;';
                li.textContent = 'Aucun produit trouvé';
                list.appendChild(li);
                list.style.display = 'block';
            }
        })
        .catch(error => {
            console.error('Erreur fetch:', error); // Debug
            document.getElementById('designation_list_laquage').style.display = 'none';
        });
}

// Fonction de recherche pour les produits (édition)
function searchProductsLaquageEdit(query) {
    if (query.length < 2) {
        document.getElementById('edit_designation_list_laquage').style.display = 'none';
        return;
    }
    fetch('/laquage/search-products?searchTerm=' + encodeURIComponent(query))
        .then(r => r.json()).then(data => {
            const list = document.getElementById('edit_designation_list_laquage');
            list.innerHTML = '';
            data.forEach(p => {
                const li = document.createElement('li');
                li.style.cssText = 'padding: 8px 12px; border-bottom: 1px solid #eee; cursor: pointer; transition: background-color 0.2s ease-in-out;';
                li.textContent = p.product_name;
                li.onmouseover = () => li.style.backgroundColor = '#f8f9fa';
                li.onmouseout = () => li.style.backgroundColor = '';
                li.onclick = () => {
                    document.getElementById('edit_designation').value = p.product_name;
                    list.style.display = 'none';
                };
                list.appendChild(li);
            });
            list.style.display = data.length ? 'block' : 'none';
        }).catch(() => document.getElementById('edit_designation_list_laquage').style.display = 'none');
}

// Fonction de recherche pour les clients (création)
function searchClientsLaquage(query) {
    if (query.length < 2) {
        document.getElementById('client_list_laquage').style.display = 'none';
        return;
    }
    fetch('/laquage/search-clients?searchTerm=' + encodeURIComponent(query))
        .then(r => r.json()).then(data => {
            const list = document.getElementById('client_list_laquage');
            list.innerHTML = '';
            data.forEach(c => {
                const li = document.createElement('li');
                li.style.cssText = 'padding: 8px 12px; border-bottom: 1px solid #eee; cursor: pointer; transition: background-color 0.2s ease-in-out;';
                li.textContent = c.name;
                li.onmouseover = () => li.style.backgroundColor = '#f8f9fa';
                li.onmouseout = () => li.style.backgroundColor = '';
                li.onclick = () => {
                    document.getElementById('client_search').value = c.name;
                    list.style.display = 'none';
                };
                list.appendChild(li);
            });
            list.style.display = data.length ? 'block' : 'none';
        }).catch(() => document.getElementById('client_list_laquage').style.display = 'none');
}

// Fonction de recherche pour les clients (édition)
function searchClientsLaquageEdit(query) {
    if (query.length < 2) {
        document.getElementById('edit_client_list_laquage').style.display = 'none';
        return;
    }
    fetch('/laquage/search-clients?searchTerm=' + encodeURIComponent(query))
        .then(r => r.json()).then(data => {
            const list = document.getElementById('edit_client_list_laquage');
            list.innerHTML = '';
            data.forEach(c => {
                const li = document.createElement('li');
                li.style.cssText = 'padding: 8px 12px; border-bottom: 1px solid #eee; cursor: pointer; transition: background-color 0.2s ease-in-out;';
                li.textContent = c.name;
                li.onmouseover = () => li.style.backgroundColor = '#f8f9fa';
                li.onmouseout = () => li.style.backgroundColor = '';
                li.onclick = () => {
                    document.getElementById('edit_client').value = c.name;
                    list.style.display = 'none';
                };
                list.appendChild(li);
            });
            list.style.display = data.length ? 'block' : 'none';
        }).catch(() => document.getElementById('edit_client_list_laquage').style.display = 'none');
}

// Gestion de l'édition inline pour l'ordre
document.addEventListener('DOMContentLoaded', function() {
    // Écouter les changements sur les champs ordre
    document.querySelectorAll('.ordre-input').forEach(input => {
        let originalValue = input.value;
        
        // Au focus, sauvegarder la valeur originale
        input.addEventListener('focus', function() {
            originalValue = this.value;
        });
        
        // Au blur (perte de focus), sauvegarder si changé
        input.addEventListener('blur', function() {
            const newValue = this.value;
            const laquageId = this.dataset.id;
            
            if (newValue !== originalValue) {
                updateOrdre(laquageId, newValue, this);
            }
        });
        
        // Sur Enter, déclencher le blur
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                this.blur();
            }
        });
    });
});

// Fonction pour mettre à jour l'ordre via AJAX
function updateOrdre(laquageId, newValue, inputElement) {
    // Désactiver temporairement l'input
    inputElement.disabled = true;
    inputElement.style.backgroundColor = '#f8f9fa';
    
    fetch(`/laquage/${laquageId}/update-ordre`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            ordre: newValue || null
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Succès - réactiver l'input
            inputElement.disabled = false;
            inputElement.style.backgroundColor = 'transparent';
            
            // Optionnel: afficher un petit indicateur de succès
            inputElement.style.borderColor = '#28a745';
            setTimeout(() => {
                inputElement.style.borderColor = 'transparent';
            }, 1000);
        } else {
            // Erreur - restaurer la valeur originale
            inputElement.value = inputElement.dataset.originalValue || '';
            inputElement.disabled = false;
            inputElement.style.backgroundColor = 'transparent';
            alert('Erreur lors de la mise à jour: ' + data.message);
        }
    })
    .catch(error => {
        // Erreur réseau - restaurer la valeur originale
        inputElement.value = inputElement.dataset.originalValue || '';
        inputElement.disabled = false;
        inputElement.style.backgroundColor = 'transparent';
        console.error('Erreur:', error);
        alert('Erreur de connexion lors de la mise à jour');
    });
}

// Cacher les listes quand on clique ailleurs
document.addEventListener('click', e => {
    const pairs = [
        ['#client_search','#client_list_laquage'],
        ['#edit_client','#edit_client_list_laquage'],
        ['#designation_search','#designation_list_laquage'],
        ['#edit_designation','#edit_designation_list_laquage'],
        ['#commande_search','#commande_list_laquage'],
        ['#edit_commande_search','#edit_commande_list_laquage']
    ];
    pairs.forEach(([inp,list])=>{
        if (!e.target.closest(inp) && !e.target.closest(list)) {
            const listEl = document.querySelector(list);
            if (listEl) listEl.style.display='none';
        }
    });
});
</script>
@endsection