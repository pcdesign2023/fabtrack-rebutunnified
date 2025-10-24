@extends('layouts.master')

@section('css')
<link href="{{ URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
  <style>
.table thead th {
            font-weight: 800 !important;     /* gras fort */
            font-size: 10px !important;      /* plus grand */
            color: #212529 !important;       /* texte foncé */
            background-color: #b4b0b0 !important; /* gris clair optionnel */
            vertical-align: middle !important;
            padding-top: 10px !important;
            padding-bottom: 10px !important;
            text-transform: uppercase;       /* optionnel : tout en majuscules */
        }

    </style>
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <h4 class="content-title mb-0 my-auto">Suivi de la Fabrication</h4>
    </div>
</div>
@endsection

@section('content')
<div class="row row-sm">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">

                {{-- Filtres personnalisés --}}
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="dateFilter">📅 Filtrer par date :</label>
                        <input type="date" id="dateFilter" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label for="chefFilter">👨‍🏭 Filtrer par chef de chaîne :</label>
                        <select id="chefFilter" class="form-control">
                            <option value="">Tous les chefs</option>
                            @foreach ($chefs as $chef)
                                <option value="{{ $chef->chaine_id }}">{{ $chef->chef_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end justify-content-end">
                        <button id="showAnomaliesBtn" class="btn btn-danger mr-2">Anomalies</button>
                        <button id="showAllBtn" class="btn btn-secondary d-none">Afficher tout</button>
                    </div>
                </div>
                <div id="anomaliesTableContainer" class="d-none"></div>

                {{-- Summary Section --}}
                <div class="row mb-3">
                    <div class="col-12">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">📊 Résumé des données filtrées</h6>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <h5 class="text-primary" id="totalPF">0</h5>
                                            <small class="text-muted">Total QTÉ PF</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <h5 class="text-success" id="totalSET">0</h5>
                                            <small class="text-muted">Total QTÉ SET</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <h5 class="text-info" id="totalTESTEUR">0</h5>
                                            <small class="text-muted">Total QTÉ TESTEUR</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <h5 class="text-warning" id="totalTime">0h 0min</h5>
                                            <small class="text-muted">Total Temps de fabrication</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered" id="fabricationTable">
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Commande</th>
                                <th>Nom du produit</th>
                                <th class="d-none">Chaîne</th>
                                <th class="d-none">Date début</th>
                                <th>Date début fabrication</th>
                                <th>Date fin fabrication</th>
                                <th>QTÉ PF</th>
                                <th>QTÉ SET</th>
                                <th>QTÉ TESTEUR</th>
                                <th>Temps de fabrication</th>
                                <th class="d-none"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $item)
                            <tr>
                                <td>{{ $item->client_name }}</td>
                                <td>{{ $item->saleOrderId }}</td>
                                <td>{{ $item->prod_name }}</td>
                                <td class="d-none">{{ $item->chaineID }}</td>
                                <td class="d-none">{{ $item->created_date }}</td>
                                <td>{{ $item->date_fabrication ? \Carbon\Carbon::parse($item->date_fabrication)->format('d/m/Y H:i') : '-' }}</td>
                                <td>{{ $item->End_Fab_date ? \Carbon\Carbon::parse($item->End_Fab_date)->format('d/m/Y H:i') : '-' }}</td>
                                <td>{{ $item->Pf_Qty ?? 0 }}</td>
                                <td>{{ $item->Set_qty ?? 0 }}</td>
                                <td>{{ $item->Tester_qty ?? 0 }}</td>
                                <td>{{ $item->fab_time }}</td>
                                <td class="d-none fab-date-pairs">
                                    {{ json_encode($item->fab_date_pairs) }}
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
<script src="{{ URL::asset('assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.bootstrap4.min.js') }}"></script>
<script>
function extractDate(str) {
    if (!str) return '';
    if (str.match(/^\d{4}-\d{2}-\d{2}$/)) return str;
    if (str.match(/^\d{2}\/\d{2}\/\d{4}/)) {
        let parts = str.split(' ')[0].split('/');
        return parts[2] + '-' + parts[1] + '-' + parts[0];
    }
    if (str.match(/^\d{4}-\d{2}-\d{2}/)) {
        return str.split(' ')[0];
    }
    return str;
}
$(document).ready(function () {
    function highlightRows(table) {
        table.rows({ page: 'current' }).every(function(rowIdx, tableLoop, rowLoop) {
            var row = this.node();
            var data = this.data();
            var datePairsJson = data[data.length - 1];
            if (datePairsJson) {
                try {
                    var pairs = JSON.parse(datePairsJson);
                    var highlight = pairs.some(function(pair) {
                        if (!pair.start || !pair.end) return false;
                        var startDate = extractDate(pair.start);
                        var endDate = extractDate(pair.end);
                        return startDate !== endDate;
                    });
                    if (highlight) {
                        $(row).addClass('table-danger');
                    } else {
                        $(row).removeClass('table-danger');
                    }
                } catch (e) {}
            }
        });
    }

    let table = $('#fabricationTable').DataTable({
        language: {
            url: "//cdn.datatables.net/plug-ins/1.10.21/i18n/French.json"
        },
        pageLength: 100,
        drawCallback: function(settings) {
            highlightRows(this.api());
        }
    });

    // Filtres personnalisés
    $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
        const dateFilter = $('#dateFilter').val();
        const chaineFilter = $('#chefFilter').val();

        const rowDate = data[4]; // Colonne Date début
        const rowChaine = data[3]; // Colonne Chaîne (Numéro)

        // Get the two relevant date columns
        const dateFabrication = data[5]; // Date début fabrication
        const dateFinFabrication = data[6]; // Date fin fabrication

        let dateMatch = true;
        let chaineMatch = true;

        if (dateFilter && dateFilter.trim() !== '') {
            const fabricationDate = extractDate(dateFabrication);
            const finFabricationDate = extractDate(dateFinFabrication);
            dateMatch = dateFilter === fabricationDate && dateFilter === finFabricationDate;
        }

        if (chaineFilter && chaineFilter.trim() !== '') {
            // Convert both to strings and trim for comparison
            const rowChaineStr = String(rowChaine || '').trim();
            const chaineFilterStr = String(chaineFilter).trim();
            
            chaineMatch = rowChaineStr === chaineFilterStr;
        }

        return dateMatch && chaineMatch;
    });

    $('#dateFilter, #chefFilter').on('change', function () {
        table.draw();
        updateTotals();
    });

    // Function to update totals based on filtered data
    function updateTotals() {
        const visibleData = table.rows({ search: 'applied' }).data();
        let totalPF = 0;
        let totalSET = 0;
        let totalTESTEUR = 0;
        let totalMinutes = 0;

        visibleData.each(function(value, index) {
            // Parse quantities (they are in columns 7, 8, 9)
            const pfQty = parseInt(value[7]) || 0;
            const setQty = parseInt(value[8]) || 0;
            const testerQty = parseInt(value[9]) || 0;
            
            totalPF += pfQty;
            totalSET += setQty;
            totalTESTEUR += testerQty;

            // Parse fabrication time (column 10)
            const timeStr = value[10];
            if (timeStr && timeStr !== '-') {
                const timeMatch = timeStr.match(/(\d+)h\s*(\d+)min/);
                if (timeMatch) {
                    const hours = parseInt(timeMatch[1]) || 0;
                    const minutes = parseInt(timeMatch[2]) || 0;
                    totalMinutes += (hours * 60) + minutes;
                }
            }
        });

        // Update the summary display
        $('#totalPF').text(totalPF.toLocaleString());
        $('#totalSET').text(totalSET.toLocaleString());
        $('#totalTESTEUR').text(totalTESTEUR.toLocaleString());
        
        // Format total time
        const totalHours = Math.floor(totalMinutes / 60);
        const remainingMinutes = totalMinutes % 60;
        $('#totalTime').text(totalHours + 'h ' + remainingMinutes + 'min');
    }

    // Initialize totals on page load
    updateTotals();

    $(document).on('click', '#showAnomaliesBtn', function() {
        // Hide main table, show anomalies table
        $('#fabricationTable_wrapper').hide();
        $('#anomaliesTableContainer').removeClass('d-none');
        $('#showAllBtn').removeClass('d-none');

        // Get current chef filter
        const chefFilter = $('#chefFilter').val();

        // Gather data from the main table
        let anomaliesData = [];
        $('#fabricationTable tbody tr').each(function() {
            const $row = $(this);
            const rowData = [];
            $row.find('td').each(function() {
                rowData.push($(this).text().trim());
            });
            // Get chef/chaine column (adjust index if needed)
            const rowChaine = rowData[3];
            const dateFabrication = rowData[5];
            const dateFinFabrication = rowData[6];

            // Apply chefFilter
            let chefMatch = true;
            if (chefFilter && chefFilter.trim() !== '') {
                chefMatch = String(rowChaine).trim() === String(chefFilter).trim();
            } else {
                chefMatch = true; // Explicitly include all chefs
            }

            // Anomaly: date début fabrication and date fin fabrication are different
            const fabricationDate = extractDate(dateFabrication);
            const finFabricationDate = extractDate(dateFinFabrication);
            const isAnomaly = (
                fabricationDate && finFabricationDate && fabricationDate !== finFabricationDate && chefMatch
            );

            if (isAnomaly) {
                anomaliesData.push(rowData);
            }
        });

        // Build anomalies table
        let tableHtml = `
            <table id="anomaliesTable" class="table table-bordered">
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Commande</th>
                        <th>Nom du produit</th>
                        <th class="d-none">Chaîne</th>
                        <th class="d-none">Date début</th>
                        <th>Date début fabrication</th>
                        <th>Date fin fabrication</th>
                        <th>QTÉ PF</th>
                        <th>QTÉ SET</th>
                        <th>QTÉ TESTEUR</th>
                        <th>Temps de fabrication</th>
                        <th class="d-none"></th>
                    </tr>
                </thead>
                <tbody>
                    ${anomaliesData.map(row => `
                        <tr class="table-danger">
                            ${row.map((cell, idx) => {
                                // Hide columns 3, 4, and last (chaine, date debut, fab-date-pairs)
                                if ([3,4,row.length-1].includes(idx)) {
                                    return `<td class="d-none">${cell}</td>`;
                                }
                                return `<td>${cell}</td>`;
                            }).join('')}
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        `;
        $('#anomaliesTableContainer').html(tableHtml);

        // Initialize DataTable for anomalies
        $('#anomaliesTable').DataTable({
            language: {
                url: "//cdn.datatables.net/plug-ins/1.10.21/i18n/French.json"
            },
            pageLength: 100
        });
    });
});

</script>
@endsection
