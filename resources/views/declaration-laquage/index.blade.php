@extends('layouts.master')

@section('css')
<style>
    .small-input { width: 90px; }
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
    
    .btn-declare {
        background-color: #007bff;
        border-color: #007bff;
        color: white;
        border-radius: 4px;
        padding: 6px 8px;
    }
    
    .btn-declare:hover {
        background-color: #0056b3;
        border-color: #004085;
        color: white;
    }
    
    .btn-declare:focus, 
    .btn-declare:active,
    .btn-declare.active,
    .btn-declare:focus:active,
    .btn-declare.focus {
        background-color: #007bff !important;
        border-color: #007bff !important;
        color: white !important;
        box-shadow: none !important;
        outline: none !important;
        transform: none !important;
    }
    
    .btn-declare:not(:disabled):not(.disabled):active {
        background-color: #007bff !important;
        border-color: #007bff !important;
        transform: none !important;
    }

    /* Style pour le commentaire */
    .commentaire-cell {
        max-width: 150px;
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

    .commentaire-tooltip {
        position: absolute;
        background: #333;
        color: white;
        padding: 8px 12px;
        border-radius: 4px;
        font-size: 12px;
        max-width: 250px;
        word-wrap: break-word;
        z-index: 1050;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.2s;
    }

    .commentaire-cell:hover .commentaire-tooltip {
        opacity: 1;
    }

    /* Nouveaux styles pour les champs horaires */
    .time-input {
        width: 90px;
    }
    
    .duree-badge {
        background-color: #e9ecef;
        color: #495057;
        padding: 2px 6px;
        border-radius: 3px;
        font-size: 11px;
        font-weight: 500;
    }

    /* Style pour les erreurs de validation d'heure */
    .time-error {
        border-color: #dc3545 !important;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
    }

    .time-warning {
        color: #856404;
        background-color: #fff3cd;
        border: 1px solid #ffeaa7;
        padding: 8px 12px;
        border-radius: 4px;
        font-size: 12px;
        margin-top: 5px;
        display: none;
    }
    
    /* Style pour les champs de date */
    input[type="date"] {
        cursor: pointer;
    }
    
    input[type="date"]::-webkit-calendar-picker-indicator {
        cursor: pointer;
        opacity: 0.7;
        transition: opacity 0.2s;
    }
    
    input[type="date"]::-webkit-calendar-picker-indicator:hover {
        opacity: 1;
    }
</style>
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <h4 class="content-title mb-0 my-auto">Déclaration Laquage</h4>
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
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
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
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        {{-- Toolbar --}}
        <div class="d-flex justify-content-start align-items-center mb-4">
            <div style="width: 300px;">
                <input type="text" id="searchInput" class="form-control" placeholder=" 🔎 Rechercher...">
            </div>
        </div>

        {{-- Declarations Table --}}
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Déclarations de Production</h4>
            </div>
            <div class="card-body">
                <div class="status-filter">
                    <span>📌 <strong>Statut :</strong></span>
                    <label><input type="checkbox" name="status[]" value="Planifié"> Planifié</label>
                    <label><input type="checkbox" name="status[]" value="En cours"> En cours</label>
                    <label><input type="checkbox" name="status[]" value="Réalisé"> Réalisé</label>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="declarationTable">
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Commande</th>
                                <th>OFID</th>
                                <th>Désignation</th>
                                <th>Qté planifiée</th>
                                <th>Qté fabriquée</th>
                                <th>Commentaire</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($declarations as $declaration)
                                <tr>
                                    <td>{{ $declaration->client }}</td>
                                    <td>{{ $declaration->commande }}</td>
                                    <td>{{ $declaration->OFID }}</td>
                                    <td>{{ $declaration->designation }}</td>
                                    <td>{{ $declaration->quantite_planifie }}</td>
                                    <td>{{ $declaration->total_fabriquee ?? 0 }}</td>
                                    <td class="commentaire-cell">
                                        @if($declaration->commentaire)
                                            {{ \Str::limit($declaration->commentaire, 30) }}
                                            @if(strlen($declaration->commentaire) > 30)
                                                <div class="commentaire-tooltip">{{ $declaration->commentaire }}</div>
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $badges = [
                                                'Planifié' => 'secondary',
                                                'En cours' => 'warning', 
                                                'Réalisé' => 'success'
                                            ];
                                            $badge = $badges[$declaration->status] ?? 'light';
                                        @endphp
                                        <span class="badge badge-{{ $badge }}">{{ $declaration->status }}</span>
                                    </td>
                                    <td class="text-center action-buttons">
                                        <button class="btn btn-sm btn-info me-1" 
                                                title="Historique" 
                                                onclick='openHistoryModal({{ $declaration->laquage_id }})'>
                                            <i class="fe fe-clock"></i>
                                        </button>
                                        <button class="btn btn-sm btn-success" 
                                                title="Nouvelle déclaration" 
                                                onclick='openDeclareModal(@json($declaration))'>
                                            <i class="fe fe-plus"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">
                                        <i class="fe fe-inbox" style="font-size: 2rem;"></i>
                                        <br>Aucune déclaration enregistrée.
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

{{-- Modal: Historique --}}
<div class="modal fade" id="historyModal" tabindex="-1" role="dialog" aria-labelledby="historyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="historyModalLabel">
                    <i class="fe fe-clock me-2"></i>Historique des Déclarations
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
                                    <th>Date de déclaration</th>
                                    <th>Heure début</th>
                                    <th>Heure fin</th>
                                    <th>Durée</th>
                                    <th>Quantité fabriquée</th>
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
                        <strong>Total fabriqué : <span id="totalFabriquee" class="text-primary">0</span></strong>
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

{{-- Modal: Nouvelle Déclaration --}}
<div class="modal fade" id="declareModal" tabindex="-1" role="dialog" aria-labelledby="declareModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form action="{{ route('declaration-laquage.store') }}" method="POST" id="declareForm">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="declareModalLabel">
                        <i class="fe fe-plus me-2"></i>Nouvelle Déclaration
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="laquage_id" id="declare_laquage_id">
                    
                    {{-- Informations de l'ordre (lecture seule) --}}
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label"><strong>Client:</strong></label>
                                    <p id="declare_client" class="form-control-plaintext border p-2 bg-light rounded"></p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label"><strong>Commande:</strong></label>
                                    <p id="declare_commande" class="form-control-plaintext border p-2 bg-light rounded"></p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label"><strong>OFID:</strong></label>
                                    <p id="declare_OFID" class="form-control-plaintext border p-2 bg-light rounded"></p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label"><strong>Quantité planifiée:</strong></label>
                                    <p id="declare_quantite_planifie" class="form-control-plaintext border p-2 bg-light rounded"></p>
                                </div>
                                <div class="col-12">
                                    <label class="form-label"><strong>Désignation:</strong></label>
                                    <p id="declare_designation" class="form-control-plaintext border p-2 bg-light rounded"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Champs de saisie --}}
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Quantité fabriquée <span class="text-danger">*</span></label>
                                        <input type="number" 
                                               name="quantite_fabriquee" 
                                               class="form-control" 
                                               min="1" 
                                               required
                                               placeholder="Saisir la quantité">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Heure début <span class="text-danger">*</span></label>
                                        <input type="time" 
                                               name="heure_debut" 
                                               class="form-control time-input" 
                                               min="08:00"
                                               max="17:30"
                                               required>
                                        <div class="time-warning">⚠️ Les heures doivent être entre 08h00 et 17h30</div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Heure fin <span class="text-danger">*</span></label>
                                        <input type="time" 
                                               name="heure_fin" 
                                               class="form-control time-input" 
                                               min="08:00"
                                               max="17:30"
                                               required>
                                        <div class="time-warning">⚠️ Les heures doivent être entre 08h00 et 17h30</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Date de déclaration <span class="text-danger">*</span></label>
                                        <input type="date" 
                                               name="date_declaration" 
                                               class="form-control" 
                                               value="{{ now()->format('Y-m-d') }}" 
                                               max="{{ now()->format('Y-m-d') }}"
                                               required>
                                        <small class="form-text text-muted">Vous pouvez sélectionner une date antérieure</small>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label">Commentaire</label>
                                        <textarea name="commentaire" 
                                                  class="form-control" 
                                                  rows="3" 
                                                  placeholder="Commentaire optionnel (ex: problèmes rencontrés, observations...)"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">
                        <i class="fe fe-save me-1"></i>Enregistrer
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fe fe-x me-1"></i>Annuler
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Modifier Déclaration --}}
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form method="POST" id="editForm">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fe fe-edit me-2"></i>Modifier la Déclaration
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    {{-- Informations de l'ordre (lecture seule) --}}
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label"><strong>Client:</strong></label>
                                    <p id="edit_client" class="form-control-plaintext border p-2 bg-light rounded"></p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label"><strong>Commande:</strong></label>
                                    <p id="edit_commande" class="form-control-plaintext border p-2 bg-light rounded"></p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label"><strong>OFID:</strong></label>
                                    <p id="edit_OFID" class="form-control-plaintext border p-2 bg-light rounded"></p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label"><strong>Quantité planifiée:</strong></label>
                                    <p id="edit_quantite_planifie" class="form-control-plaintext border p-2 bg-light rounded"></p>
                                </div>
                                <div class="col-12">
                                    <label class="form-label"><strong>Désignation:</strong></label>
                                    <p id="edit_designation" class="form-control-plaintext border p-2 bg-light rounded"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Champs modifiables --}}
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Quantité fabriquée <span class="text-danger">*</span></label>
                                        <input type="number" 
                                               name="quantite_fabriquee" 
                                               id="edit_quantite_fabriquee" 
                                               class="form-control" 
                                               min="1" 
                                               required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Heure début <span class="text-danger">*</span></label>
                                        <input type="time" 
                                               name="heure_debut" 
                                               id="edit_heure_debut" 
                                               class="form-control time-input" 
                                               min="08:00"
                                               max="17:30"
                                               required>
                                        <div class="time-warning">⚠️ Les heures doivent être entre 08h00 et 17h30</div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Heure fin <span class="text-danger">*</span></label>
                                        <input type="time" 
                                               name="heure_fin" 
                                               id="edit_heure_fin" 
                                               class="form-control time-input" 
                                               min="08:00"
                                               max="17:30"
                                               required>
                                        <div class="time-warning">⚠️ Les heures doivent être entre 08h00 et 17h30</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Date de déclaration <span class="text-danger">*</span></label>
                                        <input type="date" 
                                               name="date_declaration" 
                                               id="edit_date_declaration" 
                                               class="form-control" 
                                               max="{{ now()->format('Y-m-d') }}"
                                               required>
                                        <small class="form-text text-muted">Vous pouvez sélectionner une date antérieure</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Statut <span class="text-danger">*</span></label>
                                        <select name="status" id="edit_status" class="form-control" required>
                                            <option value="Planifié">Planifié</option>
                                            <option value="En cours">En cours</option>
                                            <option value="Réalisé">Réalisé</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label">Commentaire</label>
                                        <textarea name="commentaire" 
                                                  id="edit_commentaire" 
                                                  class="form-control" 
                                                  rows="3" 
                                                  placeholder="Commentaire optionnel..."></textarea>
                                    </div>
                                </div>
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
// Variables globales pour les filtres
let currentSearchFilter = '';
let currentStatusFilters = [];

