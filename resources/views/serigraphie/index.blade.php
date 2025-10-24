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
	<div class="breadcrumb-header justify-content-between">
		<div class="my-auto">
			<div class="d-flex">
				<h4 class="content-title mb-0 my-auto">Déclarations Sérigraphie</h4>
			</div>
		</div>
	</div>
@endsection

@section('content')
	<div class="row">


		<div class="col-12">
			<div class="card">
				<div class="d-flex justify-content-center mt-4">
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
				<div class="card-body">
					<table id="serigraphieTable" class="table table-bordered table-striped">
						<thead>
						<tr>
							<th>OFID</th>
							<th>Commande</th>
							<th>Client</th>
							<th>Produit</th>
							<th>Quantité Planifiée</th>
							<th>Quantité Préparer</th>
							<th>Quantité Fabriquée</th>
							<th>Statut</th>
							<th>Actions</th>
						</tr>
						</thead>
						<tbody>
						@foreach($data as $row)
							<tr>
								<td>{{ $row->OFID }}</td>
								<td>{{ $row->commande }}</td>
								<td>{{ $row->client }}</td>
								<td>{{ $row->prod_des }}</td>
								<td>{{ $row->qte_plan }}</td>
								<td>{{ $row->qte_reel }}</td>
								<td>{{ $row->qte_fab ?? 0 }}</td>
								<td>
									@php
										$badgeClass = 'secondary'; // Default class if no conditions match

										if ($row->statut == 'Réalisé') {
											$badgeClass = 'success';
										} elseif ($row->statut == 'Planifié') {
											$badgeClass = 'primary';
										} elseif ($row->statut == 'En cours') {
											$badgeClass = 'warning';
										} elseif ($row->statut == 'Suspendu') {
											$badgeClass = 'danger';
										} elseif ($row->statut == 'Clotûré') {
											$badgeClass = 'info';
										}
									@endphp
									<span class="badge badge-{{ $badgeClass }}">
										{{ $row->statut }}
									</span>
								</td>
								<!-- Ajouter ce bouton dans la colonne Actions -->
							<td>
								<a href="{{ route('serigraphie.create', base64_encode($row->OFID)) }}" class="btn btn-warning btn-sm">
									<i class="mdi mdi-pencil"></i>
								</a>
								<button type="button" class="btn btn-info btn-sm view-declarations" data-ofid="{{ $row->OFID }}">
									<i class="mdi mdi-eye"></i>
								</button>
								<!-- NOUVEAU BOUTON REBUT -->
								<button type="button" class="btn btn-sm add-rebut" 
										style="background-color: #1e3a8a; color: white;"
										data-ofid="{{ $row->OFID }}" 
										data-commande="{{ $row->commande }}"
										data-product="{{ $row->prod_des }}"
										data-client="{{ $row->client }}">
									<i class="mdi mdi-alert-circle"></i>
								</button>
								<!-- NOUVEAU BOUTON HISTORIQUE REBUTS -->
								<button type="button" class="btn btn-secondary btn-sm view-rebuts" data-ofid="{{ $row->OFID }}">
									<i class="mdi mdi-history"></i>
								</button>
							</td>
							</tr>
						@endforeach
						</tbody>
					</table>
				</div>
			</div>

			<!-- Modal existant pour les déclarations -->
			<div class="modal fade" id="declarationsModal" tabindex="-1" role="dialog" aria-hidden="true">
				<div class="modal-dialog modal-xl">
					<div class="modal-content">
						<div class="modal-header bg-primary text-white">
							<h5 class="modal-title">Détails des Déclarations - OF: <span id="modalOFID"></span></h5>
							<button type="button" class="close" data-dismiss="modal">&times;</button>
						</div>
						<div class="modal-body">
							<table class="table table-bordered" id="declarationsTable">
								<thead>
								<tr>
									<th>Date Début</th>
									<th>Date Fin</th>
									<th>Quantité Fabriquée</th>
									<th>Commentaire</th>
									<th>A.Qualité</th>
									<th>A.Production</th>
									<th>Actions</th>
								</tr>
								</thead>
								<tbody></tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
			

			<!-- NOUVEAU MODAL POUR LES REBUTS -->
			<div class="modal fade" id="rebutModal" tabindex="-1" role="dialog" aria-hidden="true">
				<div class="modal-dialog modal-lg">
					<div class="modal-content">
						<div class="modal-header bg-primary text-white">
							<h5 class="modal-title">Déclaration Rebut - OF: <span id="rebutModalOFID"></span></h5>
							<button type="button" class="close text-white" data-dismiss="modal">&times;</button>
						</div>
						<form id="rebutForm">
							@csrf
							<div class="modal-body">
								<input type="hidden" id="rebut_ofid" name="OFID">
								
								<div class="card">
									<div class="card-body">
										<h6 class="card-title mb-4">Informations du rebut</h6>
										
										<div class="row">
											<div class="col-md-6">
												<div class="form-group">
													<label for="rebut_date">Date de déclaration</label>
													<input type="date" class="form-control" id="rebut_date" name="date_declaration" required readonly>
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group">
													<label for="rebut_quantite">Quantité</label>
													<input type="number" class="form-control" id="rebut_quantite" name="quantite" min="1" required>
												</div>
											</div>
										</div>
										
										<div class="row">
											<div class="col-md-6">
												<div class="form-group">
													<label for="rebut_composant">Composant</label>
													<select class="form-control" id="rebut_composant" name="composant_id">
														<option value="">Sélectionner un composant</option>
													</select>
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group">
													<label for="rebut_defaut">Liste défaut</label>
													<select class="form-control" id="rebut_defaut" name="defaut_id">
														<option value="">Sélectionner un défaut</option>
													</select>
												</div>
											</div>
										</div>
										
										<div class="form-group">
											<label for="rebut_commentaire">Commentaire</label>
											<textarea class="form-control" id="rebut_commentaire" name="commentaire" rows="3" placeholder="Commentaire optionnel..."></textarea>
										</div>
									</div>
								</div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-secondary" data-dismiss="modal">
									<i class="fas fa-times"></i> Annuler
								</button>
								<button type="submit" class="btn btn-primary">
									<i class="fas fa-save"></i> Enregistrer le rebut
								</button>
							</div>
						</form>
					</div>
				</div>
			</div>
			<!-- MODAL HISTORIQUE DES REBUTS - à ajouter après les autres modals -->
