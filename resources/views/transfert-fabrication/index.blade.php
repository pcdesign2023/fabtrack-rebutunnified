@extends('layouts.master')

@section('css')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

<style>
    /* Basic styling */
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

    /* Enhanced form styling */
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

    .invalid-feedback {
        color: #dc3545;
        font-size: 0.875rem;
        margin-top: 5px;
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
        padding: 6px 10px;
        font-size: 12px;
        border-radius: 4px;
        transition: all 0.3s ease;
    }

    .btn-edit:hover {
        background: #138496;
        border-color: #138496;
        color: white;
        transform: translateY(-1px);
    }

    .btn-delete {
        background: #dc3545;
        border-color: #dc3545;
        color: white;
    }

    /* Reduce table row height with higher specificity */
    #transfertTable tbody tr {
        height: 35px !important;
        min-height: 35px !important;
        max-height: 35px !important;
    }

    #transfertTable tbody td {
        padding: 4px 8px !important;
        vertical-align: middle !important;
        line-height: 1.2 !important;
        height: 35px !important;
    }

    #transfertTable thead th {
        padding: 6px 8px !important;
        vertical-align: middle !important;
        height: 40px !important;
    }

    /* Override DataTables default styles */
    .dataTables_wrapper #transfertTable tbody tr {
        height: 35px !important;
    }

    .dataTables_wrapper #transfertTable tbody td {
        padding: 4px 8px !important;
        height: 35px !important;
    }

    /* French DataTable styling */
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        font-size: 14px;
    }

    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #ced4da;
        border-radius: 4px;
        padding: 4px 8px;
        font-size: 14px;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 6px 12px;
        margin: 0 2px;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        background: #fff;
        color: #007bff;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #007bff;
        color: #fff;
        border-color: #007bff;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: #007bff;
        color: #fff;
        border-color: #007bff;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
        color: #6c757d;
        cursor: not-allowed;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
        background: #fff;
        color: #6c757d;
        border-color: #dee2e6;
    }

    /* Unit per box column styling */
    #transfertTable tbody td:nth-child(6) {
        font-weight: 500;
        color: #6c757d;
    }

    #transfertTable tbody td:nth-child(6):not(:contains('-')) {
        color: #28a745;
        font-weight: 600;
    }

    /* Total Qty column styling */
    #transfertTable tbody td:nth-child(8) {
        font-weight: 700;
        color: #007bff;
        background-color: #f8f9fa;
        border-left: 3px solid #007bff;
    }

    #transfertTable tbody td:nth-child(8):not(:contains('-')) {
        color: #28a745;
        background-color: #d4edda;
        border-left-color: #28a745;
    }

    /* Mouvement badges styling */
    .badge.bg-primary {
        background-color: #007bff !important;
        color: #fff !important;
        font-weight: 600;
        padding: 0.4em 0.6em;
    }

    .badge.bg-danger {
        background-color: #dc3545 !important;
        font-weight: 600;
        padding: 0.4em 0.6em;
    }

    /* Status badges styling with higher specificity */
    #transfertTable .badge.bg-warning {
        background-color: #ffc107 !important;
        color: #000 !important;
        font-weight: 600;
        padding: 0.4em 0.6em;
    }

    #transfertTable .badge.bg-success {
        background-color: #28a745 !important;
        color: #fff !important;
        font-weight: 600;
        padding: 0.4em 0.6em;
    }

    #transfertTable .badge.bg-info {
        background-color: #17a2b8 !important;
        color: #fff !important;
        font-weight: 600;
        padding: 0.4em 0.6em;
    }

    #transfertTable .badge.bg-danger {
        background-color: #dc3545 !important;
        color: #fff !important;
        font-weight: 600;
        padding: 0.4em 0.6em;
    }

    #transfertTable .badge.bg-primary {
        background-color: #007bff !important;
        color: #fff !important;
        font-weight: 600;
        padding: 0.4em 0.6em;
    }

    #transfertTable .badge.bg-secondary {
        background-color: #6c757d !important;
        color: #fff !important;
        font-weight: 600;
        padding: 0.4em 0.6em;
    }

    #transfertTable .badge.bg-dark {
        background-color: #343a40 !important;
        color: #fff !important;
        font-weight: 600;
        padding: 0.4em 0.6em;
    }

    #transfertTable .badge.bg-light {
        background-color: #f8f9fa !important;
        color: #212529 !important;
        font-weight: 600;
        padding: 0.4em 0.6em;
        border: 1px solid #dee2e6;
    }

    /* Date filter badge styling */
    .badge-info {
        background-color: #17a2b8;
        font-size: 0.875rem;
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
        font-weight: 500;
    }

    .badge-info i {
        font-size: 0.8rem;
    }

