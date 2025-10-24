@extends('layouts.master')

@section('css')
	<link href="{{ URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
	<link href="{{ URL::asset('assets/plugins/datatable/css/buttons.bootstrap4.min.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('assets/plugins/datatable/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" />
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
	<link href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css" rel="stylesheet">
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
			<div class="d-flex">
				<h4 class="content-title mb-0 my-auto">ORDRES DE PRE-FABRICATION</h4>
			</div>
		</div>
	</div>
@endsection

@section('content')
	<div class="row row-sm">
		<div class="col-xl-12">
			<div class="card">
				<div class="card-header pb-0">
					@if (session('success'))
						<div class="alert alert-success">{{ session('success') }}</div>
					@endif

					@if ($errors->any())
						<div class="alert alert-danger">
							<ul>
								@foreach ($errors->all() as $error)
									<li>{{ $error }}</li>
								@endforeach
							</ul>
						</div>
					@endif
				</div>
				<div class="card-body">
					<div class="d-flex justify-content-end mb-3 gap-2 flex-wrap">
						<button type="button" class="btn btn-primary me-2" data-toggle="modal" data-target="#ofModal">
							<i class="mdi mdi-plus"></i> Ajouter un OF
						</button>
						<button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#importModal">
							<i class="fas fa-upload"></i> Importer
						</button>
					</div>

					<div class="d-flex justify-content-center mt-4 mb-4">
						<div class="card shadow-sm" style="min-width: 70%;">
							<div class="card-body p-3">
								<div class="row align-items-center">
									<!-- ✅ Status Filters -->
									<div class="col-md-8 mb-2 mb-md-0">
										<div class="d-flex flex-wrap align-items-center">
											<span class="font-weight-bold mr-3">📌 Statut :</span>
											<div class="form-check form-check-inline">
												<input class="form-check-input status-checkbox" type="checkbox" value="Planifié" id="statusPlanifie">
												<label class="form-check-label" for="statusPlanifie">Planifié</label>
											</div>
											<div class="form-check form-check-inline">
												<input class="form-check-input status-checkbox" type="checkbox" value="En cours" id="statusEnCours">
												<label class="form-check-label" for="statusEnCours">En cours</label>
											</div>
											<div class="form-check form-check-inline">
											<input class="form-check-input status-checkbox" type="checkbox" value="Préparé" id="statusPrepare">
											<label class="form-check-label" for="statusPrepare">Préparé</label>
										</div>
											<div class="form-check form-check-inline">
												<input class="form-check-input status-checkbox" type="checkbox" value="Réalisé" id="statusRealise">
												<label class="form-check-label" for="statusRealise">Réalisé</label>
											</div>
											<div class="form-check form-check-inline">
												<input class="form-check-input status-checkbox" type="checkbox" value="Suspendu" id="statusSuspendu">
												<label class="form-check-label" for="statusSuspendu">Suspendu</label>
											</div>
											<div class="form-check form-check-inline">
												<input class="form-check-input status-checkbox" type="checkbox" value="Clotûré" id="statusCloture">
												<label class="form-check-label" for="statusCloture">Clotûré</label>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="table-responsive">
						<table class="table text-md-nowrap" id="fabOrdersTable">
							<thead>
							<tr>
								<th>Client</th>
								<th>Commande</th>
								<th>OFID</th>
								<th>Produit</th>
								<th>Date Planifiée</th>
								<th>Quantité Planifiée</th>
								<th>Statut</th>
								<th>Instruction</th>
								<th>Action</th>
							</tr>
							</thead>
							<tbody></tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- Modal add OF -->
	<div class="modal fade" id="ofModal" tabindex="-1" role="dialog" aria-labelledby="ofModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
			<form id="ofForm" action="{{ route('ofplanning.store') }}" method="POST" class="modal-content needs-validation" novalidate>
				<input type="hidden" name="id" id="of_id">
				<input type="hidden" name="prod_des" id="prod_des">

				@csrf

				<div class="modal-header bg-primary text-white">
					<h5 class="modal-title" id="ofModalLabel">Ajouter une commande</h5>
					<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
						<span>&times;</span>
					</button>
				</div>

				<div class="modal-body">
					<div id="formResponse" class="alert d-none mt-2"></div>

					<div class="form-row">
						<div class="form-group col-md-6">
							<label>Référence OF</label>
							<input type="text" name="OFID" class="form-control" required>
						</div>

						<div class="form-group col-md-6">
							<label>Client</label>
							<select name="client" class="form-control" required>
								@foreach($clients as $client)
									<option value="{{ $client->name }}">{{ $client->name }}</option>
								@endforeach
							</select>
						</div>
					</div>

					<div class="form-row">
						<div class="form-group col-md-6">
							<label>Produit</label>
							<select name="prod_ref" class="form-control" required onchange="updateProductDesc(this)">
								@foreach($products->unique('ref_id') as $product)
									<option value="{{ $product->ref_id }}" data-search="{{ $product->ref_id }}"
											data-descomp="{{ $product->product_name }}">
										{{ $product->product_name }}
									</option>
								@endforeach
							</select>
						</div>

						<div class="form-group col-md-6">
							<label>Commande</label>
							<select name="commande" class="form-control" required>
								@foreach($commandes as $cmd)
									<option value="{{ $cmd }}">{{ $cmd }}</option>
								@endforeach
							</select>
						</div>
					</div>

					<div class="form-row">
						<div class="form-group col-md-6">
							<label>Qty Planifié</label>
							<input type="number" name="qte_plan" class="form-control" required min="1">
						</div>

						<div class="form-group col-md-6">
							<label>Qty Réel</label>
							<input type="number" name="qte_reel" class="form-control" disabled min="0">
														<input type="hidden" name="priority" value="0">

						</div>
					</div>

					<div class="form-row">
						<div class="form-group col-md-6">
							<label>Statut</label>
							<select name="statut" class="form-control" required>
								<option value="Planifié">Planifié</option>
								<option value="En cours">En cours</option>
								<option value="Réalisé">Réalisé</option>
								<option value="Suspendu">Suspendu</option>
								<option value="Clotûré">Clotûré</option>
							</select>
						</div>
						<div class="form-group col-md-6">
							<label>Date Planifiée</label>
							<input type="date" name="date_planifie" class="form-control" required>
						</div>
					</div>


					<div class="form-group">
						<label>Instruction</label>
						<textarea name="instruction" class="form-control" rows="2" maxlength="500"></textarea>
					</div>

					<div class="form-group">
						<label>Commentaire</label>
						<textarea name="comment" class="form-control" rows="3" maxlength="800"></textarea>
					</div>
				</div>

				<div class="modal-footer bg-light">
					<button type="submit" id="modalSubmitBtn" class="btn btn-success">
						💾 Enregistrer
					</button>
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
				</div>
			</form>
		</div>
	</div>
    <!-- Modal import OF -->
	<div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="importModalLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<form action="{{ route('ofplanning.import') }}" method="POST" enctype="multipart/form-data">
				@csrf
				<div class="modal-content">
					<div class="modal-header bg-primary text-white">
						<h5 class="modal-title">Importer un fichier Excel</h5>
						<button type="button" class="close text-white" data-dismiss="modal">&times;</button>
					</div>
					<div class="modal-body">
						<div class="form-group">
							<label>Fichier Excel (.xlsx)</label>
							<input type="file" name="import_file" class="form-control" required accept=".xlsx">
						</div>
					</div>
					<div class="modal-footer">
						<button type="submit" class="btn btn-success">Importer</button>
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
					</div>
				</div>
			</form>
		</div>
	</div>