<div class="modal fade" id="rebutsHistoryModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-secondary text-white">
                <h5 class="modal-title">Historique des Rebuts - OF: <span id="rebutsHistoryOFID"></span></h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered" id="rebutsHistoryTable">
                    <thead>
                    <tr>
                        <th>Date Déclaration</th>
                        <th>Quantité</th>
                        <th>Composant</th>
                        <th>Défaut</th>
                        <th>Commentaire</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody></tbody>
                </table>
                <div id="noRebutsMessage" class="text-center text-muted" style="display: none;">
                    <p>Aucun rebut enregistré pour cet OF.</p>
                </div>
            </div>
        </div>
    </div>
</div>
		</div>
	</div>
@endsection

@section('js')
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
	<script src="{{ URL::asset('assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
	<script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.bootstrap4.js') }}"></script>
	<script>
		$(document).ready(function () {
			var table =$('#serigraphieTable').DataTable({
				destroy: true,
				paging: true,
				ordering: true,
				info: true,
				responsive: true,
				autoWidth: false,
				pageLength: 100,
				order: [], // Let server-side ordering take precedence
				language: {
					url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json"
				}
			});
			$(document).on('change', '.status-checkbox', function () {
				let selectedStatuses = $('.status-checkbox:checked')
						.map(function () {
							return $(this).val();
						}).get();

				if (selectedStatuses.length === 0) {
					table.column(7).search('').draw(); // Show all if none selected
				} else {
					let regex = selectedStatuses.join('|');
					table.column(7).search(regex, true, false).draw();
				}
			});
			$('.view-declarations').on('click', function () {
				const ofid = $(this).data('ofid');
				$('#modalOFID').text(ofid);
				$('#declarationsTable tbody').empty();

				// Encode the OFID properly for the URL
				const encodedOFID = encodeURIComponent(ofid).replace(/%2F/g, '/');

				$.ajax({
					url: `{{ url('/api/serigraphie-declarations-by-commande') }}/${encodedOFID}`,
					method: 'GET',
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					success: function(data) {
						// Sort data by date_debut if available
						data.sort((a, b) => {
							if (!a.date_debut) return 1;
							if (!b.date_debut) return -1;
							return new Date(b.date_debut) - new Date(a.date_debut);
						});

						data.forEach(row => {
							$('#declarationsTable tbody').append(`
								<tr data-id="${row.id}">
									<td contenteditable="true" class="editable" data-field="date_debut">${row.date_debut ?? ''}</td>
									<td contenteditable="true" class="editable" data-field="date_fin">${row.date_fin ?? ''}</td>
									<td contenteditable="true" class="editable" data-field="qte_fab">${row.qte_fab ?? 0}</td>
									<td contenteditable="true" class="editable" data-field="Comment">${row.Comment ?? ''}</td>
									<td contenteditable="true" class="editable" data-field="Mat_quality">${row.Mat_quality ?? ''}</td>
									<td contenteditable="true" class="editable" data-field="Mat_prod">${row.Mat_prod ?? ''}</td>
									<td>
										<button class="btn btn-sm btn-success save-edit"><i class="fas fa-save"></i></button>
										<button class="btn btn-sm btn-danger delete-row"><i class="fas fa-trash"></i></button>
									</td>
								</tr>
							`);
						});

						// Add total row
						const totalQteFab = data.reduce((sum, row) => sum + (parseInt(row.qte_fab) || 0), 0);
						$('#declarationsTable tbody').append(`
							<tr class="table-info">
								<td colspan="2"><strong>Total</strong></td>
								<td><strong>${totalQteFab}</strong></td>
								<td colspan="4"></td>
							</tr>
						`);

						$('#declarationsModal').modal('show');
					},
					error: function(jqXHR, textStatus, errorThrown) {
						console.error('Error:', jqXHR.status, textStatus, errorThrown);
						alert('Erreur lors du chargement des déclarations. Veuillez réessayer.');
					}
				});
			});
			$(document).on('click', '.save-edit', function () {
				let row = $(this).closest('tr');
				let id = row.data('id');
				let updatedData = {};

				row.find('.editable').each(function () {
					updatedData[$(this).data('field')] = $(this).text();
				});

				$.ajax({
					url: `/serigraphie/declarations/${id}/update`,
					method: 'POST',
					data: updatedData,
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					success: function(response) {
						if (response.success) {
							// Show success message
							alert('Mise à jour réussie.');
							
							// Refresh the modal data
							const ofid = $('#modalOFID').text();
							const encodedOFID = encodeURIComponent(ofid).replace(/%2F/g, '/');
							
							// Reload the declarations data
							$.ajax({
								url: `{{ url('/api/serigraphie-declarations-by-commande') }}/${encodedOFID}`,
								method: 'GET',
								success: function(data) {
									$('#declarationsTable tbody').empty();
									
									// Sort data by date_debut if available
									data.sort((a, b) => {
										if (!a.date_debut) return 1;
										if (!b.date_debut) return -1;
										return new Date(b.date_debut) - new Date(a.date_debut);
									});

									data.forEach(row => {
										$('#declarationsTable tbody').append(`
											<tr data-id="${row.id}">
												<td contenteditable="true" class="editable" data-field="date_debut">${row.date_debut ?? ''}</td>
												<td contenteditable="true" class="editable" data-field="date_fin">${row.date_fin ?? ''}</td>
												<td contenteditable="true" class="editable" data-field="qte_fab">${row.qte_fab ?? 0}</td>
												<td contenteditable="true" class="editable" data-field="Comment">${row.Comment ?? ''}</td>
												<td contenteditable="true" class="editable" data-field="Mat_quality">${row.Mat_quality ?? ''}</td>
												<td contenteditable="true" class="editable" data-field="Mat_prod">${row.Mat_prod ?? ''}</td>
												<td>
													<button class="btn btn-sm btn-success save-edit"><i class="fas fa-save"></i></button>
													<button class="btn btn-sm btn-danger delete-row"><i class="fas fa-trash"></i></button>
												</td>
											</tr>
										`);
									});

									// Add total row
									const totalQteFab = data.reduce((sum, row) => sum + (parseInt(row.qte_fab) || 0), 0);
									$('#declarationsTable tbody').append(`
										<tr class="table-info">
											<td colspan="2"><strong>Total</strong></td>
											<td><strong>${totalQteFab}</strong></td>
											<td colspan="4"></td>
										</tr>
									`);
								},
								error: function(jqXHR, textStatus, errorThrown) {
									console.error('Error:', jqXHR.status, textStatus, errorThrown);
									alert('Erreur lors du rechargement des données. Veuillez réessayer.');
								}
							});
						} else {
							alert('Erreur lors de la mise à jour. Veuillez réessayer.');
						}
					},
					error: function(jqXHR, textStatus, errorThrown) {
						console.error('Error:', jqXHR.status, textStatus, errorThrown);
						alert('Erreur lors de la mise à jour. Veuillez réessayer.');
					}
				});
			});

			$.ajaxSetup({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				}
			});

			$(document).on('click', '.delete-row', function () {
				let row = $(this).closest('tr');
				let id = row.data('id');

				if (confirm("Supprimer cette ligne ?")) {
					$.ajax({
						url: `/serigraphie/declarations/${id}/delete`,
						method: 'POST',
						success: () => {
							row.remove();
						}
					});
				}
			});

			// ===============================
			// NOUVEAU CODE POUR LES REBUTS
			// ===============================
			
			// Cache pour les données
			let componentsCache = {};
			let defautsCache = {};

			// Charger les défauts au chargement de la page
			loadDefauts();

			function loadDefauts() {
				$.ajax({
					url: '{{ route("serigraphie.get.defauts") }}',
					type: 'GET',
					success: function(data) {
						defautsCache = data;
					},
					error: function(xhr) {
						console.error('Erreur lors du chargement des défauts:', xhr);
					}
				});
			}

			function loadComponents(productName) {
				$.ajax({
					url: '{{ route("serigraphie.get.components") }}',
					type: 'GET',
					data: { product_name: productName },
					success: function(data) {
						componentsCache[productName] = data;
						populateComponentDropdown($('#rebut_composant'), data);
					},
					error: function(xhr) {
						console.error('Erreur lors du chargement des composants:', xhr);
						$('#rebut_composant').empty().append('<option value="">Erreur de chargement</option>');
					}
				});
			}

			function populateComponentDropdown(dropdown, data) {
				dropdown.empty().append('<option value="">Sélectionner un composant</option>');
				if (Array.isArray(data) && data.length > 0) {
					data.forEach(component => {
						dropdown.append(`<option value="${component.id}">[${component.component_code}] ${component.component_name}</option>`);
					});
				} else {
					dropdown.append('<option disabled>Aucun composant trouvé</option>');
				}
			}

			function populateDefautDropdown(dropdown, data) {
				dropdown.empty().append('<option value="">Sélectionner un défaut</option>');
				if (Array.isArray(data) && data.length > 0) {
					data.forEach(defaut => {
						dropdown.append(`<option value="${defaut.id}">${defaut.label}</option>`);
					});
				} else {
					dropdown.append('<option disabled>Aucun défaut trouvé</option>');
				}
			}

			// Ouvrir le modal de rebut
			$(document).on('click', '.add-rebut', function () {
				const ofid = $(this).data('ofid');
				const product = $(this).data('product');
				
				$('#rebut_ofid').val(ofid);
				$('#rebutModalOFID').text(ofid);
				
				// Réinitialiser le formulaire
				$('#rebutForm')[0].reset();
				$('#rebut_ofid').val(ofid);
				
				// Date actuelle
				const today = new Date().toISOString().split('T')[0];
				$('#rebut_date').val(today);
				
				// Charger les composants et défauts
				loadComponents(product);
				populateDefautDropdown($('#rebut_defaut'), defautsCache);
				
				$('#rebutModal').modal('show');
			});

			// Soumettre le formulaire de rebut
			$('#rebutForm').on('submit', function (e) {
				e.preventDefault();
				
				const formData = $(this).serialize();
				
				$.ajax({
					url: '{{ route("serigraphie.rebut.store") }}',
					method: 'POST',
					data: formData,
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					success: function(response) {
						if (response.success) {
							$('#rebutModal').modal('hide');
							alert('Rebut enregistré avec succès.');
						} else {
							alert('Erreur lors de l\'enregistrement du rebut.');
						}
					},
					error: function(jqXHR, textStatus, errorThrown) {
						console.error('Erreur:', jqXHR.status, textStatus, errorThrown);
						let errorMessage = 'Erreur lors de l\'enregistrement du rebut.';
						
						if (jqXHR.responseJSON && jqXHR.responseJSON.message) {
							errorMessage = jqXHR.responseJSON.message;
						}
						
						alert(errorMessage);
					}
				});
			});
		});
		// Ajouter ce code dans votre section JavaScript existante

