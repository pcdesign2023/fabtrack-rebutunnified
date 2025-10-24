@extends('layouts.master')

@section('css')
    <link href="{{ URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('assets/plugins/datatable/css/buttons.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/plugins/datatable/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" />
    
    <style>
        .page-container {
            background: #f8f9fa;
            min-height: 100vh;
            padding: 2rem 0;
        }
        
        .main-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border: 1px solid #e9ecef;
        }
        
        .page-header {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid #e9ecef;
            background: white;
        }
        
        .page-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #2c3e50;
            margin: 0;
        }
        
        .page-subtitle {
            color: #6c757d;
            font-size: 0.9rem;
            margin-top: 0.25rem;
        }
        
        .stats-row {
            padding: 1rem 2rem;
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
        }
        
        .stat-item {
            text-align: center;
            padding: 0.5rem;
        }
        
        .stat-number {
            font-size: 1.5rem;
            font-weight: 600;
            color: #495057;
        }
        
        .stat-label {
            font-size: 0.8rem;
            color: #6c757d;
            margin-top: 0.25rem;
        }
        
        .table-section {
            padding: 0;
        }
        
        .table {
            margin: 0;
            font-size: 0.9rem;
        }
        
        .table thead th {
            background: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            font-weight: 600;
            color: #495057;
            padding: 1rem 0.75rem;
        }
        
        .table tbody td {
            padding: 0.75rem;
            vertical-align: middle;
            border-top: 1px solid #dee2e6;
        }
        
        .badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
        }
        
        .btn-minimal {
            background: #6c757d;
            border: 1px solid #6c757d;
            color: white;
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            border-radius: 4px;
        }
        
        .btn-minimal:hover {
            background: #5a6268;
            border-color: #545b62;
            color: white;
        }
        
        .dataTables_wrapper {
            padding: 1rem 2rem 2rem;
        }
        
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 1rem;
        }
        
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #ced4da;
            border-radius: 4px;
            padding: 0.375rem 0.75rem;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0.375rem 0.75rem;
            margin: 0 0.125rem;
            border: 1px solid #dee2e6;
            background: white;
            color: #495057;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #007bff;
            border-color: #007bff;
            color: white;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #e9ecef;
            border-color: #adb5bd;
        }
        
        .search-section {
            padding: 1rem 2rem;
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
        }
        
        .search-box {
            position: relative;
        }
        
        .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            z-index: 2;
        }
        
        .search-input {
            padding-left: 35px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 0.9rem;
        }
        
        .search-input:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        
        .filter-select {
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 0.9rem;
            padding: 0.375rem 0.75rem;
        }
        
        .filter-select:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        
        .search-results-info {
            padding: 0.5rem 2rem;
            background: #e9ecef;
            border-bottom: 1px solid #dee2e6;
            font-size: 0.85rem;
            color: #6c757d;
        }
        
        /* DataTables Export Buttons Styling */
        .dt-buttons {
            margin-bottom: 1rem;
        }
        
        .dt-buttons .btn {
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
        }
        
        .dt-buttons .btn i {
            margin-right: 0.25rem;
        }
        
        /* Export button container */
        .dataTables_wrapper .dt-buttons {
            float: left;
            margin-right: 1rem;
        }
    </style>
@endsection

