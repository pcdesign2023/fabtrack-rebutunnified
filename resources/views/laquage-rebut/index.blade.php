@extends('layouts.master')

@section('css')
<style>
    .action-buttons i { font-size: 1rem; }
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
        padding: 6px 8px !important;
        vertical-align: middle !important;
        line-height: 1.2 !important;
    }
    
    .table tbody tr {
        height: auto !important;
    }
    
    .alert { margin-bottom: 20px; }

    .search-box {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
    }

    .btn-rebut {
        background-color: #dc3545;
        border-color: #dc3545;
        color: white;
        border-radius: 4px;
        padding: 6px 12px;
    }
    
    .btn-rebut:hover {
        background-color: #c82333;
        border-color: #bd2130;
        color: white;
    }

    .defaut-badge {
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 500;
    }

    .defaut-poudre { background-color: #ffeaa7; color: #2d3436; }
    .defaut-temperature { background-color: #fab1a0; color: #2d3436; }
    .defaut-casse { background-color: #fd79a8; color: #2d3436; }

    .composant-badge {
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 500;
        background-color: #74b9ff;
        color: white;
    }

    .commentaire-cell {
        max-width: 200px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        position: relative;
    }
    
    .commentaire-cell:hover {
        overflow: visible;
        white-space: normal;
        position: relative;
        z-index: 1000;
        background-color: #fff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        padding: 8px;
        border-radius: 4px;
        border: 1px solid #ddd;
    }

    .form-section {
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
        border: 1px solid #dee2e6;
    }

    .form-section h6 {
        color: #495057;
        font-weight: 600;
        margin-bottom: 15px;
        padding-bottom: 8px;
        border-bottom: 2px solid #dee2e6;
    }

    .required-field {
        color: #dc3545;
        font-weight: bold;
    }

    .select-custom {
        background-color: white;
        border: 1px solid #ced4da;
        border-radius: 4px;
        padding: 8px 12px;
    }

    .total-rebut {
        font-weight: bold;
        color: #dc3545;
        font-size: 1.1em;
    }
</style>
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <h4 class="content-title mb-0 my-auto">📦 Déclaration Rebuts Laquage</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Laquage</a></li>
                <li class="breadcrumb-item active" aria-current="page">Rebuts</li>
            </ol>
        </nav>
    </div>
</div>
@endsection

@section('content')
<div class="row row-sm">
    <div class="col-xl-12">
        {{-- Success/Error Alerts --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fe fe-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fe fe-alert-circle me-2"></i>{{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fe fe-alert-triangle me-2"></i><strong>Erreurs de validation:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        {{-- Search Box --}}
        <div class="search-box">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fe fe-search"></i></span>
                        </div>
                        <input type="text" id="searchInput" class="form-control" placeholder="Rechercher par client, commande, OFID...">
                    </div>
                </div>
            </div>
        </div>

        {{-- Orders Table --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">
                    <i class="fe fe-list me-2"></i>Ordres de Fabrication - Déclaration Rebuts
                </h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="ordersTable">
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Commande</th>
                                <th>OFID</th>
                                <th>Commentaire</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ordres as $ordre)
                                <tr>
                                    <td><strong>{{ $ordre->client }}</strong></td>
                                    <td>{{ $ordre->commande }}</td>
                                    <td><span class="badge badge-info">{{ $ordre->OFID }}</span></td>
                                    <td>
                                        <span class="total-rebut">{{ $ordre->total_rebut ?? 0 }} rebuts</span>
                                    </td>
                                    <td class="text-center action-buttons">
                                        <button class="btn btn-sm btn-rebut me-1" 
                                                title="Déclarer Rebut" 
                                                onclick='openRebutModal(@json($ordre))'>
                                            <i class="fe fe-alert-triangle"></i>
                                        </button>
                                        <button class="btn btn-sm btn-info" 
                                                title="Historique Rebuts" 
                                                onclick='openHistoryModal("{{ $ordre->OFID }}")'>
                                            <i class="fe fe-clock"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="fe fe-inbox" style="font-size: 2rem;"></i>
                                        <br>Aucun ordre de fabrication trouvé.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal: Déclaration de Rebut --}}
<div class="modal fade" id="rebutModal" tabindex="-1" role="dialog" aria-labelledby="rebutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form action="{{ route('laquage-rebut.store') }}" method="POST" id="rebutForm">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="rebutModalLabel">
                        <i class="fe fe-alert-triangle me-2"></i>Déclaration de Rebut
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="OFID" id="rebut_OFID">
                    
                    {{-- Informations de l'ordre (lecture seule) --}}
                    <div class="form-section">
                        <h6><i class="fe fe-info me-2"></i>Informations de l'Ordre</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><strong>Client:</strong></label>
                                <p id="rebut_client" class="form-control-plaintext border p-2 bg-light rounded"></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><strong>Commande:</strong></label>
                                <p id="rebut_commande" class="form-control-plaintext border p-2 bg-light rounded"></p>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label"><strong>OFID:</strong></label>
                                <p id="rebut_OFID_display" class="form-control-plaintext border p-2 bg-light rounded"></p>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Champs de déclaration rebut --}}
                    <div class="form-section">
                        <h6><i class="fe fe-edit me-2"></i>Déclaration du Rebut</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date de création <span class="required-field">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       value="{{ now()->format('d/m/Y H:i') }}" 
                                       readonly>
                                <small class="form-text text-muted">Sera enregistrée automatiquement</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Quantité rebut <span class="required-field">*</span></label>
                                <input type="number" 
                                       name="quantite" 
                                       class="form-control" 
                                       min="1" 
                                       required
                                       placeholder="Saisir la quantité de rebut">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Composant <span class="required-field">*</span></label>
                                <select name="composant" class="form-control select-custom" required>
                                    <option value="">-- Sélectionner un composant --</option>
                                    <option value="P1">[01-0001-01-00] Bottle-Glass Tube Transparent Cuba 35ML /22g</option>
                                    <option value="P2">[01-0601-01-00] Bottle Cuba 100ML /152g</option>
                                    <option value="P3">[01-0851-01-00] Bottle Cuba Magnum Gold 130ML /151g</option>
                                    <option value="P4">[01-9020-01-00] Bottle Red Cuba 15ml + Sérigraphie Rouge/15g</option>
                                    <option value="P5">[01-9021-01-00] Glass bottle Cuba Young Women 15ML Pink /15g</option>
                                    <option value="P6">[01-9022-01-00] Glass bottle Cuba Young women Violet 15ML /Rexam pump/15g</option>
                                    <option value="P7">[01-9023-01-00] Bottle Jaune Cuba 15ml+Sérigraphie Jaune /Rexam pump/15g</option>
                                    <option value="P8">[01-9024-01-00] Bottle Orange Cuba 15ml + Sérigraphie Orange/Rexam pump/15g</option>
                                    <option value="P9">[01-9025-01-00] Bottle Bleu Cuba 15ml+ Sérigraphie Marron /Rexam pump/15g</option>
                                    <option value="P10">[01-9026-01-01] Glass Tube Transparent 15ML</option>
                                    <option value="P11">[05-0001-01-00] Bottle F01 W 100ML /158g</option>
                                    <option value="P12">[05-0020-01-00] Bottle F08 100ML /154g</option>
                                    <option value="P13">[05-0040-01-00] Glass Bottle F10 Fragluxe 100ML /160g</option>
                                    <option value="P14">[05-0060-01-00] Glass Bottle F13 Oval Fragluxe 100ML /165g</option>
                                    <option value="P15">[05-9040-01-00] Bottle F05 Clear bottle 100ML/150g</option></option>
                                    <option value="P16">[05-9050-01-00] Bottle F06 100ML/154g</option>
                                    <option value="P17">[05-9060-01-00] Bottle F07 Women 100ML/155g</option>
                                    <option value="P18">[05-9091-01-00] Bottle F11 CLEAR BOTTLE 100ML/172g</option>
                                    <option value="P19">[05-9101-01-00] Bottle F12 clear 100ML/168g</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Défaut <span class="required-field">*</span></label>
                                <select name="defaut" class="form-control select-custom" required>
                                    <option value="">-- Sélectionner un défaut --</option>
                                    <option value="Poudre">Poudre</option>
                                    <option value="Temperature">Température</option>
                                    <option value="Casse">Casse</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Commentaire</label>
                                <textarea name="commentaire" 
                                          class="form-control" 
                                          rows="3" 
                                          maxlength="500"
                                          placeholder="Commentaire optionnel (détails sur le rebut, cause, etc...)"></textarea>
                                <small class="form-text text-muted">Maximum 500 caractères</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger">
                        <i class="fe fe-save me-1"></i>Enregistrer Rebut
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fe fe-x me-1"></i>Annuler
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Historique des Rebuts --}}
<div class="modal fade" id="historyModal" tabindex="-1" role="dialog" aria-labelledby="historyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="historyModalLabel">
                    <i class="fe fe-clock me-2"></i>Historique des Rebuts - <span id="historyOFID"></span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="historyContent">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th>Date Création</th>
                                    <th>Quantité</th>
                                    <th>Composant</th>
                                    <th>Défaut</th>
                                    <th>Commentaire</th>
                                    <th width="120">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="historyTableBody">
                                <!-- Contenu dynamique -->
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3 p-3 bg-light rounded">
                        <strong>Total rebuts : <span id="totalRebuts" class="text-danger">0</span></strong>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fe fe-x me-1"></i>Fermer
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Modal: Modifier Rebut --}}
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form method="POST" id="editForm">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fe fe-edit me-2"></i>Modifier la Déclaration de Rebut
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    {{-- Informations de l'ordre (lecture seule) --}}
                    <div class="form-section">
                        <h6><i class="fe fe-info me-2"></i>Informations de l'Ordre</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><strong>OFID:</strong></label>
                                <p id="edit_OFID" class="form-control-plaintext border p-2 bg-light rounded"></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><strong>Date de création:</strong></label>
                                <p id="edit_created_at" class="form-control-plaintext border p-2 bg-light rounded"></p>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Champs modifiables --}}
                    <div class="form-section">
                        <h6><i class="fe fe-edit me-2"></i>Modifier le Rebut</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Quantité rebut <span class="required-field">*</span></label>
                                <input type="number" 
                                       name="quantite" 
                                       id="edit_quantite" 
                                       class="form-control" 
                                       min="1" 
                                       required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Composant <span class="required-field">*</span></label>
                                <select name="composant" id="edit_composant" class="form-control select-custom" required>
                                    <option value="">-- Sélectionner un composant --</option>
                                    <option value="P1">P1</option>
                                    <option value="P2">P2</option>
                                    <option value="P3">P3</option>
                                </select>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Défaut <span class="required-field">*</span></label>
                                <select name="defaut" id="edit_defaut" class="form-control select-custom" required>
                                    <option value="">-- Sélectionner un défaut --</option>
                                    <option value="Poudre">Poudre</option>
                                    <option value="Temperature">Température</option>
                                    <option value="Casse">Casse</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Commentaire</label>
                                <textarea name="commentaire" 
                                          id="edit_commentaire" 
                                          class="form-control" 
                                          rows="3" 
                                          maxlength="500"
                                          placeholder="Commentaire optionnel..."></textarea>
                                <small class="form-text text-muted">Maximum 500 caractères</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fe fe-save me-1"></i>Mettre à jour
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fe fe-x me-1"></i>Annuler
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('js')
<script>
// Variables globales
let currentSearchFilter = '';