// Fonction de validation des heures de travail (08:00 à 17:30)
function validateWorkingHours(timeValue) {
    if (!timeValue) return false;
    
    const hour = parseInt(timeValue.split(':')[0]);
    const minute = parseInt(timeValue.split(':')[1]);
    
    // Convertir en minutes pour faciliter la comparaison
    const timeInMinutes = hour * 60 + minute;
    const startWork = 8 * 60; // 08:00 en minutes
    const endWork = 17 * 60 + 30;   // 17:30 en minutes
    
    return timeInMinutes >= startWork && timeInMinutes <= endWork;
}

// Fonction pour afficher/masquer le message d'avertissement des heures
function toggleTimeWarning(input, show = false) {
    const warning = input.parentElement.querySelector('.time-warning');
    if (warning) {
        warning.style.display = show ? 'block' : 'none';
    }
    
    if (show) {
        input.classList.add('time-error');
    } else {
        input.classList.remove('time-error');
    }
}

// Fonction pour valider les heures en temps réel
function setupTimeValidation(formId) {
    const form = document.getElementById(formId);
    const timeInputs = form.querySelectorAll('input[type="time"]');
    
    timeInputs.forEach(input => {
        input.addEventListener('input', function() {
            const isValid = validateWorkingHours(this.value);
            toggleTimeWarning(this, !isValid);
        });
        
        input.addEventListener('blur', function() {
            const isValid = validateWorkingHours(this.value);
            if (!isValid && this.value) {
                toggleTimeWarning(this, true);
                // Optionnel: remettre une heure valide
                // this.value = '08:00';
            }
        });
    });
}

