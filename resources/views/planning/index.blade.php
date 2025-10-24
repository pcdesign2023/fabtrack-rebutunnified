@extends('layouts.master')
@section('css')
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
	<!-- breadcrumb -->
	<div class="breadcrumb-header justify-content-between">
		<div class="my-auto">
			<div class="d-flex">
				<h4 class="content-title mb-0 my-auto">Liste des plannings</h4>
			</div>
		</div>
		<div class="d-flex my-xl-auto right-content">
			<button type="button" class="btn btn-success btn-sm btn-new-planning">
				<i class="mdi mdi-plus"></i> Nouveau planning
			</button>


		</div>	</div>
	<!-- breadcrumb -->
@endsection
@section('content')
	<!-- row -->
	<div class="row">
		<div class="col-12">
			<div class="card">
						<div class="card-body">
					<table id="planningTable" class="table table-bordered table-striped">
						<thead>
						<tr>
							<th>ID</th>
							<th>N° Commande</th>
							<th>Client</th>
							<th>Date Planifiée</th>
							<th>Date Début</th>
							<th>Date Fin</th>
							<th>Instruction</th>
							<th>Actions</th>
						</tr>
						</thead>
						<tbody>
						@foreach($plannings as $plan)
							<tr>
								<td>{{ $plan->id }}</td>
								<td>{{ $plan->N_commande }}</td>
								<td>{{ $plan->client->designation ?? 'N/A' }}</td>
								<td>{{ $plan->date_Planif }}</td>
								<td>{{ $plan->date_debut }}</td>
								<td>{{ $plan->date_fin }}</td>
								<td>{{ $plan->Instruction }}</td>
								<td>
									<button class="btn btn-warning btn-sm edit-btn"
											data-id="{{ $plan->id }}"
											data-n_commande="{{ $plan->N_commande }}"
											data-client_id="{{ $plan->Client_id }}"
											data-date_planif="{{ $plan->date_Planif }}"
											data-date_debut="{{ $plan->date_debut }}"
											data-date_fin="{{ $plan->date_fin }}"
											data-instruction="{{ $plan->Instruction }}">
										<i class="mdi mdi-pencil"></i>
									</button>
									<form action="{{ route('planning.destroy', $plan->id) }}" method="POST" style="display:inline;">
										@csrf
										@method('DELETE')
										<button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce planning ?')">
											<i class="mdi mdi-delete"></i>
										</button>
									</form>
								</td>
							</tr>
						@endforeach
						</tbody>
					</table>
				</div>
			</div>
		</div>
		<!-- Modal de création -->
		<div class="modal fade" id="addPlanningModal" tabindex="-1" role="dialog" aria-labelledby="addPlanningModalLabel" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<form action="{{ route('planning.store') }}" method="POST">
					@csrf
					<div class="modal-content">
						<div class="modal-header bg-primary">
							<h5 class="modal-title text-white" id="addPlanningModalLabel">Ajouter un planning</h5>
							<button type="button" class="close text-white" data-dismiss="modal" aria-label="Fermer">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						<div class="modal-body">
							<!-- N_commande -->
							<div class="form-group">
								<label for="N_commande">N° Commande</label>
								<input type="text" name="N_commande" class="form-control" required>
							</div>

							<!-- Client_id (dropdown) -->
							<div class="form-group">
								<label for="Client_id">Client</label>
								<select name="Client_id" class="form-control" required>
									<option value="">-- Sélectionner un client --</option>
									@foreach($clients as $client)
										<option value="{{ $client->id }}">{{ $client->name }}</option>
									@endforeach
								</select>
							</div>

							<!-- date_Planif -->
							<div class="form-group">
								<label for="date_Planif">Date Planifiée</label>
								<input type="date" name="date_Planif" class="form-control">
							</div>

							<!-- date_debut -->
							<div class="form-group">
								<label for="date_debut">Date Début</label>
								<input type="date" name="date_debut" class="form-control">
							</div>

							<!-- date_fin -->
							<div class="form-group">
								<label for="date_fin">Date Fin</label>
								<input type="date" name="date_fin" class="form-control">
							</div>

							<!-- Instruction (textarea) -->
							<div class="form-group">
								<label for="Instruction">Instruction</label>
								<textarea name="Instruction" class="form-control" rows="4"></textarea>
							</div>
						</div>
						<div class="modal-footer">
							<button type="submit" class="btn btn-primary">Enregistrer</button>
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
						</div>
					</div>
				</form>
			</div>
		</div>


		<!-- Modal d'édition -->
		<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<form id="editForm" method="POST">
					@csrf
					@method('PUT')
					<div class="modal-content">
						<div class="modal-header bg-warning">
							<h5 class="modal-title text-white" id="editModalLabel">Modifier Planning</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						<div class="modal-body">
							<input type="hidden" name="id" id="edit-id">
							<div class="form-group">
								<label>N° Commande</label>
								<input type="text" name="N_commande" id="edit-n_commande" class="form-control" required>
							</div>
							<div class="form-group">
								<label>Client</label>
								<select name="Client_id" id="edit-client_id" class="form-control">
									@foreach($clients as $client)
										<option value="{{ $client->id }}">{{ $client->name }}</option>
									@endforeach
								</select>
							</div>
							<div class="form-group">
								<label>Date Planifiée</label>
								<input type="date" name="date_Planif" id="edit-date_planif" class="form-control">
							</div>
							<div class="form-group">
								<label>Date Début</label>
								<input type="date" name="date_debut" id="edit-date_debut" class="form-control">
							</div>
							<div class="form-group">
								<label>Date Fin</label>
								<input type="date" name="date_fin" id="edit-date_fin" class="form-control">
							</div>
							<div class="form-group">
								<label>Instruction</label>
								<textarea name="Instruction" id="edit-instruction" class="form-control" rows="3"></textarea>
							</div>
						</div>
						<div class="modal-footer">
							<button type="submit" class="btn btn-warning">Enregistrer</button>
						</div>
					</div>
				</form>
			</div>
		</div>

	</div>

	<!-- row closed -->
	</div>
	<!-- Container closed -->
	</div>
	<!-- main-content closed -->
@endsection
@section('js')
	<script src="{{ URL::asset('assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
	<script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.bootstrap4.js') }}"></script>
	<script src="https://cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json"></script>

	<!-- Trigger button update -->
	<script>
		$(document).ready(function () {
			$('.btn-new-planning').on('click', function () {
				$('#addPlanningModal').modal('show');
			});
		});
	</script>
	<script>
			$(document).ready(function () {
				$('#planningTable').DataTable({
					destroy: true,
					responsive: true,
					autoWidth: false,
					paging: true,
					pageLength: 100,
					ordering: true,
					info: true,
					language: {
						url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json"
					}
				});

				$('.edit-btn').on('click', function () {
					$('#edit-id').val($(this).data('id'));
					$('#edit-n_commande').val($(this).data('n_commande'));
					$('#edit-client_id').val($(this).data('client_id'));
					$('#edit-date_planif').val($(this).data('date_planif'));
					$('#edit-date_debut').val($(this).data('date_debut'));
					$('#edit-date_fin').val($(this).data('date_fin'));
					$('#edit-instruction').val($(this).data('instruction'));

					let formAction = `/planning/${$(this).data('id')}`;
					$('#editForm').attr('action', formAction);

					$('#editModal').modal('show');
				});
			});
		</script>

@endsection