</style>
@endsection

@section('page-header')
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
                <h4 class="content-title mb-0 my-auto">
                    <i class="bi bi-arrow-left-right me-2"></i>
                Transfert Atelier vers Magasin
                </h4>
                <div class="mt-2">
                    <span class="badge badge-info">
                        <i class="fas fa-calendar-day me-1"></i>
                        Affichage: Données du {{ $currentDate }} uniquement
                    </span>
                </div>
            </div>
        <div class="my-auto">
            <a href="{{ route('transfert-fabrication.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>
                Nouveau Transfert
            </a>
        </div>
    </div>
@endsection

@section('content')
    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header pb-0">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                                         @if ($errors->any())
                         <div class="alert alert-danger">
                             <ul>
                                 @foreach ($errors->all() as $error)
                                     <li>{{ $error }}</li>
                                 @endforeach
                             </ul>
                         </div>
                     @endif
                     
                     
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                        </h5>
                       
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="transfertTable" class="table table-hover">
                            <thead>
                                <tr>
                                    <th>N° Palette</th>
                                    <th>N° Commande</th>
                                    <th>Client</th>
                                    <th>Produit</th>
                                    <th>Qty Box</th>
                                    <th>Unit/Box</th>
                                    <th>Qty Unit</th>
                                    <th>Total Qty</th>
                                    <th>Mouvement</th>
                                    <th>Statut</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            @if(isset($transferts) && count($transferts) > 0)
                                @foreach ($transferts as $transfert)
                                    <tr>
                                        <td class="text-center"><strong>{{ $transfert->Num_pal }}</strong></td>
                                        <td><strong>{{ $transfert->Num_comm }}</strong></td>
                                        <td>{{ $transfert->client }}</td>
                                        <td>{{ $transfert->product }}</td>
                                        <td class="text-center">{{ $transfert->Qty_Box }}</td>
                                        <td class="text-center">{{ $transfert->unit_perbox ?? '-' }}</td>
                                        <td class="text-center">{{ $transfert->qty_unit }}</td>
                                        <td class="text-center"><strong>{{ $transfert->total_qty ?? '-' }}</strong></td>
                                        <td>
                                            @if($transfert->mouvement == 'Entrée' || $transfert->mouvement == 'A->M')
                                                <span class="badge bg-primary">A->M</span>
                                            @elseif($transfert->mouvement == 'Sortie')
                                                <span class="badge bg-danger">MA</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $transfert->mouvement }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($transfert->statut == 'Envoyé')
                                                <span class="badge bg-warning text-dark" style="background-color: #ffc107 !important; color: #000 !important;">Envoyé</span>
                                            @elseif($transfert->statut == 'Récéptionné')
                                                <span class="badge bg-success" style="background-color: #28a745 !important; color: #fff !important;">Récéptionné</span>
                                            @elseif($transfert->statut == 'Annulé')
                                                <span class="badge bg-danger" style="background-color: #dc3545 !important; color: #fff !important;">Annulé</span>
                                            @elseif($transfert->statut == 'Validé')
                                                <span class="badge bg-primary" style="background-color: #007bff !important; color: #fff !important;">Validé</span>
                                            @elseif($transfert->statut == 'Cloturé')
                                                <span class="badge bg-secondary" style="background-color: #6c757d !important; color: #fff !important;">Cloturé</span>
                                            @elseif($transfert->statut == 'Planifié')
                                                <span class="badge bg-dark" style="background-color: #343a40 !important; color: #fff !important;">Planifié</span>
                                            @else
                                                <span class="badge bg-light text-dark" style="background-color: #f8f9fa !important; color: #212529 !important; border: 1px solid #dee2e6;">{{ $transfert->statut }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                @php
                                                    $userRole = auth()->user()->role->label;
                                                    $canEdit = true;
                                                    
                                                    // Check if user can edit based on status and creator
                                                    if ($transfert->statut === 'Récéptionné') {
                                                        $canEdit = false;
                                                    } elseif ($transfert->statut === 'Envoyé') {
                                                        // Check if current user is the creator
                                                        $isCreator = ($transfert->created_by === auth()->user()->name);
                                                        
                                                        if (!$isCreator) {
                                                            // Non-creator can only edit status (but we show edit button for status-only editing)
                                                            $canEdit = true;
                                                        }
                                                    }
                                                @endphp
                                                
                                                @if($canEdit)
                                                    <a href="{{ route('transfert-fabrication.edit', $transfert->id) }}" 
                                                       class=" btn btn-action btn-edit " 
                                                       title="Modifier"
                                                       style="background-color: #006400; !important"
                                                       onclick="console.log('Edit button clicked for ID: {{ $transfert->id }}')">
                                                    <i class="bi bi-pencil text-white"></i>
                                                    </a>
                                                @else
                                                    <span class="btn btn-action btn-disabled" 
                                                          title="Modification non autorisée"
                                                          style="opacity: 0.5; cursor: not-allowed;">
                                                        <i class="bi bi-lock"></i>
                                                    </span>
                                                @endif
                                                <form action="{{ route('transfert-fabrication.destroy', $transfert->id) }}" 
                                                      method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-action btn-delete" 
                                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce transfert ?')"
                                                            title="Supprimer">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="11" class="text-center text-muted">
                                        <i class="bi bi-inbox me-2"></i>
                                        Aucun transfert trouvé
                                    </td>
                                </tr>
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('js')
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    // Flag to prevent multiple DataTable initializations
    var dataTableInitialized = false;
    
    // Setup CSRF token for AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });




    
    // Initialize DataTable with proper cleanup
    function initializeDataTable() {
        try {
            // Destroy existing DataTable if it exists
            if ($.fn.DataTable.isDataTable('#transfertTable')) {
                $('#transfertTable').DataTable().destroy();
                dataTableInitialized = false;
            }
            
            // Check if table exists and has proper structure
            var $table = $('#transfertTable');
            if ($table.length === 0) {
                console.log('Table not found');
                return;
            }
            
            // Count columns in header and body to ensure consistency
            var headerCols = $table.find('thead tr th').length;
            var bodyRows = $table.find('tbody tr');
            var hasData = bodyRows.length > 0 && !bodyRows.first().find('td').hasClass('text-muted');
            
            console.log('Header columns:', headerCols);
            console.log('Body rows:', bodyRows.length);
            console.log('Has data:', hasData);
            
            // If no data, ensure empty row spans all columns
            if (!hasData && bodyRows.length > 0) {
                var emptyRow = bodyRows.first();
                var emptyCols = emptyRow.find('td').length;
                if (emptyCols !== headerCols) {
                    console.log('Fixing column count mismatch');
                    // Completely rebuild the empty row
                    emptyRow.empty();
                    emptyRow.append('<td colspan="' + headerCols + '" class="text-center text-muted"><i class="bi bi-inbox me-2"></i>Aucun transfert trouvé</td>');
                    
                    // Force a small delay to ensure DOM is updated
                    setTimeout(function() {
                        console.log('Empty row rebuilt, columns now:', emptyRow.find('td').length);
                    }, 50);
                }
            }
            
            // Initialize DataTable only if not already initialized and structure is valid
            if (!dataTableInitialized && headerCols > 0) {
                console.log('Initializing DataTable with', headerCols, 'columns');
                
                // Double-check the table structure before initialization
                var finalHeaderCols = $table.find('thead tr th').length;
                var finalBodyRows = $table.find('tbody tr');
                var finalEmptyCols = finalBodyRows.length > 0 ? finalBodyRows.first().find('td').length : 0;
                
                console.log('Final check - Header:', finalHeaderCols, 'Body cells:', finalEmptyCols);
                
                // If there's still a mismatch, don't initialize DataTables
                if (finalBodyRows.length > 0 && finalEmptyCols > 0 && finalEmptyCols !== finalHeaderCols) {
                    console.log('Column count still mismatched, skipping DataTables initialization');
                    return;
                }
                
        $('#transfertTable').DataTable({
                    responsive: true,
            language: {
                        "sProcessing": "Traitement en cours...",
                        "sSearch": "Rechercher:",
                        "sLengthMenu": "Afficher _MENU_ éléments",
                        "sInfo": "Affichage de l'élément _START_ à _END_ sur _TOTAL_ éléments",
                        "sInfoEmpty": "Affichage de l'élément 0 à 0 sur 0 élément",
                        "sInfoFiltered": "(filtré de _MAX_ éléments au total)",
                        "sInfoPostFix": "",
                        "sLoadingRecords": "Chargement en cours...",
                        "sZeroRecords": "Aucun élément à afficher",
                        "sEmptyTable": "Aucune donnée disponible dans le tableau",
                        "oPaginate": {
                            "sFirst": "Premier",
                            "sPrevious": "Précédent",
                            "sNext": "Suivant",
                            "sLast": "Dernier"
                        },
                        "oAria": {
                            "sSortAscending": ": activer pour trier la colonne par ordre croissant",
                            "sSortDescending": ": activer pour trier la colonne par ordre décroissant"
                        }
                    },
                    pageLength: 100,
                    lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Tous"]],
                    order: [[0, 'desc']], // Sort by first column (N° Commande) descending
                    columnDefs: [
                        { orderable: false, targets: -1 } // Disable sorting on Actions column
                    ],
                    processing: true,
                    deferRender: true,
                    initComplete: function() {
                        // Force row height after DataTable initialization
                        setTimeout(function() {
                            $('#transfertTable tbody tr').each(function() {
                                $(this).css({
                                    'height': '35px',
                                    'min-height': '35px',
                                    'max-height': '35px'
                                });
                                $(this).find('td').css({
                                    'padding': '4px 8px',
                                    'height': '35px',
                                    'line-height': '1.2'
                                });
                            });
                        }, 100);
                    }
                });
                dataTableInitialized = true;
            }
    } catch (error) {
            console.error('DataTable initialization error:', error);
            console.log('Falling back to basic table styling');
            
            // Fallback to basic table if DataTables fails
            $('#transfertTable').addClass('table-striped table-hover');
            
            // Hide DataTables controls if they exist
            $('.dataTables_wrapper').hide();
        }
    }
    
    // Initialize DataTable with a small delay to ensure DOM is ready
    setTimeout(function() {
        // Check if table has data before initializing DataTables
        var $table = $('#transfertTable');
        var hasDataRows = $table.find('tbody tr').length > 0 && !$table.find('tbody tr').first().find('td').hasClass('text-muted');
        
        if (hasDataRows) {
            console.log('Table has data, initializing DataTables');
            initializeDataTable();
        } else {
            console.log('Table is empty, skipping DataTables initialization');
            // Just add basic styling for empty table
            $table.addClass('table-striped table-hover');
        }
    }, 100);
    
    // Add click handler for edit buttons
    $(document).on('click', '.btn-edit', function(e) {
        var href = $(this).attr('href');
        console.log('Edit button clicked, navigating to:', href);
        
        // Add loading state
        $(this).html('<i class="bi bi-hourglass-split"></i>');
        $(this).addClass('loading');
        
        // Remove loading state after a short delay (in case of slow navigation)
        setTimeout(function() {
            $('.btn-edit.loading').html('<i class="bi bi-pencil"></i>');
            $('.btn-edit.loading').removeClass('loading');
        }, 2000);
    });
    
    // Real-time status checking functionality
    let statusCheckInterval;
    let lastStatuses = {};
    
    // Initialize status tracking for real-time updates
    function initializeStatusTracking() {
        // Store initial statuses
        $('#transfertTable tbody tr').each(function() {
            var transferId = $(this).find('td:first').text();
            var statusCell = $(this).find('td:nth-child(10)'); // Status column
            var status = statusCell.find('.badge').text().trim();
            lastStatuses[transferId] = status;
        });
        
        // Start polling for status changes
        startStatusPolling();
    }
    
    // Start polling for status changes
    function startStatusPolling() {
        statusCheckInterval = setInterval(function() {
            checkStatusChanges();
        }, 3000); // Check every 3 seconds
    }
    
    // Check for status changes
    function checkStatusChanges() {
        $.ajax({
            url: '{{ route("transfert-fabrication.status-check") }}',
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    updateTableWithNewStatuses(response.data);
                }
            },
            error: function(xhr, status, error) {
                console.log('Status check failed:', error);
            }
        });
    }
    
    // Update table with new statuses
    function updateTableWithNewStatuses(statusData) {
        statusData.forEach(function(transfer) {
            var transferId = transfer.id;
            var newStatus = transfer.statut;
            var oldStatus = lastStatuses[transferId];
            
            if (oldStatus && oldStatus !== newStatus) {
                // Status has changed, update the table
                updateTransferStatus(transferId, newStatus);
                lastStatuses[transferId] = newStatus;
                
                // Show notification if status changed to "Récéptionné"
                if (newStatus === 'Récéptionné') {
                    showStatusChangeNotification(transferId, newStatus);
                }
            }
        });
    }
    
    // Update transfer status in the table
    function updateTransferStatus(transferId, newStatus) {
        $('#transfertTable tbody tr').each(function() {
            var rowTransferId = $(this).find('td:first').text();
            if (rowTransferId == transferId) {
                var statusCell = $(this).find('td:nth-child(10)');
                var actionCell = $(this).find('td:last');
                
                // Update status badge
                updateStatusBadge(statusCell, newStatus);
                
                // Update action buttons based on new status
                updateActionButtons(actionCell, newStatus, transferId);
            }
        });
    }
    
    // Update status badge
    function updateStatusBadge(statusCell, status) {
        var badgeClass = getStatusBadgeClass(status);
        var badgeStyle = getStatusBadgeStyle(status);
        
        statusCell.html(`
            <span class="badge ${badgeClass}" style="${badgeStyle}">${status}</span>
        `);
    }
    
    // Get status badge class
    function getStatusBadgeClass(status) {
        switch(status) {
            case 'Envoyé': return 'bg-warning';
            case 'Récéptionné': return 'bg-success';
            case 'Annulé': return 'bg-danger';
            case 'Validé': return 'bg-primary';
            case 'Cloturé': return 'bg-secondary';
            case 'Planifié': return 'bg-dark';
            default: return 'bg-light text-dark';
        }
    }
    
    // Get status badge style
    function getStatusBadgeStyle(status) {
        switch(status) {
            case 'Envoyé': return 'background-color: #ffc107 !important; color: #000 !important;';
            case 'Récéptionné': return 'background-color: #28a745 !important; color: #fff !important;';
            case 'Annulé': return 'background-color: #dc3545 !important; color: #fff !important;';
            case 'Validé': return 'background-color: #007bff !important; color: #fff !important;';
            case 'Cloturé': return 'background-color: #6c757d !important; color: #fff !important;';
            case 'Planifié': return 'background-color: #343a40 !important; color: #fff !important;';
            default: return 'background-color: #f8f9fa !important; color: #212529 !important; border: 1px solid #dee2e6;';
        }
    }
    
    // Update action buttons based on status
    function updateActionButtons(actionCell, status, transferId) {
        var userRole = '{{ auth()->user()->role->label }}';
        var canEdit = true;
        
        if (status === 'Récéptionné') {
            canEdit = false;
        }
        
        if (canEdit) {
            actionCell.html(`
                <div class="btn-group" role="group">
                    <a href="/transfert-fabrication/${transferId}/edit" 
                       class="btn btn-action btn-edit" 
                       title="Modifier">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="/transfert-fabrication/${transferId}" 
                          method="POST" style="display: inline;">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn btn-action btn-delete" 
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce transfert ?')"
                                title="Supprimer">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            `);
        } else {
            actionCell.html(`
                <div class="btn-group" role="group">
                    <span class="btn btn-action btn-disabled" 
                          title="Transfert finalisé - Modification impossible"
                          style="opacity: 0.5; cursor: not-allowed;">
                        <i class="bi bi-lock"></i>
                    </span>
                </div>
            `);
        }
    }
    
    // Show notification for status changes
    function showStatusChangeNotification(transferId, newStatus) {
        // Create notification
        var notification = $(`
            <div class="alert alert-info alert-dismissible fade show position-fixed" 
                 style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" 
                 role="alert">
                <i class="bi bi-info-circle me-2"></i>
                <strong>Mise à jour en temps réel:</strong> Le transfert #${transferId} a été mis à jour avec le statut "${newStatus}".
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);
        
        $('body').append(notification);
        
        // Auto-remove after 5 seconds
        setTimeout(function() {
            notification.alert('close');
        }, 5000);
    }
    
    // Initialize status tracking after DataTable is ready
    if (window.transfertDataTable) {
        initializeStatusTracking();
    }
    
    // Clean up when page is unloaded
    $(window).on('beforeunload', function() {
        if (statusCheckInterval) {
            clearInterval(statusCheckInterval);
        }
    });
});
</script>
@endsection