// Fonction de suppression
function deleteDeclaration(id) {
    if (!confirm("Voulez-vous vraiment supprimer cette déclaration ?")) return;

    fetch(`/declaration-laquage/${id}`, {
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

// Fonction combinée de filtrage
function applyFilters() {
    const rows = document.querySelectorAll('#declarationTable tbody tr');
    
    rows.forEach(row => {
        // Ignorer la ligne "aucune déclaration"
        if (row.querySelector('td[colspan]')) {
            return;
        }
        
        let showRow = true;
        
        // Filtre de recherche
        if (currentSearchFilter && !row.textContent.toLowerCase().includes(currentSearchFilter)) {
            showRow = false;
        }
        
        // Filtre de statut
        if (currentStatusFilters.length > 0) {
            const statusCell = row.querySelector('td:nth-child(8)'); // Colonne statut
            if (statusCell) {
                const rowStatus = statusCell.textContent.trim();
                if (!currentStatusFilters.includes(rowStatus)) {
                    showRow = false;
                }
            }
        }
        
        row.style.display = showRow ? '' : 'none';
    });
    
    // Afficher/masquer le message "aucune déclaration"
    const emptyRow = document.querySelector('#declarationTable tbody tr td[colspan]');
    if (emptyRow) {
        const visibleRows = Array.from(rows).filter(row => 
            !row.querySelector('td[colspan]') && row.style.display !== 'none'
        );
        emptyRow.parentElement.style.display = visibleRows.length === 0 ? '' : 'none';
    }
}

// Fonction pour calculer la durée entre deux heures
function calculateDuration(startTime, endTime) {
    if (!startTime || !endTime) return '-';
    
    const start = new Date('1970-01-01T' + startTime + ':00');
    const end = new Date('1970-01-01T' + endTime + ':00');
    
    if (end <= start) return '-';
    
    const diffMs = end - start;
    const diffHours = Math.floor(diffMs / (1000 * 60 * 60));
    const diffMinutes = Math.floor((diffMs % (1000 * 60 * 60)) / (1000 * 60));
    
    return `${diffHours}h${diffMinutes.toString().padStart(2, '0')}`;
}

// Recherche en temps réel
document.getElementById('searchInput').addEventListener('input', function () {
    currentSearchFilter = this.value.toLowerCase();
    applyFilters();
});

// Filtre par statut
document.querySelectorAll('input[name="status[]"]').forEach(input => {
    input.addEventListener('change', function () {
        currentStatusFilters = Array.from(document.querySelectorAll('input[name="status[]"]:checked')).map(cb => cb.value);
        applyFilters();
    });
});

// Fonction pour ouvrir le modal d'historique
function openHistoryModal(laquageId) {
    fetch(`/declaration-laquage/history/${laquageId}`)
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('historyTableBody');
            tbody.innerHTML = '';
            
            let total = 0;
            
            if (data.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="fe fe-inbox" style="font-size: 1.5rem;"></i><br>
                            Aucune déclaration trouvée
                        </td>
                    </tr>
                `;
            } else {
                data.forEach(declaration => {
                    total += declaration.quantite_fabriquee;
                    
                    const dateDay = declaration.day ? new Date(declaration.day).toLocaleDateString('fr-FR', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric'
                    }) : '-';
                    
                    const heureDebut = declaration.heure_debut || '-';
                    const heureFin = declaration.heure_fin || '-';
                    const duree = calculateDuration(declaration.heure_debut, declaration.heure_fin);
                    
                    tbody.innerHTML += `
                        <tr>
                            <td>${dateDay}</td>
                            <td>${heureDebut}</td>
                            <td>${heureFin}</td>
                            <td><span class="duree-badge">${duree}</span></td>
                            <td style="color: black; font-weight: 500;">${declaration.quantite_fabriquee}</td>
                            <td class="commentaire-cell">${declaration.commentaire || '-'}</td>
                            <td class="text-center">
                                <button onclick="editDeclarationFromHistory(${JSON.stringify(declaration).replace(/"/g, '&quot;')})" 
                                        class="btn btn-sm btn-primary me-1" 
                                        title="Modifier">
                                    <i class="fe fe-edit"></i>
                                </button>
                                <button onclick="deleteDeclarationFromHistory(${declaration.id})" 
                                        class="btn btn-sm btn-danger" 
                                        title="Supprimer">
                                    <i class="fe fe-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });
            }
            
            document.getElementById('totalFabriquee').textContent = total;
            $('#historyModal').modal('show');
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors du chargement de l\'historique');
        });
}

