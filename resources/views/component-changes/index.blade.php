@extends('layouts.master')

@section('css')
<!-- Internal Data table css -->
<link href="{{URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{URL::asset('assets/plugins/datatable/css/buttons.bootstrap4.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('assets/plugins/datatable/css/responsive.bootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{URL::asset('assets/plugins/datatable/css/jquery.dataTables.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('assets/plugins/datatable/css/responsive.dataTables.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('assets/plugins/select2/css/select2.min.css')}}" rel="stylesheet">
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
    </style>
@endsection

@section('page-header')
<!-- breadcrumb -->
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">Gestion des Composants</h4>
            <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ Changement des composants</span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content">
        <div class="mb-3 mb-xl-0">
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#componentModal">
                <i class="fas fa-plus"></i> Ajouter
            </button>
        </div>
    </div>
</div>
<!-- breadcrumb -->
@endsection

@section('content')
<!-- row -->
<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label for="filterDate">Date</label>
                        <input type="date" id="filterDate" class="form-control">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button id="filterDateBtn" class="btn btn-primary mr-2">Filtrer</button>
                        <button id="resetDateBtn" class="btn btn-secondary">Réinitialiser</button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table text-md-nowrap" id="component-changes-table">
                        <thead>
                            <tr>
                                <th>OF</th>
                                <th>Commande</th>
                                <th>Nom du Produit</th> 
                                <th>Composant Original</th>
                                <th>Référence Original</th>
                                <th>Nouveau Composant</th>
                                <th>Nouvelle Référence</th>
                                <th>Commentaire</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($changes as $change)
                            <tr>
                                <td>{{ $change->of_id }}</td>
                                <td>{{ $change->commande }}</td>
                                <td>{{ $change->nom_du_produit}}</td>
                                <td>{{ $change->originalProduct->component_name }}</td>
                                <td>{{ $change->originalProduct->component_code }}</td>
                                <td>{{ $change->newProduct->component_name }}</td>
                                <td>{{ $change->newProduct->component_code }}</td>
                                <td>{{ $change->comment }}</td>
                                <td>{{ $change->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="editChange({{ $change->id }})">
                                        <i class="las la-pen"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteChange({{ $change->id }})">
                                        <i class="las la-trash"></i>
                                    </button>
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
<!-- row closed -->

<!-- Add/Edit Modal -->
<div class="modal fade" id="componentModal" tabindex="-1" role="dialog" aria-labelledby="componentModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="componentModalLabel">Changement de composant</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="componentForm" method="POST" action="{{ route('component-changes.store') }}">
                @csrf
                <input type="hidden" name="_method" value="POST" id="method">
                <div class="modal-body p-3">
                    <div class="form-group mb-2">
                        <label for="of_id" class="mb-1">OF</label>
                        <select class="form-control form-control-sm select2" id="of_id" name="of_id" required style="width: 100%;">
                            <option value="">Rechercher un OF</option>
                            @foreach($fabOrders as $of)
                                <option value="{{ $of->OFID }}">{{ $of->OFID }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-2">
                        <label for="commande" class="mb-1">Commande</label>
                        <input type="text" class="form-control form-control-sm" id="commande" name="commande" required readonly>
                    </div>
                    <div class="form-group mb-2">
                        <label for="nom_du_produit" class="mb-1">Produit</label>
                        <input type="text" class="form-control form-control-sm" id="nom_du_produit" name="nom_du_produit" required readonly>
                    </div>
                    <div class="form-group mb-2">
                        <label for="original_product_id" class="mb-1">Composant Original</label>
                        <select class="form-control form-control-sm select2" id="original_product_id" name="original_product_id" required>
                            <option value="">Sélectionner</option>
                        </select>
                    </div>
                    <div class="form-group mb-2">
                        <label for="new_product_id" class="mb-1">Nouveau Composant</label>
                        <select class="form-control form-control-sm select2" id="new_product_id" name="new_product_id" required>
                            <option value="">Sélectionner</option>
                        </select>
                    </div>
                    <div class="form-group mb-2">
                        <label for="comment" class="mb-1">Commentaire</label>
                        <textarea class="form-control form-control-sm" id="comment" name="comment" rows="2" placeholder="Commentaire..."></textarea>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-light btn-sm" data-dismiss="modal">Fermer</button>
                    <button type="submit" class="btn btn-primary btn-sm">Sauvegarder</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js')

<!-- Assurez-vous que jQuery est chargé avant Select2 -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<!-- Internal Data tables -->
<script src="{{URL::asset('assets/plugins/datatable/js/jquery.dataTables.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/select2/js/select2.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/dataTables.buttons.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/buttons.bootstrap4.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/jszip.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/buttons.html5.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/buttons.print.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/buttons.colVis.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/dataTables.responsive.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/responsive.bootstrap4.min.js')}}"></script>

<script>
    const fabOrders = @json($fabOrders);
    const change = @json($changes->keyBy('id'));

$(document).ready(function () {
    // Setup CSRF token
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        xhrFields: { withCredentials: true },
        beforeSend: function(xhr) {
            xhr.setRequestHeader('X-CSRF-TOKEN', $('meta[name="csrf-token"]').attr('content'));
        }
    });

    // Initialize DataTable and keep reference
    var table = $('#component-changes-table').DataTable({
        language: {
            searchPlaceholder: 'Rechercher...',
            sSearch: '',
            lengthMenu: 'MENU'
        }
    });

    // Initialize OF Select2 (static list instead of AJAX)
    $('#of_id').select2({
        placeholder: "Rechercher un OF...",
        minimumInputLength: 0,
        dropdownParent: $('#componentModal')
    });

    // Manually fetch related fields when OF changes
    $('#of_id').on('change', function () {
        const ofId = $(this).val();
        const selectedOF = fabOrders.find(of => of.OFID === ofId);

        if (selectedOF) {
            $('#commande').val(selectedOF.saleOrderId || '');
            $('#nom_du_produit').val(selectedOF.prod_name || '');
        } else {
            $('#commande').val('');
            $('#nom_du_produit').val('');
        }

        // Only initialize Select2 for components if ofId is valid
        if (!ofId || ofId === "0" || ofId === 0) {
            $('#original_product_id').empty().append('<option value="">Sélectionner un composant</option>');
            $('#new_product_id').empty().append('<option value="">Sélectionner un composant</option>');
            return;
        }

        if ($('#original_product_id').hasClass("select2-hidden-accessible")) {
            $('#original_product_id').select2('destroy');
        }
        if ($('#new_product_id').hasClass("select2-hidden-accessible")) {
            $('#new_product_id').select2('destroy');
        }

        $('#original_product_id').val(null).trigger('change');
        $('#new_product_id').val(null).trigger('change');

        initComponentSelect('#original_product_id', ofId, 'original');
        initComponentSelect('#new_product_id', ofId, 'new');

    });

    $('#original_product_id').on('change', function () {
        const selectedId = $(this).val();
        $('#new_product_id option').prop('disabled', false);
        $(`#new_product_id option[value="${selectedId}"]`).prop('disabled', true);
    });

    $('#componentModal').on('hidden.bs.modal', function () {
        $('#componentForm').trigger('reset');
        $('#of_id').val(null).trigger('change');
        $('#original_product_id').empty().append('<option value="">Sélectionner un composant</option>');
        $('#new_product_id').val(null).trigger('change');
    });

    // Date filter logic (single date, matches 'Date' column formatted as d/m/Y)
    $.fn.dataTable.ext.search = $.fn.dataTable.ext.search.filter(function(fn) {
        return fn.name !== 'singleDateFilter';
    });
    $.fn.dataTable.ext.search.push(function singleDateFilter(settings, data, dataIndex) {
        var selectedDate = $('#filterDate').val();
        if (!selectedDate) return true;
        // Find the 'Date' column index
        var dateColIdx = 0;
        $('#component-changes-table thead th').each(function(i, th) {
            if ($(th).text().trim().toLowerCase() === 'date') {
                dateColIdx = i;
            }
        });
        var dateStr = data[dateColIdx]; // e.g. '25/04/2024'
        if (!dateStr) return true;
        // Convert selectedDate (YYYY-MM-DD) to d/m/Y
        var parts = selectedDate.split('-');
        var formattedSelected = parts[2] + '/' + parts[1] + '/' + parts[0];
        return dateStr.trim() === formattedSelected;
    });

    $('#filterDateBtn').on('click', function(e) {
        e.preventDefault();
        table.draw();
    });
    $('#resetDateBtn').on('click', function(e) {
        e.preventDefault();
        $('#filterDate').val('');
        table.draw();
    });
});

function editChange(id) {
    const changeData = change[id];
    if (changeData) {
        $('#componentModalLabel').text('Modifier le changement de composant');
        $('#componentForm').attr('action', `/component-changes/${id}`);
        $('#method').remove();
        $('#componentForm').prepend('<input type="hidden" name="_method" value="PUT" id="method">');

        const option = new Option(changeData.of_id, changeData.of_id, true, true);
        $('#of_id').append(option).trigger('change');
        $('#commande').val(changeData.commande);
        $('#nom_du_produit').val(changeData.nom_du_produit);

        setTimeout(() => {
            // ORIGINAL COMPONENT
            if ($('#original_product_id').hasClass("select2-hidden-accessible")) {
                $('#original_product_id').select2('destroy');
            }
            $('#original_product_id').empty();
            if (changeData.original_product_id && changeData.originalProduct) {
                $('#original_product_id').append(
                    `<option value="${changeData.originalProduct.component_code}" selected>
                        ${changeData.originalProduct.component_name} (${changeData.originalProduct.component_code})
                    </option>`
                );
            }
            initComponentSelect('#original_product_id', changeData.of_id, 'original');
            $('#original_product_id').val(changeData.original_product_id).trigger('change');

            // NEW COMPONENT
            if ($('#new_product_id').hasClass("select2-hidden-accessible")) {
                $('#new_product_id').select2('destroy');
            }
            $('#new_product_id').empty();
            if (changeData.new_product_id && changeData.newProduct) {
                $('#new_product_id').append(
                    `<option value="${changeData.newProduct.component_code}" selected>
                        ${changeData.newProduct.component_name} (${changeData.newProduct.component_code})
                    </option>`
                );
            }
            initComponentSelect('#new_product_id', changeData.of_id, 'new');
            $('#new_product_id').val(changeData.new_product_id).trigger('change');

            $('#comment').val(changeData.comment);
        }, 100);

        $('#componentModal').modal('show');
    } else {
        alert('Donnée introuvable pour cet ID');
    }
}
    


    function deleteChange(id) {
        if (confirm('Êtes-vous sûr de vouloir supprimer ce changement ?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/component-changes/${id}`;
            
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            
            const tokenInput = document.createElement('input');
            tokenInput.type = 'hidden';
            tokenInput.name = '_token';
            tokenInput.value = '{{ csrf_token() }}';
            
            form.appendChild(methodInput);
            form.appendChild(tokenInput);
            document.body.appendChild(form);
            form.submit();
        }
    }

    function initComponentSelect(selector, ofId, type = 'new') {
        $(selector).select2({
            placeholder: "Sélectionner un composant...",
            minimumInputLength: 0,
            dropdownParent: $('#componentModal'),
            ajax: {
                url: `/component-changes/products/autocomplete`,
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term,
                        of_id: ofId,
                        type: type // 'original' or 'new'
                    };
                },
                processResults: function (data) {
                    return {
                        results: data.results.map(function(item) {
                            return {
                                id: item.component_code,
                                text: item.component_name + ' (' + item.component_code + ')'
                            };
                        })
                    };
                },
                cache: true
            }
        });
        // Show all options on focus
        $(selector).on('focus', function() {
            $(this).select2('open');
        });
    }

</script>
@endsection