@section('content')
<div class="page-container">
    <div class="container-fluid">
        <div class="main-card">
            <!-- Page Header -->
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="page-title">Rapport de Fabrication</h1>
                        <p class="page-subtitle">Données de fabrication avec informations client</p>
                    </div>
                    
                </div>
            </div>

            <!-- Search Section -->
            <div class="search-section">
                <div class="row">
                    <div class="col-md-5">
                        <div class="search-box">
                            <i class="fa fa-search search-icon"></i>
                            <input type="text" id="global-search" class="form-control search-input" placeholder="Rechercher dans tous les champs...">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <select id="client-filter" class="form-control filter-select">
                            <option value="">Tous les clients</option>
                            @foreach($recentClients as $client)
                                <option value="{{ $client }}">{{ $client }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select id="ofid-filter" class="form-control filter-select">
                            <option value="">Tous les OFID</option>
                            @foreach($recentOfids as $ofid)
                                <option value="{{ $ofid }}">{{ $ofid }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="button" id="clear-filters" class="btn btn-minimal btn-sm">
                            <i class="fa fa-times me-1"></i>Effacer filtres
                        </button>
                    </div>
                </div>
            </div>

            <!-- Search Results Info -->
            <div class="search-results-info" id="search-results-info" style="display: none;">
                <span id="search-results-text"></span>
            </div>


            <!-- Data Table -->
            <div class="table-section">
                <table id="fabrication-table" class="table table-hover">
                    <thead>
                        <tr>
                            <th>OFID</th>
                            <th>Sale Order ID</th>
                            <th>Lot JUS</th>
                            <th>Client</th>
                            <th class="text-center">PF Qty</th>
                            <th class="text-center">SET Qty</th>
                            <th class="text-center">Tester Qty</th>
                            <th>Commentaire</th>
                            <th>Créé par</th>
                            <th>Modifié par</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data will be loaded via AJAX -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="{{ URL::asset('assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.bootstrap4.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/datatable/js/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/datatable/js/jszip.min.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/datatable/js/pdfmake.min.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/datatable/js/vfs_fonts.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/datatable/js/buttons.html5.min.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/datatable/js/buttons.print.min.js') }}"></script>

<script>
var table;

$(document).ready(function() {
    // Initialize DataTable with server-side processing
    table = $('#fabrication-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('fabrication.data') }}",
            type: 'GET',
            data: function(d) {
                // Add custom search parameters
                d.global_search = $('#global-search').val();
                d.client_filter = $('#client-filter').val();
                d.ofid_filter = $('#ofid-filter').val();
            }
        },
        responsive: true,
        language: {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/French.json",
            "processing": "Traitement en cours...",
            "loadingRecords": "Chargement...",
            "emptyTable": "Aucune donnée disponible",
            "zeroRecords": "Aucun enregistrement correspondant trouvé"
        },
        dom: 'Brtip',
        pageLength: 25,
        order: [[0, 'desc']],
        columnDefs: [
            {
                targets: [4, 5, 6], // PF Qty, SET Qty, Tester Qty columns (shifted by 1)
                className: 'text-center'
            },
            {
                targets: [7], // Comment column (shifted by 1)
                orderable: false
            },
            {
                targets: [8, 9], // Created by, Updated by columns (shifted by 1)
                className: 'text-center'
            }
        ],
        buttons: [
            {
                extend: 'excel',
                text: '<i class="fa fa-file-excel-o me-1"></i>Excel',
                className: 'btn btn-success btn-sm',
                title: 'Rapport de Fabrication',
                filename: function() {
                    return 'rapport_fabrication_' + new Date().toISOString().slice(0,19).replace(/:/g, '-');
                },
                exportOptions: {
                    columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9], // All columns
                    format: {
                        body: function(data, row, column, node) {
                            // Remove HTML tags and badges for clean export
                            return data.replace(/<[^>]*>/g, '').replace(/\s+/g, ' ').trim();
                        }
                    }
                }
            },
            {
                extend: 'pdf',
                text: '<i class="fa fa-file-pdf-o me-1"></i>PDF',
                className: 'btn btn-danger btn-sm',
                title: 'Rapport de Fabrication',
                filename: function() {
                    return 'rapport_fabrication_' + new Date().toISOString().slice(0,19).replace(/:/g, '-');
                },
                exportOptions: {
                    columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9], // All columns
                    format: {
                        body: function(data, row, column, node) {
                            // Remove HTML tags and badges for clean export
                            return data.replace(/<[^>]*>/g, '').replace(/\s+/g, ' ').trim();
                        }
                    }
                },
                customize: function(doc) {
                    doc.content[1].table.widths = ['8%', '10%', '8%', '12%', '8%', '8%', '8%', '20%', '9%', '9%'];
                    doc.styles.tableHeader.fontSize = 8;
                    doc.styles.tableBody.fontSize = 7;
                    doc.pageOrientation = 'landscape';
                }
            },
            {
                extend: 'print',
                text: '<i class="fa fa-print me-1"></i>Imprimer',
                className: 'btn btn-info btn-sm',
                title: 'Rapport de Fabrication',
                exportOptions: {
                    columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9], // All columns
                    format: {
                        body: function(data, row, column, node) {
                            // Remove HTML tags and badges for clean export
                            return data.replace(/<[^>]*>/g, '').replace(/\s+/g, ' ').trim();
                        }
                    }
                }
            }
        ],
        columns: [
            { 
                data: 'OFID',
                render: function(data, type, row) {
                    return '<span class="badge bg-primary">' + data + '</span>';
                }
            },
            { 
                data: 'saleOrderId',
                render: function(data, type, row) {
                    return data && data !== '-' ? '<span class="badge bg-info">' + data + '</span>' : '<span class="text-muted">-</span>';
                }
            },
            { 
                data: 'Lot_Jus',
                render: function(data, type, row) {
                    return data || '-';
                }
            },
            { 
                data: 'client_designation',
                render: function(data, type, row) {
                    return data && data !== '-' ? data : '<span class="text-muted">-</span>';
                }
            },
            { 
                data: 'Pf_Qty',
                render: function(data, type, row) {
                    return '<span class="badge bg-light text-dark">' + (data || 0) + '</span>';
                }
            },
            { 
                data: 'Set_qty',
                render: function(data, type, row) {
                    return '<span class="badge bg-light text-dark">' + (data || 0) + '</span>';
                }
            },
            { 
                data: 'Tester_qty',
                render: function(data, type, row) {
                    return '<span class="badge bg-light text-dark">' + (data || 0) + '</span>';
                }
            },
            { 
                data: 'Comment_chaine',
                render: function(data, type, row) {
                    if (data && data !== '-') {
                        return '<span class="text-truncate d-inline-block" style="max-width: 200px;" title="' + data + '">' + data + '</span>';
                    }
                    return '<span class="text-muted">-</span>';
                }
            },
            { 
                data: 'created_by',
                render: function(data, type, row) {
                    return data && data !== '-' ? '<span class="badge bg-success">' + data + '</span>' : '<span class="text-muted">-</span>';
                }
            },
            { 
                data: 'updated_by',
                render: function(data, type, row) {
                    return data && data !== '-' ? '<span class="badge bg-warning text-dark">' + data + '</span>' : '<span class="text-muted">-</span>';
                }
            }
        ],
        drawCallback: function() {
            // Remove DataTables default styling to keep minimal look
            $('.dataTables_wrapper .dataTables_length').addClass('mb-3');
            $('.dataTables_wrapper .dataTables_filter').addClass('mb-3');
            
            // Update search results info
            updateSearchResultsInfo();
        }
    });

    // Global search functionality with debounce
    var searchTimeout;
    $('#global-search').on('keyup', function() {
        clearTimeout(searchTimeout);
        var searchValue = this.value;
        searchTimeout = setTimeout(function() {
            table.ajax.reload();
        }, 500); // 500ms delay
    });

    // Client filter functionality
    $('#client-filter').on('change', function() {
        table.ajax.reload();
    });

    // OFID filter functionality
    $('#ofid-filter').on('change', function() {
        table.ajax.reload();
    });

    // Clear all filters
    $('#clear-filters').on('click', function() {
        $('#global-search').val('');
        $('#client-filter').val('');
        $('#ofid-filter').val('');
        table.ajax.reload();
    });
});