// Fonction de recherche
function applySearch() {
    const rows = document.querySelectorAll('#ordersTable tbody tr');
    
    rows.forEach(row => {
        // Ignorer la ligne "aucun ordre"
        if (row.querySelector('td[colspan]')) {
            return;
        }
        
        let showRow = true;
        
        // Filtre de recherche
        if (currentSearchFilter && !row.textContent.toLowerCase().includes(currentSearchFilter)) {
            showRow = false;
        }
        
        row.style.display = showRow ? '' : 'none';
    });
    
    // Afficher/masquer le message "aucun ordre"
    const emptyRow = document.querySelector('#ordersTable tbody tr td[colspan]');
    if (emptyRow) {
        const visibleRows = Array.from(rows).filter(row => 
            !row.querySelector('td[colspan]') && row.style.display !== 'none'
        );
        emptyRow.parentElement.style.display = visibleRows.length === 0 ? '' : 'none';
    }
}

// Recherche en temps réel
document.getElementById('searchInput').addEventListener('input', function () {
    currentSearchFilter = this.value.toLowerCase();
    applySearch();
});

// Fonction pour ouvrir le modal de déclaration de rebut
function openRebutModal(ordre) {
    // Remplir les informations de l'ordre
    document.getElementById('rebut_OFID').value = ordre.OFID || '';
    document.getElementById('rebut_client').textContent = ordre.client || '';
    document.getElementById('rebut_commande').textContent = ordre.commande || '';
    document.getElementById('rebut_OFID_display').textContent = ordre.OFID || '';

    // Réinitialiser le formulaire
    document.getElementById('rebutForm').reset();
    document.getElementById('rebut_OFID').value = ordre.OFID || '';
    
    $('#rebutModal').modal('show');
}

