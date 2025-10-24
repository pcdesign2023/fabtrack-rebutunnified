@extends('layouts.master')

@section('css')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

<style>
    /* DataTable Custom Styling */
    .dataTables_wrapper .dataTables_length select {
        border-radius: 6px;
        border: 1px solid #dee2e6;
        padding: 4px 8px;
    }

    .dataTables_wrapper .dataTables_filter input {
        border-radius: 6px;
        border: 1px solid #dee2e6;
        padding: 6px 12px;
        margin-left: 8px;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border-radius: 6px;
        margin: 0 2px;
        border: 1px solid #dee2e6;
        padding: 6px 12px;
        transition: all 0.3s ease;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #667eea !important;
        color: white !important;
        border-color: #667eea;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: #667eea !important;
        color: white !important;
        border-color: #667eea;
    }

    .dataTables_wrapper .dataTables_info {
        color: #6c757d;
        font-size: 0.9rem;
    }

    .dataTables_wrapper .dataTables_processing {
        background: rgba(102, 126, 234, 0.9);
        color: white;
        border-radius: 8px;
        padding: 20px;
    }

    /* Table Styling */
    .table thead th {
        font-weight: 700 !important;
        font-size: 0.85rem !important;
        color: #495057 !important;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%) !important;
        vertical-align: middle !important;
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

    /* Action Buttons */
    .btn-action {
        padding: 6px 12px;
        font-size: 0.85rem;
        border-radius: 6px;
        margin: 2px;
        transition: all 0.3s ease;
    }

    .btn-edit {
        background: #17a2b8;
        border-color: #17a2b8;
        color: white;
    }

    .btn-edit:hover {
        background: #138496;
        border-color: #138496;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(23, 162, 184, 0.3);
    }

    .btn-delete {
        background: #dc3545;
        border-color: #dc3545;
        color: white;
    }

    .btn-delete:hover {
        background: #c82333;
        border-color: #c82333;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
    }

    /* Enhanced Modal Styles */
    .modal-content {
        border-radius: 15px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px 15px 0 0;
        border-bottom: none;
        padding: 20px 25px;
    }

    .modal-header .close {
        color: white;
        opacity: 0.8;
        text-shadow: none;
        transition: opacity 0.3s ease;
    }

    .modal-header .close:hover {
        opacity: 1;
        transform: scale(1.1);
    }

    .modal-title {
        font-weight: 600;
        font-size: 1.3rem;
    }

    .modal-body {
        padding: 30px 25px;
        background: #f8f9fa;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 8px;
        font-size: 0.95rem;
        display: block;
    }

    .form-control {
        border-radius: 8px;
        border: 2px solid #e9ecef;
        padding: 12px 15px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: white;
    }

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        transform: translateY(-2px);
    }

    .form-control:hover {
        border-color: #adb5bd;
    }

    textarea.form-control {
        min-height: 80px;
        resize: vertical;
    }

    .btn {
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
    }

    .btn-secondary:hover {
        background: #5a6268;
        transform: translateY(-2px);
    }

    /* Form validation styles */
    .form-control.is-invalid {
        border-color: #dc3545;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
    }

    .form-control.is-valid {
        border-color: #28a745;
        box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
    }

    .invalid-feedback {
        color: #dc3545;
        font-size: 0.875rem;
        margin-top: 5px;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .modal-dialog {
            margin: 10px;
        }
        
        .modal-body {
            padding: 20px 15px;
        }
        
        .modal-header {
            padding: 15px 20px;
        }
    }

    /* Animation for modal */
    .modal.fade .modal-dialog {
        transform: scale(0.8);
        transition: transform 0.3s ease;
    }

    .modal.show .modal-dialog {
        transform: scale(1);
    }

    /* Enhanced form styling */
    .form-control::placeholder {
        color: #adb5bd;
        font-style: italic;
    }

    .btn-lg {
        padding: 12px 30px;
        font-size: 1.1rem;
    }

    .me-3 {
        margin-right: 1rem !important;
    }

    .mt-4 {
        margin-top: 1.5rem !important;
    }

    /* Icon styling */
    .bi {
        vertical-align: middle;
    }

    /* Responsive button layout */
    @media (max-width: 576px) {
        .text-center .btn {
            display: block;
            width: 100%;
            margin: 10px 0;
        }
        
        .me-3 {
            margin-right: 0 !important;
        }
    }

    /* DataTable Responsive */
    .dtr-bs-modal {
        border-radius: 8px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }

    .dtr-bs-modal .modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 8px 8px 0 0;
    }

    /* Enhanced DataTable Styling */
    .dataTables_wrapper .dataTables_processing {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 8px;
        padding: 20px;
        font-weight: 600;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 15px;
    }

    .dataTables_wrapper .dataTables_info {
        padding-top: 15px;
        color: #6c757d;
        font-size: 0.9rem;
    }

    .dataTables_wrapper .dataTables_paginate {
        padding-top: 15px;
    }

    /* Column-specific styling */
    .text-truncate {
        max-width: 300px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* Loading animation */
    .dataTables_processing {
        animation: pulse 1.5s infinite;
    }

    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.7; }
        100% { opacity: 1; }
    }

    /* Responsive improvements */
    @media (max-width: 768px) {
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            text-align: center;
            margin-bottom: 10px;
        }
        
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            text-align: center;
            margin-top: 10px;
        }
    }

    /* Ensure consistent table layout */
    #clientsTable {
        table-layout: fixed;
        width: 100%;
    }

    #clientsTable th,
    #clientsTable td {
        box-sizing: border-box;
        overflow: hidden;
    }

    /* Force column widths to be maintained */
    .dataTables_wrapper .dataTables_scrollBody {
        overflow-x: auto;
    }

    /* Prevent table from changing size after operations */
    .dataTables_wrapper {
        width: 100%;
        overflow-x: hidden;
    }
