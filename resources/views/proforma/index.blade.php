@extends('layouts.master')

@section('css')

<link href="{{URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{URL::asset('assets/plugins/datatable/css/buttons.bootstrap4.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('assets/plugins/datatable/css/responsive.bootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{URL::asset('assets/plugins/datatable/css/jquery.dataTables.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('assets/plugins/datatable/css/responsive.dataTables.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('assets/plugins/select2/css/select2.min.css')}}" rel="stylesheet">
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
<!-- Optional breadcrumb/header section -->
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">Proforma</h4>
            <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ Commande Client</span>
        </div>
    </div>
</div>
@endsection

@section('content')
<!-- Main content starts -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Proforma du Client</h3>
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addProformaModal">
                    <i class="fas fa-plus"></i> Ajouter
                </button>
            </div>
            <div class="card-body">

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="proformaTable">
                        <thead>
                            <tr>
                                <th>Proforma</th>
                                <th>Référence</th>
                                <th>Date</th>
                                <th>Heure</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Data will load via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="addProformaModal" tabindex="-1" role="dialog" aria-labelledby="addProformaModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="proformaForm" enctype="multipart/form-data" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Ajouter un Proforma</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                
                <div class="modal-body">
                    <!-- Form Fields -->
                    <div class="form-group">
                        <label for="proforma">Proforma</label>
                        <input type="text" class="form-control" name="proforma" required>
                    </div>
                    <div class="form-group">
                        <label for="reference">Référence</label>
                        <input type="text" class="form-control" name="reference" required>
                    </div>
                    <div class="form-group">
                        <label for="date">Date</label>
                        <input type="date" class="form-control" name="date" required>
                    </div>
                    <div class="form-group">
                        <label for="time">Heure</label>
                        <input type="time" class="form-control" name="time" required>
                    </div>
                    <div class="form-group">
                        <label for="excel_file">Proforma</label>
                        <input type="file" class="form-control-file" name="excel_file" accept=".xlsx,.xls" required>
                    </div>
                    <div class="form-group">
                        <label for="instructions_file">Instructions du client</label>
                        <input type="file" class="form-control-file" name="instructions_file" accept=".pdf,.doc,.docx,.txt">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js')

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
$(document).ready(function() {
    var table = $('#proformaTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('proforma.index') }}",
        columns: [
            {data: 'proforma'},
            {data: 'reference'},
            {data: 'date'},
            {data: 'time'},
            {data: 'actions', orderable: false, searchable: false}
        ],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json'
        }
    });

    $('#searchInput').on('keyup', function() {
        table.search(this.value).draw();
    });

    $('#proformaForm').on('submit', function(e) {
        e.preventDefault();
        var formData = new FormData(this);

        $.ajax({
            url: "{{ route('proforma.store') }}",
            method: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                $('#addProformaModal').modal('hide');
                table.ajax.reload();
                toastr.success('Proforma ajouté avec succès');
            },
            error: function(xhr) {
                console.log(xhr.responseText); // 👉 Affiche l'erreur Laravel dans la console
                toastr.error('Erreur lors de l\'ajout');
            }
        });
    });

    $(document).on('click', '.btn-delete', function() {
    if (!confirm('Êtes-vous sûr de vouloir supprimer cette proforma ?')) return;

    const id = $(this).data('id');

    $.ajax({
        url: '/proforma/' + id,
        type: 'DELETE',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.success) {
                $('#proformaTable').DataTable().ajax.reload();
                toastr.success(response.message);
            } else {
                toastr.error('Une erreur est survenue');
            }
        },
        error: function() {
            toastr.error('Erreur serveur');
        }
    });
});

});
</script>
@endsection
