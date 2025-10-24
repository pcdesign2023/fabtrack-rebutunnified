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
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .filter-container .form-label {
            margin-bottom: 5px;
            font-weight: 600;
            color: #495057;
            font-size: 0.9rem;
        }
        .filter-container .form-control {
            font-size: 0.9rem;
        }
        .filter-container .btn-group .btn {
            font-size: 0.9rem;
            padding: 6px 12px;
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
        
        .badge.bg-info {
            background-color: #17a2b8 !important;
        }
        
        .badge.bg-warning {
            background-color: #ffc107 !important;
            color: #212529 !important;
        }
    </style>
@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">Administration</h4>
                <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ Rebuts Unifiés</span>
            </div>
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
                        <div class="row align-items-center">
                            <div class="col-md-2">
                                <label for="start-date" class="form-label">Date de début:</label>
                                <input type="text" id="start-date" class="form-control" placeholder="Date de début">
                            </div>
                            <div class="col-md-2">
                                <label for="end-date" class="form-label">Date de fin:</label>
                                <input type="text" id="end-date" class="form-control" placeholder="Date de fin">
                            </div>
                            <div class="col-md-2">
                                <label for="rebut-type" class="form-label">Type:</label>
                                <select id="rebut-type" class="form-control">
                                    <option value="">Tous les types</option>
                                    <option value="laquage">Rebut Laquage</option>
                                    <option value="hors_prod">Rebut Hors Production</option>
                                    <option value="serigraphie">Rebut Sérigraphie</option>
                                    <option value="conformity">Détail Conformité</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="page-length" class="form-label">Lignes par page:</label>
                                <select id="page-length" class="form-control">
                                    <option value="10">10</option>
                                    <option value="25" selected>25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                    <option value="-1">Toutes</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <div class="form-check mt-4">
                                    <input type="checkbox" id="show-locked" class="form-check-input">
                                    <label for="show-locked" class="form-check-label">Afficher les entrées verrouillées</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="btn-group mt-4">
                                    <button id="apply-filter" class="btn btn-primary">Appliquer</button>
                                    <button id="reset-filter" class="btn btn-secondary">Reset</button>
                                </div>
                            </div>
                        </div>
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
                        <table id="unifiedRebutTable" class="table table-bordered table-striped">
                           <thead>
                               <tr>
                                   <th><input type="checkbox" id="select-all" title="Sélectionner tout"></th>
                                   <th>Type</th>
                                   <th>Date</th>
                                   <th>OFID</th>
                                   <th>Quantité</th>
                                   <th>Composant</th>
                                   <th>Défaut</th>
                                   <th>Commentaire</th>
                                   <th>Statut</th>
                                   <th>Actions</th>
                               </tr>
                           </thead>
                           <tfoot>
                               <tr>
                                   <th colspan="4" style="text-align:right">Total:</th>
                                   <th></th>
                                   <th colspan="5"></th>
                               </tr>
                           </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- row closed -->
@endsection

@section('js')
    <!-- DataTables JS -->
    <script src="{{ URL::asset('assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/buttons.html5.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/buttons.print.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/jszip.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/pdfmake.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/vfs_fonts.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/fr.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize Flatpickr
            const startDatePicker = flatpickr("#start-date", {
                dateFormat: "Y-m-d",
                locale: "fr",
                placeholder: "Date de début"
            });

            const endDatePicker = flatpickr("#end-date", {
                dateFormat: "Y-m-d",
                locale: "fr",
                placeholder: "Date de fin"
            });

            // Initialize DataTable
            let table = $('#unifiedRebutTable').DataTable({
                processing: true,
                serverSide: true,
                dom: 'Bfrtip',
                pageLength: 25, // Default page length
                buttons: [
                    {
                        extend: 'copy',
                        text: 'Copier',
                        className: 'btn btn-sm btn-secondary',
                        action: function(e, dt, button, config) {
                            $.ajax({
                                url: '{{ route("unified-rebut.export-all") }}',
                                method: 'GET',
                                data: {
                                    format: 'copy',
                                    start_date: $('#start-date').val(),
                                    end_date: $('#end-date').val(),
                                    rebut_type: $('#rebut-type').val()
                                },
                                success: function(response) {
                                    navigator.clipboard.writeText(response);
                                    alert('Données copiées dans le presse-papiers');
                                }
                            });
                        }
                    },
                    {
                        extend: 'excel',
                        text: 'Excel',
                        className: 'btn btn-sm btn-success',
                        action: function(e, dt, button, config) {
                            window.location.href = '{{ route("unified-rebut.export-all") }}?format=excel&start_date=' + $('#start-date').val() + '&end_date=' + $('#end-date').val() + '&rebut_type=' + $('#rebut-type').val();
                        }
                    },
                    {
                        extend: 'print',
                        text: 'Imprimer',
                        className: 'btn btn-sm btn-info',
                        action: function(e, dt, button, config) {
                            window.open('{{ route("unified-rebut.export-all") }}?format=print&start_date=' + $('#start-date').val() + '&end_date=' + $('#end-date').val() + '&rebut_type=' + $('#rebut-type').val());
                        }
                    }
                ],
                ajax: {
                    url: '{{ route("unified-rebut.data") }}',
                    data: function(d) {
                        d.start_date = $('#start-date').val();
                        d.end_date = $('#end-date').val();
                        d.rebut_type = $('#rebut-type').val();
                        d.show_locked = $('#show-locked').is(':checked');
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
                        data: 'rebut_type',
                        name: 'rebut_type',
                        render: function(data, type, row) {
                            const labels = {
                                'laquage': '<span class="badge bg-info">Rebut Laquage</span>',
                                'hors_prod': '<span class="badge bg-success">Rebut Hors Production</span>',
                                'serigraphie': '<span class="badge bg-warning">Rebut Sérigraphie</span>',
                                'conformity': '<span class="badge bg-primary">Détail Conformité</span>'
                            };
                            return labels[data] || data;
                        }
                    },
                    { 
                        data: 'date_display',
                        name: 'date_display'
                    },
                    { 
                        data: 'OFID',
                        name: 'OFID',
                        render: function(data) {
                            return data || 'N/A';
                        }
                    },
                    { 
                        data: 'quantity',
                        name: 'quantity'
                    },
                    { 
                        data: 'component',
                        name: 'component'
                    },
                    { 
                        data: 'defect',
                        name: 'defect'
                    },
                    { 
                        data: 'comment',
                        name: 'comment'
                    },
                    { 
                        data: 'status',
                        name: 'status',
                        render: function(data, type, row) {
                            if (data === true) {
                                return '<span class="badge bg-success">Déverrouillé</span>';
                            } else if (data === false) {
                                return '<span class="badge bg-danger">Verrouillé</span>';
                            } else {
                                return '<span class="badge bg-secondary">N/A</span>';
                            }
                        }
                    },
                    { 
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    }
                ],
                order: [[2, 'desc']], // Order by date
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
                    var intVal = function(i) {
                        return typeof i === 'string' ? 
                            i.replace(/[\$,]/g, '') * 1 :
                            typeof i === 'number' ? i : 0;
                    };
                    pageTotal = api
                        .column(4, { page: 'current' })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);
                    $(api.column(4).footer()).html(pageTotal);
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
                $('#rebut-type').val('');
                $('#show-locked').prop('checked', false);
                $('#page-length').val('25');
                table.page.len(25).draw();
                table.ajax.reload();
            });

            // Page length change handler
            $('#page-length').on('change', function() {
                const pageLength = parseInt($(this).val());
                if (pageLength === -1) {
                    table.page.len(-1).draw();
                } else {
                    table.page.len(pageLength).draw();
                }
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
                        url: '{{ route("unified-rebut.bulk-validate") }}',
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

            // Individual validate button
            $(document).on('click', '.validate-single', function() {
                const id = $(this).data('id');
                const type = $(this).data('type');
                const button = $(this);

                if (confirm('Êtes-vous sûr de vouloir valider cette entrée ?')) {
                    // Disable button and show loading
                    button.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');
                    
                    $.ajax({
                        url: '{{ route("unified-rebut.validate-single") }}',
                        method: 'POST',
                        data: {
                            id: id,
                            type: type,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                alert('Entrée validée avec succès.');
                                table.ajax.reload();
                            } else {
                                alert('Erreur: ' + (response.message || 'Erreur inconnue'));
                            }
                        },
                        error: function(xhr) {
                            alert('Erreur lors de la validation: ' + (xhr.responseJSON?.message || 'Erreur de communication'));
                        },
                        complete: function() {
                            button.prop('disabled', false).html('<i class="fa fa-check"></i>');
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
                const table = $('#unifiedRebutTable').DataTable();
                
                // Reload the table to apply the new visibility settings
                table.ajax.reload();
            });
        });
    </script>
@endsection