// Fonction pour modifier une déclaration depuis l'historique
function editDeclarationFromHistory(declaration) {
    // Fermer le modal d'historique
    $('#historyModal').modal('hide');
    
    // Attendre que le modal soit fermé avant d'ouvrir le modal d'édition
    setTimeout(() => {
        const form = document.getElementById('editForm');
        form.action = `/declaration-laquage/${declaration.id}`;
        
        // Récupérer les informations du laquage depuis le tableau principal
        const currentRow = Array.from(document.querySelectorAll('#declarationTable tbody tr')).find(row => {
            const laquageIdFromRow = row.querySelector('button[onclick*="openHistoryModal"]')?.getAttribute('onclick')?.match(/\d+/)?.[0];
            return laquageIdFromRow == declaration.laquage_id;
        });
        
        if (currentRow) {
            const cells = currentRow.querySelectorAll('td');
            document.getElementById('edit_client').textContent = cells[0]?.textContent || '';
            document.getElementById('edit_commande').textContent = cells[1]?.textContent || '';
            document.getElementById('edit_OFID').textContent = cells[2]?.textContent || '';
            document.getElementById('edit_designation').textContent = cells[3]?.textContent || '';
            document.getElementById('edit_quantite_planifie').textContent = cells[4]?.textContent || '';
        }
        
        // Remplir les champs modifiables avec les données de la déclaration
        document.getElementById('edit_quantite_fabriquee').value = declaration.quantite_fabriquee || '';
        document.getElementById('edit_heure_debut').value = declaration.heure_debut || '';
        document.getElementById('edit_heure_fin').value = declaration.heure_fin || '';
        document.getElementById('edit_commentaire').value = declaration.commentaire || '';
        
        // Afficher la date de déclaration
        if (declaration.day) {
            const declarationDate = new Date(declaration.day);
            const dateFormatted = declarationDate.toISOString().split('T')[0];
            document.getElementById('edit_date_declaration').value = dateFormatted;
        } else {
            document.getElementById('edit_date_declaration').value = new Date().toISOString().split('T')[0];
        }
        
        // Pour le statut, on garde le statut actuel du laquage (depuis le tableau principal)
        if (currentRow) {
            const statusCell = currentRow.querySelector('td:nth-child(8) .badge');
            const currentStatus = statusCell ? statusCell.textContent.trim() : 'Planifié';
            document.getElementById('edit_status').value = currentStatus;
        }
        
        $('#editModal').modal('show');
    }, 300);
}

