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
    </style>
@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">Qualité</h4>
                <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ Détails de Conformité</span>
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
                        <label for="start-date" class="form-label">Date de début:</label>
                        <input type="text" id="start-date" class="form-control" placeholder="Date de début">
                        <label for="end-date" class="form-label">Date de fin:</label>
                        <input type="text" id="end-date" class="form-control" placeholder="Date de fin">
                        <button id="apply-filter" class="btn btn-primary">Appliquer le filtre</button>
                        <button id="reset-filter" class="btn btn-secondary">Réinitialiser</button>
                    </div>
                    <div class="table-responsive">
                        <table id="conformityTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>N° OF</th>
                                    <th>Commande</th>
                                    <th>Produit</th>
                                    <th>Composant</th>
                                    <th>Reference</th>
                                    <th>Quantité NC</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th colspan="5" style="text-align:right">Total:</th>
                                    <th></th>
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
            let table = $('#conformityTable').DataTable({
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
                                url: '{{ route("conformity-details.export-all") }}',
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
                            window.location = '{{ route("conformity-details.export-all") }}?' + $.param({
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
                                url: '{{ route("conformity-details.export-all") }}',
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
                                                <title>Détails de Conformité</title>
                                                <link rel="stylesheet" href="{{ URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}">
                                                <style>
                                                    body { font-size: 10pt; }
                                                    table { width: 100%; border-collapse: collapse; }
                                                    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                                                    th { background-color: #f5f5f5; }
                                                </style>
                                            </head>
                                            <body>
                                                <h1>Détails de Conformité</h1>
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
                    url: '{{ route("conformity-details.data") }}',
                    data: function(d) {
                        d.start_date = $('#start-date').val();
                        d.end_date = $('#end-date').val();
                        return d;
                    }
                },
                columns: [
                    { 
                        data: 'OFID',
                        name: 'fab_orders.OFID'
                    },
                    { 
                        data: 'commande',
                        name: 'fab_orders.saleOrderId'
                    },
                    { 
                        data: 'produit',
                        name: 'products.product_name'
                    },
                    { 
                        data: 'composant',
                        name: 'products.component_name'
                    },
                    { 
                        data: 'reference',
                        name: 'products.component_code'
                    },
                    { 
                        data: 'Qty_NC',
                        name: 'conformity_details.Qty_NC'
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
        });
    </script>
@endsection 