@extends('layouts.master')

@section('css')
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
	<style>
		.form-card {
			background: white;
			border-radius: 8px;
			box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
			padding: 1.5rem;
			margin-bottom: 1.5rem;
		}
		.order-summary {
			background: #f8fafc;
			border-radius: 8px;
			padding: 1rem;
			margin-bottom: 2rem;
		}
		.required-field::after {
			content: '*';
			color: red;
			margin-left: 4px;
		}
		.btn-submit {
			background: #0d6efd;
			border: none;
			padding: 0.75rem 2rem;
		}
	</style>
@endsection

@section('content')
	<div class="container-fluid">
		<form action="{{ route('serigraphie.store') }}" method="POST" id="serigraphieForm">
			@csrf
			<input type="hidden" name="OFID" value="{{ $planning->OFID }}">

			<div class="d-flex justify-content-between mb-3">
				<div>
					<h4 class="content-title">Déclaration de production OF:
						<span class="text-white bg-primary px-2 py-1 rounded">{{ $planning->OFID }}</span>
					</h4>
				</div>
				<div>
					<a href="{{ route('serigraphie.index') }}" class="btn btn-outline-secondary">
						<i class="fas fa-arrow-left me-1"></i> Retour
					</a>
                    <button type="submit" class="btn btn-primary text-white ml-1 mb-1">
						<i class="fas fa-save me-1"></i> Enregistrer
					</button>
				</div>
			</div>

			<!-- Summary Table -->
			<div class="form-card order-summary">
				<div class="table-responsive">
					<table class="table table-bordered">
						<thead class="bg-light">
						<tr>
							<th>Client</th>
							<th>Produit</th>
							<th>Instructions</th>
							<th>Qte Planifiée</th>
							<th>Qte Réelle</th>
						</tr>
						</thead>
						<tbody>
						<tr>
							<td>{{ $planning->client }}</td>
							<td>{{ $planning->prod_des }}</td>
							<td>{{ $planning->instruction }}</td>
							<td><span class="badge bg-primary text-white">{{ $planning->qte_plan }}</span></td>
							<td><span class="badge bg-primary text-white">{{ $planning->qte_reel }}</span></td>
						</tr>
						</tbody>
					</table>
				</div>
			</div>

			<!-- Declaration Fields -->
			<div class="form-card">
				<div class="row">
					<div class="col-md-2">
						<label>Date Début</label>
						<input type="datetime-local" name="date_debut" class="form-control" required>
					</div>
					<div class="col-md-2">
						<label>Date Fin</label>
						<input type="datetime-local" name="date_fin" class="form-control" required>
					</div>
					<div class="col-md-2">
						<label>Quantité Fabriquée</label>
						<input type="number" name="qte_fab" class="form-control" value="0" min="0" required>
					</div>
					<div class="col-md-2">
						<label>Agent Production</label>
						<input type="number" name="Mat_prod" class="form-control" required>
					</div>
					<div class="col-md-2">
						<label>Agent Qualité</label>
						<input type="number" name="Mat_quality" class="form-control" required>
					</div>
					<div class="col-md-2">
						<label>Statut</label>
						<select name="statut" class="form-control" required>
							<option value="Planifié" {{ $currentStatus === 'Planifié' ? 'selected' : '' }}>Planifié</option>
							<option value="En cours" {{ $currentStatus === 'En cours' ? 'selected' : '' }}>En cours</option>
							<option value="Réalisé" {{ $currentStatus === 'Réalisé' ? 'selected' : '' }}>Réalisé</option>
							<option value="Suspendu" {{ $currentStatus === 'Suspendu' ? 'selected' : '' }}>Suspendu</option>
							<option value="Clotûré" {{ $currentStatus === 'Clotûré' ? 'selected' : '' }}>Clotûré</option>
						</select>
					</div>
					
					<div class="col-md-12">
						<label>Commentaire</label>
						<textarea name="Comment" class="form-control" rows="2"></textarea>
					</div>
				</div>
			</div>

			<!-- Quality Section -->
			<div class="form-card">
				<h5>Contrôle Qualité</h5>
				<div id="quality-rows">
					<div class="row mb-2 quality-row">
						<div class="col-md-3">
							<select name="component[]" class="form-control select2-component" >
								<option value="">-- Composant --</option>
								@foreach($components as $component)
									<option value="{{ $component }}">{{ $component }}</option>
								@endforeach
							</select>
						</div>
						<div class="col-md-2">
							<input type="number" name="qty_nc[]" class="form-control" placeholder="Quantité NC" >
						</div>
						<div class="col-md-2">
							<select name="default[]" class="form-control" >
								<option value="">-- Défaut --</option>
								<option value="cassé">Cassé</option>
								<option value="rayure">Rayure</option>
							</select>
						</div>
						<div class="col-md-4">
							<textarea name="comment[]" class="form-control" placeholder="Commentaire"></textarea>
						</div>

						<div class="col-md-1">
							<button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button>
						</div>
					</div>
				</div>
				<div class="text-right">
					<button type="button" id="addRow" class="btn btn-info btn-sm"><i class="fas fa-plus"></i> Ajouter</button>
				</div>
			</div>
		</form>
	</div>
@endsection

@section('js')
	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	<script>
		$(document).ready(function () {
			$('.select2-component').select2();

			$('#addRow').click(function () {
				$('#quality-rows').append(`
        <div class="row mb-2 quality-row">
            <div class="col-md-3">
                <select name="component[]" class="form-control select2-component" >
                    <option value="">-- Composant --</option>
                    @foreach($components as $component)
				<option value="{{ $component }}">{{ $component }}</option>
                    @endforeach
				</select>
            </div>
            <div class="col-md-2">
                <input type="number" name="qty_nc[]" class="form-control" placeholder="Quantité NC" >
            </div>
            <div class="col-md-2">
                <select name="default[]" class="form-control" >
                    <option value="">-- Défaut --</option>
                    <option value="cassé">Cassé</option>
                    <option value="rayure">Rayure</option>
                </select>
            </div>
            <div class="col-md-4">
                <textarea name="comment[]" class="form-control" placeholder="Commentaire"></textarea>
            </div>

            <div class="col-md-1">
                <button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button>
            </div>
        </div>`);
				$('.select2-component').select2();
			});

			$(document).on('click', '.remove-row', function () {
				$(this).closest('.quality-row').remove();
			});
		});
	</script>
@endsection