// Update search results info
function updateSearchResultsInfo() {
    var info = table.page.info();
    var searchValue = $('#global-search').val();
    var clientFilter = $('#client-filter').val();
    var ofidFilter = $('#ofid-filter').val();
    
    var hasFilters = searchValue || clientFilter || ofidFilter;
    
    if (hasFilters) {
        var filterText = [];
        if (searchValue) filterText.push('Recherche: "' + searchValue + '"');
        if (clientFilter) filterText.push('Client: ' + clientFilter);
        if (ofidFilter) filterText.push('OFID: ' + ofidFilter);
        
        $('#search-results-text').text(
            'Filtres appliqués: ' + filterText.join(' | ') + 
            ' | ' + info.recordsDisplay + ' résultats affichés sur ' + info.recordsTotal + ' total'
        );
        $('#search-results-info').show();
    } else {
        $('#search-results-info').hide();
    }
}

// Trigger DataTables export buttons from header buttons
$(document).ready(function() {
    $('#export-excel').on('click', function() {
        table.button('.buttons-excel').trigger();
    });
    
    $('#export-pdf').on('click', function() {
        table.button('.buttons-pdf').trigger();
    });
    
    $('#export-print').on('click', function() {
        table.button('.buttons-print').trigger();
    });
});
</script>
@endsection