</style>
@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto"></h4><span class="text-muted mt-1 tx-13 mr-2 mb-0"></span>
            </div>
        </div>

    </div>
    <!-- breadcrumb -->
@endsection
@section('content')
    <!-- row opened -->
    <div class="row row-sm">
        <!--div-->
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header pb-0">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Erreurs de validation:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bi bi-people me-2"></i>
                            Gestion des clients
                        </h5>
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addClientModal">
                            <i class="bi bi-plus-circle me-2"></i>
                            Ajouter un client
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="clientsTable" class="table table-hover">
                            <thead>
                            <tr>
                                <th>Raison sociale</th>
                                <th>Désignation</th>
                                <th>Instructions de production</th>
                                <th>Instructions logistiques</th>
                                <th class="text-center">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($clients as $client)
                                <tr>
                                    <td>
                                        <strong>{{ $client->name }}</strong>
                                    </td>
                                    <td>
                                        {{ $client->designation }}
                                    </td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 200px;" title="{{ $client->instruction }}">
                                            {{ Str::limit($client->instruction, 50) }}
                                        </div>
                                    </td>
                                    <td>
                                        @if($client->instruction_logistique)
                                            <div class="text-truncate" style="max-width: 200px;" title="{{ $client->instruction_logistique }}">
                                                {{ Str::limit($client->instruction_logistique, 50) }}
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-action btn-edit" data-toggle="modal" data-target="#editModal{{ $client->id }}" title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="{{ route('clients.destroy', $client) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-action btn-delete" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?')" title="Supprimer">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Edit Modal for Each Client -->
                                <div class="modal fade" id="editModal{{ $client->id }}" tabindex="-1" role="dialog" aria-labelledby="editModalLabel{{ $client->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="editModalLabel{{ $client->id }}">
                                                    <i class="bi bi-pencil-square me-2"></i>
                                                    Modifier Client: {{ $client->name }}
                                                </h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <!-- Update Form -->
                                                <form action="{{ route('clients.update', $client) }}" method="POST" id="editForm{{ $client->id }}">
                                                    @csrf
                                                    @method('PUT')

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="name{{ $client->id }}">
                                                                    <i class="bi bi-building me-1"></i>
                                                                    Raison sociale
                                                                </label>
                                                                <input type="text" 
                                                                       id="name{{ $client->id }}" 
                                                                       name="name" 
                                                                       class="form-control @error('name') is-invalid @enderror" 
                                                                       value="{{ old('name', $client->name) }}" 
                                                                       placeholder="Entrez la raison sociale"
                                                                       required>
                                                                @error('name')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="designation{{ $client->id }}">
                                                                    <i class="bi bi-tag me-1"></i>
                                                                    Désignation
                                                                </label>
                                                                <input type="text" 
                                                                       id="designation{{ $client->id }}" 
                                                                       name="designation" 
                                                                       class="form-control @error('designation') is-invalid @enderror" 
                                                                       value="{{ old('designation', $client->designation) }}" 
                                                                       placeholder="Entrez la désignation"
                                                                       required>
                                                                @error('designation')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                     
                                                    <div class="form-group">
                                                        <label for="instruction{{ $client->id }}">
                                                            <i class="bi bi-gear me-1"></i>
                                                            Instructions de production
                                                        </label>
                                                        <textarea id="instruction{{ $client->id }}" 
                                                                  name="instruction" 
                                                                  class="form-control @error('instruction') is-invalid @enderror" 
                                                                  placeholder="Entrez les instructions de production"
                                                                  rows="4"
                                                                  required>{{ old('instruction', $client->instruction) }}</textarea>
                                                        @error('instruction')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="instruction_logistique{{ $client->id }}">
                                                            <i class="bi bi-truck me-1"></i>
                                                            Instructions logistiques <small class="text-muted">(optionnel)</small>
                                                        </label>
                                                        <textarea id="instruction_logistique{{ $client->id }}" 
                                                                  name="instruction_logistique" 
                                                                  class="form-control @error('instruction_logistique') is-invalid @enderror" 
                                                                  placeholder="Entrez les instructions logistiques (optionnel)"
                                                                  rows="3">{{ old('instruction_logistique', $client->instruction_logistique) }}</textarea>
                                                        @error('instruction_logistique')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="text-center mt-4">
                                                        <button type="submit" class="btn btn-primary btn-lg me-3">
                                                            <i class="bi bi-check-circle me-2"></i>
                                                            Enregistrer les modifications
                                                        </button>
                                                        <button type="button" class="btn btn-secondary btn-lg" data-dismiss="modal">
                                                            <i class="bi bi-x-circle me-2"></i>
                                                            Annuler
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            @endforeach

                            </tbody>
                        </table>
                    </div><!-- bd -->
                </div><!-- bd -->
            </div><!-- bd -->
        </div>
        <!--/div-->
        <div class="modal fade" id="addClientModal" tabindex="-1" role="dialog" aria-labelledby="addClientModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addClientModalLabel">
                            <i class="bi bi-plus-circle me-2"></i>
                            Ajouter un nouveau client
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('clients.store') }}" method="POST" id="addClientForm">
                            @csrf
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">
                                            <i class="bi bi-building me-1"></i>
                                            Raison sociale <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" 
                                               id="name" 
                                               name="name" 
                                               class="form-control @error('name') is-invalid @enderror" 
                                               placeholder="Entrez la raison sociale"
                                               required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="designation">
                                            <i class="bi bi-tag me-1"></i>
                                            Désignation <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" 
                                               id="designation" 
                                               name="designation" 
                                               class="form-control @error('designation') is-invalid @enderror" 
                                               placeholder="Entrez la désignation"
                                               required>
                                        @error('designation')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="instruction">
                                    <i class="bi bi-gear me-1"></i>
                                    Instructions de production <span class="text-danger">*</span>
                                </label>
                                <textarea id="instruction" 
                                          name="instruction" 
                                          class="form-control @error('instruction') is-invalid @enderror" 
                                          placeholder="Entrez les instructions de production"
                                          rows="4"
                                          required></textarea>
                                @error('instruction')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="instruction_logistique">
                                    <i class="bi bi-truck me-1"></i>
                                    Instructions logistiques <small class="text-muted">(optionnel)</small>
                                </label>
                                <textarea id="instruction_logistique" 
                                          name="instruction_logistique" 
                                          class="form-control @error('instruction_logistique') is-invalid @enderror" 
                                          placeholder="Entrez les instructions logistiques (optionnel)"
                                          rows="3"></textarea>
                                @error('instruction_logistique')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-primary btn-lg me-3">
                                    <i class="bi bi-plus-circle me-2"></i>
                                    Créer le client
                                </button>
                                <button type="button" class="btn btn-secondary btn-lg" data-dismiss="modal">
                                    <i class="bi bi-x-circle me-2"></i>
                                    Annuler
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- /row -->
    </div>
    <!-- Container closed -->
    </div>
    <!-- main-content closed -->






