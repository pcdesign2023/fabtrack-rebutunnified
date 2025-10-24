@extends('layouts.master')

@section('css')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

<style>
    .table thead th {
        font-weight: 700 !important;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%) !important;
        color: #495057 !important;
        padding: 12px 8px !important;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #dee2e6 !important;
    }

    .table tbody td {
        vertical-align: middle !important;
        padding: 12px 8px !important;
        border-bottom: 1px solid #f1f3f4 !important;
        transition: background-color 0.2s ease;
    }

    .table tbody tr:hover {
        background-color: #f8f9fa !important;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .table tbody tr:nth-child(even) {
        background-color: #fafbfc;
    }

    .btn-action {
        padding: 6px 12px;
        margin: 2px;
        border-radius: 4px;
        font-size: 0.875rem;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .btn-download {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        color: white;
    }

    .btn-download:hover {
        background: linear-gradient(135deg, #218838 0%, #1ea085 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
    }

    .btn-delete {
        background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
        border: none;
        color: white;
    }

    .btn-delete:hover {
        background: linear-gradient(135deg, #c82333 0%, #e55a00 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
    }

    .btn-create {
        background: linear-gradient(135deg, #007bff 0%, #6610f2 100%);
        border: none;
        color: white;
        padding: 12px 24px;
        border-radius: 6px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-create:hover {
        background: linear-gradient(135deg, #0056b3 0%, #520dc2 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 123, 255, 0.3);
    }

    .file-size {
        font-weight: 600;
        color: #6c757d;
    }

    .backup-description {
        max-width: 200px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .status-badge {
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .status-available {
        background-color: #d4edda;
        color: #155724;
    }

    .status-missing {
        background-color: #f8d7da;
        color: #721c24;
    }
</style>
@endsection

@section('content')
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div>
                <p class="fw-semibold fs-18 mb-0">Gestion des Sauvegardes</p>
            </div>
            <div class="btn-list">
                <a href="{{ route('backups.create') }}" class="btn btn-create">
                    <i class="fa fa-database me-2"></i>
                    Créer une Sauvegarde
                </a>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fa fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fa fa-exclamation-circle me-2"></i>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Backups Table -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card">
                    <div class="card-header">
                        <div class="card-title">
                            <i class="fa fa-database me-2"></i>
                            Liste des Sauvegardes
                        </div>
                    </div>
                    <div class="card-body">
                        @if($backups->count() > 0)
                            <div class="table-responsive">
                                <table id="backupsTable" class="table table-bordered text-nowrap">
                                    <thead>
                                        <tr>
                                            <th>Nom du Fichier</th>
                                            <th>Taille</th>
                                            <th>Description</th>
                                            <th>Créé par</th>
                                            <th>Date de Création</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($backups as $backup)
                                            <tr>
                                                <td>
                                                    <i class="fa fa-file-code me-2 text-primary"></i>
                                                    <strong>{{ $backup->filename }}</strong>
                                                </td>
                                                <td>
                                                    <span class="file-size">{{ $backup->formatted_file_size }}</span>
                                                </td>
                                                <td>
                                                    <span class="backup-description" title="{{ $backup->description }}">
                                                        {{ $backup->description ?: 'Aucune description' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <i class="fa fa-user me-1 text-muted"></i>
                                                    {{ $backup->created_by }}
                                                </td>
                                                <td>
                                                    <i class="fa fa-calendar me-1 text-muted"></i>
                                                    {{ $backup->created_at->format('d/m/Y H:i') }}
                                                </td>
                                                <td>
                                                    @if(file_exists($backup->file_path))
                                                        <span class="status-badge status-available">
                                                            <i class="fa fa-check me-1"></i>
                                                            Disponible
                                                        </span>
                                                    @else
                                                        <span class="status-badge status-missing">
                                                            <i class="fa fa-times me-1"></i>
                                                            Fichier manquant
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        @if(file_exists($backup->file_path))
                                                            <a href="{{ route('backups.download', $backup) }}" 
                                                               class="btn btn-download btn-action" 
                                                               title="Télécharger">
                                                                <i class="fa fa-download"></i>
                                                            </a>
                                                        @endif
                                                        
                                                        <form action="{{ route('backups.destroy', $backup) }}" 
                                                              method="POST" 
                                                              style="display: inline;"
                                                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette sauvegarde ?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" 
                                                                    class="btn btn-delete btn-action" 
                                                                    title="Supprimer">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fa fa-database fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Aucune sauvegarde trouvée</h5>
                                <p class="text-muted">Créez votre première sauvegarde de base de données.</p>
                                <a href="{{ route('backups.create') }}" class="btn btn-create">
                                    <i class="fa fa-database me-2"></i>
                                    Créer une Sauvegarde
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#backupsTable').DataTable({
        responsive: true,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json'
        },
        order: [[4, 'desc']], // Sort by creation date descending
        columnDefs: [
            { orderable: false, targets: [6] } // Disable sorting on actions column
        ],
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]]
    });
});
</script>
@endsection