@endsection

@section('js')
	<script src="{{ URL::asset('assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	<script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.bootstrap4.js') }}"></script>
	<!-- Buttons and Excel export dependencies -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>

	<script>
		$(document).ready(function () {
			// Init DataTable
			var table = $('#fabOrdersTable').DataTable({
				destroy: true,
				processing: true,
				serverSide: false,
				ajax: "{{ route('ofplanning.index') }}",
				pageLength: 100,
				dom: 'Bfrtip',
				buttons: [
					{
						extend: 'excelHtml5',
						text: '<i class="fas fa-file-excel"></i> Export Excel',
						titleAttr: 'Exporter en Excel',
						className: 'btn btn-success mb-3'
					}
				],
				columns: [
					{ data: 'client' },
					{ data: 'commande' },
					{ data: 'OFID' },
					{ data: 'prod_des' },
					{ data: 'date_planifie' },
					{ data: 'qte_plan' },
					{ data: 'statut',
					  render: function (data, type, row) {
						let badgeClass = 'secondary';
						switch (data) {
							case 'Réalisé':
								badgeClass = 'success';
								break;
							case 'Planifié':
								badgeClass = 'primary';
								break;
							case 'En cours':
								badgeClass = 'warning';
								break;
							case 'Suspendu':
								badgeClass = 'danger';
								break;
							case 'Clotûré':
								badgeClass = 'info';
								break;
						}
						return `<span class="badge badge-${badgeClass}">${data}</span>`;
					  }
					},
					{ data: 'instruction' },
					{
						data: null,
						orderable: false,
						searchable: false,
						render: function (data, type, row) {
							return `
                    <button class="btn btn-sm btn-primary edit-btn" data-id="${row.id}">
                        <i class="mdi mdi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-danger delete-btn ml-1" data-id="${row.id}">
                        <i class="mdi mdi-delete"></i>
                    </button>
                `;
						}
					}
				],
				language: {
					url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json"
				}
			});

			// Ensure prod_des is initialized on page load
			const initialSelect = document.querySelector('[name="prod_ref"]');
			if (initialSelect) {
				updateProductDesc(initialSelect);
			}

			// Handle AJAX form submission
			$('#ofForm').on('submit', function (e) {
				e.preventDefault();
				const form = $(this);
				const url = form.attr('action');
				const formData = form.serialize();

				$('#formResponse').removeClass('alert-success alert-danger').addClass('d-none').text('');

				$.ajax({
					type: "POST",
					url: url,
					data: formData,
					success: function (response) {
						$('#formResponse')
								.removeClass('d-none')
								.addClass('alert alert-success')
								.text('Commande ajoutée avec succès.');

						if ($.fn.DataTable.isDataTable('#fabOrdersTable')) {
							$('#fabOrdersTable').DataTable().ajax.reload();
						}

						setTimeout(function () {
							$('#ofModal').modal('hide');
							form[0].reset();
							updateProductDesc(document.querySelector('[name="prod_ref"]'));
						}, 1000);
					},
					error: function (xhr) {
						let message = "Erreur lors de l'ajout.";
						if (xhr.responseJSON && xhr.responseJSON.errors) {
							const errors = xhr.responseJSON.errors;
							if (errors.OFID && errors.OFID.length > 0) {
								message = errors.OFID[0]; // ← ceci affichera : "Cet OF est déjà inséré, veuillez en choisir un autre."
							} else {
								for (let key in errors) {
									if (errors[key].length > 0) {
										message = errors[key][0];
										break;
									}
								}
							}
						}
						$('#formResponse')
							.removeClass('d-none')
							.addClass('alert alert-danger')
							.text(message);
					}

				});
			});

			// Add status filter functionality
			$(document).on('change', '.status-checkbox', function () {
				let selectedStatuses = $('.status-checkbox:checked')
						.map(function () {
							return $(this).val();
						}).get();

				if (selectedStatuses.length === 0) {
					table.column(6).search('').draw(); // Show all if none selected (6 is the status column index)
				} else {
					let regex = selectedStatuses.join('|');
					table.column(6).search(regex, true, false).draw();
				}
			});
		});

		function matchCustom(term, text, option) {
			const searchText = $(option).data('search') || '';
			return searchText.toLowerCase().indexOf(term.toLowerCase()) > -1;
		}

		$('#ofModal').on('shown.bs.modal', function () {
			$('[name="prod_ref"]').select2({
				placeholder: "Sélectionner un produit",
				width: '100%',
				allowClear: true,
				dropdownParent: $('#ofModal'),
				matcher: function(params, data) {
					if ($.trim(params.term) === '') {
						return data;
					}
					if (typeof data.element === 'undefined') {
						return null;
					}
					const $element = $(data.element);
					const searchText = $element.data('search') || '';
					if (searchText.toLowerCase().indexOf(params.term.toLowerCase()) > -1) {
						return data;
					}
					return null;
				}
			});

			$('[name="commande"]').select2({
				placeholder: "Sélectionner une commande",
				width: '100%',
				allowClear: true,
				dropdownParent: $('#ofModal')
			});
		});

		function updateProductDesc(select) {
			const selectedOption = select.options[select.selectedIndex];
			const descomp = selectedOption.getAttribute('data-descomp');
			document.getElementById('prod_des').value = descomp;
		}
		$(document).on('click', '.delete-btn', function () {
			const id = $(this).data('id');

			if (confirm('Voulez-vous vraiment supprimer cette commande ?')) {
				$.ajax({
					url: `/ofplanning/${id}`,
					type: 'DELETE',
					data: {
						_token: '{{ csrf_token() }}'
					},
					success: function (response) {
						alert(response.message);
						$('#fabOrdersTable').DataTable().ajax.reload();
					},
					error: function () {
						alert('Erreur lors de la suppression.');
					}
				});
			}
		});
		$(document).on('click', '.edit-btn', function () {
			const id = $(this).data('id');

			$.ajax({
				url: `/ofplanning/${id}`,
				type: 'GET',
				success: function (data) {
					// Fill form fields
					$('#of_id').val(data.id);
					$('[name="OFID"]').val(data.OFID);
					$('[name="prod_ref"]').val(data.prod_ref);
					$('#prod_des').val(data.prod_des);
					$('[name="client"]').val(data.client);
					$('[name="commande"]').val(data.commande);
					$('[name="qte_plan"]').val(data.qte_plan);
					$('[name="qte_reel"]').val(data.qte_reel);
					$('[name="statut"]').val(data.statut);
					$('[name="date_planifie"]').val(data.date_planifie);
					$('[name="instruction"]').val(data.instruction);
					$('[name="comment"]').val(data.comment);
					$('#ofModalLabel').text('Modifier la commande');
					$('#modalSubmitBtn').html('✏️ Mettre à jour');
					$('#ofModal').modal('show');
				},
				error: function () {
					alert('Erreur lors du chargement des données.');
				}
			});
		});

		$('.btn-primary[data-target="#ofModal"]').on('click', function () {
			$('#ofForm')[0].reset();
			$('#of_id').val('');
			$('#formResponse').addClass('d-none').text('');

			$('#ofModalLabel').text('Ajouter une commande');
			$('#modalSubmitBtn').html('💾 Enregistrer');

			updateProductDesc(document.querySelector('[name="prod_ref"]'));
		});

	</script>

@endsection