// Fonction pour supprimer une déclaration depuis l'historique
function deleteDeclarationFromHistory(declarationId) {
    if (!confirm("Voulez-vous vraiment supprimer cette déclaration ?")) return;

    fetch(`/declaration-laquage/delete-declaration/${declarationId}`, {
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

// Fonction pour ouvrir le modal de nouvelle déclaration
function openDeclareModal(declaration) {
    // Remplir les informations de l'ordre
    document.getElementById('declare_laquage_id').value = declaration.laquage_id || '';
    document.getElementById('declare_client').textContent = declaration.client || '';
    document.getElementById('declare_commande').textContent = declaration.commande || '';
    document.getElementById('declare_OFID').textContent = declaration.OFID || '';
    document.getElementById('declare_designation').textContent = declaration.designation || '';
    document.getElementById('declare_quantite_planifie').textContent = declaration.quantite_planifie || '';

    // Réinitialiser le formulaire
    document.getElementById('declareForm').reset();
    document.getElementById('declare_laquage_id').value = declaration.laquage_id || '';
    
    // Définir la date par défaut (aujourd'hui)
    const today = new Date().toISOString().split('T')[0];
    document.querySelector('input[name="date_declaration"]').value = today;
    
    // Définir des heures par défaut dans la plage autorisée (08:00-17:30)
    const now = new Date();
    let currentHour = now.getHours();
    let currentMinute = now.getMinutes();
    
    // Ajuster l'heure si elle est en dehors des heures de travail
    if (currentHour < 8) {
        currentHour = 8; // Commencer à 08:00 par défaut
        currentMinute = 0;
    } else if (currentHour > 17 || (currentHour === 17 && currentMinute > 30)) {
        currentHour = 8; // Si après 17h30, remettre à 08:00 pour le lendemain
        currentMinute = 0;
    }
    
    const startTime = `${currentHour.toString().padStart(2, '0')}:${currentMinute.toString().padStart(2, '0')}`;
    
    // Heure de fin : +1h mais pas après 17:30
    let endHour = currentHour + 1;
    let endMinute = currentMinute;
    
    if (endHour > 17 || (endHour === 17 && endMinute > 30)) {
        endHour = 17;
        endMinute = 30;
    }
    
    const endTime = `${endHour.toString().padStart(2, '0')}:${endMinute.toString().padStart(2, '0')}`;
    
    document.querySelector('input[name="heure_debut"]').value = startTime;
    document.querySelector('input[name="heure_fin"]').value = endTime;
    
    $('#declareModal').modal('show');
}

// Fonction pour ouvrir le modal de modification
function openEditModal(declaration) {
    const form = document.getElementById('editForm');
    form.action = `/declaration-laquage/${declaration.declaration_id}`;
    
    // Remplir les informations de l'ordre
    document.getElementById('edit_client').textContent = declaration.client || '';
    document.getElementById('edit_commande').textContent = declaration.commande || '';
    document.getElementById('edit_OFID').textContent = declaration.OFID || '';
    document.getElementById('edit_designation').textContent = declaration.designation || '';
    document.getElementById('edit_quantite_planifie').textContent = declaration.quantite_planifie || '';
    
    // Remplir les champs modifiables
    document.getElementById('edit_quantite_fabriquee').value = declaration.quantite_fabriquee || '';
    document.getElementById('edit_heure_debut').value = declaration.heure_debut || '';
    document.getElementById('edit_heure_fin').value = declaration.heure_fin || '';
    document.getElementById('edit_commentaire').value = declaration.commentaire || '';
    document.getElementById('edit_status').value = declaration.status || 'Planifié';
    
    // Afficher la date de déclaration
    if (declaration.day) {
        const declarationDate = new Date(declaration.day);
        const dateFormatted = declarationDate.toISOString().split('T')[0];
        document.getElementById('edit_date_declaration').value = dateFormatted;
    } else {
        document.getElementById('edit_date_declaration').value = new Date().toISOString().split('T')[0];
    }

    $('#editModal').modal('show');
}

// Fonction pour valider les formulaires avec validation des heures de travail
function validateForm(formId) {
    const form = document.getElementById(formId);
    const quantite = form.querySelector('input[name="quantite_fabriquee"]').value;
    const heureDebut = form.querySelector('input[name="heure_debut"]').value;
    const heureFin = form.querySelector('input[name="heure_fin"]').value;
    const dateDeclaration = form.querySelector('input[name="date_declaration"]')?.value;
    
    if (!quantite || quantite < 1) {
        alert('Veuillez saisir une quantité valide (minimum 1)');
        return false;
    }
    
    if (!dateDeclaration) {
        alert('Veuillez sélectionner une date de déclaration');
        return false;
    }
    
    // Validation de la date (ne peut pas être dans le futur)
    const selectedDate = new Date(dateDeclaration);
    const today = new Date();
    today.setHours(0, 0, 0, 0); // Reset time to start of day
    
    if (selectedDate > today) {
        alert('La date de déclaration ne peut pas être dans le futur');
        return false;
    }
    
    if (!heureDebut || !heureFin) {
        alert('Veuillez saisir les heures de début et de fin');
        return false;
    }
    
    // Validation des heures de travail
    if (!validateWorkingHours(heureDebut)) {
        alert('L\'heure de début doit être entre 08:00 et 17:30');
        return false;
    }
    
    if (!validateWorkingHours(heureFin)) {
        alert('L\'heure de fin doit être entre 08:00 et 17:30');
        return false;
    }
    
    if (heureDebut >= heureFin) {
        alert('L\'heure de fin doit être supérieure à l\'heure de début');
        return false;
    }
    
    return true;
}

// Validation avant soumission des formulaires
document.getElementById('declareForm').addEventListener('submit', function(e) {
    if (!validateForm('declareForm')) {
        e.preventDefault();
        return;
    }
    
    // Debug: Log the form data before submission
    const formData = new FormData(this);
    console.log('Form data being submitted:', {
        laquage_id: formData.get('laquage_id'),
        quantite_fabriquee: formData.get('quantite_fabriquee'),
        heure_debut: formData.get('heure_debut'),
        heure_fin: formData.get('heure_fin'),
        date_declaration: formData.get('date_declaration'),
        commentaire: formData.get('commentaire')
    });
});

document.getElementById('editForm').addEventListener('submit', function(e) {
    if (!validateForm('editForm')) {
        e.preventDefault();
        return;
    }
    
    // Debug: Log the form data before submission
    const formData = new FormData(this);
    console.log('Edit form data being submitted:', {
        quantite_fabriquee: formData.get('quantite_fabriquee'),
        heure_debut: formData.get('heure_debut'),
        heure_fin: formData.get('heure_fin'),
        date_declaration: formData.get('date_declaration'),
        status: formData.get('status'),
        commentaire: formData.get('commentaire')
    });
});

// Fonction pour gérer les tooltips des commentaires
document.addEventListener('DOMContentLoaded', function() {
    // Configurer la validation des heures pour les formulaires
    setupTimeValidation('declareForm');
    setupTimeValidation('editForm');
    
    // Initialiser les tooltips pour les commentaires longs
    const commentaireCells = document.querySelectorAll('.commentaire-cell');
    
    commentaireCells.forEach(cell => {
        const tooltip = cell.querySelector('.commentaire-tooltip');
        if (tooltip) {
            cell.addEventListener('mouseenter', function() {
                const rect = cell.getBoundingClientRect();
                tooltip.style.top = (rect.bottom + 10) + 'px';
                tooltip.style.left = rect.left + 'px';
            });
        }
    });
    
    // Gestion du compteur de caractères pour les commentaires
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

    // Ajouter des écouteurs pour calculer la durée en temps réel
    function addDurationCalculation(formId) {
        const form = document.getElementById(formId);
        const heureDebutInput = form.querySelector('input[name="heure_debut"]');
        const heureFinInput = form.querySelector('input[name="heure_fin"]');
        
        function updateDuration() {
            const debut = heureDebutInput.value;
            const fin = heureFinInput.value;
            
            if (debut && fin) {
                const duree = calculateDuration(debut, fin);
                
                // Afficher la durée quelque part dans le formulaire
                let durationDisplay = form.querySelector('.duration-display');
                if (!durationDisplay) {
                    durationDisplay = document.createElement('small');
                    durationDisplay.className = 'form-text text-info duration-display';
                    heureFinInput.parentNode.appendChild(durationDisplay);
                }
                
                if (duree !== '-') {
                    durationDisplay.textContent = `Durée: ${duree}`;
                    durationDisplay.style.color = '#17a2b8';
                } else {
                    durationDisplay.textContent = 'Heure de fin doit être supérieure à heure de début';
                    durationDisplay.style.color = '#dc3545';
                }
            }
        }
        
        heureDebutInput.addEventListener('change', updateDuration);
        heureFinInput.addEventListener('change', updateDuration);
        heureDebutInput.addEventListener('input', updateDuration);
        heureFinInput.addEventListener('input', updateDuration);
    }
    
    // Ajouter le calcul de durée aux formulaires
    addDurationCalculation('declareForm');
    addDurationCalculation('editForm');
});

// Fonction pour réinitialiser les formulaires lors de la fermeture des modals
$('#declareModal').on('hidden.bs.modal', function () {
    document.getElementById('declareForm').reset();
    
    // Réinitialiser la date à aujourd'hui
    const today = new Date().toISOString().split('T')[0];
    document.querySelector('input[name="date_declaration"]').value = today;
    
    // Réinitialiser les compteurs de caractères
    const counter = this.querySelector('.form-text');
    if (counter && counter.textContent.includes('caractères')) {
        counter.textContent = '0/500 caractères';
        counter.className = 'form-text text-muted text-right';
    }
    // Supprimer l'affichage de durée
    const durationDisplay = this.querySelector('.duration-display');
    if (durationDisplay) {
        durationDisplay.remove();
    }
    // Masquer les avertissements d'heure
    this.querySelectorAll('.time-warning').forEach(warning => {
        warning.style.display = 'none';
    });
    this.querySelectorAll('.time-error').forEach(input => {
        input.classList.remove('time-error');
    });
});

$('#editModal').on('hidden.bs.modal', function () {
    document.getElementById('editForm').reset();
    
    // Réinitialiser la date à aujourd'hui
    const today = new Date().toISOString().split('T')[0];
    const editDateInput = this.querySelector('input[name="date_declaration"]');
    if (editDateInput) {
        editDateInput.value = today;
    }
    
    // Réinitialiser les compteurs de caractères
    const counter = this.querySelector('.form-text');
    if (counter && counter.textContent.includes('caractères')) {
        counter.textContent = '0/500 caractères';
        counter.className = 'form-text text-muted text-right';
    }
    // Supprimer l'affichage de durée
    const durationDisplay = this.querySelector('.duration-display');
    if (durationDisplay) {
        durationDisplay.remove();
    }
    // Masquer les avertissements d'heure
    this.querySelectorAll('.time-warning').forEach(warning => {
        warning.style.display = 'none';
    });
    this.querySelectorAll('.time-error').forEach(input => {
        input.classList.remove('time-error');
    });
});

console.log('🎉 Interface Déclaration Laquage avec validation horaire 08h-17h30 et sélection de date antérieure chargée avec succès !');
</script>
@endsection