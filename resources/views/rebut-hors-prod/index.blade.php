@extends('layouts.master')

@section('css')
    <!-- DataTables -->
    <link href="{{ URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('assets/plugins/datatable/css/buttons.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/plugins/datatable/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" />
    <!-- Flatpickr -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .filter-container {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .filter-container .form-control {
            width: 180px;
        }
        .filter-container .form-label {
            margin-bottom: 0;
            font-weight: 600;
            color: #495057;
        }
        .dt-buttons .btn {
            margin-right: 5px;
        }
         table.dataTable thead th {
            font-weight: 800 !important;
            font-size: 10px !important;
            color: #212529 !important;
            background-color: #b4b0b0 !important;
            vertical-align: middle !important;
            padding-top: 10px !important;
            padding-bottom: 10px !important;
            text-transform: uppercase;
            
        }
        .btn-create {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            color: white;
            padding: 8px 16px;
            border-radius: 4px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-create:hover {
            background: linear-gradient(135deg, #218838 0%, #1ea085 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        }
        
        /* Locked row styling */
        .table tbody tr.locked-row {
            background-color: #f8f9fa;
            opacity: 0.8;
        }
        
        .table tbody tr.locked-row td {
            color: #6c757d;
        }
        
        /* Status badge styling */
        .badge {
            font-size: 0.75rem;
            padding: 4px 8px;
            border-radius: 4px;
        }
        
        .badge.bg-success {
            background-color: #28a745 !important;
        }
        
        .badge.bg-danger {
            background-color: #dc3545 !important;
        }
    </style>
@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">Administration</h4>
                <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ Rebuts Hors Production</span>
            </div>
        </div>
        <div class="btn-list">
            <a href="{{ route('rebut-hors-prod.create') }}" class="btn btn-create">
                <i class="fa fa-plus me-2"></i>
                Nouveau Rebut
            </a>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection

@section('content')
    <!-- row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="filter-container">
                        <label for="start-date" class="form-label">Date de début:</label>
                        <input type="text" id="start-date" class="form-control" placeholder="Date de début">
                        <label for="end-date" class="form-label">Date de fin:</label>
                        <input type="text" id="end-date" class="form-control" placeholder="Date de fin">
                        <div class="form-check">
                            <input type="checkbox" id="show-locked" class="form-check-input">
                            <label for="show-locked" class="form-check-label">Afficher les entrées verrouillées</label>
                        </div>
                        <button id="apply-filter" class="btn btn-primary">Appliquer le filtre</button>
                        <button id="reset-filter" class="btn btn-secondary">Réinitialiser</button>
                    </div>
                    
                    <!-- Bulk Actions -->
                    <div class="bulk-actions-container" style="display: none;">
                        <div class="alert alert-info">
                            <strong><span id="selected-count">0</span> entrée(s) sélectionnée(s)</strong>
                            <div class="float-end">
                                <button id="bulk-validate" class="btn btn-success btn-sm me-2">
                                    <i class="fa fa-check me-1"></i>Valider la sélection
                                </button>
                                <button id="bulk-clear" class="btn btn-secondary btn-sm">
                                    <i class="fa fa-times me-1"></i>Annuler
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="rebutsTable" class="table table-bordered table-striped">
                           <thead>
                               <tr>
                                   <th><input type="checkbox" id="select-all" title="Sélectionner tout"></th>
                                   <th>Date de Création</th>
                                   <th>Demandeur</th>
                                   <th>Produit</th>
                                   <th>Composant</th>
                                   <th>Quantité</th>
                                   <th>Défaut</th>
                                   <th>Commentaire</th>
                                   <th>Créé par</th>
                                   <th>Actions</th>
                               </tr>
                           </thead>
                           <tfoot>
                               <tr>
                                   <th colspan="5" style="text-align:right">Total:</th>
                                   <th></th>
                                   <th colspan="4"></th>
                               </tr>
                           </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <!-- DataTables -->
    <script src="{{ URL::asset('assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/buttons.bootstrap4.min.js') }}"></script>
    <!-- DataTables Buttons -->
    <script src="{{ URL::asset('assets/plugins/datatable/js/buttons.html5.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/buttons.print.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/jszip.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/pdfmake.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/vfs_fonts.js') }}"></script>
    <!-- Flatpickr -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/fr.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize Flatpickr date pickers
            const startDatePicker = flatpickr("#start-date", {
                locale: "fr",
                dateFormat: "Y-m-d",
                allowInput: true,
                clearButton: true,
                onChange: function(selectedDates, dateStr, instance) {
                    // Update end date minimum to start date
                    if (selectedDates.length > 0) {
                        endDatePicker.set('minDate', selectedDates[0]);
                    }
                }
            });

            const endDatePicker = flatpickr("#end-date", {
                locale: "fr",
                dateFormat: "Y-m-d",
                allowInput: true,
                clearButton: true,
                onChange: function(selectedDates, dateStr, instance) {
                    // Update start date maximum to end date
                    if (selectedDates.length > 0) {
                        startDatePicker.set('maxDate', selectedDates[0]);
                    }
                }
            });

            // Initialize DataTable
            let table = $('#rebutsTable').DataTable({
                processing: true,
                serverSide: true,
                dom: 'Bfrtip',
                buttons: [
                    {
                        extend: 'copy',
                        text: 'Copier',
                        className: 'btn btn-secondary',
                        action: function(e, dt, button, config) {
                            $.ajax({
                                url: '{{ route("rebut-hors-prod.export-all") }}',
                                method: 'GET',
                                data: {
                                    start_date: $('#start-date').val(),
                                    end_date: $('#end-date').val(),
                                    format: 'copy'
                                },
                                success: function(response) {
                                    const $temp = $("<textarea>");
                                    $("body").append($temp);
                                    $temp.val(response).select();
                                    document.execCommand("copy");
                                    $temp.remove();
                                    toastr.success('Données copiées dans le presse-papiers');
                                }
                            });
                        }
                    },
                    {
                        extend: 'excel',
                        text: 'Excel',
                        className: 'btn btn-success',
                        action: function(e, dt, button, config) {
                            window.location = '{{ route("rebut-hors-prod.export-all") }}?' + $.param({
                                start_date: $('#start-date').val(),
                                end_date: $('#end-date').val(),
                                format: 'excel'
                            });
                        }
                    },
                    {
                        extend: 'print',
                        text: 'Imprimer',
                        className: 'btn btn-primary',
                        action: function(e, dt, button, config) {
                            $.ajax({
                                url: '{{ route("rebut-hors-prod.export-all") }}',
                                method: 'GET',
                                data: {
                                    start_date: $('#start-date').val(),
                                    end_date: $('#end-date').val(),
                                    format: 'print'
                                },
                                success: function(response) {
                                    const printWindow = window.open('', '_blank');
                                    printWindow.document.write(`
                                        <html>
                                            <head>
                                                <title>Rebut Hors Production</title>
                                                <link rel="stylesheet" href="{{ URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}">
                                                <style>
                                                    body { font-size: 10pt; }
                                                    table { width: 100%; border-collapse: collapse; }
                                                    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                                                    th { background-color: #f5f5f5; }
                                                </style>
                                            </head>
                                            <body>
                                                <h1>Rebut Hors Production</h1>
                                                ${response}
                                            </body>
                                        </html>
                                    `);
                                    printWindow.document.close();
                                    printWindow.focus();
                                    printWindow.print();
                                    printWindow.close();
                                }
                            });
                        }
                    }
                ],
                ajax: {
                    url: '{{ route("rebut-hors-prod.data") }}',
                    data: function(d) {
                        d.start_date = $('#start-date').val();
                        d.end_date = $('#end-date').val();
                        return d;
                    }
                },
                columns: [
                    { 
                        data: 'checkbox',
                        name: 'checkbox',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    },
                    { 
                        data: 'created_at',
                        name: 'created_at'
                    },
                    { 
                        data: 'demandeur',
                        name: 'demandeur'
                    },
                    { 
                        data: 'Produit',
                        name: 'Produit'
                    },
                    { 
                        data: 'composant',
                        name: 'composant'
                    },
                    { 
                        data: 'qty',
                        name: 'qty'
                    },
                    { 
                        data: 'defaut',
                        name: 'defaut'
                    },
                    { 
                        data: 'comment',
                        name: 'comment'
                    },
                    { 
                        data: 'created_by',
                        name: 'created_by'
                    },
                    { 
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    }
                ],
                order: [[0, 'desc']],
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.10.21/i18n/French.json",
                    buttons: {
                        copy: 'Copier',
                        excel: 'Excel',
                        print: 'Imprimer'
                    }
                },
                footerCallback: function(row, data, start, end, display) {
                    var api = this.api();

                    // Remove the formatting to get integer data for summation
                    var intVal = function(i) {
                        return typeof i === 'string' ? 
                            i.replace(/[\$,]/g, '') * 1 :
                            typeof i === 'number' ? i : 0;
                    };

                    // Total over this page
                    pageTotal = api
                        .column(5, { page: 'current' })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    // Update footer with only the page total
                    $(api.column(5).footer()).html(pageTotal);
                },
                drawCallback: function(settings) {
                    // Apply visual indicators for locked rows and hide them by default
                    var api = this.api();
                    var showLocked = $('#show-locked').is(':checked');
                    
                    api.rows().every(function() {
                        var data = this.data();
                        var row = this.node();
                        
                        // Check if the row has a disabled edit button (locked entry)
                        var editButton = $(row).find('button[title="Verrouillé"]');
                        var deleteButton = $(row).find('button[title="Supprimer"]');
                        
                        // If there's a disabled edit button and no delete button, it's locked
                        if (editButton.length > 0 && deleteButton.length === 0) {
                            $(row).addClass('locked-row');
                            
                            // Hide locked rows by default unless toggle is checked
                            if (!showLocked) {
                                $(row).hide();
                            }
                        }
                    });
                }
            });

            // Apply filter button click handler
            $('#apply-filter').on('click', function() {
                table.ajax.reload();
            });

            // Reset filter button click handler
            $('#reset-filter').on('click', function() {
                startDatePicker.clear();
                endDatePicker.clear();
                table.ajax.reload();
            });

            // Bulk actions functionality
            let selectedIds = [];

            // Select all checkbox
            $('#select-all').on('change', function() {
                const isChecked = $(this).is(':checked');
                $('.row-checkbox').prop('checked', isChecked);
                updateBulkActions();
            });

            // Individual checkbox change
            $(document).on('change', '.row-checkbox', function() {
                updateBulkActions();
            });

            // Update bulk actions visibility and count
            function updateBulkActions() {
                const checkedBoxes = $('.row-checkbox:checked');
                const count = checkedBoxes.length;
                
                if (count > 0) {
                    $('.bulk-actions-container').show();
                    $('#selected-count').text(count);
                } else {
                    $('.bulk-actions-container').hide();
                }
                
                // Update select all checkbox state
                const totalCheckboxes = $('.row-checkbox').length;
                if (count === 0) {
                    $('#select-all').prop('indeterminate', false).prop('checked', false);
                } else if (count === totalCheckboxes) {
                    $('#select-all').prop('indeterminate', false).prop('checked', true);
                } else {
                    $('#select-all').prop('indeterminate', true);
                }
            }

            // Bulk validate button
            $('#bulk-validate').on('click', function() {
                const checkedBoxes = $('.row-checkbox:checked');
                const ids = checkedBoxes.map(function() {
                    return $(this).val();
                }).get();

                if (ids.length === 0) {
                    alert('Veuillez sélectionner au moins une entrée.');
                    return;
                }

                if (confirm(`Êtes-vous sûr de vouloir valider ${ids.length} entrée(s) ?`)) {
                    // Disable button and show loading
                    $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i>Validation en cours...');
                    
                    // Send bulk validation request
                    $.ajax({
                        url: '{{ route("rebut-hors-prod.bulk-validate") }}',
                        method: 'POST',
                        data: {
                            ids: ids,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                alert(`Validation réussie: ${response.validated} entrée(s) validée(s).`);
                                table.ajax.reload();
                                $('.bulk-actions-container').hide();
                                $('.row-checkbox').prop('checked', false);
                                $('#select-all').prop('checked', false);
                            } else {
                                alert('Erreur lors de la validation: ' + (response.message || 'Erreur inconnue'));
                            }
                        },
                        error: function(xhr) {
                            alert('Erreur lors de la validation: ' + (xhr.responseJSON?.message || 'Erreur de communication'));
                        },
                        complete: function() {
                            $('#bulk-validate').prop('disabled', false).html('<i class="fa fa-check me-1"></i>Valider la sélection');
                        }
                    });
                }
            });

            // Clear selection button
            $('#bulk-clear').on('click', function() {
                $('.row-checkbox').prop('checked', false);
                $('#select-all').prop('checked', false);
                $('.bulk-actions-container').hide();
            });

            // Toggle locked rows visibility
            $('#show-locked').on('change', function() {
                const showLocked = $(this).is(':checked');
                const table = $('#rebutsTable').DataTable();
                
                // Reload the table to apply the new visibility settings
                table.ajax.reload();
            });
        });
    </script>
@endsection