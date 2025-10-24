@extends('layouts.master')

@section('title', 'Modifier Transfert Fabrication')

@section('css')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<style>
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
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        display: block;
        font-size: 14px;
    }

    .form-control {
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 10px 12px;
        font-size: 14px;
        transition: border-color 0.3s ease;
        background: #fff;
    }

    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
    }

    .required {
        color: #dc3545;
    }

    .btn-primary {
        background: #007bff;
        border-color: #007bff;
        padding: 10px 20px;
        font-weight: 600;
    }

    .btn-secondary {
        background: #6c757d;
        border-color: #6c757d;
        padding: 10px 20px;
        font-weight: 600;
    }

    .btn:hover {
        transform: translateY(-1px);
        transition: transform 0.2s ease;
    }

    .invalid-feedback {
        color: #dc3545;
        font-size: 12px;
        margin-top: 5px;
    }

    .form-control.is-invalid {
        border-color: #dc3545;
    }

    .text-muted {
        font-size: 12px;
        color: #6c757d;
    }

    .form-control-plaintext {
        background-color: #f8f9fa;
        border: 1px solid #ced4da;
        border-radius: 4px;
        padding: 8px 12px;
        font-weight: bold;
        color: #007bff;
    }

    .info-box {
        background: #e3f2fd;
        border: 1px solid #90caf9;
        border-radius: 4px;
        padding: 15px;
        margin-bottom: 20px;
    }

    .info-box h6 {
        color: #1976d2;
        font-weight: 600;
        margin-bottom: 10px;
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
</style>
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <h4 class="content-title mb-0 my-auto">
            <i class="bi bi-pencil-square me-2"></i>
            Modifier Transfert Fabrication
        </h4>
    </div>
</div>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="main-card">
                <div class="card-header">
                    <h5 class="card-title">
                        <i class="bi bi-pencil-square"></i>
                        Modification du Transfert #{{ $transfertFabrication->id }}
                    </h5>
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
                        <h6><i class="bi bi-info-circle me-2"></i>Informations du Transfert</h6>
                        <p>
                            <strong>Créé par:</strong> {{ $transfertFabrication->created_by ?? 'N/A' }} | 
                            <strong>Dernière modification:</strong> {{ $transfertFabrication->updated_by ?? 'N/A' }} | 
                            <strong>Date de création:</strong> {{ $transfertFabrication->created_at->format('d/m/Y H:i') }}
                        </p>
                    </div>

                    @php
                        $userRole = auth()->user()->role->label;
                        $canEditAll = true;
                        $canEditStatusOnly = false;
                        
                        // If status is "Récéptionné", no editing allowed for anyone
                        if ($transfertFabrication->statut === 'Récéptionné') {
                            $canEditAll = false;
                            $canEditStatusOnly = false;
                        }
                        // If status is "Envoyé", check if user is the creator or the other agent
                        elseif ($transfertFabrication->statut === 'Envoyé') {
                            // Check if current user is the creator
                            $isCreator = ($transfertFabrication->created_by === auth()->user()->name);
                            
                            if ($isCreator) {
                                // Creator can edit everything
                                $canEditAll = true;
                                $canEditStatusOnly = false;
                            } else {
                                // Other agent can only edit status
                                $canEditAll = false;
                                $canEditStatusOnly = true;
                            }
                        }
                    @endphp

                    @if(!$canEditAll && !$canEditStatusOnly)
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Transfert finalisé:</strong> Ce transfert a le statut "Récéptionné" et ne peut plus être modifié.
                        </div>
                    @elseif(!$canEditAll && $canEditStatusOnly)
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Modification limitée:</strong> Vous ne pouvez modifier que le statut de ce transfert car vous n'êtes pas le créateur. Les autres champs sont verrouillés.
                        </div>
                    @elseif($canEditAll && $transfertFabrication->statut === 'Envoyé')
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle me-2"></i>
                            <strong>Modification complète:</strong> Vous êtes le créateur de ce transfert. Vous pouvez modifier tous les champs.
                        </div>
                    @endif

                    <form action="{{ route('transfert-fabrication.update', $transfertFabrication->id) }}" method="POST" id="editForm">
                        @csrf
                        @method('PUT')
                        
                        <!-- Sale Order and Client -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Num_comm">N° Commande <span class="required">*</span></label>
                                    <select id="Num_comm" 
                                            name="Num_comm" 
                                            class="form-control @error('Num_comm') is-invalid @enderror" 
                                            {{ !$canEditAll ? 'disabled' : '' }}
                                            required>
                                        <option value="">Sélectionnez une commande</option>
                                        @if(isset($saleOrders))
                                            @foreach($saleOrders as $saleOrder)
                                                <option value="{{ $saleOrder->saleOrderId }}" 
                                                        data-client="{{ $saleOrder->client_designation }}"
                                                        {{ old('Num_comm', $transfertFabrication->Num_comm) == $saleOrder->saleOrderId ? 'selected' : '' }}>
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
                                    <input type="text" 
                                           id="client" 
                                           name="client" 
                                           class="form-control @error('client') is-invalid @enderror" 
                                           placeholder="Nom du client (auto-rempli)"
                                           value="{{ old('client', $transfertFabrication->client) }}"
                                           {{ !$canEditAll ? 'disabled' : '' }}
                                           required>
                                    @error('client')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Product and Palette -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="product">Produit <span class="required">*</span></label>
                                    <select id="product" 
                                            name="product" 
                                            class="form-control @error('product') is-invalid @enderror" 
                                            {{ !$canEditAll ? 'disabled' : '' }}
                                            required>
                                        <option value="">Sélectionnez d'abord une commande</option>
                                    </select>
                                    @error('product')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Num_pal">N° Palette <span class="required">*</span></label>
                                    <input type="number" 
                                           id="Num_pal" 
                                           name="Num_pal" 
                                           class="form-control @error('Num_pal') is-invalid @enderror" 
                                           placeholder="0"
                                           value="{{ old('Num_pal', $transfertFabrication->Num_pal) }}"
                                           min="1"
                                           {{ !$canEditAll ? 'disabled' : '' }}
                                           required>
                                    @error('Num_pal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Quantities -->
                        <div class="row">
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label for="Qty_Box">Qty Box <span class="required">*</span></label>
                                    <input type="number" 
                                           id="Qty_Box" 
                                           name="Qty_Box" 
                                           class="form-control @error('Qty_Box') is-invalid @enderror" 
                                           placeholder="0"
                                           value="{{ old('Qty_Box', $transfertFabrication->Qty_Box) }}"
                                           min="1"
                                           {{ !$canEditAll ? 'disabled' : '' }}
                                           required>
                                    @error('Qty_Box')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label for="unit_perbox">Unit per Box</label>
                                    <input type="number" 
                                           id="unit_perbox" 
                                           name="unit_perbox" 
                                           class="form-control @error('unit_perbox') is-invalid @enderror" 
                                           placeholder="0"
                                           value="{{ old('unit_perbox', $transfertFabrication->unit_perbox) }}"
                                           min="0"
                                           {{ !$canEditAll ? 'disabled' : '' }}>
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
                                           value="{{ old('qty_unit', $transfertFabrication->qty_unit) }}"
                                           min="0"
                                           {{ !$canEditAll ? 'disabled' : '' }}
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
                                        <span id="totalQty">{{ old('total_qty', $transfertFabrication->total_qty) }}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="mouvement">Mouvement <span class="required">*</span></label>
                                    <select id="mouvement" 
                                            name="mouvement" 
                                            class="form-control @error('mouvement') is-invalid @enderror" 
                                            {{ !$canEditAll ? 'disabled' : '' }}
                                            required>
                                        <option value="">Sélectionnez un mouvement</option>
                                        @if(auth()->user()->role->label === 'Agent logistique')
                                            <option value="A->M" {{ old('mouvement', $transfertFabrication->mouvement ?: 'A->M') == 'A->M' ? 'selected' : '' }}>A->M</option>
                                        @elseif(auth()->user()->role->label === 'Agent magasin')
                                            <option value="M->A" {{ old('mouvement', $transfertFabrication->mouvement ?: 'M->A') == 'M->A' ? 'selected' : '' }}>M->A</option>
                                        @else
                                            <option value="A->M" {{ old('mouvement', $transfertFabrication->mouvement) == 'A->M' ? 'selected' : '' }}>A->M</option>
                                            <option value="M->A" {{ old('mouvement', $transfertFabrication->mouvement) == 'M->A' ? 'selected' : '' }}>M->A</option>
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
                                            {{ !$canEditStatusOnly && !$canEditAll ? 'disabled' : '' }}
                                            required>
                                        <option value="">Sélectionnez un statut</option>
                                        <option value="Envoyé" {{ old('statut', $transfertFabrication->statut) == 'Envoyé' ? 'selected' : '' }}>Envoyé</option>
                                        <option value="Récéptionné" {{ old('statut', $transfertFabrication->statut) == 'Récéptionné' ? 'selected' : '' }}>Récéptionné</option>
                                        <option value="Annulé" {{ old('statut', $transfertFabrication->statut) == 'Annulé' ? 'selected' : '' }}>Annulé</option>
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
                                              maxlength="1000"
                                              {{ !$canEditAll ? 'disabled' : '' }}>{{ old('comment', $transfertFabrication->comment) }}</textarea>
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
                                Mettre à jour
                            </button>
                            <a href="{{ route('transfert-fabrication.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i>
                                Retour à la liste
                            </a>
                        </div>
                        
                        <!-- Hidden field for total_qty -->
                        <input type="hidden" id="total_qty" name="total_qty" value="{{ old('total_qty', $transfertFabrication->total_qty) }}">
                    </form>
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
    // Initialize Select2 for sale order dropdown
    $('#Num_comm').select2({
        theme: 'bootstrap-5',
        placeholder: 'Sélectionnez une commande',
        allowClear: true
    });

    // Initialize Select2 for product dropdown
    $('#product').select2({
        theme: 'bootstrap-5',
        placeholder: 'Sélectionnez d\'abord une commande',
        allowClear: true
    });

    // Auto-populate client when sale order changes
    $('#Num_comm').on('change', function() {
        var selectedOption = $(this).find('option:selected');
        var clientName = selectedOption.data('client');
        $('#client').val(clientName || '');
    });

    // Load all products when page loads
    loadAllProducts();

    // Form submission with loading state
    $('#editForm').on('submit', function() {
        $('#submitBtn').html('<i class="bi bi-hourglass-split me-2"></i>Mise à jour...');
        $('#submitBtn').prop('disabled', true);
        $('.form-container').addClass('loading');
    });
});