@endsection
@section('js')
<!-- DataTables JavaScript -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>

<script>
    // Initialize DataTable
$(document).ready(function() {
    // Destroy existing DataTable if it exists
    if ($.fn.DataTable.isDataTable('#clientsTable')) {
        $('#clientsTable').DataTable().destroy();
    }
    
    $('#clientsTable').DataTable({
        processing: false,
        serverSide: false,
        responsive: {
            details: {
                display: $.fn.dataTable.Responsive.display.modal({
                    header: function(row) {
                        var data = row.data();
                        return '<h4 class="modal-title">' + data[0] + '</h4>';
                    }
                }),
                renderer: $.fn.dataTable.Responsive.renderer.tableAll()
            }
        },
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json'
        },
        pageLength: 10,
        lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "Tous"]],
        order: [[0, 'asc']],
        columnDefs: [
            {
                targets: 0, // Raison sociale column
                width: '180px'
            },
            {
                targets: 1, // Designation column
                width: '150px'
            },
            {
                targets: [2, 3], // Instructions columns
                width: '300px',
                className: 'text-truncate'
            },
            {
                targets: -1, // Actions column
                orderable: false,
                searchable: false,
                width: '120px',
                className: 'text-center'
            }
        ],
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
             '<"row"<"col-sm-12"tr>>' +
             '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        initComplete: function() {
            // Add custom styling to DataTable elements
            $('.dataTables_length select').addClass('form-select form-select-sm');
            $('.dataTables_filter input').addClass('form-control form-control-sm');
        },
        drawCallback: function() {
            // Add hover effects and tooltips
            $('[data-toggle="tooltip"]').tooltip();
            
            // Add row highlighting
            $('tbody tr').hover(
                function() {
                    $(this).addClass('table-hover');
                },
                function() {
                    $(this).removeClass('table-hover');
                }
            );
        }
    });
    
    // Function to refresh DataTable while maintaining layout
    function refreshDataTable() {
        var table = $('#clientsTable').DataTable();
        if (table) {
            table.draw();
            // Use setTimeout to ensure DOM is updated before adjusting columns
            setTimeout(function() {
                table.columns.adjust();
            }, 100);
        }
    }

    // Refresh DataTable after modal operations
    $('.modal').on('hidden.bs.modal', function() {
        refreshDataTable();
    });

    // Also refresh after form submissions
    $('form[action*="/clients/"]').on('submit', function() {
        // Refresh table after form submission
        setTimeout(function() {
            refreshDataTable();
        }, 500);
    });
});

