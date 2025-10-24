@extends('layouts.master')

@section('css')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 8px;
        font-size: 0.9rem;
        display: block;
    }

    .form-control {
        border: 1px solid #d1d3e2;
        border-radius: 6px;
        padding: 10px 12px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        background-color: #fff;
        height: 40px;
    }

    .form-control:focus {
        border-color: #4e73df;
        box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        background-color: #fff;
    }

    .select2-container--default .select2-selection--single {
        height: 40px;
        border: 1px solid #d1d3e2;
        border-radius: 6px;
        padding: 6px 12px;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 28px;
        padding-left: 0;
        color: #6c757d;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 28px;
        top: 6px;
    }

    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #4e73df;
        box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
    }

    .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #6c757d;
    }

    .btn-update {
        background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
        border: none;
        color: #212529;
        padding: 10px 20px;
        border-radius: 4px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .btn-update:hover {
        background: linear-gradient(135deg, #e0a800 0%, #d39e00 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(255, 193, 7, 0.3);
    }

    .btn-cancel {
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        border: none;
        color: white;
        padding: 10px 20px;
        border-radius: 4px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-cancel:hover {
        background: linear-gradient(135deg, #5a6268 0%, #343a40 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
        color: white;
        text-decoration: none;
    }

    .card {
        border: 1px solid #e3e6f0;
        border-radius: 8px;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        background-color: #fff;
    }

    .card-body {
        padding: 20px;
    }

    .card-title {
        margin: 0 0 20px 0;
        font-size: 1rem;
        font-weight: 700;
        color: #5a5c69;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-control:disabled {
        background-color: #f8f9fa;
        color: #6c757d;
        border-color: #e9ecef;
        cursor: not-allowed;
    }

    .form-control:read-only {
        background-color: #f8f9fa;
        color: #495057;
        border-color: #e9ecef;
    }

    textarea.form-control {
        height: auto;
        min-height: 80px;
        resize: vertical;
    }

    .loading-spinner {
        display: none;
        text-align: center;
        padding: 20px;
    }

    .spinner-border {
        width: 1.5rem;
        height: 1.5rem;
    }
</style>
@endsection

@section('page-header')
<!-- breadcrumb -->
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">Administration</h4>
            <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ Modifier Rebut Hors Production</span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content">
        <a href="{{ route('rebut-hors-prod.index') }}" class="btn btn-primary ml-2">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>
</div>
<!-- breadcrumb -->
@endsection

@section('content')
<!-- row -->
<div class="row">
    <div class="col-lg-12 col-md-12">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title">
                    <i class="fa fa-edit me-2"></i>
                    Modifier le Rebut #{{ $rebutHorsProd->id }}
                </h6>
            </div>
            <div class="card-body">
                <!-- Success/Error Messages -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fa fa-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fa fa-exclamation-circle me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fa fa-exclamation-circle me-2"></i>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Rebut Form -->
                <form action="{{ route('rebut-hors-prod.update', $rebutHorsProd) }}" method="POST" id="rebutForm">
                    @csrf
                    @method('PUT')
                    
                    <!-- Main Information Card -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <h6 class="card-title mb-4">INFORMATIONS PRINCIPALES</h6>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="product_name" class="form-label">
                                            <i class="fa fa-box me-1"></i>
                                            Nom du Produit *
                                        </label>
                                        <select name="product_name" id="product_name" class="form-control select2" required>
                                            <option value="">Sélectionnez une option</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product }}" 
                                                        {{ (old('product_name', $rebutHorsProd->Produit) == $product) ? 'selected' : '' }}>
                                                    {{ $product }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="component_name" class="form-label">
                                            <i class="fa fa-cog me-1"></i>
                                            Nom du Composant *
                                        </label>
                                        <select name="component_name" id="component_name" class="form-control select2" required>
                                            <option value="">Sélectionnez une option</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="quantité" class="form-label">
                                            <i class="fa fa-hashtag me-1"></i>
                                            Quantité *
                                        </label>
                                        <input type="number" 
                                               name="quantité" 
                                               id="quantité" 
                                               class="form-control" 
                                               value="{{ old('quantité', $rebutHorsProd->qty) }}"
                                               min="1" 
                                               required>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="defaut" class="form-label">
                                            <i class="fa fa-exclamation-triangle me-1"></i>
                                            Défaut *
                                        </label>
                                        <select name="defaut" id="defaut" class="form-control select2" required>
                                            <option value="">Sélectionnez une option</option>
                                            @foreach($defauts as $defaut)
                                                <option value="{{ $defaut }}" 
                                                        {{ (old('defaut', $rebutHorsProd->defaut) == $defaut) ? 'selected' : '' }}>
                                                    {{ $defaut }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- User Information Card -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <h6 class="card-title mb-4">INFORMATIONS UTILISATEUR</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="demandeur" class="form-label">
                                            <i class="fa fa-user me-1"></i>
                                            Demandeur *
                                        </label>
                                        <input type="text" 
                                               name="demandeur" 
                                               id="demandeur" 
                                               class="form-control" 
                                               value="{{ old('demandeur', $rebutHorsProd->demandeur) }}"
                                               placeholder="Saisissez le nom du demandeur"
                                               required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="created_by" class="form-label">
                                            <i class="fa fa-user-check me-1"></i>
                                            Créé par
                                        </label>
                                        <input type="text" 
                                               id="created_by" 
                                               class="form-control" 
                                               value="{{ $rebutHorsProd->created_by }}"
                                               disabled
                                               readonly>
                                        <small class="form-text text-muted mt-1">
                                            <i class="fa fa-info-circle me-1"></i>
                                            Ce champ ne peut pas être modifié (audit trail)
                                        </small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="commentaire" class="form-label">
                                            <i class="fa fa-comment me-1"></i>
                                            Commentaire
                                        </label>
                                        <textarea name="commentaire" 
                                                  id="commentaire" 
                                                  class="form-control" 
                                                  rows="3" 
                                                  placeholder="Ajoutez des commentaires sur ce rebut (optionnel)"
                                                  maxlength="1000">{{ old('commentaire', $rebutHorsProd->comment) }}</textarea>
                                        <small class="form-text text-muted mt-1">
                                            Maximum 1000 caractères. Actuellement : <span id="charCount">0</span>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('rebut-hors-prod.index') }}" class="btn btn-cancel">
                            <i class="fa fa-times me-2"></i>
                            Annuler
                        </a>
                        
                        <button type="submit" class="btn btn-update" id="submitBtn">
                            <i class="fa fa-save me-2"></i>
                            Mettre à Jour
                        </button>
                    </div>
                </form>

                <!-- Loading Spinner -->
                <div class="loading-spinner" id="loadingSpinner">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2">Chargement des composants...</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        placeholder: 'Sélectionnez une option',
        allowClear: true,
        language: 'fr'
    });

    // Character counter for comment
    $('#commentaire').on('input', function() {
        var length = $(this).val().length;
        $('#charCount').text(length);
        
        if (length > 900) {
            $('#charCount').css('color', '#dc3545');
        } else if (length > 800) {
            $('#charCount').css('color', '#ffc107');
        } else {
            $('#charCount').css('color', '#6c757d');
        }
    });

    // Load components for current product
    var currentProduct = $('#product_name').val();
    var currentComponent = '{{ $rebutHorsProd->composant }}';
    
    if (currentProduct) {
        loadComponents(currentProduct, currentComponent);
    }

    // Handle product selection
    $('#product_name').on('change', function() {
        var productName = $(this).val();
        
        if (productName) {
            loadComponents(productName);
        } else {
            $('#component_name').empty().append('<option value="">Sélectionnez d\'abord un produit</option>');
            $('#component_name').prop('disabled', true);
        }
    });

    function loadComponents(productName, selectedComponent = null) {
        var componentSelect = $('#component_name');
        
        // Show loading spinner
        $('#loadingSpinner').show();
        componentSelect.prop('disabled', true);
        
        // Clear existing options
        componentSelect.empty().append('<option value="">Chargement...</option>');
        
        // Fetch components
        $.ajax({
            url: '{{ route("rebut-hors-prod.get-components") }}',
            method: 'GET',
            data: { 
                product_name: productName,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                componentSelect.empty().append('<option value="">Sélectionnez un composant</option>');
                
                if (response.length > 0) {
                    $.each(response, function(index, component) {
                        var selected = (selectedComponent && component === selectedComponent) ? 'selected' : '';
                        componentSelect.append('<option value="' + component + '" ' + selected + '>' + component + '</option>');
                    });
                    componentSelect.prop('disabled', false);
                } else {
                    componentSelect.append('<option value="">Aucun composant trouvé</option>');
                }
                
                $('#loadingSpinner').hide();
            },
            error: function(xhr, status, error) {
                console.error('Error fetching components:', error);
                componentSelect.empty();
                
                if (xhr.status === 401 || xhr.status === 419) {
                    componentSelect.append('<option value="">Session expirée - Veuillez vous reconnecter</option>');
                } else if (xhr.status === 404) {
                    componentSelect.append('<option value="">Route non trouvée - Vérifiez la configuration</option>');
                } else {
                    componentSelect.append('<option value="">Erreur lors du chargement des composants</option>');
                }
                
                $('#loadingSpinner').hide();
            }
        });
    }

    // Form submission with loading state
    $('#rebutForm').on('submit', function() {
        var submitBtn = $('#submitBtn');
        var originalText = submitBtn.html();
        
        submitBtn.prop('disabled', true);
        submitBtn.html('<i class="fa fa-spinner fa-spin me-2"></i>Mise à jour en cours...');
        
        // Re-enable button after 30 seconds in case of timeout
        setTimeout(function() {
            submitBtn.prop('disabled', false);
            submitBtn.html(originalText);
        }, 30000);
    });

    // Initialize character count on page load
    $('#commentaire').trigger('input');
});
</script>
@endsection