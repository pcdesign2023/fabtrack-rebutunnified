@extends('layouts.master')

@section('css')
    <!-- Internal Data table css -->
    <link href="{{ URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('assets/plugins/datatable/css/buttons.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/plugins/datatable/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('page-header')
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">Déclaration Qualité</h4>
                <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ Nouvelle Déclaration</span>
            </div>
        </div>
        <div class="d-flex my-xl-auto right-content">
            <a href="{{ route('quality.index') }}" class="btn btn-primary ml-2">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
    </div>
    <div class="d-flex align-items-center" style="font-size: 1.1rem;">
        <span class="mr-3"><strong>OF:</strong> {{ $OFID }}</span>
        <span><strong> |   Produit:</strong> {{ $productName }}</span>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-12 col-md-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('quality.store-details') }}" method="POST" id="qualityForm">
                        @csrf
                        <input type="hidden" name="OFID" id="modalHiddenOFID" value="{{ $OFID }}">
                        <input type="hidden" name="fk_OFID" id="modalHiddenFK" value="{{ $fk_OFID }}">
                        
                        <!-- Static Fields Card -->
                        <div class="card mb-4">
                            <div class="card-body">
                                <h6 class="card-title mb-4">Informations Générales</h6>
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

                        <!-- Dynamic Details Card -->
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title mb-4">Détails des défauts</h6>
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

                        <div class="card-footer text-right">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Sauvegarder
                            </button>
                            <a href="{{ route('quality.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Cache for components and anomalies
        const componentCache = {};
        const anomalyCache = {};

        // Initialize form with ref_id
        const refId = '{{ $ref_id }}';
        $('#qualityForm').attr('data-ref-id', refId);

        // Load default entries on page load
        loadDefaultEntries();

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

        // Form submission
        $('#qualityForm').on('submit', function(e) {
            e.preventDefault();
            
            // Collect all form data
            const formData = {
                OFID: $('#modalHiddenOFID').val(),
                fk_OFID: $('#modalHiddenFK').val(),
                total_NC: $('#modalTotalNC').val(),
                type_product: $('#modalTypeProduct').val(),
                responsibility: $('#modalResponsibility').val(),
                comment: $('#modalComment').val(),
                default_list: $('#modalDefaultList').val(), // This will now be the ID from the dropdown
                details: []
            };

            // Log the form data being submitted
            console.log('Submitting form data:', formData);

            // Collect details from each row
            $('.detail-row').each(function(index) {
                const detail = {
                    category: $(this).find('.category-dropdown').val(),
                    component: $(this).find('.component-dropdown').val(),
                    qty_nc: $(this).find('.qty-nc').val()
                };
                formData.details.push(detail);
            });

            // Submit form via AJAX
            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    // how a success message
                    toastr.success(response.message || 'Déclaration enregistrée avec succès.');

                    // eset all fields
                    $('#qualityForm')[0].reset();

                    // emove all detail rows except the first
                    $('#detailsContainer .detail-row:not(:first)').remove();

                    // lear all dropdowns in the first row
                    $('#detailsContainer .detail-row:first select').val('');
                    $('#detailsContainer .detail-row:first input').val('');

                    // eload default list
                    loadDefaultEntries();

                    // load component dropdown in first row
                    let refId = $('#qualityForm').attr('data-ref-id');
                    if (refId) {
                        loadComponentsForRow(refId, $('#detailsContainer .detail-row:first .component-dropdown'));
                    }

                    // croll to top (optional)
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                },
                error: function(xhr, status, error) {
                    console.error('Error Response:', {
                        status: status,
                        error: error,
                        response: xhr.responseText
                    });
                    alert('Une erreur est survenue lors de la sauvegarde: ' + error);
                }
            });
        });

        // Load initial component dropdown
        if (refId) {
            loadComponentsForRow(refId, $('.component-dropdown').first());
        }

        // Add new detail row
        $('#addDetailRow').on('click', function() {
            let rowCount = $('.detail-row').length;
            let newIndex = rowCount;
            
            // Clone the first row
            let newRow = $('.detail-row').first().clone();
            
            // Update indices and clear values
            newRow.find('select, input').each(function() {
                let name = $(this).attr('name');
                if (name) {
                    $(this).attr('name', name.replace(/\[0\]/, `[${newIndex}]`));
                }
                $(this).val('');
            });
            
            // Show remove button
            $('.remove-row').show();
            newRow.find('.remove-row').show();
            
            // Append the new row
            $('#detailsContainer').append(newRow);
            
            // Initialize dropdowns for new row
            if (refId) {
                loadComponentsForRow(refId, newRow.find('.component-dropdown'));
            }
        });

        // Remove row
        $(document).on('click', '.remove-row', function() {
            if ($('.detail-row').length > 1) {
                $(this).closest('.detail-row').remove();
                if ($('.detail-row').length === 1) {
                    $('.remove-row').hide();
                }
                updateTotalNC();
            }
        });

        // Update total NC when qty changes
        $(document).on('change', '.qty-nc', function() {
            updateTotalNC();
        });

        function updateTotalNC() {
            let sum = 0;
            $('.qty-nc').each(function() {
                sum += parseInt($(this).val() || 0);
            });
            $('#modalTotalNC').val(sum);
        }

        // Load components for a row
        function loadComponentsForRow(refId, dropdown) {
            dropdown.empty().append('<option value="">Chargement...</option>');
            
            if (componentCache[refId]) {
                populateComponentDropdown(dropdown, componentCache[refId]);
                return;
            }
            
            $.ajax({
                url: '{{ route('get.components') }}',
                type: 'GET',
                data: { ref_id: refId },
                success: function(data) {
                    componentCache[refId] = data;
                    populateComponentDropdown(dropdown, data);
                },
                error: function(xhr) {
                    console.error('Error loading components:', xhr);
                    dropdown.empty().append('<option disabled>Erreur de chargement</option>');
                }
            });
        }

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
    });
</script>
@endsection 