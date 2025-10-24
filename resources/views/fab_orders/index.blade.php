@extends('layouts.master')
@section('css')
    <!-- Internal Data table css -->
    <link href="{{ URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('assets/plugins/datatable/css/buttons.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/plugins/datatable/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" />
    
    <style>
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
        .editable-cell .form-control:focus {
            background-color: #e9f7ef !important;
            
            box-shadow: 0 0 0 0.1rem #28a74533;
        }
        .editable-cell .input-group-append.save-indicator {
            transition: opacity 0.2s;
            opacity: 1;
        }
        .editable-cell .input-group-append.d-none {
            opacity: 0;
        }
    </style>
@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">ORDRES DE FABRICATION</h4>

            </div>
        </div>
        <div class="d-flex my-xl-auto right-content">
            <a href="{{ route('fab_orders.create') }}" class="btn btn-success btn-sm">
                <i class="mdi mdi-plus"></i> Nouveau OF
            </a>
            <a href="#" class="btn btn-info btn-sm ml-2" data-toggle="modal" data-target="#importExcelModal">
    <i class="mdi mdi-file-excel"></i> Import Excel
</a>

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
                    @if (session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            @if (session('import_details'))
                                <br><small>Détails: {{ session('import_details.imported') }} importés sur {{ session('import_details.total_rows') }} lignes</small>
                            @endif
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                        </div>
                    @endif

                    @if (session('import_errors'))
                        <div class="alert alert-warning">
                            <h6><i class="fas fa-exclamation-triangle"></i> Erreurs d'import détectées:</h6>
                            <ul class="mb-0">
                                @foreach (session('import_errors') as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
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
                </div>
                <div class="card-body">
                <div class="mb-3 text-center">

    <div class="d-flex justify-content-center mb-4">
        <div class="card shadow-sm" style="min-width: 70%;">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <!-- ✅ Status Filters -->
                    <div class="col-md-8 mb-2 mb-md-0">
                        <div class="d-flex flex-wrap align-items-center">
                            <span class="font-weight-bold mr-3">📌 Statut :</span>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input status-checkbox" type="checkbox" value="Planifié" id="statusPlanifie">
                                <label class="form-check-label" for="statusPlanifie">Planifié</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input status-checkbox" type="checkbox" value="En cours" id="statusEnCours">
                                <label class="form-check-label" for="statusEnCours">En cours</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input status-checkbox" type="checkbox" value="Réalisé" id="statusRealise">
                                <label class="form-check-label" for="statusRealise">Réalisé</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input status-checkbox" type="checkbox" value="Suspendu" id="statusSuspendu">
                                <label class="form-check-label" for="statusSuspendu">Suspendu</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input status-checkbox" type="checkbox" value="Cloturé" id="statusCloture">
                                <label class="form-check-label" for="statusCloture">Cloturé</label>
                            </div>
                        </div>
                    </div>

                    <!-- ✅ Chef de Chaine Filter (inline) -->
                    <div class="col-md-4 d-flex align-items-center justify-content-end">
                        <label for="userFilter" class="font-weight-bold mb-0 mr-2">👤 Chef de Chaine :</label>
                        <select id="userFilter" class="form-control form-control-sm w-auto">
                            <option value="">Tous</option>
                            @foreach ($chaines as $chaine)
                                @if ($chaine->chef)
                                    <option value="{{ $chaine->Num_chaine }}">{{ $chaine->chef->name }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                </div>
            </div>
        </div>
    </div>


    <div class="table-responsive">

                        <table class="table text-md-nowrap" id="fabOrdersTable">
                            <thead>
                            <tr>
                                <th>
                                    <select id="clientColumnFilter" class="form-control form-control-sm">
                                        <option value="">Tous les clients</option>
                                    </select>
                                </th>                       
                                <th style="width:10px !important;">Commande</th>
                                <th>OF</th>
                                <th>Produit</th>
                                <th>Chaine</th>
                                <th>Orderprod</th>
                                <th>Date de planification</th>
                                <th>PF Qte</th>
                                <!--<th>SF Qte</th>-->
                                <th>Tester Qte</th>
                                <th>SET Qte</th>
                                <th>Total Qte</th>

                                <th>Statut</th>
                                <th>Action</th>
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
        <!-- Import Excel Modal -->
<div class="modal fade" id="importExcelModal" tabindex="-1" role="dialog" aria-labelledby="importExcelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form action="{{ route('fab_orders.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-info text-white d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="modal-title mb-0" id="importExcelModalLabel">Importer les OF depuis un fichier Excel</h5>
                        <h6>
                            <a href="{{ asset('templates/template_of_import.xlsx') }}" class="text-light" download>
                                📄 Télécharger le modèle Excel
                            </a>
                        </h6>
                    </div>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="form-group">
                        <label for="excel_file" class="font-weight-bold">Fichier Excel</label>
                        <div class="custom-file">
                            <input type="file" name="excel_file" class="custom-file-input" id="excel_file" accept=".xls,.xlsx" required>
                            <label class="custom-file-label" for="excel_file">Choisir un fichier...</label>
                        </div>
                        <small class="form-text text-muted mt-1">Formats acceptés : .xls, .xlsx</small>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">📤 Importer</button>
                </div>
            </div>
        </form>
    </div>
</div>


    </div>
    <!-- Redesigned Fabrication History Modal -->
    <div class="modal fade" id="historyModal" tabindex="-1" aria-labelledby="historyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content shadow-lg rounded">
                <!-- Modal Header -->
                <div class="modal-header  text-bg-dark">
                    <h5 class="modal-title font-weight-bold">📜 Historique de Fabrication Ref: <span id="modalOFID" class="text-warning"></span></h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body">
                    <!-- Totals Section with Stylish Cards -->
                    <div class="row text-center mb-4">
                        <div class="col-md-3">
                            <div class="card border-primary">
                                <div class="card-body">
                                    <h6 class="text-uppercase font-weight-bold">PF</h6>
                                    <span id="PF" class="badge badge-primary" style="font-size: 0.8rem !important;">0.00</span> <bold>/</bold>
                                    <span id="pfqtyfab" class="success" style="font-size: 0.8rem !important;">0.00</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-success">
                                <div class="card-body">
                                    <h6 class="text-uppercase font-weight-bold">SF</h6>
                                    <span id="SF" class="badge badge-success" style="font-size: 0.8rem !important;">0.00</span><bold>/</bold>
                                    <span id="sfqtyfab" class="success" style="font-weight: 900;font-size: 0.8rem !important;">0.00</span>

                                </div>
                            </div>

                        </div>
                        <div class="col-md-3">
                            <div class="card border-danger">
                                <div class="card-body">
                                    <h6 class="text-uppercase font-weight-bold">SET</h6>
                                    <span id="SET" class="badge badge-danger" style="font-size: 0.8rem !important;">0.00</span><bold>/</bold>
                                    <span id="setqtyfab" class="success" style="font-weight: 900;font-size: 0.8rem !important;">0.00</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-warning">
                                <div class="card-body">
                                    <h6 class="text-uppercase font-weight-bold">TESTER</h6>
                                    <span id="TESTER" class="badge badge-warning" style="font-size: 0.8rem !important;">0.00</span><bold>/</bold>
                                    <span id="testerqtyfab" class="success" style="font-weight: 900;font-size: 0.8rem !important;">0.00</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- History Table with Sticky Header & Hover Effect -->
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table id="history-table" class="table table-bordered table-hover">
                            <thead class="bg-dark text-white sticky-top">
                            <tr>
                                <th>OFID</th>
                                <th>LOT JUS</th>
                                <th>VALID DATE</th>
                                <th>EFFECTIF REEL</th>
                                <th>FABRICATION DATE</th>
                                <th>PF QTY</th>
                                <th>SF QTY</th>
                                <th>SET QTY</th>
                                <th>TESTER QTY</th>
                                <th>COMMENT</th>
                                <th>spent</th>
                            </tr>
                            </thead>
                            <tbody id="history-table-body" class="table-striped">
                            <tr>
                                <td colspan="10" class="text-center">Loading...</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Modal Footer -->
                <div class="modal-footer bg-light">
                    <button class="btn btn-secondary" data-dismiss="modal"> Fermer</button>
                </div>
            </div>
        </div>
    </div>
    {{-- BOM Modal --}}
    <div class="modal fade" id="bomModal" tabindex="-1" role="dialog" aria-labelledby="bomModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="bomModalLabel">BOM Materials</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <img id="product-image" src="" alt="Product Image" class="img-fluid" style="max-height: 200px;">
                    </div>
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th>Composant</th>
                            <th>Reference</th>
                            <th>Quantité</th>
                        </tr>
                        </thead>
                        <tbody id="bomTableBody">
                        <tr>
                            <td colspan="3" class="text-center">No data available</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- Toast Notification -->
    <div aria-live="polite" aria-atomic="true" style="position: fixed; top: 1rem; right: 1rem; min-width: 250px; z-index: 9999;">
        <div id="toastNotification" class="toast" data-delay="2500" style="min-width: 250px;">
            <div class="toast-header">
                <strong class="mr-auto" id="toastTitle">Notification</strong>
                <button type="button" class="ml-2 mb-1 close" data-dismiss="toast" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="toast-body" id="toastBody">
                <!-- Message will be injected here -->
            </div>
        </div>
    </div>
@endsection

@section('js')
    <!-- Internal Data tables -->
    <script src="{{ URL::asset('assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.bootstrap4.js') }}"></script>
    <script src="https://cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json"></script>
    <script>
        // Helper functions
        function getSelectedStatuses() {
            return $('.status-checkbox:checked').map(function() {
                return $(this).val();
            }).get().join(',');
        }

        function getBadgeClass(status) {
            switch(status) {
                case 'Cloturé': return 'info';
                case 'Planifié': return 'primary';
                case 'En cours': return 'warning';
                case 'Suspendu': return 'danger';
                default: return 'secondary';
            }
        }

        function getChaineOptions(selectedChaineId) {
            var options = '';
            @foreach ($chaines as $chaine)
                options += '<option value="{{ $chaine->id }}"' + ({{ $chaine->id }} == selectedChaineId ? ' selected' : '') + '>{{ $chaine->Num_chaine }}</option>';
            @endforeach
            return options;
        }

        $(document).ready(function () {
            // Debug: Log table header columns to confirm index
            console.log($('#fabOrdersTable thead th').map(function(i, th) { return i + ': ' + $(th).text().trim(); }).get());

            var table =  $('#fabOrdersTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('fab_orders.data') }}",
                    type: 'GET',
                    data: function(d) {
                        // Add custom filter parameters
                        d.status_filter = getSelectedStatuses();
                        d.chaine_filter = $('#userFilter').val();
                        d.client_filter = $('#clientColumnFilter').val();
                    }
                },
                pageLength: 50,
                "language": {
                    "url": "https://cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json"
                },
                "columns": [
                    { data: 'client' },
                    { data: 'saleOrderId' },
                    { data: 'OFID' },
                    { data: 'product_name' },
                    { data: 'chaineID' },
                    { data: 'Orderprod' },
                    { data: 'date_fabrication' },
                    { data: 'Pf_Qty' },
                    { data: 'Tester_qty' },
                    { data: 'Set_qty' },
                    { data: 'total_qty' },
                    { data: 'Statut_of' },
                    { data: 'actions' }
                ],
                "columnDefs": [
                    {
                        targets: 3, // Product column
                        render: function (data, type, row, meta) {
                            if (type === 'display') {
                                return '<a href="#" class="view-bom-btn" data-id="' + row.product_ref + '" data-name="' + row.product_name + '">' + 
                                       row.product_name + '</a><br><span class="badge badge-success">' + row.product_ref + '</span>';
                            }
                            return row.product_name;
                        }
                    },
                    {
                        targets: 4, // Chaine column
                        render: function (data, type, row, meta) {
                            if (type === 'display') {
                                return '<div class="input-group input-group-sm">' +
                                       '<select class="form-control border-0 bg-light edit-chaine" data-id="' + row.actions + '" style="min-width: 80px;">' +
                                       getChaineOptions(row.chaineID) +
                                       '</select>' +
                                       '<div class="input-group-append d-none save-indicator">' +
                                       '<span class="input-group-text p-0 bg-transparent border-0"><i class="mdi mdi-check text-success"></i></span>' +
                                       '</div></div>';
                            }
                            return data;
                        }
                    },
                    {
                        targets: 5, // Orderprod column
                        render: function (data, type, row, meta) {
                            if (type === 'display') {
                                return '<div class="input-group input-group-sm">' +
                                       '<input type="number" class="form-control border-0 bg-light edit-orderprod" data-id="' + row.actions + '" value="' + (row.Orderprod || '') + '" style="width: 70px;">' +
                                       '<div class="input-group-append d-none save-indicator">' +
                                       '<span class="input-group-text p-0 bg-transparent border-0"><i class="mdi mdi-check text-success"></i></span>' +
                                       '</div></div>';
                            }
                            return data;
                        }
                    },
                    {
                        targets: 10, // Total Qty column
                        render: function (data, type, row, meta) {
                            if (type === 'display') {
                                return '<span class="total-qte">' + row.total_qty + '</span>';
                            }
                            return row.total_qty;
                        }
                    },
                    {
                        targets: 11, // Statut column
                        render: function (data, type, row, meta) {
                            if (type === 'display') {
                                var badgeClass = getBadgeClass(row.Statut_of);
                                return '<span class="badge badge-' + badgeClass + '" data-status="' + row.Statut_of + '">' + 
                                       row.Statut_of + '</span><span class="d-none dt-status-text">' + row.Statut_of + '</span>';
                            }
                            return row.Statut_of;
                        }
                    },
                    {
                        targets: 12, // Actions column
                        render: function (data, type, row, meta) {
                            if (type === 'display') {
                                return '<a href="/fab_orders/' + row.actions + '/edit" class="btn btn-sm btn-primary"><i class="mdi mdi-pencil"></i></a> ' +
                                       '<form action="/fab_orders/' + row.actions + '" method="POST" style="display:inline-block;">' +
                                       '<input type="hidden" name="_token" value="{{ csrf_token() }}">' +
                                       '<input type="hidden" name="_method" value="DELETE">' +
                                       '<button type="submit" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure?\')"><i class="mdi mdi-delete"></i></button>' +
                                       '</form> ' +
                                       '<button class="btn btn-info btn-sm view-history" data-ofid="' + row.OFID + '" ' +
                                       'data-pfqtyfab="' + row.Pf_Qty + '" data-sfqtyfab="0" data-testerqtyfab="' + row.Tester_qty + '" ' +
                                       'data-setqtyfab="' + row.Set_qty + '" data-toggle="modal" data-target="#historyModal">' +
                                       '<i class="mdi mdi-history"></i></button>';
                            }
                            return '';
                        }
                    }
                ],
                initComplete: function() {
                    // Load unique clients for the dropdown
                    loadClientOptions();
                }
            });
            // Status filter buttons (multiple toggle logic)
            $(document).on('change', '.status-checkbox', function () {
                table.ajax.reload();
            });

            // Chaine filter
            $('#userFilter').on('change', function () {
                table.ajax.reload();
            });

            // Client filter
            $('#clientColumnFilter').on('change', function () {
                table.ajax.reload();
            });

            // Total quantities are now calculated server-side
        });

        // Function to load unique clients for the dropdown
        function loadClientOptions() {
            $.ajax({
                url: "{{ route('fab_orders.clients') }}",
                type: 'GET',
                success: function(response) {
                    let select = $('#clientColumnFilter');
                    
                    console.log('Loading client options, got', response.length, 'clients');
                    console.log('Found unique clients:', response);
                    
                    // Clear existing options except the first one
                    select.find('option:not(:first)').remove();
                    
                    // Add unique clients to dropdown
                    response.forEach(function(client) {
                        select.append(`<option value="${client}">${client}</option>`);
                    });
                },
                error: function(xhr, status, error) {
                    console.log('Error loading client options:', xhr, status, error);
                }
            });
        }

    </script>
    <script>
        $(document).ready(function() {
            $(document).on('click', '.view-bom-btn', function() {
                const productId = $(this).data('id');
                const productName = $(this).data('name');

                // Set Modal Title
                $('#bomModalLabel').text(`BOM Materials for ${productName}`);

                // Clear existing BOM table
                $('#bomTableBody').html('<tr><td colspan="3" class="text-center">Loading...</td></tr>');

                // Fetch BOM via AJAX
                $.ajax({
                    url: "{{ route('products.bom') }}",
                    type: "GET",
                    data: { ref_id: productId },
                    success: function(response) {
                        if (response.length > 0) {
                            let rows = '';
                            if (response.length > 0 && response[0].image_url) {
                                const fullImageUrl = `https://pcdesign-staging-new-19171724.dev.odoo.com${response[0].image_url}`;
                                $('#product-image').attr('src', fullImageUrl).show();
                            }
                            response.forEach(material => {
                                rows += `
                                <tr>
                                    <td>${material.component_name ?? 'N/A'}</td>
                                    <td>${material.component_code ?? 'N/A'}</td>
                                    <td>${material.Quantity ?? 'N/A'}</td>
                                </tr>`;
                            });
                            $('#bomTableBody').html(rows);
                        } else {
                            $('#bomTableBody').html('<tr><td colspan="3" class="text-center">No materials found</td></tr>');
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#bomTableBody').html('<tr><td colspan="3" class="text-center text-danger">Failed to load BOM</td></tr>');
                    }
                });

                // Show Modal
                $('#bomModal').modal('show');
            });
            $(document).on('click', '.view-history', function () {
                var ofid = $(this).data('ofid');
                var pfqtyfab = $(this).data('pfqtyfab');
                var sfqtyfab = $(this).data('sfqtyfab');
                var testerqtyfab = $(this).data('testerqtyfab');
                var setqtyfab = $(this).data('setqtyfab');
                $('#modalOFID').text(ofid);
                $('#pfqtyfab').text(pfqtyfab);
                $('#sfqtyfab').text(sfqtyfab);
                $('#testerqtyfab').text(testerqtyfab);
                $('#setqtyfab').text(setqtyfab);
                $('#history-table-body').html('<tr><td colspan="10">Loading...</td></tr>');

                $.ajax({
                    url: '/fabrication/history/' + btoa(ofid), // Base64 encode OFID
                    method: 'GET',

                    success: function (response) {
                        var tableBody = $('#history-table-body');
                        tableBody.empty();

                        if (response.length > 0) {
                            var totalPfQty = 0; // Initialize total for Pf_Qty
                            var totalSfQty = 0; // Initialize total for Sf_Qty
                            var totalSetQty = 0; // Initialize total for Set_qty
                            var totalTesterQty = 0; // Initialize total for Tester_qty
                            response.forEach(function (record) {
                                // Calculate totals for each quantity
                                totalPfQty += record.Pf_Qty ? parseFloat(record.Pf_Qty) : 0;
                                totalSfQty += record.Sf_Qty ? parseFloat(record.Sf_Qty) : 0;
                                totalSetQty += record.Set_qty ? parseFloat(record.Set_qty) : 0;
                                totalTesterQty += record.Tester_qty ? parseFloat(record.Tester_qty) : 0;
                                var start = new Date(record.date_fabrication);
                                var end = new Date(record.End_Fab_date);


                                // Calculate the difference in milliseconds
                                var diffMs = end - start;

                                // Convert milliseconds to hours
                                var totalMinutes = Math.floor(diffMs / (1000 * 60));
                                // Extract hours and minutes
                                var hours = Math.floor(totalMinutes / 60); // Get full hours
                                var minutes = totalMinutes % 60; // Get remaining minutes

                                tableBody.append(`
                                <tr>
                                    <td>${record.OFID ?? 'NAN'}</td>
                                    <td>${record.Lot_Jus ?? 'NAN'}</td>
                                    <td>${record.Valid_date ?? 'NAN'}</td>
                                    <td>${record.effectif_Reel ?? 'NAN'}</td>
                                    <td>${record.date_fabrication ? new Intl.DateTimeFormat('fr-FR', {
                                    day: 'numeric',
                                    month: 'short',
                                    year: 'numeric',
                                    hour: 'numeric',
                                    minute: 'numeric',
                                    hour12: false
                                }).format(new Date(record.date_fabrication)).replace(',', '') : 'NAN'}</td>
                                    <td>${record.Pf_Qty ?? 'NAN'}</td>
                                    <td>${record.Sf_Qty ?? 'NAN'}</td>
                                    <td>${record.Set_qty ?? 'NAN'}</td>
                                    <td>${record.Tester_qty ?? 'NAN'}</td>
                                    <td>${record.Comment_chaine ?? 'NAN'}</td>
                                    <td>${hours}h ${minutes}m</td>
                                </tr>
                            `);
                            });

                            // Append the totals to their respective spans
                            $('#PF').text(totalPfQty.toFixed(0)); // Total Pf_Qty
                            $('#SF').text(totalSfQty.toFixed(0)); // Total Sf_Qty
                            $('#SET').text(totalSetQty.toFixed(0)); // Total Set_qty
                            $('#TESTER').text(totalTesterQty.toFixed(0)); // Total Tester_qty
                        } else {
                            tableBody.append('<tr><td colspan="10">No history found for this order.</td></tr>');
                            // Reset all totals to 0 if no data is found
                            $('#PF').text('0.00');
                            $('#SF').text('0.00');
                            $('#SET').text('0.00');
                            $('#TESTER').text('0.00');
                        }
                    },
                    error: function () {
                        $('#history-table-body').html('<tr><td colspan="10">Error loading history.</td></tr>');
                        // Reset all totals to 0 on error
                        $('#PF').text('0.00');
                        $('#SF').text('0.00');
                        $('#SET').text('0.00');
                        $('#TESTER').text('0.00');
                    }
                });
            });
        });
    </script>
    
    <script>
        function showToast(message, isSuccess = true) {
            $('#toastTitle').text(isSuccess ? 'Succès' : 'Erreur');
            $('#toastBody').text(message);
            $('#toastNotification').removeClass('bg-danger bg-success');
            $('#toastNotification').addClass(isSuccess ? 'bg-success' : 'bg-danger');
            $('#toastNotification').toast('show');
        }

        $(document).on('change', '.edit-chaine', function() {
            let fabOrderId = $(this).data('id');
            let chaineID = $(this).val();
            $.ajax({
                url: '/fab_orders/' + fabOrderId + '/update-field',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    field: 'chaineID',
                    value: chaineID
                },
                success: function(response) {
                    showToast('Chaine mise à jour avec succès.', true);
                },
                error: function() {
                    showToast('Erreur lors de la mise à jour de la chaine.', false);
                }
            });
        });

        $(document).on('change', '.edit-orderprod', function() {
            let fabOrderId = $(this).data('id');
            let orderprod = $(this).val();
            $.ajax({
                url: '/fab_orders/' + fabOrderId + '/update-field',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    field: 'Orderprod',
                    value: orderprod
                },
                success: function(response) {
                    showToast('Orderprod mis à jour avec succès.', true);
                },
                error: function() {
                    showToast('Erreur lors de la mise à jour de Orderprod.', false);
                }
            });
        });
    </script>
    <script>
        // Show check icon on value change, hide after save
        $(document).on('change', '.edit-chaine, .edit-orderprod', function() {
            var $inputGroup = $(this).closest('.input-group');
            var $indicator = $inputGroup.find('.save-indicator');
            $indicator.removeClass('d-none');
            setTimeout(function() { $indicator.addClass('d-none'); }, 1200);
        });

        // File upload handling for import modal
        $(document).ready(function() {
            // Update file input label when file is selected
            $('#excel_file').on('change', function() {
                var fileName = $(this).val().split('\\').pop();
                $(this).next('.custom-file-label').html(fileName || 'Choisir un fichier...');
            });

            // Show loading state during import
            $('#importExcelModal form').on('submit', function() {
                var submitBtn = $(this).find('button[type="submit"]');
                submitBtn.prop('disabled', true);
                submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Import en cours...');
            });
        });
    </script>
@endsection

