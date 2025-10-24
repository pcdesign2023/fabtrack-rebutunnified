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
        .badge-status-realise {
            background-color: #28a745;
            color: white;
        }
        .badge-status-planifie {
            background-color: #007bff;
            color: white;
        }
        .badge-status-encours {
            background-color: #ffc107;
            color: black;
        }
        .badge-status-suspendu {
            background-color: #dc3545;
            color: white;
        }
        .badge-status-cloture {
            background-color: #17a2b8;
            color: white;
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
                <h4 class="content-title mb-0 my-auto">Reporting de Fabrication</h4>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header pb-0"></div>
                <div class="card-body">
                    @if(isset($error))
                        <div class="alert alert-danger">
                            {{ $error }}
                        </div>
                    @endif
                    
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
                    </div>
                                 Note :(<span class="text-primary font-weight-bold">Déclarée</span> / Plannifiée) </br>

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
                                    <th>N° OF</th>
                                    <th>QTÉ PF </th>
                                    <th>QTÉ SET </th>
                                    <th>QTÉ TESTEUR</th>
                                    <th>Temps de fabrication</th>
                                    <th>TAUX DE RÉALISATION %</th>
                                    <th>STATUS</th>
                                    <th>CLÔTURE</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($comparisons as $comparison)
                                    @php
                                        $totalFabOrdersQty = ($comparison->fab_orders_Pf_Qty ?? 0) + 
                                                             ($comparison->fab_orders_Set_qty ?? 0) + 
                                                             ($comparison->fab_orders_Tester_qty ?? 0);

                                        $totalFabricationQty = ($comparison->fabrication_Pf_Qty ?? 0) + 
                                                               ($comparison->fabrication_Set_qty ?? 0) + 
                                                               ($comparison->fabrication_Tester_qty ?? 0);

                                        $calc = $totalFabricationQty / ($totalFabOrdersQty ?: 1); 
                                        $totalPercentage = round($calc * 100, 2);

                                        // Calculate total fabrication time
                                        $totalFabTime = 0;
                                        if (isset($comparison->fabrications)) {
                                            foreach ($comparison->fabrications as $fab) {
                                                if ($fab->date_fabrication && $fab->End_Fab_date) {
                                                    $start = new DateTime($fab->date_fabrication);
                                                    $end = new DateTime($fab->End_Fab_date);
                                                    $diff = $end->diff($start);
                                                    $totalFabTime += ($diff->h * 60) + $diff->i; // Convert to minutes
                                                }
                                            }
                                        }
                                        $fabHours = floor($totalFabTime / 60);
                                        $fabMinutes = $totalFabTime % 60;
                                        $fabTimeDisplay = $totalFabTime > 0 ? "{$fabHours}h {$fabMinutes}min" : "-";

                                      
                                        // Color logic for percentage
                                        if ($totalPercentage >= 100) {
                                            $completionClass = 'green';      // Green for 100% or more
                                        } elseif ($totalPercentage >= 50) {
                                            $completionClass = 'yellow';     // Yellow for 50-99%
                                        } elseif ($totalPercentage > 0) {
                                            $completionClass = 'orange';     // Orange for 1-49%
                                        } else {
                                            $completionClass = 'red';        // Red for 0%
                                        }
                                    @endphp
                                    <tr>
                                        <td>{{ $comparison->client_name ?? 'N/A' }}</td>
                                        <td>{{ $comparison->saleOrderId ?? 'N/A' }}</td>
                                        <td>{{ $comparison->OFID ?? 'N/A' }}</td>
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
                                        <td>{{ $fabTimeDisplay }}</td>
                                        <td>
                                            <span class="badge badge-completion-{{ $completionClass }}">{{ $totalPercentage }}%</span>
                                        </td>
                                        <td>
                                            @php
                                                $statusClass = 'secondary';
                                                switch($comparison->statut_of) {
                                                    case 'Réalisé':
                                                        $statusClass = 'status-realise';
                                                        break;
                                                    case 'Planifié':
                                                        $statusClass = 'status-planifie';
                                                        break;
                                                    case 'En cours':
                                                        $statusClass = 'status-encours';
                                                        break;
                                                    case 'Suspendu':
                                                        $statusClass = 'status-suspendu';
                                                        break;
                                                    case 'Cloturé':
                                                        $statusClass = 'status-cloture';
                                                        break;
                                                }
                                            @endphp
                                            <span class="badge badge-{{ $statusClass }}">
                                                {{ $comparison->statut_of ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td>
                                            @if ($comparison->statut_of === 'Cloturé')
                                                <span class="badge badge-info">✓ Clôturé</span>
                                            @else
                                                <button type="button"
                                                        class="btn btn-sm btn-info update-status-btn"
                                                        data-ofid="{{ urlencode($comparison->OFID) }}"
                                                        onclick="updateToClotureStatus('{{ urlencode($comparison->OFID) }}')">
                                                    Clôturer
                                                </button>
                                            @endif
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center">Aucune donnée disponible</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ URL::asset('assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/jszip.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/pdfmake.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/vfs_fonts.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/buttons.html5.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/buttons.print.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/buttons.colVis.min.js') }}"></script>

    <script>
        $(document).ready(function () {
            // Add CSRF token to all AJAX requests
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var table = $('#comparisonTable').DataTable({
                responsive: true,
                pageLength: 100,
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.10.21/i18n/French.json"
                },
                
                initComplete: function () {
                    let api = this.api();
                    let column = api.column(0); // Column index for Client
                    let select = $('#clientColumnFilter');
                    let uniqueClients = [];

                    // Get unique values
                    column.data().each(function (d) {
                        let clientName = $('<div>').html(d).text().trim();
                        if (clientName && !uniqueClients.includes(clientName)) {
                            uniqueClients.push(clientName);
                        }
                    });

                    uniqueClients.sort().forEach(function (client) {
                        select.append(`<option value="${client}">${client}</option>`);
                    });

                    // On select change, filter column
                    select.on('change', function () {
                        let val = $.fn.dataTable.util.escapeRegex($(this).val());
                        column.search(val ? '^' + val + '$' : '', true, false).draw();
                    });
                }
            });

            // Clear any existing search functions
            $.fn.dataTable.ext.search = [];

            // Add custom filtering function
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                let selectedStatuses = $('.status-checkbox:checked').map(function() {
                    return $(this).val();
                }).get();

                // If no checkboxes are selected, show all rows
                if (selectedStatuses.length === 0) {
                    return true;
                }

                // Get the status text from the status column (index 8)
                let statusHtml = data[8];
                let tempDiv = document.createElement('div');
                tempDiv.innerHTML = statusHtml;
                let status = tempDiv.textContent.trim();

                // Check if any selected status matches
                return selectedStatuses.some(function(selectedStatus) {
                    return status === selectedStatus;
                });
            });

            // Handle checkbox changes
            $('.status-checkbox').on('change', function() {
                table.draw();
            });

            // Initialize tooltips if you're using them
            $('[data-toggle="tooltip"]').tooltip();

            // Function to update status to Cloturé
            window.updateToClotureStatus = function(ofid) {
                if (confirm('Êtes-vous sûr de vouloir clôturer cet OF ?')) {
                    $.ajax({
                        url: '/fabrication/updateToCloture/' + encodeURIComponent(ofid),
                        method: 'POST',
                        success: function(response) {
                            if (response.success) {
                                // Find the button's row
                                const $button = $(`button[data-ofid="${ofid}"]`);
                                const $row = $button.closest('tr');
                                
                                // Update the status cell
                                const $statusCell = $row.find('td:nth-last-child(2)');
                                $statusCell.html('<span class="badge badge-status-cloture">Cloturé</span>');
                                
                                // Update the action cell
                                const $actionCell = $row.find('td:last-child');
                                $actionCell.html('<span class="badge badge-info">✓ Clôturé</span>');

                                // Show success message using toastr
                                toastr.success('OF clôturé avec succès');

                                // Update DataTable's data
                                const table = $('#comparisonTable').DataTable();
                                const rowData = table.row($row).data();
                                rowData[8] = '<span class="badge badge-status-cloture">Cloturé</span>'; // Status column
                                rowData[9] = '<span class="badge badge-info">✓ Clôturé</span>'; // Action column
                                table.row($row).data(rowData).draw(false);
                            } else {
                                toastr.error(response.message || 'Une erreur est survenue lors de la clôture.');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Error:', error);
                            // Show more specific error message if available
                            let errorMessage = 'Une erreur est survenue lors de la clôture.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }
                            toastr.error(errorMessage);
                        }
                    });
                }
            };

            // Initialize Toastr options
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "showDuration": "300",
                "hideDuration": "1000",
                "timeOut": "5000",
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            };
        });
    </script>
@endsection