// Fonction pour ouvrir le modal d'historique
function openHistoryModal(ofid) {
    document.getElementById('historyOFID').textContent = ofid;
    
    fetch(`/laquage-rebut/history/${ofid}`)
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('historyTableBody');
            tbody.innerHTML = '';
            
            let total = 0;
            
            if (data.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="fe fe-inbox" style="font-size: 1.5rem;"></i><br>
                            Aucun rebut déclaré
                        </td>
                    </tr>
                `;
            } else {
                data.forEach(rebut => {
                    total += rebut.quantite;
                    
                    const defautClass = getDefautClass(rebut.defaut);
                    
                    tbody.innerHTML += `
                        <tr>
                            <td>${rebut.created_at}</td>
                            <td><strong class="text-danger">${rebut.quantite}</strong></td>
                            <td><span class="composant-badge">${rebut.composant}</span></td>
                            <td><span class="defaut-badge ${defautClass}">${rebut.defaut}</span></td>
                            <td class="commentaire-cell">${rebut.commentaire || '-'}</td>
                            <td class="text-center">
                                <button onclick="editRebut(${JSON.stringify(rebut).replace(/"/g, '&quot;')})" 
                                        class="btn btn-sm btn-primary me-1" 
                                        title="Modifier">
                                    <i class="fe fe-edit"></i>
                                </button>
                                <button onclick="deleteRebut(${rebut.id})" 
                                        class="btn btn-sm btn-danger" 
                                        title="Supprimer">
                                    <i class="fe fe-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });
            }
            
            document.getElementById('totalRebuts').textContent = total;
            $('#historyModal').modal('show');
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors du chargement de l\'historique');
        });
}

