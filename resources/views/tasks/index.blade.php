@extends('layouts.master')

@section('css')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<style>
    .btn-ajouter {
        margin-bottom: 15px;
    }
    .table thead th {
        font-weight: 700 !important;     /* gras fort */
        font-size: 10px !important;      /* plus grand */
        color: #212529 !important;       /* texte foncé */
        background-color: #b4b0b0 !important; /* gris clair optionnel */
        vertical-align: middle !important;
        padding-top: 10px !important;
        padding-bottom: 10px !important;
        text-transform: uppercase;       /* optionnel : tout en majuscules */
    }
    /* Taille des colonnes */
    .table td, .table th {
        font-size: 12px !important;
        vertical-align: middle;
        padding: 8px !important;
    }
    
    /* Colonnes petites */
    .table th:nth-child(1), .table td:nth-child(1), 
    .table th:nth-child(2), .table td:nth-child(2),
    .table th:nth-child(11), .table td:nth-child(11),
    .table th:nth-child(5), .table td:nth-child(5), 
    .table th:nth-child(6), .table td:nth-child(6), 
    .table th:nth-child(7), .table td:nth-child(7), 
    .table th:nth-child(8), .table td:nth-child(8), 
    .table th:nth-child(10), .table td:nth-child(10) 
    .table th:nth-child(9), .table td:nth-child(9) {
        width: 5%;
        max-width: 120px;
        font-size: 11px !important;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    /* Colonnes grandes pour le contenu textuel */
    .table th:nth-child(3), .table td:nth-child(3),
    .table th:nth-child(4), .table td:nth-child(4), {
        width: 18%;
        max-width: 250px;
        word-wrap: break-word;
        white-space: pre-wrap;
        font-size: 12px !important;
    }
    
    /* Style spécial pour les cellules de contenu */
    .content-cell {
        max-height: 80px;
        overflow-y: auto;
        padding: 8px !important;
        line-height: 1.3;
    }
    .btn-actions {
        display: flex;
        gap: 5px;
    }
    
    /* Style du filtre statut */
    .status-filter {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        padding: 12px 24px;
        border: 1px solid #e0e0e0;
        border-radius: 4px;
        background-color: #ffffff;
        margin: 20px 0 20px 0;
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
    * Style pour le select responsable */
    .status-filter select {
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 5px 12px;
        font-size: 13px;
        background: white;
        min-width: 180px;
        margin-left: 10px;
    }

    .status-filter select {
        margin-left: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 5px 10px;
        font-size: 13px;
    }

    .status-filter input[type="checkbox"] {
        margin-right: 6px;
        margin-left: 8px;
    }
</style>
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <h4 class="content-title mb-0">Plan d'action</h4>
    </div>
    <div>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Ajouter une tâche</a>
    </div>
</div>

<div class="mb-3 d-flex" style="gap: 10px;">
    <input type="text" id="taskSearchInput" class="form-control" placeholder="🔍 Rechercher une tâche...">
</div>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <!-- Filtre par statut -->
        <div class="status-filter">
            <span>📌 <strong>Statut :</strong></span>
            <label><input type="checkbox" name="status_filter" value="en_attente"> En attente</label>
            <label><input type="checkbox" name="status_filter" value="en_cours"> En cours</label>
            <label><input type="checkbox" name="status_filter" value="termine"> Terminé</label>
        </div>
        <!-- Filtre par responsable -->
        <div class="status-filter">
            <span>👤 <strong>Responsable :</strong></span>
            <select id="responsable_filter" class="form-control" style="width: auto; display: inline-block; margin-left: 10px;">
                <option value="">Tous les responsables</option>
                @php $responsables = $tasks->pluck('responsable')->unique()->sort()->values(); @endphp
                @foreach($responsables as $responsable)
                    <option value="{{ $responsable }}">{{ $responsable }}</option>
                @endforeach
            </select>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Date Création</th>
                        <th>Zone</th>
                        <th>Problème</th>
                        <th>Solution</th>
                        <th>Responsable</th>
                        <th>Service</th>
                        <th>Date Limite</th>
                        <th>Date Réalisation</th>
                        <th>Statut</th>
                        <th>Commentaire</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="taskTableBody">
                    @foreach ($tasks as $task)
                    <tr data-status="{{ $task->statut }}">
                        <td style="width: 2px !important;">{{ $task->created_at ? \Carbon\Carbon::parse($task->created_at)->locale('fr')->translatedFormat('d M ') : 'Non fourni' }}</td>
                        <td>{{ $task->departement }}</td>
                        <td>{{ $task->probleme }}</td>
                        <td>{{ $task->solution ?? '-' }}</td>
                        <td>{{ $task->responsable }}</td>
                        <td>{{ $task->service }}</td>
                        <td>{{ $task->date_limite ? \Carbon\Carbon::parse($task->date_limite)->locale('fr')->translatedFormat('d M ') : 'Non fourni' }}</td>
                        <td>{{ $task->date_realisation ? \Carbon\Carbon::parse($task->date_realisation)->locale('fr')->translatedFormat('d M ') : 'Non fourni' }}</td>
                        <td>
                            <span class="badge 
                                @if($task->statut == 'en_attente') badge-secondary 
                                @elseif($task->statut == 'en_cours') badge-warning 
                                @elseif($task->statut == 'termine') badge-success 
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $task->statut)) }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if ($task->commentaire)
                                <i class="fas fa-comment-dots text-primary comment-popover"
                                role="button"
                                tabindex="0"
                                data-bs-toggle="popover"
                                data-bs-trigger="focus"
                                data-bs-placement="left"
                                data-commentaire="{{ e($task->commentaire) }}"></i>

                            @else
                                <i class="fas fa-comment-slash text-muted" title="Aucun commentaire"></i>
                            @endif
                        </td>
                        <td>
                            <div class="btn-actions">
                                <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-info" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette tâche ?')" title="Supprimer">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($tasks->hasPages())
        <div class="mt-3">
            {{ $tasks->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

@section('js')
<script>
// Fonction de recherche
document.getElementById('taskSearchInput').addEventListener('input', function () {
    const search = this.value.toLowerCase();
    filterTasks();
});

// Fonction de filtrage par statut
document.querySelectorAll("input[name='status_filter']").forEach(checkbox => {
    checkbox.addEventListener("change", function () {
        if (this.checked) {
            // Si une case est cochée, décocher les autres (un seul filtre à la fois)
            document.querySelectorAll("input[name='status_filter']").forEach(cb => {
                if (cb !== this) cb.checked = false;
            });
        }
        filterTasks();
    });
});
// Fonction de filtrage par responsable
document.getElementById('responsable_filter').addEventListener('change', function () {
    filterTasks();
});
// Fonction principale de filtrage
function filterTasks() {
    const searchValue = document.getElementById('taskSearchInput').value.toLowerCase();
    const checkedStatus = document.querySelector("input[name='status_filter']:checked");
    const selectedStatus = checkedStatus ? checkedStatus.value : "";
    const selectedResponsable = document.getElementById('responsable_filter').value;
    
    const rows = document.querySelectorAll('#taskTableBody tr');

    rows.forEach(row => {
        const rowText = row.innerText.toLowerCase();
        const rowStatus = row.getAttribute('data-status');
        const rowResponsable = row.cells[4].textContent.trim(); // Colonne responsable (index 3)
        
        // Vérifier si la ligne correspond à la recherche
        const matchesSearch = !searchValue || rowText.includes(searchValue);
        
        // Vérifier si la ligne correspond au statut sélectionné
        const matchesStatus = !selectedStatus || rowStatus === selectedStatus;
        
        // Vérifier si la ligne correspond au responsable sélectionné
        const matchesResponsable = !selectedResponsable || rowResponsable === selectedResponsable;
        
        // Afficher la ligne seulement si elle correspond à tous les critères
        row.style.display = (matchesSearch && matchesStatus && matchesResponsable) ? '' : 'none';
    });
}
document.addEventListener('DOMContentLoaded', function () {
    const popoverTriggerList = [].slice.call(document.querySelectorAll('.comment-popover'));
    popoverTriggerList.forEach(function (el) {
        new bootstrap.Popover(el, {
            content: el.getAttribute('data-commentaire'),
            html: true,
            trigger: 'focus',
            placement: 'left'
        });
    });
});

</script>
@endsection