@extends('layouts.master')
<head><meta name="csrf-token" content="{{ csrf_token() }}">
</head>
@section('css')
    <!-- Internal Data table css -->
    <link href="{{ URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('assets/plugins/datatable/css/buttons.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/plugins/datatable/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}">
    

@endsection
<style>
    .table-fixed {
        table-layout: fixed; /* Ensure the table respects column widths */
        width: 100%; /* Make the table fill its container */
    }
    .table-fixed th,
    .table-fixed td {
        width: 100px; /* Set a fixed width for each column (adjust as needed) */
        overflow: hidden; /* Hide overflowing text */
        white-space: nowrap; /* Prevent text from wrapping to the next line */
        text-overflow: ellipsis; /* Add ellipsis for overflowing text */
        cursor: pointer; /* Change cursor to pointer to indicate clickable cells */
    }

    /* Overlay to display full text */
    .text-overlay {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: white;
        padding: 20px;
        border: 1px solid #ccc;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        z-index: 1000;
        max-width: 80%;
        word-wrap: break-word;
    }
    
    /* Add this to improve performance */
    .dataTables_wrapper .dataTables_processing {
        background: rgba(255, 255, 255, 0.9);
        z-index: 1;
    }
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
</style>
    <!-- breadcrumb -->
  @section('page-header')
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">Déclaration Qualité</h4>
            </div>
        </div>
    </div>
@endsection
    <!-- breadcrumb -->

