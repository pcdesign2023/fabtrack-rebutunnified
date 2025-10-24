@extends('layouts.master')
@section('css')
    <link href="{{ URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('assets/plugins/datatable/css/buttons.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/plugins/datatable/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" />
    <style>
        /* Custom badge colors for completion rates */
        .badge-completion-red {
            background-color: #dc3545;
            color: white;
        }
        .badge-completion-orange {
            background-color: #fd7e14;
            color: white;
        }
        .badge-completion-yellow {
            background-color: #ffc107;
            color: black;
        }
        .badge-completion-green {
            background-color: #28a745;
            color: white;
        }

        /* Status badge colors */
        .badge-realise {
            background-color: #28a745 !important;
            color: white !important;
        }
        .badge-planifie {
            background-color: #007bff !important;
            color: white !important;
        }
        .badge-encours {
            background-color: #ffc107 !important;
            color: black !important;
        }
        .badge-suspendu {
            background-color: #dc3545 !important;
            color: white !important;
        }
        .badge-cloture {
            background-color: #17a2b8 !important;
            color: white !important;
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
    </style>
@endsection
@section('page-header')
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">Reporting commande</h4>
            </div>
        </div>
    </div>
@endsection
@section('content')

        <div class="row row-sm">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header pb-0">

                    </div>
         <div class="card-body">
             Note :(<span class="text-primary font-weight-bold">Déclarée</span> / Plannifiée) </br>
             
             <!-- Status Filters Section -->
             <div class="d-flex justify-content-center mb-4">
                <div class="card shadow-sm" style="min-width: 70%;">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8 mb-2 mb-md-0">
                                <div class="d-flex flex-wrap align-items-center">
                                    <span class="font-weight-bold mr-3">📌 Statut :</span>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input status-checkbox" type="checkbox" value="Planifié" id="statusPlanifie" checked>
                                        <label class="form-check-label" for="statusPlanifie">Planifié</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input status-checkbox" type="checkbox" value="En cours" id="statusEnCours" checked>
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
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Status Filters Section -->

        <div class="table-responsive">
            <table class="table table-bordered" id="comparisonTable">
                <thead>
                <tr>
                    <th>
                        <select id="clientColumnFilter" class="form-control form-control-sm">
                            <option value="">Tous les clients</option>
                        </select>
                    </th>
                    <th>Commande</th>
                    <th>Qté PF</th>
                    <th>Qté Set</th>
                    <th>Qté Tester</th>
                    <th>Taux de réalisation %</th>
                    <th>Status</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($comparisons as $comparison)
                    @php
                        // Total fab_orders quantity
                        $totalFabOrdersQty = ($comparison->fab_orders_Pf_Qty ?? 0) +
                                             ($comparison->fab_orders_Set_qty ?? 0) +
                                             ($comparison->fab_orders_Tester_qty ?? 0);

                        // Total fabrication quantity
                        $totalFabricationQty = ($comparison->fabrication_Pf_Qty ?? 0) +
                                               ($comparison->fabrication_Set_qty ?? 0) +
                                               ($comparison->fabrication_Tester_qty ?? 0);

                        // Calculate completion percentage (avoid division by zero)
                        $totalPercentage = ($totalFabOrdersQty > 0) ?
                            round(($totalFabricationQty / $totalFabOrdersQty) * 100, 2) : 0;

                        // Determine badge class based on percentage ranges
                        if ($totalPercentage == 0) {
                            $badgeClass = 'completion-red';
                        } elseif ($totalPercentage >= 1 && $totalPercentage <= 49) {
                            $badgeClass = 'completion-orange';
                        } elseif ($totalPercentage >= 50 && $totalPercentage <= 99) {
                            $badgeClass = 'completion-yellow';
                        } else {
                            $badgeClass = 'completion-green';
                        }

                        // Determine status badge class
                        $statusBadgeClass = 'secondary';
                        if ($comparison->Statut_of == 'Réalisé') {
                            $statusBadgeClass = 'realise';
                        } elseif ($comparison->Statut_of == 'Planifié') {
                            $statusBadgeClass = 'planifie';
                        } elseif ($comparison->Statut_of == 'En cours') {
                            $statusBadgeClass = 'encours';
                        } elseif ($comparison->Statut_of == 'Suspendu') {
                            $statusBadgeClass = 'suspendu';
                        } elseif ($comparison->Statut_of == 'Cloturé') {
                            $statusBadgeClass = 'cloture';
                        }
                    @endphp
                    <tr>
                        <td>{{ $comparison->client_name }}</td>
                        <td>{{ $comparison->saleOrderId }}</td>
                        <td>
                            <span class="text-primary font-weight-bold">{{ $comparison->fabrication_Pf_Qty ?? 0 }}</span> /
                            {{ $comparison->fab_orders_Pf_Qty ?? 0 }}
                        </td>
                       
                        <td>
                            <span class="text-primary font-weight-bold">{{ $comparison->fabrication_Set_qty ?? 0 }}</span> /
                            {{ $comparison->fab_orders_Set_qty ?? 0 }}
                        </td>
                        <td>
                            <span class="text-primary font-weight-bold">{{ $comparison->fabrication_Tester_qty ?? 0 }}</span> /
                            {{ $comparison->fab_orders_Tester_qty ?? 0 }}
                        </td>
                        <td>
                            <span class="badge badge-{{ $badgeClass }}">{{ $totalPercentage }}%</span>
                        </td>
                        <td>
                            <span class="badge badge-{{ $statusBadgeClass }}">
                                {{ $comparison->Statut_of ?? 'N/A' }}
                            </span>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
                </div>
            </div>
            </div>
        </div>
@endsection
@section('js')
    <!-- jQuery (Required for DataTables) -->
    <script src="{{ URL::asset('assets/plugins/jquery/jquery.min.js') }}"></script>

    <!-- DataTables JS -->
    <script src="{{ URL::asset('assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.bootstrap4.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.responsive.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            var table = $('#comparisonTable').DataTable({
                pageLength: 100,
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json',
                    searchPlaceholder: "Rechercher...",
                    search: "Rechercher:",
                    lengthMenu: "Afficher _MENU_ entrées",
                    info: "Affichage de _START_ à _END_ sur _TOTAL_ entrées",
                    infoEmpty: "Aucune donnée disponible",
                    infoFiltered: "(filtré de _MAX_ entrées au total)",
                    paginate: {
                        first: "Premier",
                        last: "Dernier",
                        next: "Suivant",
                        previous: "Précédent"
                    }
                },
                columnDefs: [{
                    // Target the percentage column (adjust the index if needed)
                    targets: 5,
                    render: function(data, type, row) {
                        if (type === 'display') {
                            // For display, keep the badge HTML
                            return data;
                        }
                        // For sorting/filtering, extract the numeric value
                        return parseFloat(data.replace(/[^\d.]/g, ''));
                    }
                }],
                initComplete: function () {
                    // Client filter initialization
                    let api = this.api();
                    let column = api.column(0);
                    let select = $('#clientColumnFilter');
                    let uniqueClients = [];

                    column.data().each(function (d) {
                        let clientName = $('<div>').html(d).text().trim();
                        if (clientName && !uniqueClients.includes(clientName)) {
                            uniqueClients.push(clientName);
                        }
                    });

                    uniqueClients.sort().forEach(function (client) {
                        select.append(`<option value="${client}">${client}</option>`);
                    });

                    select.on('change', function () {
                        let val = $.fn.dataTable.util.escapeRegex($(this).val());
                        column.search(val ? '^' + val + '$' : '', true, false).draw();
                    });
                    
                    // Status filter functionality
                    $('.status-checkbox').on('change', function() {
                        let selectedStatuses = $('.status-checkbox:checked')
                            .map(function() {
                                return $(this).val();
                            }).get();

                        // If no status is selected, show all rows
                        if (selectedStatuses.length === 0) {
                            table.column(6).search('').draw(); // 6 is the index of the Status column
                        } else {
                            // Create a regex pattern for selected statuses
                            let statusPattern = selectedStatuses.map(function(status) {
                                return status.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&'); // Escape special characters
                            }).join('|');
                            
                            // Apply the filter using regex
                            table.column(6).search(statusPattern, true, false).draw();
                        }
                    });

                    // Trigger initial filter for default checked statuses
                    $('.status-checkbox:checked').trigger('change');

                    // Add color-coded badges for status
                    table.rows().every(function() {
                        let data = this.data();
                        let status = $(data[6]).text().trim(); // Extract text from HTML if present
                        if (status) {
                            let badgeClass = 'secondary'; // Default class
                            
                            switch(status) {
                                case 'Réalisé':
                                    badgeClass = 'realise';
                                    break;
                                case 'Planifié':
                                    badgeClass = 'planifie';
                                    break;
                                case 'En cours':
                                    badgeClass = 'encours';
                                    break;
                                case 'Suspendu':
                                    badgeClass = 'suspendu';
                                    break;
                                case 'Cloturé':
                                    badgeClass = 'cloture';
                                    break;
                            }
                            
                            if (!data[6].includes('badge-' + badgeClass)) {
                                data[6] = `<span class="badge badge-${badgeClass}">${status}</span>`;
                                this.data(data);
                            }
                        }
                    });
                }
            });
            $('.edit-fabrication').on('click', function () {
                // Get data from the clicked button
                var fabricationId = $(this).data('id');
                var ofid = $(this).data('saleOrderId') || 'NAN';
                var lotjus = $(this).data('lotjus') || 'NAN';
                var validdate = $(this).data('validdate') || 'NAN';
                var effectif = $(this).data('effectif') || 'NAN';
                var datefabrication = $(this).data('datefabrication') || 'NAN';
                var pfqty = $(this).data('pfqty') || '0';
                var sfqty = $(this).data('sfqty') || '0';
                var setqty = $(this).data('setqty') || '0';
                var testerqty = $(this).data('testerqty') || '0';
                var comment = $(this).data('comment') || 'NAN';
                console.log(ofid);

                // Pre-fill the form inputs with retrieved data
                $('#editFabricationId').val(fabricationId);
                $('#editOFID').val(saleOrderId);
                $('#editLotJus').val(lotjus);
                $('#editValidDate').val(validdate);
                $('#editEffectifReel').val(effectif);
                $('#editDateFabrication').val(datefabrication);
                $('#editPfQty').val(pfqty);
                $('#editSfQty').val(sfqty);
                $('#editSetQty').val(setqty);
                $('#editTesterQty').val(testerqty);
                $('#editComment').val(comment);

                // Show the modal
                $('#editFabricationModal').modal('show');
            });
        });
    </script>
@endsection