// Enhanced form handling and validation for all client forms
document.addEventListener('DOMContentLoaded', function() {
    const allClientForms = document.querySelectorAll('form[action*="/clients/"]');
    
    allClientForms.forEach(form => {
        // Form submission debugging
        form.addEventListener('submit', function(e) {
            const formData = new FormData(this);
            const isEdit = formData.get('_method') === 'PUT';
            console.log(`${isEdit ? 'Edit' : 'Add'} form data being submitted:`, {
                name: formData.get('name'),
                designation: formData.get('designation'),
                instruction: formData.get('instruction'),
                instruction_logistique: formData.get('instruction_logistique'),
                method: formData.get('_method') || 'POST'
            });
        });

        // Real-time validation feedback
        const inputs = form.querySelectorAll('.form-control');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            input.addEventListener('input', function() {
                if (this.classList.contains('is-invalid')) {
                    this.classList.remove('is-invalid');
                }
            });
        });
    });

    // Field validation function
    function validateField(field) {
        const value = field.value.trim();
        const isRequired = field.hasAttribute('required');
        
        if (isRequired && !value) {
            field.classList.add('is-invalid');
            return false;
        }
        
        if (value && field.classList.contains('is-invalid')) {
            field.classList.remove('is-invalid');
        }
        
        return true;
    }

    // Enhanced modal animations
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        modal.addEventListener('show.bs.modal', function() {
            this.querySelector('.modal-dialog').style.transform = 'scale(0.8)';
        });
        
        modal.addEventListener('shown.bs.modal', function() {
            this.querySelector('.modal-dialog').style.transform = 'scale(1)';
        });
    });

    // Auto-resize textareas
    const textareas = document.querySelectorAll('textarea');
    textareas.forEach(textarea => {
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        });
    });
});
</script>
@endsection
