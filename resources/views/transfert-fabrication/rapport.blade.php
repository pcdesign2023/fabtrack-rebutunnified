@extends('layouts.master')

@section('css')
    <!-- Internal Data table css -->
    <link href="{{ URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('assets/plugins/datatable/css/buttons.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/plugins/datatable/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" />
    
    <style>
        .filter-container {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .filter-section {
            margin-bottom: 15px;
        }
        
        .filter-section:last-child {
            margin-bottom: 0;
        }
        
        .filter-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
            display: block;
        }
        
        .filter-row {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .checkbox-group {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        
        .form-check {
            margin-bottom: 0;
        }
        
        .form-check-input {
            margin-top: 0.25rem;
        }
        
        .form-check-label {
            font-weight: 500;
            color: #495057;
        }
        
        .date-input-group {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .date-input-group .form-control {
            width: 180px;
        }
        
        .search-input {
            flex: 1;
            min-width: 200px;
        }
        
        .btn-clear-filters {
            background-color: #6c757d;
            border-color: #6c757d;
            color: white;
        }
        
        .btn-clear-filters:hover {
            background-color: #5a6268;
            border-color: #545b62;
            color: white;
        }
        
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .stat-card.primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .stat-card.success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }
        
        .stat-card.warning {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .stat-card.info {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #495057;
        }
        
        .badge-mouvement {
            font-size: 0.75rem;
            padding: 0.375rem 0.75rem;
        }
        
        .badge-A-M {
            background-color: #28a745;
            color: white;
        }
        
        .badge-M-A {
            background-color: #dc3545;
            color: white;
        }
        
        .badge-statut {
            font-size: 0.75rem;
            padding: 0.375rem 0.75rem;
        }
        
        .badge-pending {
            background-color: #ffc107;
            color: #212529;
        }
        
        .badge-completed {
            background-color: #28a745;
            color: white;
        }
        
        .badge-cancelled {
            background-color: #dc3545;
            color: white;
        }
    </style>
@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">Rapport Fabrication</h4>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection

@section('content')
    <!-- row opened -->
    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="card-title">📊 Rapport des Transferts de Fabrication</h3>
                            <p class="card-text">Analyse et suivi des mouvements de fabrication</p>
                        </div>
                        <div>
                            <button type="button" class="btn btn-info btn-sm me-2" id="processDataBtn">
                                <i class="fas fa-cogs"></i> Traiter les Données
                            </button>
                            <button type="button" class="btn btn-success btn-sm" id="exportProcessedBtn" disabled>
                                <i class="fas fa-file-excel"></i> Exporter Groupé
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    
                    <!-- Statistics Cards -->
                    <div class="stats-cards">
                        <div class="stat-card primary">
                            <div class="stat-number" id="total-transferts">0</div>
                            <div class="stat-label">Total Transferts</div>
                        </div>
                        <div class="stat-card success">
                            <div class="stat-number" id="total-a-m">0</div>
                            <div class="stat-label">A→M</div>
                        </div>
                        <div class="stat-card warning">
                            <div class="stat-number" id="total-m-a">0</div>
                            <div class="stat-label">M→A</div>
                        </div>
                        <div class="stat-card info">
                            <div class="stat-number" id="total-quantity">0</div>
                            <div class="stat-label">Total Quantité</div>
                        </div>
                    </div>

                    <!-- Filters -->
                    <div class="filter-container">
                        <div class="filter-section">
                            <label class="filter-label">🔍 Recherche globale</label>
                            <div class="filter-row">
                                <input type="text" id="globalSearch" class="form-control search-input" placeholder="Rechercher par client, produit, commande...">
                                <button type="button" class="btn btn-clear-filters" onclick="clearFilters()">
                                    <i class="fas fa-times"></i> Effacer
                                </button>
                            </div>
                        </div>
                        
                        <div class="filter-section">
                            <label class="filter-label">📋 Filtres par mouvement</label>
                            <div class="filter-row">
                                <div class="checkbox-group">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="A->M" id="filterAM">
                                        <label class="form-check-label" for="filterAM">
                                            A→M (Atelier vers Magasin)
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="M->A" id="filterMA">
                                        <label class="form-check-label" for="filterMA">
                                            M→A (Magasin vers Atelier)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="filter-section">
                            <label class="filter-label">📅 Filtre par date</label>
                            <div class="filter-row">
                                <div class="date-input-group">
                                    <input type="date" id="dateFilter" class="form-control" style="width: 180px;">
                                    <button type="button" class="btn btn-primary btn-sm" onclick="applyDateFilter()">
                                        <i class="fas fa-filter"></i> Appliquer
                                    </button>
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="clearDateFilter()">
                                        <i class="fas fa-times"></i> Effacer
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Data Table -->
                    <div class="table-responsive">
                        <table class="table text-md-nowrap" id="rapportTable">
                             <thead>
                                 <tr>
                                     <th>ID</th>
                                     <th>Commande</th>
                                     <th>Client</th>
                                     <th>Produit</th>
                                     <th>Quantité Boîtes</th>
                                     <th>Unité/Boîte</th>
                                     <th>Quantité Unités</th>
                                     <th>Total Quantité</th>
                                     <th>N° Palette</th>
                                     <th>Mouvement</th>
                                     <th>Statut</th>
                                     <th>Commentaire</th>
                                     <th>Date</th>
                                 </tr>
                             </thead>
                            <tbody>
                                @foreach($transferts as $transfert)
                                <tr>
                                    <td>{{ $transfert->id }}</td>
                                    <td>{{ $transfert->Num_comm }}</td>
                                    <td>{{ $transfert->client }}</td>
                                    <td>{{ $transfert->product }}</td>
                                    <td>{{ $transfert->Qty_Box }}</td>
                                    <td>{{ $transfert->unit_perbox ?? 'N/A' }}</td>
                                    <td>{{ $transfert->qty_unit }}</td>
                                    <td>{{ $transfert->total_qty ?? ($transfert->Qty_Box * $transfert->qty_unit) }}</td>
                                    <td>{{ $transfert->Num_pal }}</td>
                                    <td>
                                        <span class="badge badge-mouvement {{ $transfert->mouvement === 'A->M' ? 'badge-A-M' : 'badge-M-A' }}">
                                            {{ $transfert->mouvement }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-statut badge-{{ strtolower($transfert->statut) }}">
                                            {{ $transfert->statut }}
                                        </span>
                                    </td>
                                    <td>{{ $transfert->comment ?? 'N/A' }}</td>
                                    <td>{{ $transfert->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- row closed -->

    <!-- Processed Data Modal -->
    <div class="modal fade" id="processedDataModal" tabindex="-1" role="dialog" aria-labelledby="processedDataModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="processedDataModalLabel">📊 Données Traitées et Groupées</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <strong>Logique de Groupement:</strong> Les données sont groupées par Client, Produit et Commande. 
                        Les colonnes "N° Palette" et "Commentaire" sont exclues. 
                        Les quantités sont additionnées pour chaque groupe.
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">Statistiques</h6>
                                    <p class="mb-1"><strong>Enregistrements originaux:</strong> <span id="originalCount">-</span></p>
                                    <p class="mb-0"><strong>Groupes créés:</strong> <span id="groupedCount">-</span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h6 class="card-title">Réduction</h6>
                                    <p class="mb-0"><strong>Compression:</strong> <span id="compressionRatio">-</span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h6 class="card-title">Période</h6>
                                    <p class="mb-1"><strong>Filtre:</strong> <span id="dateFilterInfo">-</span></p>
                                    <p class="mb-0"><strong>Plage:</strong> <span id="dateRangeInfo">-</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="processedDataTable">
                            <thead class="bg-primary text-white">
                                <tr>
                                    <th>Commande</th>
                                    <th>Client</th>
                                    <th>Produit</th>
                                    <th>Quantité Boîtes</th>
                                    <th>Unité/Boîte</th>
                                    <th>Quantité Unités</th>
                                    <th>Total Quantité</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody id="processedDataBody">
                                <!-- Data will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-success" id="exportFromModal">
                        <i class="fas fa-file-excel"></i> Exporter Excel
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <!-- Internal Data tables -->
    <script src="{{ URL::asset('assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.bootstrap4.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/jszip.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/pdfmake.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/vfs_fonts.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/buttons.html5.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/buttons.print.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/buttons.colVis.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/responsive.bootstrap4.min.js') }}"></script>
    
    <script>
        $(document).ready(function() {
            // Initialize DataTable
            var table = $('#rapportTable').DataTable({
                responsive: true,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json'
                },
                dom: 'Bfrtip',
                buttons: [
                    {
                        extend: 'excel',
                        text: '<i class="fas fa-file-excel"></i> Excel',
                        className: 'btn btn-success btn-sm'
                    },
                    {
                        extend: 'pdf',
                        text: '<i class="fas fa-file-pdf"></i> PDF',
                        className: 'btn btn-danger btn-sm'
                    },
                    {
                        extend: 'print',
                        text: '<i class="fas fa-print"></i> Imprimer',
                        className: 'btn btn-info btn-sm'
                    }
                ],
                pageLength: 25,
                 order: [[12, 'desc']], // Sort by date descending (last column)
                 columnDefs: [
                     { targets: [0], width: '60px' }, // ID
                     { targets: [1], width: '100px' }, // Commande
                     { targets: [2], width: '120px' }, // Client
                     { targets: [3], width: '150px' }, // Produit
                     { targets: [4, 5, 6, 7], width: '100px', className: 'text-center' }, // Quantities
                     { targets: [8], width: '80px', className: 'text-center' }, // N° Palette
                     { targets: [9, 10], width: '100px', className: 'text-center' }, // Mouvement, Statut
                     { targets: [11], width: '200px' }, // Commentaire
                     { targets: [12], width: '120px', className: 'text-center' } // Date
                 ]
            });

             // Calculate and update statistics
             function updateStatistics() {
                 var totalTransferts = table.rows().count();
                 var totalAM = table.column(9).data().filter(function(value) {
                     return value.includes('A->M');
                 }).length;
                 var totalMA = table.column(9).data().filter(function(value) {
                     return value.includes('M->A');
                 }).length;
                 
                 var totalQuantity = 0;
                 table.column(7).data().each(function(value) {
                     var qty = parseInt(value) || 0;
                     totalQuantity += qty;
                 });

                 $('#total-transferts').text(totalTransferts);
                 $('#total-a-m').text(totalAM);
                 $('#total-m-a').text(totalMA);
                 $('#total-quantity').text(totalQuantity.toLocaleString());
             }

            // Initial statistics calculation
            updateStatistics();

            // Global search functionality
            $('#globalSearch').on('keyup', function() {
                table.search(this.value).draw();
                updateStatistics();
            });

             // Movement filter functionality
             $('#filterAM, #filterMA').on('change', function() {
                 var selectedFilters = [];
                 
                 if ($('#filterAM').is(':checked')) {
                     selectedFilters.push('A->M');
                 }
                 if ($('#filterMA').is(':checked')) {
                     selectedFilters.push('M->A');
                 }

                 if (selectedFilters.length === 0) {
                     // Show all if no filters selected
                     table.column(9).search('').draw();
                 } else {
                     // Create regex pattern for selected movements
                     var regex = selectedFilters.join('|');
                     table.column(9).search(regex, true, false).draw();
                 }
                 
                 updateStatistics();
             });

            // Date filter functionality
            window.applyDateFilter = function() {
                var selectedDate = $('#dateFilter').val();

                if (selectedDate) {
                    // Remove any existing date filters first
                    $.fn.dataTable.ext.search = $.fn.dataTable.ext.search.filter(function(fn) {
                        return fn.toString().indexOf('dateMatch') === -1;
                    });
                    
                     $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                         var dateStr = data[12]; // Date column (last column)
                         
                         // Extract date from the formatted string (d/m/Y H:i format)
                         var dateMatch = dateStr.match(/(\d{2})\/(\d{2})\/(\d{4})/);
                         if (!dateMatch) return true;
                         
                         var rowDate = new Date(dateMatch[3], dateMatch[2] - 1, dateMatch[1]);
                         var filterDate = new Date(selectedDate);

                         // Compare only the date part (ignore time)
                         return rowDate.toDateString() === filterDate.toDateString();
                     });
                } else {
                    // Remove date filter
                    $.fn.dataTable.ext.search = $.fn.dataTable.ext.search.filter(function(fn) {
                        return fn.toString().indexOf('dateMatch') === -1;
                    });
                }

                table.draw();
                updateStatistics();
            };

            // Clear date filter functionality
            window.clearDateFilter = function() {
                $('#dateFilter').val('');
                applyDateFilter();
            };

            // Clear all filters
            window.clearFilters = function() {
                $('#globalSearch').val('');
                $('#filterAM').prop('checked', false);
                $('#filterMA').prop('checked', false);
                $('#dateFilter').val('');
                
                // Clear DataTable filters
                table.search('').columns().search('').draw();
                
                // Remove date filter function
                $.fn.dataTable.ext.search = [];
                
                updateStatistics();
            };

            // Update statistics when table redraws
            table.on('draw', function() {
                updateStatistics();
            });

            // Process data functionality
            $('#processDataBtn').on('click', function() {
                $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Traitement...');
                
                // Get current date filter value
                var dateFilter = $('#dateFilter').val();
                
                $.ajax({
                    url: '{{ route("transfert-fabrication.process-excel") }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        date_filter: dateFilter
                    },
                    success: function(response) {
                        if (response.success) {
                            // Update statistics
                            $('#originalCount').text(response.original_records);
                            $('#groupedCount').text(response.total_groups);
                            
                            // Calculate compression ratio
                            var compression = ((response.original_records - response.total_groups) / response.original_records * 100).toFixed(1);
                            $('#compressionRatio').text(compression + '%');
                            
                            // Update date information
                            if (response.date_filter) {
                                var filterDate = new Date(response.date_filter);
                                $('#dateFilterInfo').text(filterDate.toLocaleDateString('fr-FR'));
                                $('#dateRangeInfo').text('Date spécifique');
                            } else if (response.date_range) {
                                $('#dateFilterInfo').text('Toutes les dates');
                                $('#dateRangeInfo').text(response.date_range.min_date + ' - ' + response.date_range.max_date);
                            } else {
                                $('#dateFilterInfo').text('Toutes les dates');
                                $('#dateRangeInfo').text('Non disponible');
                            }
                            
                            // Populate table
                            var tbody = $('#processedDataBody');
                            tbody.empty();
                            
                            response.data.forEach(function(item) {
                                var row = '<tr>' +
                                    '<td>' + item.Commande + '</td>' +
                                    '<td>' + item.Client + '</td>' +
                                    '<td>' + item.Produit + '</td>' +
                                    '<td class="text-center">' + item['Quantité Boîtes'] + '</td>' +
                                    '<td class="text-center">' + item['Unité/Boîte'] + '</td>' +
                                    '<td class="text-center">' + item['Quantité Unités'] + '</td>' +
                                    '<td class="text-center"><strong>' + item['Total Quantité'] + '</strong></td>' +
                                    '<td class="text-center">' + item.Date + '</td>' +
                                    '</tr>';
                                tbody.append(row);
                            });
                            
                            // Show modal
                            $('#processedDataModal').modal('show');
                            
                            // Enable export button
                            $('#exportProcessedBtn').prop('disabled', false);
                        } else {
                            alert('Erreur: ' + response.error);
                        }
                    },
                    error: function(xhr) {
                        console.error('Error:', xhr);
                        alert('Erreur lors du traitement des données');
                    },
                    complete: function() {
                        $('#processDataBtn').prop('disabled', false).html('<i class="fas fa-cogs"></i> Traiter les Données');
                    }
                });
            });

            // Export processed data
            $('#exportProcessedBtn, #exportFromModal').on('click', function() {
                var dateFilter = $('#dateFilter').val();
                var url = '{{ route("transfert-fabrication.export-processed-excel") }}';
                if (dateFilter) {
                    url += '?date_filter=' + encodeURIComponent(dateFilter);
                }
                window.location.href = url;
            });
        });
    </script>
@endsection
