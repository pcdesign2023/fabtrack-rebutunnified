@extends('layouts.master')

@section('css')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<style>
    /* Minimalist Design */
    body {
        background-color: #f8f9fa;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        color: #333;
    }

    .container {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
    }

    .page-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 30px;
        text-align: center;
    }

    .main-card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .card-header {
        background: white;
        border-bottom: 1px solid #e9ecef;
        padding: 20px 30px;
    }

    .card-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: #333;
        margin: 0;
        display: flex;
        align-items: center;
    }

    .card-title i {
        margin-right: 10px;
        color: #6c757d;
    }

    .card-body {
        padding: 30px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        font-weight: 500;
        color: #333;
        margin-bottom: 5px;
        display: block;
        font-size: 0.9rem;
    }

    .form-group label .required {
        color: #dc3545;
        margin-left: 3px;
    }

    .form-control {
        border: 1px solid #ced4da;
        border-radius: 4px;
        padding: 8px 12px;
        font-size: 0.9rem;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        background-color: white;
    }

    .form-control:focus {
        border-color: #80bdff;
        outline: 0;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    .form-control::placeholder {
        color: #6c757d;
        opacity: 1;
    }

    .btn {
        border-radius: 4px;
        padding: 8px 16px;
        font-size: 0.9rem;
        font-weight: 500;
        border: 1px solid transparent;
        cursor: pointer;
        transition: all 0.15s ease-in-out;
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
        color: white;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        border-color: #004085;
    }

    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
        color: white;
    }

    .btn-secondary:hover {
        background-color: #545b62;
        border-color: #4e555b;
    }

    .is-invalid {
        border-color: #dc3545;
    }

    .invalid-feedback {
        display: block;
        color: #dc3545;
        font-size: 0.8rem;
        margin-top: 5px;
    }

    /* Select2 Minimalist Styling */
    .select2-container--bootstrap-5 .select2-selection {
        border: 1px solid #ced4da;
        border-radius: 4px;
        min-height: 38px;
    }

    .select2-container--bootstrap-5.select2-container--focus .select2-selection {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    .select2-container--bootstrap-5 .select2-selection--single {
        height: 38px;
        line-height: 36px;
    }

    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        padding-left: 12px;
        padding-right: 20px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .container {
            padding: 15px;
        }
        
        .card-body {
            padding: 20px;
        }
        
        .btn {
            width: 100%;
            margin-bottom: 10px;
        }
    }

    /* Enhanced Select2 styling for product dropdown search */
    .select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field {
        border: 2px solid #007bff;
        border-radius: 6px;
        padding: 8px 12px;
        font-size: 14px;
        width: 100%;
    }

    .select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field:focus {
        border-color: #0056b3;
        box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
        outline: none;
    }

    .product-option {
        padding: 8px 12px;
        border-bottom: 1px solid #f0f0f0;
        transition: background-color 0.2s ease;
    }

    .product-option:hover {
        background-color: #f8f9fa;
    }

    .product-name {
        font-weight: 500;
        color: #333;
        font-size: 14px;
    }

    .select2-container--bootstrap-5 .select2-results__option--highlighted {
        background-color: #007bff;
        color: white;
    }

    .select2-container--bootstrap-5 .select2-results__option {
        padding: 8px 12px;
        font-size: 14px;
    }

    .select2-container--bootstrap-5 .select2-dropdown {
        border: 1px solid #ced4da;
        border-radius: 6px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        margin-top: 4px;
    }

    .select2-container--bootstrap-5 .select2-search--dropdown {
        padding: 8px;
        background-color: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
    }

    .select2-container--bootstrap-5 .select2-results__message {
        padding: 12px;
        text-align: center;
        color: #6c757d;
        font-style: italic;
    }

    /* Info box styling */
    .info-box {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 15px;
        margin-bottom: 20px;
    }

    .info-box h6 {
        color: #495057;
        font-weight: 600;
        margin-bottom: 10px;
        font-size: 14px;
    }

    .info-box p {
        color: #424242;
        margin: 0;
        font-size: 14px;
    }

    .form-actions {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 4px;
        margin-top: 30px;
        text-align: center;
    }

    .form-actions .btn {
        margin: 0 10px;
        min-width: 120px;
    }

    /* Button loading state */
    .btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .btn.loading {
        position: relative;
        color: transparent !important;
    }

    .btn.loading::after {
        content: "";
        position: absolute;
        width: 16px;
        height: 16px;
        top: 50%;
        left: 50%;
        margin-left: -8px;
        margin-top: -8px;
        border: 2px solid transparent;
        border-top-color: #ffffff;
        border-radius: 50%;
        animation: button-loading-spinner 1s ease infinite;
    }

    @keyframes button-loading-spinner {
        from {
            transform: rotate(0turn);
        }
        to {
            transform: rotate(1turn);
        }
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0 py-3">
                    <h4 class="mb-0 text-dark font-weight-bold">Nouveau Transfert de Fabrication</h4>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle me-2"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Erreurs détectées:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Information Box -->
                    <div class="info-box">
                        <h6><i class="bi bi-info-circle me-2"></i>Informations du Nouveau Transfert</h6>
                        <p>
                            <strong>Créé par:</strong> {{ auth()->user()->name ?? 'N/A' }} | 
                            <strong>Rôle:</strong> {{ auth()->user()->role->label ?? 'N/A' }} | 
                            <strong>Date de création:</strong> {{ now()->format('d/m/Y H:i') }}
                        </p>
                    </div>

                    @php
                        $userRole = auth()->user()->role->label;
                        $isAgentLogistique = $userRole === 'Agent logistique';
                        $isAgentMagasin = $userRole === 'Agent magasin';
                    @endphp

                    @if($isAgentLogistique)
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Agent Logistique:</strong> Vous pouvez créer des transferts A->M (Atelier vers Magasin).
                        </div>
                    @elseif($isAgentMagasin)
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Agent Magasin:</strong> Vous pouvez créer des transferts M->A (Magasin vers Atelier).
                        </div>
                    @endif

                    <form action="{{ route('transfert-fabrication.store') }}" method="POST" id="transfertForm">
                        @csrf
                        
                        <!-- Sale Order and Client -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Num_comm">N° Commande <span class="required">*</span></label>
                                    <select id="Num_comm" name="Num_comm" class="form-control @error('Num_comm') is-invalid @enderror" required>
                                        <option value="">Sélectionnez une commande</option>
                                        @if(isset($saleOrders))
                                            @foreach($saleOrders as $saleOrder)
                                                <option value="{{ $saleOrder->saleOrderId }}" data-client="{{ $saleOrder->client_designation }}">
                                                    {{ $saleOrder->saleOrderId }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    @error('Num_comm')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="client">Client <span class="required">*</span></label>
                                    <input type="text" id="client" name="client" class="form-control @error('client') is-invalid @enderror" 
                                           placeholder="Nom du client (auto-rempli)" value="{{ old('client') }}" required>
                                    @error('client')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Product -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="product">Produit <span class="required">*</span></label>
                                    <select id="product" name="product" class="form-control @error('product') is-invalid @enderror" required>
                                        <option value="">Sélectionnez un produit</option>
                                    </select>
                                    <small class="text-muted">
                                        <i class="bi bi-search me-1"></i>Tapez pour rechercher un produit
                                    </small>
                                    @error('product')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <!-- Quantities and Details -->
                        <div class="row">
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label for="Num_pal">N° Pal <span class="required">*</span></label>
                                    <input type="number" 
                                           id="Num_pal" 
                                           name="Num_pal" 
                                           class="form-control @error('Num_pal') is-invalid @enderror" 
                                           placeholder="0"
                                           value="{{ old('Num_pal') }}"
                                           min="1"
                                           required>
                                    @error('Num_pal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label for="Qty_Box">Qty Box <span class="required">*</span></label>
                                    <input type="number" 
                                           id="Qty_Box" 
                                           name="Qty_Box" 
                                           class="form-control @error('Qty_Box') is-invalid @enderror" 
                                           placeholder="0"
                                           value="{{ old('Qty_Box') }}"
                                           min="1"
                                           required>
                                    @error('Qty_Box')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label for="unit_perbox">Unit/Box</label>
                                    <input type="number" 
                                           id="unit_perbox" 
                                           name="unit_perbox" 
                                           class="form-control @error('unit_perbox') is-invalid @enderror" 
                                           placeholder="0"
                                           value="{{ old('unit_perbox') }}"
                                           min="0">
                                    @error('unit_perbox')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label for="qty_unit">Qty Unit <span class="required">*</span></label>
                                    <input type="number" 
                                           id="qty_unit" 
                                           name="qty_unit" 
                                           class="form-control @error('qty_unit') is-invalid @enderror" 
                                           placeholder="0"
                                           value="{{ old('qty_unit') }}"
                                           min="0"
                                           required>
                                    @error('qty_unit')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label>Total Qty</label>
                                    <div class="form-control-plaintext" style="background-color: #f8f9fa; border: 1px solid #ced4da; border-radius: 4px; padding: 8px 12px; font-weight: bold; color: #007bff;">
                                        <span id="totalQty">0</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="mouvement">Mouvement <span class="required">*</span></label>
                                    <select id="mouvement" 
                                            name="mouvement" 
                                            class="form-control @error('mouvement') is-invalid @enderror" 
                                            required>
                                        <option value="">Sélectionnez</option>
                                        @if(auth()->user()->role->label === 'Agent logistique')
                                            <option value="A->M" {{ old('mouvement', 'A->M') == 'A->M' ? 'selected' : '' }}>A->M</option>
                                        @elseif(auth()->user()->role->label === 'Agent magasin')
                                            <option value="M->A" {{ old('mouvement', 'M->A') == 'M->A' ? 'selected' : '' }}>M->A</option>
                                        @else
                                            <option value="A->M" {{ old('mouvement') == 'A->M' ? 'selected' : '' }}>A->M</option>
                                            <option value="M->A" {{ old('mouvement') == 'M->A' ? 'selected' : '' }}>M->A</option>
                                        @endif
                                    </select>
                                    @error('mouvement')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="statut">Statut <span class="required">*</span></label>
                                    <select id="statut" 
                                            name="statut" 
                                            class="form-control @error('statut') is-invalid @enderror" 
                                            required>
                                        <option value="">Sélectionnez</option>
                                        <option value="Envoyé" {{ old('statut') == 'Envoyé' ? 'selected' : '' }}>Envoyé</option>
                                        <option value="Récéptionné" {{ old('statut') == 'Récéptionné' ? 'selected' : '' }}>Récéptionné</option>
                                        <option value="Annulé" {{ old('statut') == 'Annulé' ? 'selected' : '' }}>Annulé</option>
                                    </select>
                                    @error('statut')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Comment Field -->
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="comment">Commentaire</label>
                                    <textarea id="comment" 
                                              name="comment" 
                                              class="form-control @error('comment') is-invalid @enderror" 
                                              rows="3" 
                                              placeholder="Ajouter un commentaire (optionnel)..."
                                              maxlength="1000">{{ old('comment') }}</textarea>
                                    @error('comment')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="bi bi-check-circle me-2"></i>
                                Créer le Transfert
                            </button>
                            <a href="{{ route('transfert-fabrication.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i>
                                Retour à la liste
                            </a>
                        </div>
                        
                        <!-- Hidden field for total_qty -->
                        <input type="hidden" id="total_qty" name="total_qty" value="0">
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/i18n/fr.js"></script>

<script>
$(document).ready(function() {
    // Initialize Select2 for sale order dropdown
    $('#Num_comm').select2({
        theme: 'bootstrap-5',
        language: 'fr',
        placeholder: 'Sélectionnez une commande',
        allowClear: true,
        width: '100%'
    });

    // Initialize Select2 for product dropdown with enhanced search
    $('#product').select2({
        theme: 'bootstrap-5',
        language: 'fr',
        placeholder: 'Sélectionnez d\'abord une commande',
        allowClear: true,
        width: '100%',
        disabled: true,
        minimumInputLength: 0,
        minimumResultsForSearch: 0,
        searchInputPlaceholder: 'Rechercher un produit...',
        dropdownParent: $('body'),
        templateResult: function(product) {
            if (product.loading) {
                return product.text;
            }
            
            var $result = $(
                '<div class="product-option">' +
                    '<div class="product-name">' + product.text + '</div>' +
                '</div>'
            );
            
            return $result;
        },
        templateSelection: function(product) {
            return product.text;
        }
    });

    // Auto-populate client when sale order changes
    $('#Num_comm').on('change', function() {
        var selectedOption = $('#Num_comm option:selected');
        var clientName = selectedOption.data('client');
        
        // Update client field
        $('#client').val(clientName || '');
    });

    // Load all products when page loads
    loadAllProducts();

    // Enhanced search functionality for product dropdown
    $('#product').on('select2:open', function() {
        // Focus on search input when dropdown opens
        setTimeout(function() {
            $('.select2-search__field').focus();
        }, 100);
    });

    // Add search indicator
    $('#product').on('select2:searching', function() {
        console.log('Recherche en cours...');
    });

    // Handle search results
    $('#product').on('select2:results:message', function() {
        console.log('Aucun résultat trouvé');
    });
});

// Function to load all products from products table
function loadAllProducts() {
    $.ajax({
        url: '{{ route("transfert-fabrication.get-all-products") }}',
        type: 'GET',
        success: function(response) {
            $('#product').empty();
            
            if (response && response.length > 0) {
                $('#product').append('<option value="">Sélectionnez un produit</option>');
                
                $.each(response, function(index, product) {
                    $('#product').append('<option value="' + product.id + '">' + product.text + '</option>');
                });
                
                $('#product').prop('disabled', false);
            } else {
                $('#product').append('<option value="">Aucun produit trouvé</option>');
                $('#product').prop('disabled', true);
            }
            
            $('#product').trigger('change');
        },
        error: function(xhr, status, error) {
            console.error('Error loading products:', error);
            $('#product').empty().append('<option value="">Erreur lors du chargement</option>');
            $('#product').prop('disabled', true).trigger('change');
        }
    });
}

// Function to load products by sale order ID (legacy - kept for backward compatibility)
function loadProductsBySaleOrder(saleOrderId) {
    $.ajax({
        url: '{{ route("transfert-fabrication.get-products") }}',
        type: 'GET',
        data: {
            saleOrderId: saleOrderId
        },
        success: function(response) {
            $('#product').empty();
            
            if (response && response.length > 0) {
                $('#product').append('<option value="">Sélectionnez un produit</option>');
                
                $.each(response, function(index, product) {
                    $('#product').append('<option value="' + product.id + '">' + product.text + '</option>');
                });
                
                $('#product').prop('disabled', false);
            } else {
                $('#product').append('<option value="">Aucun produit trouvé</option>');
                $('#product').prop('disabled', true);
            }
            
            $('#product').trigger('change');
        },
        error: function(xhr, status, error) {
            console.error('Error loading products:', error);
            $('#product').empty().append('<option value="">Erreur lors du chargement</option>');
            $('#product').prop('disabled', true).trigger('change');
        }
    });
}

// Function to calculate total quantity
function calculateTotalQty() {
    var qtyBox = parseFloat($('#Qty_Box').val()) || 0;
    var unitPerBox = parseFloat($('#unit_perbox').val()) || 0;
    var qtyUnit = parseFloat($('#qty_unit').val()) || 0;
    
    var totalQty = (qtyBox * unitPerBox) + qtyUnit;
    $('#totalQty').text(totalQty);
    
    // Update hidden field for form submission
    $('#total_qty').val(totalQty);
}

// Add event listeners for quantity calculations
$(document).ready(function() {
    // Calculate total when any quantity field changes
    $('#Qty_Box, #unit_perbox, #qty_unit').on('input', function() {
        calculateTotalQty();
    });
    
    // Calculate initial total if fields have values
    calculateTotalQty();
    
    // Prevent double-click on submit button
    $('#transfertForm').on('submit', function(e) {
        const submitBtn = $('#submitBtn');
        
        // Check if button is already disabled (prevent double submission)
        if (submitBtn.prop('disabled')) {
            e.preventDefault();
            return false;
        }
        
        // Disable button and show loading state
        submitBtn.prop('disabled', true);
        submitBtn.addClass('loading');
        submitBtn.html('<i class="bi bi-hourglass-split me-2"></i>Création en cours...');
        
        // Optional: Re-enable button after 10 seconds as fallback
        setTimeout(function() {
            if (submitBtn.prop('disabled')) {
                submitBtn.prop('disabled', false);
                submitBtn.removeClass('loading');
                submitBtn.html('<i class="bi bi-check-circle me-2"></i>Créer le Transfert');
            }
        }, 10000);
    });
    
    // Re-enable button if form validation fails (client-side)
    $('#transfertForm').on('invalid', function() {
        const submitBtn = $('#submitBtn');
        submitBtn.prop('disabled', false);
        submitBtn.removeClass('loading');
        submitBtn.html('<i class="bi bi-check-circle me-2"></i>Créer le Transfert');
    });
});
</script>
@endsection