// Function to load all products from products table
function loadAllProducts() {
    var productSelect = $('#product');
    
    // Show loading state
    productSelect.prop('disabled', true);
    productSelect.html('<option value="">Chargement...</option>');
    
    $.ajax({
        url: '{{ route("transfert-fabrication.get-all-products") }}',
        method: 'GET',
        success: function(response) {
            productSelect.empty();
            productSelect.append('<option value="">Sélectionnez un produit</option>');
            
            if (response && response.length > 0) {
                $.each(response, function(index, product) {
                    productSelect.append('<option value="' + product.id + '">' + product.text + '</option>');
                });
                
                // Select the current product if it exists
                var currentProduct = '{{ old("product", $transfertFabrication->product) }}';
                if (currentProduct) {
                    productSelect.val(currentProduct);
                }
            } else {
                productSelect.append('<option value="">Aucun produit trouvé</option>');
            }
            
            productSelect.prop('disabled', false);
            productSelect.trigger('change');
        },
        error: function(xhr, status, error) {
            console.error('Error loading products:', error);
            productSelect.empty();
            productSelect.append('<option value="">Erreur lors du chargement</option>');
            productSelect.prop('disabled', false);
        }
    });
}

// Function to load products by sale order (legacy - kept for backward compatibility)
function loadProductsBySaleOrder(saleOrderId) {
    var productSelect = $('#product');
    
    // Show loading state
    productSelect.prop('disabled', true);
    productSelect.html('<option value="">Chargement...</option>');
    
    $.ajax({
        url: '{{ route("transfert-fabrication.get-products") }}',
        method: 'GET',
        data: { saleOrderId: saleOrderId },
        success: function(response) {
            productSelect.empty();
            productSelect.append('<option value="">Sélectionnez un produit</option>');
            
            if (response && response.length > 0) {
                $.each(response, function(index, product) {
                    productSelect.append('<option value="' + product.id + '">' + product.text + '</option>');
                });
                
                // Select the current product if it exists
                var currentProduct = '{{ old("product", $transfertFabrication->product) }}';
                if (currentProduct) {
                    productSelect.val(currentProduct);
                }
            } else {
                productSelect.append('<option value="">Aucun produit trouvé</option>');
            }
            
            productSelect.prop('disabled', false);
            productSelect.trigger('change');
        },
        error: function(xhr, status, error) {
            console.error('Error loading products:', error);
            productSelect.empty();
            productSelect.append('<option value="">Erreur lors du chargement</option>');
            productSelect.prop('disabled', false);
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
});
</script>
@endsection