// Fonction pour obtenir la classe CSS selon le défaut
function getDefautClass(defaut) {
    switch(defaut) {
        case 'Poudre': return 'defaut-poudre';
        case 'Temperature': return 'defaut-temperature';
        case 'Casse': return 'defaut-casse';
        default: return '';
    }
}

// Fonction pour modifier un rebut
function editRebut(rebut) {
    // Fermer le modal d'historique
    $('#historyModal').modal('hide');
    
    // Attendre que le modal soit fermé avant d'ouvrir le modal d'édition
    setTimeout(() => {
        const form = document.getElementById('editForm');
        form.action = `/laquage-rebut/${rebut.id}`;
        
        // Remplir les informations
        document.getElementById('edit_OFID').textContent = rebut.OFID || '';
        document.getElementById('edit_created_at').textContent = rebut.created_at || '';
        
        // Remplir les champs modifiables
        document.getElementById('edit_quantite').value = rebut.quantite || '';
        document.getElementById('edit_composant').value = rebut.composant || '';
        document.getElementById('edit_defaut').value = rebut.defaut || '';
        document.getElementById('edit_commentaire').value = rebut.commentaire || '';
        
        $('#editModal').modal('show');
    }, 300);
}

// Fonction pour supprimer un rebut
function deleteRebut(rebutId) {
    if (!confirm("Voulez-vous vraiment supprimer cette déclaration de rebut ?")) return;

    fetch(`/laquage-rebut/${rebutId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            $('#historyModal').modal('hide');
            location.reload();
        } else {
            alert('Erreur lors de la suppression: ' + (data.message || 'Erreur inconnue'));
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de la suppression');
    });
}

// Validation des formulaires
function validateRebutForm(formId) {
    const form = document.getElementById(formId);
    const quantite = form.querySelector('input[name="quantite"]').value;
    const composant = form.querySelector('select[name="composant"]').value;
    const defaut = form.querySelector('select[name="defaut"]').value;
    
    if (!quantite || quantite < 1) {
        alert('Veuillez saisir une quantité valide (minimum 1)');
        return false;
    }
    
    if (!composant) {
        alert('Veuillez sélectionner un composant');
        return false;
    }
    
    if (!defaut) {
        alert('Veuillez sélectionner un défaut');
        return false;
    }
    
    return true;
}

// Validation avant soumission des formulaires
document.getElementById('rebutForm').addEventListener('submit', function(e) {
    if (!validateRebutForm('rebutForm')) {
        e.preventDefault();
    }
});

document.getElementById('editForm').addEventListener('submit', function(e) {
    if (!validateRebutForm('editForm')) {
        e.preventDefault();
    }
});

// Gestion des compteurs de caractères pour les commentaires
document.addEventListener('DOMContentLoaded', function() {
    const commentaireTextareas = document.querySelectorAll('textarea[name="commentaire"]');
    
    commentaireTextareas.forEach(textarea => {
        // Créer un compteur de caractères
        const counter = document.createElement('small');
        counter.className = 'form-text text-muted text-right';
        counter.style.display = 'block';
        counter.style.marginTop = '5px';
        
        // Insérer le compteur après le textarea
        textarea.parentNode.insertBefore(counter, textarea.nextSibling);
        
        // Fonction pour mettre à jour le compteur
        function updateCounter() {
            const remaining = 500 - textarea.value.length;
            counter.textContent = `${textarea.value.length}/500 caractères`;
            
            if (remaining < 50) {
                counter.className = 'form-text text-warning text-right';
            } else if (remaining < 0) {
                counter.className = 'form-text text-danger text-right';
            } else {
                counter.className = 'form-text text-muted text-right';
            }
        }
        
        // Mettre à jour le compteur lors de la saisie
        textarea.addEventListener('input', updateCounter);
        textarea.addEventListener('keyup', updateCounter);
        
        // Initialiser le compteur
        updateCounter();
    });
});

// Fonction pour réinitialiser les formulaires lors de la fermeture des modals
$('#rebutModal').on('hidden.bs.modal', function () {
    document.getElementById('rebutForm').reset();
    // Réinitialiser les compteurs de caractères
    const counter = this.querySelector('.form-text');
    if (counter && counter.textContent.includes('caractères')) {
        counter.textContent = '0/500 caractères';
        counter.className = 'form-text text-muted text-right';
    }
});

$('#editModal').on('hidden.bs.modal', function () {
    document.getElementById('editForm').reset();
    // Réinitialiser les compteurs de caractères
    const counter = this.querySelector('.form-text');
    if (counter && counter.textContent.includes('caractères')) {
        counter.textContent = '0/500 caractères';
        counter.className = 'form-text text-muted text-right';
    }
});

console.log('🎉 Interface Déclaration Rebuts Laquage (simplifiée) chargée avec succès !');
</script>
@endsection