@section('content')
    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header pb-0">
                </div>
                <div class="card-body">
                    <div class="mb-3 text-center">
                        <div class="d-flex justify-content-center mb-4">
                            <div class="card shadow-sm" style="min-width: 70%;">
                                <div class="card-body p-3">
                                    <div class="row align-items-center">
                                            <label for="userFilter" class="font-weight-bold mb-0 mr-2">👤 Chef de Chaine :</label>
                                            <select id="userFilter" class="form-control" style="width: auto;">
                                                <option value="">Tous</option>
                                                @foreach ($chefs as $chef)
                                                    <option value="{{ $chef->id }}">{{ $chef->name }}</option>
                                                @endforeach
                                            </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($fabOrders->isEmpty())
            <p>No completed orders found.</p>
        @else
            <div class="table-responsive">
                <table id="qualityTable" class="table table-striped table-hover">
                <thead>
                <tr>
                    <th># OF </th>
                     <th>
                        <select id="clientColumnFilter" class="form-control form-control-sm">
                            <option value="">Tous les clients</option>
                            @foreach ($clients as $client)
                                <option value="{{ $client->designation }}">{{ $client->designation }}</option>
                            @endforeach
                        </select>
                    </th>
                    <th>Commande</th>
                        <th style="display:none">Chef</th>
                    <th>Produit</th>
                    <th>PF QTY</th>
                    <th>Tester Qty</th>
                    <th>Set Qty</th>
                    <th>% Conformité</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                    <!-- Server-side loading will populate this -->
                </tbody>
            </table>
            </div>
        @endif
                        </div>
                    </div>
                </div>
            </div>
    </div>
    <!-- Modal for Displaying Records -->
    <div class="modal fade" id="checkModal" tabindex="-1" role="dialog" aria-labelledby="checkModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="checkModalLabel">
                        <i class="fas fa-clipboard-list"></i> Détails Qualité
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="thead-light">
                            <tr>
                                <th>Composant</th>
                                <th>Défaut</th>
                                <th>Qté NC</th>
                                <th>Type Produit</th>
                                <th>Responsable</th>
                                <th>Commentaire</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody id="modalTableBody">
                                <!-- Data will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Generic Edit Modal -->
    <div class="modal fade" id="genericEditModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content modal-content-demo">
                <div class="modal-header">
                    <h6 class="modal-title" id="genericEditModalTitle">Déclaration défaut OF: <span id="modalOFID"></span></h6>
                    <button aria-label="Close" class="close" data-dismiss="modal" type="button">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <!-- Form Starts Here -->
                <form action="{{ route('conformity-details.store') }}" method="POST" id="genericEditForm">
                    @csrf
                    <input type="hidden" name="OFID" id="modalHiddenOFID">
                    <input type="hidden" name="fk_OFID" id="modalHiddenFK">
                    <div class="modal-body">
                        <!-- Static Fields -->
                        <div class="card mb-3">
                            <div class="card-body">
                                <h6 class="card-title">Informations Générales</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="modalTotalNC">Total NC</label>
                                            <input type="number" name="total_NC" id="modalTotalNC" class="form-control" required min="0">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="modalTypeProduct">Type de Produit</label>
                                            <select name="type_product" id="modalTypeProduct" class="form-control" required>
                                                <option value="">Sélectionner type de produit</option>
                                                <option value="PF">PF</option>
                                                <option value="Tester">Tester</option>
                                                <option value="Set">Set</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="modalResponsibility">Responsabilité</label>
                                            <select name="responsibility" id="modalResponsibility" class="form-control" required>
                                                <option value="">Sélectionner responsabilité</option>
                                                <option value="Main d'oeuvre">Main d'oeuvre</option>
                                                <option value="Machine">Machine</option>
                                                <option value="Fournisseur">Fournisseur</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="modalDefaultList">Liste défaut</label>
                                            <select name="default_list" id="modalDefaultList" class="form-control" required>
                                                <option value="">Sélectionner défaut</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="modalComment">Commentaire</label>
                                            <input type="text" name="comment" id="modalComment" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Dynamic Multi-form Section -->
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title">Détails des défauts</h6>
                                <div id="detailsContainer">
                                    <!-- Template row that will be cloned -->
                                    <div class="detail-row mb-3 border rounded p-3">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Catégorie défaut</label>
                                                    <select name="details[0][category]" class="form-control category-dropdown" required>
                                                        <option value="">Sélectionner catégorie</option>
                                                        @foreach ($anomalies as $anomaly)
                                                            <option value="{{ $anomaly->AnoID }}">{{ $anomaly->Libele }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Composant</label>
                                                    <select name="details[0][component]" class="form-control component-dropdown">
                                                        <option value="">Sélectionner composant</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Qté NC</label>
                                                    <input type="number" name="details[0][qty_nc]" class="form-control qty-nc" required min="1">
                                                </div>
                                            </div>
                                            <div class="col-md-1">
                                                <button type="button" class="btn btn-danger btn-sm remove-row mt-4" style="display:none;">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="text-center mt-3">
                                    <button type="button" class="btn btn-info" id="addDetailRow">
                                        <i class="fas fa-plus"></i> Ajouter une ligne
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn ripple btn-primary" type="submit">Sauvegarder</button>
                        <button class="btn ripple btn-secondary" data-dismiss="modal" type="button">Annuler</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <!-- ✅ Load jQuery First -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- ✅ Load Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- ✅ Load DataTables -->
    <script src="{{ URL::asset('assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.bootstrap4.js') }}"></script>

    <script>
        $(document).ready(function() {
            // Initialize DataTable with server-side processing
            if (!$.fn.DataTable.isDataTable('#qualityTable')) {
                var table = $('#qualityTable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: '{{ route("quality.data") }}',
                        type: 'GET',
                        data: function(d) {
                            d.chef_id = $('#userFilter').val();
                            d.client_name = $('#clientColumnFilter').val();
                            return d;
                        }
                    },
                    columns: [
                        { data: 'OFID', name: 'OFID' },
                        { data: 'client_designation', name: 'client_designation' },
                        { data: 'saleOrderId', name: 'saleOrderId' },
                        { data: 'chef_name', name: 'chef_name', visible: false },
                        { 
                            data: 'product_name', 
                            name: 'product_name',
                            render: function(data, type, row) {
                                return '<a href="#" class="product-link" data-product-id="' + row.id + '" data-product-name="' + data + '">' + data + '</a>';
                            }
                        },
                        { data: 'Pf_Qty', name: 'Pf_Qty' },
                        { data: 'Tester_qty', name: 'Tester_qty' },
                        { data: 'Set_qty', name: 'Set_qty' },
                        { data: 'conformity', name: 'conformity' },
                        { 
                            data: null,
                            orderable: false,
                            searchable: false,
                            render: function(data, type, row) {
                                return `
                                <a href="{{ url('/quality/create') }}/${row.OFID}/${row.id}/${row.ref_id}" 
                                    class="btn btn-success btn-sm" 
                                    title="Ajouter">
                                    <i class="fas fa-plus"></i>
                                </a>
                                <button class="btn btn-info btn-sm check-btn" data-ofid="${row.OFID}" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </button>`;
                            }
                        }
                    ],
                    responsive: true,
                    pageLength: 100,
                    autoWidth: false,
                    searching: true,
                    ordering: true,
                    language: {
                        url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json"
                    },
                    deferRender: true,
                    stateSave: true,
                    drawCallback: function() {
                        // Re-initialize any event handlers needed after DataTables redraws
                        initializeEventHandlers();
                    }
                });
                
                // Client filter
                $('#clientColumnFilter').on('change', function() {
                    let val = $(this).val();
                    table.column(1).search(val).draw(); // Column 1 is client_designation
                    
                });
                
                // Chef de Chaine filter
                $('#userFilter').on('change', function() {
                    table.ajax.reload();
                });
            }
            
            // Function to initialize event handlers
            function initializeEventHandlers() {
                // Add button handling with generic modal
                $('.add-btn').off('click').on('click', function() {
                    let id = $(this).data('id');
                    let ofid = $(this).data('ofid');
                    let refId = $(this).data('ref-id');
                    
                    // Update modal title and hidden fields
                    $('#modalOFID').text(ofid);
                    $('#modalHiddenOFID').val(ofid);
                    $('#modalHiddenFK').val(id);
                    
                    // Reset form fields
                    $('#genericEditForm')[0].reset();
                    
                    // Clear any previous detail rows except the first one
                    $('#detailsContainer .detail-row:not(:first)').remove();
                    
                    // Show the add detail row button which might be hidden from edit mode
                    $('#addDetailRow').show();
                    
                    // Reset the form action to store
                    $('#genericEditForm').attr('action', '{{ route('conformity-details.store') }}');
                    $('#method-input').remove();
                    
                    // Store the ref_id as a data attribute on the form for later use
                    $('#genericEditForm').attr('data-ref-id', refId);
                    
                    // Load component dropdown for the first row
                    if (refId) {
                        let firstComponentDropdown = $('#detailsContainer .detail-row:first .component-dropdown');
                        loadComponentsForRow(refId, firstComponentDropdown);
                    }
                    
                    // Show the modal
                    $('#genericEditModal').modal('show');
                });
                
                // View button handling
                $('.check-btn').off('click').on('click', function() {
                var ofid = $(this).data('ofid');
                $('#modalTableBody').empty();

                $('#checkModal .modal-title').html(`Défauts qualité de l'OF : <a class="text-white bg-primary"> &nbsp; ${ofid} &nbsp;</a>`);

                $.ajax({
                    url: '/fetch-conformity-details',
                    type: 'GET',
                    data: { ofid: ofid },
                    beforeSend: function() {
                        $('#modalTableBody').html('<tr><td colspan="7" class="text-center"><div class="spinner-border text-primary"></div> Chargement...</td></tr>');
                    },
                    success: function(response) {
                        $('#modalTableBody').empty();

                        if (response.length > 0) {
                                let fragment = document.createDocumentFragment();
                                
                                response.forEach(function(record) {
                                    let row = document.createElement('tr');
                                    
                                    row.innerHTML = `
                                    <td title="${record.Component}">${record.Component}</td>
                                    <td title="${record.default_label || 'N/A'}">${record.default_label || 'N/A'}</td>
                                    <td>
                                        <span class="badge badge-${record.Qty_NC > 0 ? 'danger' : 'success'}">${record.Qty_NC}</span>
                                    </td>
                                    <td>
                                        <span class="badge badge-info">${record.type_product}</span>
                                    </td>
                                    <td>
                                        <span class="badge badge-secondary">${record.RespDefaut}</span>
                                    </td>
                                    <td>
                                        <span class="d-inline-block text-truncate" style="max-width: 120px;" title="${record.Comment}">${record.Comment}</span>
                                    </td>
                                    <td class="text-nowrap">
                                        <button class="btn btn-outline-primary btn-sm edit-conformity-btn mx-1" data-id="${record.id}" data-component="${record.Component}" data-component-id="${record.component_id}" data-default="${record.default_label}" data-qty="${record.Qty_NC}" data-type="${record.type_product}" data-resp="${record.RespDefaut}" data-comment="${record.Comment}" data-ref-id="${record.ref_id}" data-anomaly-id="${record.anomaly_id}" data-default-id="${record.default_id}" title="Editer">
                                            <i class="fas fa-pen"></i> <span class="d-none d-md-inline">Editer</span>
                                        </button>
                                        <button class="btn btn-outline-danger btn-sm delete-conformity-btn mx-1" data-id="${record.id}" title="Supprimer">
                                            <i class="fas fa-trash-alt"></i> <span class="d-none d-md-inline">Supprimer</span>
                                        </button>
                                    </td>`;
                                    
                                    fragment.appendChild(row);
                                });
                                
                                $('#modalTableBody').append(fragment);
                                
                                // Event delegation for fulltext overlay
                                $('#modalTableBody').on('click', 'td[data-fulltext]', function() {
                                var fullText = $(this).attr('data-fulltext');
                                $('#textOverlay').text(fullText).show();
                            });
                        } else {
                            $('#modalTableBody').html('<tr><td colspan="7" class="text-center text-muted">Aucun enregistrement trouvé.</td></tr>');
                        }

                        $('#checkModal').modal('show');
                    },
                    error: function(xhr) {
                        console.error('Error fetching records:', xhr.responseText);
                        $('#modalTableBody').html('<tr><td colspan="7" class="text-center text-danger">An error occurred while fetching records.</td></tr>');
                    }
                });
            });
            }
            
            // Initialize on first load
            initializeEventHandlers();
            
            // Function to load components for a specific row
            function loadComponentsForRow(refId, dropdown) {
                dropdown.empty().append('<option value="">Chargement...</option>');
                
                // Check cache first
                if (componentCache[refId]) {
                    populateComponentDropdown(dropdown, componentCache[refId]);
                    return;
                }
                
                // If not in cache, fetch from server
            $.ajax({
                    url: '{{ route('get.components') }}',
                type: 'GET',
                data: { ref_id: refId },
                success: function(data) {
                        // Cache the data
                        componentCache[refId] = data;
                        populateComponentDropdown(dropdown, data);
                    },
                    error: function(xhr) {
                        console.error('❌ AJAX Error:', xhr);
                        dropdown.empty().append('<option disabled>Erreur de chargement</option>');
                    }
                });
            }
            
            // Helper function to populate component dropdown
            function populateComponentDropdown(dropdown, data) {
                dropdown.empty().append('<option value="">Sélectionner un composant</option>');
                if (Array.isArray(data) && data.length > 0) {
                    $.each(data, function(index, component) {
                        dropdown.append(`<option value="${component.id}">[${component.component_code}] ${component.component_name}</option>`);
                    });
                } else {
                    dropdown.append('<option disabled>Aucun composant trouvé</option>');
                }
            }
            
            // Optimize AJAX calls with caching
            const componentCache = {};
            
            // Optimize Anomaly selection with cache
            const anomalyCache = {};
            
            $(document).on('change', '.anomaly-dropdown', function() {
                var index = $(this).data('index');
                var anomalieId = $(this).val();
                var defaultEntriesDropdown = $('#default_entries_' + index);
                
                defaultEntriesDropdown.empty().append('<option value="">Select Default Entry</option>');
                
                if (!anomalieId) return;
                
                // Check cache first
                if (anomalyCache[anomalieId]) {
                    populateDefaultEntriesDropdown(defaultEntriesDropdown, anomalyCache[anomalieId]);
                    return;
                }
                
                // If not in cache, fetch from server
                $.ajax({
                    url: '/default-entries/' + anomalieId,
                    type: 'GET',
                    success: function(data) {
                        // Cache the data
                        anomalyCache[anomalieId] = data;
                        populateDefaultEntriesDropdown(defaultEntriesDropdown, data);
                    }
                });
            });
            
            // Helper function to populate default entries dropdown
            function populateDefaultEntriesDropdown(dropdown, data) {
                if (data.length > 0) {
                    $.each(data, function(index, entry) {
                        dropdown.append('<option value="' + entry.id + '">' + entry.label + '</option>');
                    });
                } else {
                    dropdown.append('<option value="">No entries found</option>');
                }
            }
            
            // Form submission
            $('#genericEditForm').submit(function(e) {
                e.preventDefault();
                
                let formData = {
                    OFID: $('#modalHiddenOFID').val(),
                    fk_OFID: $('#modalHiddenFK').val(),
                    total_NC: $('#modalTotalNC').val(),
                    type_product: $('#modalTypeProduct').val(),
                    responsibility: $('#modalResponsibility').val(),
                    comment: $('#modalComment').val(),
                    default_list: $('#modalDefaultList').val(),
                    details: []
                };

                // Log form data being submitted
                console.log('Submitting form data:', formData);

                // Gather data from each row
                $('.detail-row').each(function(index) {
                    let row = {
                        category: $(this).find('.category-dropdown').val(),
                        component: $(this).find('.component-dropdown').val(),
                        qty_nc: $(this).find('.qty-nc').val()
                    };
                    formData.details.push(row);
                });

                // Send AJAX request
                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        console.log('Success response:', response);
                        $('#genericEditModal').modal('hide');
                        // Refresh the DataTable
                        $('#qualityTable').DataTable().ajax.reload();
                        // Show success message
                        toastr.success('Enregistrement effectué avec succès');
                    },
                    error: function(xhr, status, error) {
                        console.error('Error details:', {
                            status: status,
                            statusText: xhr.statusText,
                            responseText: xhr.responseText,
                            error: error
                        });

                        let errorMessage = '';
                        
                        try {
                            const response = JSON.parse(xhr.responseText);
                            if (response.errors) {
                                // Handle validation errors
                                Object.keys(response.errors).forEach(key => {
                                    errorMessage += response.errors[key].join('\n') + '\n';
                                });
                            } else if (response.message) {
                                // Handle general error message
                                errorMessage = response.message;
                            }
                        } catch (e) {
                            // If response is not JSON or parsing fails
                            errorMessage = 'Une erreur inattendue est survenue. Veuillez vérifier les logs.';
                            console.error('Error parsing response:', e);
                        }

                        // Show error message to user
                        toastr.error(errorMessage || 'Une erreur est survenue lors de l\'enregistrement');
                    }
                });
            });

            // Add new detail row
            $('#addDetailRow').on('click', function() {
                let rowCount = $('.detail-row').length;
                let newIndex = rowCount;
                let refId = $('#genericEditForm').attr('data-ref-id');
                
                // Clone the first row
                let newRow = $('.detail-row').first().clone();
                
                // Update indices and clear values
                newRow.find('select, input').each(function() {
                    let name = $(this).attr('name');
                    if (name) {
                        $(this).attr('name', name.replace(/\[0\]/, `[${newIndex}]`));
                    }
                    
                    let id = $(this).attr('id');
                    if (id) {
                        $(this).attr('id', id.replace(/_0/, `_${newIndex}`));
                    }
                    
                    if ($(this).is('select')) {
                        $(this).val('');
                    } else {
                        $(this).val('');
                    }
                    
                    $(this).removeClass('is-invalid');
                });
                
                // Update data-index attributes
                newRow.find('[data-index]').attr('data-index', newIndex);
                
                // Show remove button for all rows
                $('.remove-row').show();
                newRow.find('.remove-row').show();
                
                // Append the new row
                $('#detailsContainer').append(newRow);
                
                // Initialize new row dropdowns
                if (refId) {
                    console.log(`Adding new row ${newIndex} and initializing with refId ${refId}`);
                    initializeRowDropdowns(newRow, newIndex);
                } else {
                    console.warn('No refId available for new row component initialization');
                }
            });
            
            // Remove row handler using event delegation
            $(document).on('click', '.remove-row', function() {
                if ($('.detail-row').length > 1) {
                    $(this).closest('.detail-row').remove();
                    
                    // If only one row left, hide its remove button
                    if ($('.detail-row').length === 1) {
                        $('.remove-row').hide();
                    }
                    
                    // Recalculate total NC
                    updateTotalNC();
                }
            });
            
            // Helper function to update total NC based on individual rows
            function updateTotalNC() {
                let sum = 0;
                $('.qty-nc').each(function() {
                    sum += parseInt($(this).val() || 0);
                });
                $('#modalTotalNC').val(sum);
            }
            
            // Listen for changes in qty-nc inputs
            $(document).on('change', '.qty-nc', function() {
                updateTotalNC();
            });
            
            // Function to initialize dropdowns for a specific row
            function initializeRowDropdowns(row, index) {
                // Set up anomaly dropdown change handler
                row.find('.anomaly-dropdown').on('change', function() {
                    var anomalyId = $(this).val();
                    var defaultEntriesDropdown = $('#default_entries_' + index);
                    
                    defaultEntriesDropdown.empty().append('<option value="">Selectionner le défaut</option>');
                    
                    if (!anomalyId) return;
                    
                    // Check cache first
                    if (anomalyCache[anomalyId]) {
                        populateDefaultEntriesDropdown(defaultEntriesDropdown, anomalyCache[anomalyId]);
                        return;
                    }
                    
                    // If not in cache, fetch from server
                    $.ajax({
                        url: '/default-entries/' + anomalyId,
                        type: 'GET',
                        success: function(data) {
                            // Cache the data
                            anomalyCache[anomalyId] = data;
                            populateDefaultEntriesDropdown(defaultEntriesDropdown, data);
                        }
                    });
                });
                
                // Initialize component dropdown
                let refId = $('#genericEditForm').attr('data-ref-id');
                if (refId) {
                    console.log(`Initializing component dropdown for row ${index} with refId ${refId}`);
                    loadComponentsForRow(refId, row.find('.component-dropdown'));
                } else {
                    console.warn('No refId found on form for component initialization');
                }
            }
            
            // Event handler for edit button in checkModal
            $(document).on('click', '.edit-conformity-btn', function() {
                // Get data from button attributes
                let id = $(this).data('id');
                let component = $(this).data('component');
                let componentId = $(this).data('component-id');
                let defaultLabel = $(this).data('default');
                let qty = $(this).data('qty');
                let typeProduct = $(this).data('type');
                let respDefaut = $(this).data('resp');
                let comment = $(this).data('comment');
                let refId = $(this).data('ref-id');
                let anomalyId = $(this).data('anomaly-id');
                let defaultId = $(this).data('default-id');
                
                console.log('Edit button clicked with data:', {
                    id, component, componentId, refId, anomalyId, defaultId
                });
                
                // Get parent OF data from the modal title
                let ofidMatch = $('#checkModal .modal-title').text().match(/OF\s*:\s*([A-Z0-9-]+)/i);
                let ofid = ofidMatch ? ofidMatch[1].trim() : '';
                
                // Update form to be an edit form by changing the action URL
                $('#genericEditForm').attr('action', '/conformity-details/update/' + id);
                
                // Add a hidden input for the method
                if ($('#method-input').length === 0) {
                    $('#genericEditForm').append('<input type="hidden" name="_method" value="PUT" id="method-input">');
                }
                
                // Update modal title and hidden fields
                $('#modalOFID').text(ofid);
                $('#modalHiddenOFID').val(ofid);
                $('#modalHiddenFK').val(id);
                
                // Store the ref_id as a data attribute on the form
                $('#genericEditForm').attr('data-ref-id', refId);
                
                // Set up a single row for editing instead of multi-row
                // Hide multi-row controls and show single-row view
                $('#detailsContainer').empty();
                $('#addDetailRow').hide();
                
                // Set total_NC and type_product fields
                $('#modalTotalNC').val(qty);
                $('#modalTypeProduct').val(typeProduct);
                
                // Create a single detail row
                let detailRow = $(`
                <div class="detail-row card mb-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Catégorie défaut</label>
                                            <select name="details[0][AnoId]" class="form-control anomaly-dropdown" data-index="0" required>
                                                <option value="">Sélectionner catégorie</option>
                                                @foreach ($anomalies as $anomaly)
                                                    <option value="{{ $anomaly->AnoID }}" ${anomalyId == {{ $anomaly->AnoID }} ? 'selected' : ''}>{{ $anomaly->Libele }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Composant</label>
                                            <select name="details[0][Component]" class="form-control component-dropdown" data-index="0" data-component-id="${componentId}">
                                                <option value="">Sélectionner produit</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Liste défaut</label>
                                            <select name="details[0][Default]" id="default_entries_0" class="form-control default-entry-dropdown" required>
                                                <option value="">Sélectionner le défaut</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Qté NC</label>
                                            <input type="number" name="details[0][Qty_NC]" class="form-control qty-nc" value="${qty}" required min="1">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Responsabilité</label>
                                            <select name="details[0][RespDefaut]" class="form-control" required>
                                                <option value="">Sélectionner responsabilité</option>
                                                <option value="Main d'oeuvre" ${respDefaut === 'Main d\'oeuvre' ? 'selected' : ''}>Main d'oeuvre</option>
                                                <option value="Machine" ${respDefaut === 'Machine' ? 'selected' : ''}>Machine</option>
                                                <option value="Fournisseur" ${respDefaut === 'Fournisseur' ? 'selected' : ''}>Fournisseur</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Commentaire</label>
                                            <input type="text" name="details[0][Comment]" class="form-control" value="${comment || ''}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                `);
                
                // Append the row to the container
                $('#detailsContainer').append(detailRow);
                
                // Initialize dropdowns
                let row = $('#detailsContainer .detail-row').first();
                
                // Load component dropdown with proper componentId selection
                console.log(`Loading components for edit with refId ${refId} and componentId ${componentId}`);
                loadComponentsForEditRow(refId, row.find('.component-dropdown'), componentId);
                
                // Set anomaly dropdown value and trigger change
                setTimeout(function() {
                    row.find('.anomaly-dropdown').val(anomalyId).trigger('change');
                    
                    // Set default entry dropdown value after a delay
                    setTimeout(function() {
                        row.find('#default_entries_0').val(defaultId);
                    }, 300);
                }, 100);
                
                // Close the checkModal and show the edit modal
                        $('#checkModal').modal('hide');
                $('#genericEditModal').modal('show');
            });
            
            // Function to load components for editing
            function loadComponentsForEditRow(refId, dropdown, componentId) {
                dropdown.empty().append('<option value="">Chargement...</option>');
                
                // Check cache first
                if (componentCache[refId]) {
                    populateComponentDropdownAndSelect(dropdown, componentCache[refId], componentId);
                    return;
                }
                
                // If not in cache, fetch from server
                $.ajax({
                    url: '{{ route('get.components') }}',
                    type: 'GET',
                    data: { ref_id: refId },
                    success: function(data) {
                        // Cache the data
                        componentCache[refId] = data;
                        populateComponentDropdownAndSelect(dropdown, data, componentId);
                    },
                    error: function(xhr) {
                        console.error('❌ AJAX Error loading components:', xhr);
                        dropdown.empty().append('<option disabled>Erreur de chargement</option>');
                    }
                });
            }
            
            // Helper function to populate component dropdown with selection
            function populateComponentDropdownAndSelect(dropdown, data, componentId) {
                dropdown.empty().append('<option value="">Sélectionner un composant</option>');
                
                if (Array.isArray(data) && data.length > 0) {
                    $.each(data, function(index, comp) {
                        let selected = (comp.id == componentId) ? ' selected' : '';
                        dropdown.append(`<option value="${comp.id}"${selected}>[${comp.component_code}] ${comp.component_name}</option>`);
                    });
                } else {
                    dropdown.append('<option disabled>Aucun composant trouvé</option>');
                }
            }
            
            // Event handler for delete button in checkModal
            $(document).on('click', '.delete-conformity-btn', function() {
                if (confirm('Êtes-vous sûr de vouloir supprimer cet enregistrement?')) {
                    let id = $(this).data('id');
                    
                    $.ajax({
                        url: '/conformity-details/delete/' + id,
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            // Show success message
                            alert('✅ Enregistrement supprimé avec succès');
                            
                            // Refresh the current modal data
                            $('.check-btn').filter(function() {
                                return $(this).data('ofid') === $('#checkModal .modal-title').text().match(/OF\s*:\s*([A-Z0-9-]+)/i)[1].trim();
                            }).click();
                            
                            // Refresh the DataTable
                            $('#qualityTable').DataTable().ajax.reload();
                        },
                        error: function(xhr) {
                            console.error('Error deleting record:', xhr.responseText);
                            alert('❌ Erreur lors de la suppression');
                        }
                    });
                }
            });

            // Handle dynamic form functionality
            $(document).ready(function() {
                let rowIndex = 0;

                // Function to update row indices
                function updateRowIndices() {
                    $('#detailsContainer .detail-row').each(function(index) {
                        $(this).find('select, input').each(function() {
                            let name = $(this).attr('name');
                            if (name) {
                                $(this).attr('name', name.replace(/\[\d+\]/, '[' + index + ']'));
                            }
                        });
                    });
                }

                // Add new row
                $('#addDetailRow').click(function() {
                    rowIndex++;
                    let template = $('#detailsContainer .detail-row:first').clone();
                    
                    // Reset values
                    template.find('input').val('');
                    template.find('select').prop('selectedIndex', 0);
                    
                    // Show remove button for all except first row
                    template.find('.remove-row').show();
                    
                    // Update indices
                    template.find('select, input').each(function() {
                        let name = $(this).attr('name');
                        if (name) {
                            $(this).attr('name', name.replace(/\[\d+\]/, '[' + rowIndex + ']'));
                        }
                    });
                    
                    $('#detailsContainer').append(template);
                });

                // Remove row
                $(document).on('click', '.remove-row', function() {
                    $(this).closest('.detail-row').remove();
                    updateRowIndices();
                });

                // Form submission
                $('#genericEditForm').submit(function(e) {
                    e.preventDefault();
                    
                    let formData = {
                        OFID: $('#modalHiddenOFID').val(),
                        fk_OFID: $('#modalHiddenFK').val(),
                        total_NC: $('#modalTotalNC').val(),
                        type_product: $('#modalTypeProduct').val(),
                        responsibility: $('#modalResponsibility').val(),
                        comment: $('#modalComment').val(),
                        default_list: $('#modalDefaultList').val(),
                        details: []
                    };

                    // Gather data from each row
                    $('.detail-row').each(function() {
                        let row = {
                            category: $(this).find('.category-dropdown').val(),
                            component: $(this).find('.component-dropdown').val(),
                            qty_nc: $(this).find('.qty-nc').val()
                        };
                        formData.details.push(row);
                    });

                    // Send AJAX request
                    $.ajax({
                        url: $(this).attr('action'),
                        method: 'POST',
                        data: formData,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            $('#genericEditModal').modal('hide');
                            // Refresh the DataTable
                            $('#qualityTable').DataTable().ajax.reload();
                            // Show success message
                            toastr.success('Enregistrement effectué avec succès');
                        },
                        error: function(xhr) {
                            let errors = xhr.responseJSON.errors;
                            let errorMessage = '';
                            for (let field in errors) {
                                errorMessage += errors[field].join('\n') + '\n';
                            }
                            toastr.error(errorMessage || 'Une erreur est survenue');
                        }
                    });
                });

                // Load components when category is selected
                $(document).on('change', '.category-dropdown', function() {
                    let refId = $('#genericEditForm').data('ref-id');
                    let componentDropdown = $(this).closest('.row').find('.component-dropdown');
                    
                    if (refId) {
                        $.ajax({
                            url: '/get-components',
                            method: 'GET',
                            data: { ref_id: refId },
                            success: function(response) {
                                componentDropdown.empty().append('<option value="">Sélectionner composant</option>');
                                response.forEach(function(component) {
                                    componentDropdown.append(`<option value="${component.component_code}">${component.component_name}</option>`);
                                });
                            }
                        });
                    }
                });
            });

            // Add this JavaScript after your existing scripts
            function loadDefaultEntries() {
                $.ajax({
                    url: '{{ route("conformity-details.fetch-all-default-entries") }}',
                    type: 'GET',
                    success: function(response) {
                        const defaultList = $('#modalDefaultList');
                        defaultList.empty().append('<option value="">Sélectionner défaut</option>');
                        
                        if (Array.isArray(response) && response.length > 0) {
                            response.forEach(entry => {
                                defaultList.append(`<option value="${entry.id}">${entry.label}</option>`);
                            });
                        } else {
                            defaultList.append('<option disabled>Aucun défaut trouvé</option>');
                        }
                    },
                    error: function(xhr) {
                        console.error('Error loading default entries:', xhr);
                        $('#modalDefaultList')
                            .empty()
                            .append('<option value="">Erreur de chargement</option>')
                            .prop('disabled', true);
                    }
                });
            }

            // Call this when the document is ready and when opening the modal
            $(document).ready(function() {
                loadDefaultEntries();
                
                // Add this to your existing modal show event
                $('#genericEditModal').on('show.bs.modal', function() {
                    loadDefaultEntries();
                });
            });
        });
    </script>
@endsection