// Ouvrir le modal d'historique des rebuts
// Remplacez cette partie dans votre JavaScript existant :

// Ouvrir le modal d'historique des rebuts
// Remplacez cette partie dans votre JavaScript :

$(document).on('click', '.view-rebuts', function () {
    const ofid = $(this).data('ofid');
    $('#rebutsHistoryOFID').text(ofid);
    $('#rebutsHistoryTable tbody').empty();
    $('#noRebutsMessage').hide();

    // SOLUTION 1: Encoder l'OFID en base64 comme pour les autres routes
    const encodedOFID = btoa(ofid); // Encoder en base64
    
    $.ajax({
        url: `/serigraphie/rebuts/${encodedOFID}`, 
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(data) {
            console.log('Données reçues:', data);
            
            if (data.length === 0) {
                $('#noRebutsMessage').show();
            } else {
                // Sort data by date_declaration desc
                data.sort((a, b) => {
                    return new Date(b.date_declaration) - new Date(a.date_declaration);
                });

                let totalQuantite = 0;

                data.forEach(row => {
                    totalQuantite += parseInt(row.quantite) || 0;
                    
                    const composantName = row.composant ? 
                        `[${row.composant.component_code}] ${row.composant.component_name}` : 
                        'N/A';
                    
                    const defautName = row.defaut ? row.defaut.label : 'N/A';
                    
                    $('#rebutsHistoryTable tbody').append(`
                        <tr data-id="${row.id}">
                            <td>${row.date_declaration}</td>
                            <td>${row.quantite}</td>
                            <td>${composantName}</td>
                            <td>${defautName}</td>
                            <td>${row.commentaire || ''}</td>
                            <td>
                                <button class="btn btn-sm btn-danger delete-rebut" data-id="${row.id}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `);
                });

                // Add total row
                $('#rebutsHistoryTable tbody').append(`
                    <tr class="table-warning">
                        <td><strong>Total</strong></td>
                        <td><strong>${totalQuantite}</strong></td>
                        <td colspan="4"></td>
                    </tr>
                `);
            }

            $('#rebutsHistoryModal').modal('show');
        },
        error: function(jqXHR, textStatus, errorThrown) {
            console.error('Error details:', {
                status: jqXHR.status,
                statusText: jqXHR.statusText,
                responseText: jqXHR.responseText,
                error: errorThrown
            });
            alert('Erreur lors du chargement de l\'historique des rebuts: ' + jqXHR.status);
        }
    });
});
// Supprimer un rebut
$(document).on('click', '.delete-rebut', function () {
    let rebutId = $(this).data('id');
    let row = $(this).closest('tr');

    if (confirm("Êtes-vous sûr de vouloir supprimer ce rebut ?")) {
        $.ajax({
            url: `/serigraphie/rebut/${rebutId}`,
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    row.remove();
                    alert('Rebut supprimé avec succès.');
                    
                    // Recalculer le total
                    let total = 0;
                    $('#rebutsHistoryTable tbody tr:not(.table-warning)').each(function() {
                        let quantite = parseInt($(this).find('td:eq(1)').text()) || 0;
                        total += quantite;
                    });
                    
                    // Mettre à jour la ligne total
                    $('#rebutsHistoryTable tbody tr.table-warning td:eq(1) strong').text(total);
                } else {
                    alert('Erreur lors de la suppression.');
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error('Error:', jqXHR.status, textStatus, errorThrown);
                alert('Erreur lors de la suppression du rebut.');
            }
        });
    }
});
	</script>
@endsection