<!-- Section Head -->
@include("sections.admin.head")
<body>
	<!-- Section Loader -->
	<div id="page-loader" class="fade show">
		<span class="spinner"></span>
	</div>

	<div id="page-container" class="fade page-sidebar-fixed page-header-fixed">
		<!-- Section Menu Haut -->
		@include("sections.admin.menuHaut")

		<!-- Section Menu Gauche -->
        @include("sections.admin.menuGauche")

		<!-- Section Content -->
        <div id="content" class="content">

			<h1 class="page-header fw-bold">Gestion Des Apropos</h1>

			<div class="panel panel-inverse">
				<div class="panel-heading">
					<h4 class="panel-title">Liste Des Apropos</h4>
					<div class="panel-heading-btn">
						<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default" data-click="panel-expand"><i class="fa fa-expand"></i></a>
						<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success" data-click="panel-reload"><i class="fa fa-redo"></i></a>
						<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning" data-click="panel-collapse"><i class="fa fa-minus"></i></a>
						<a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger" data-click="panel-remove"><i class="fa fa-times"></i></a>
					</div>
				</div>

				<div class="panel-body">
					<table id="data-table-default" class="table table-striped table-bordered table-hover table-td-valign-middle">
						<thead class="bg-dark text-white">
							<tr>
								<th width="1%" class="text-center">#</th>
								<th class="text-nowrap text-center">Photo 1</th>
								<th class="text-nowrap text-center">Photo 2</th>
								<th class="text-nowrap">Description 1</th>
								<th class="text-nowrap">Description 2</th>
								<th class="text-nowrap text-center">État</th>
								<th class="text-nowrap text-center">Créér le</th>
								<th class="text-nowrap text-center">Modifié le</th>
								<th width="1%" data-orderable="false" class="text-center">Actions</th>
							</tr>
						</thead>
						<tbody>
							@foreach($apropos as $apropo)
                                <tr class="odd gradeX hover-highlight">
                                    <!-- Numéro d'ordre -->
                                    <td width="1%" class="f-w-600 text-inverse text-center">{{ $loop->iteration }}</td>

                                    <!-- Photo 1 du apropos -->
                                    <td class="text-center">
                                        @if ($apropo->photo1)
                                            <img src="{{ asset($apropo->photo1) }}"
                                            alt="{{ $apropo->nom }}" class="img-thumbnail"
                                            style="width: 60px; height:60px; object-fit:cover; border-radius:5px;">
                                        @else
                                            <span class="badge badge-secondary badge-pill">
                                                <i class="fa fa-image"></i>Aucune photo
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Photo 2 du apropos -->
                                    <td class="text-center">
                                        @if ($apropo->photo2)
                                            <img src="{{ asset($apropo->photo2) }}"
                                            alt="{{ $apropo->nom }}" class="img-thumbnail"
                                            style="width: 60px; height:60px; object-fit:cover; border-radius:5px;">
                                        @else
                                            <span class="badge badge-secondary badge-pill">
                                                <i class="fa fa-image"></i>Aucune photo
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Description 1 -->
                                    <td>
                                        <span data-toggle="tooltip" data-placement="top" title="{{$apropo->description1}}" class="text-muted">
                                            {{ Str::limit($apropo->description1, 50) ?? 'Non renseigné' }}
                                        </span>
                                    </td>

                                    <!-- Description 2 -->
                                    <td>
                                        <span data-toggle="tooltip" data-placement="top" title="{{$apropo->description2}}" class="text-muted">
                                            {{ Str::limit($apropo->description2, 50) ?? 'Non renseigné' }}
                                        </span>
                                    </td>

                                    <!-- État -->
                                    <td class="text-center">
                                        <span class="badge badge-{{ $apropo->etat == 'Actif' ? 'success' : 'danger' }} badge-pill">
                                            <i class="fa fa-{{ $apropo->etat == 'Actif' ? 'check-circle' : 'times-circle' }}"></i>
                                            {{ $apropo->etat }}
                                        </span>  
                                    </td>

                                    <!-- Créer le -->
                                    <td class="text-center">
                                        <span class="text-muted">{{ date('d/m/Y H:i:s'), strtotime($apropo->created_at) }}<br>
                                            par {{ $apropo->user->email ?? ''}}
                                        </span>
                                    </td>

                                    <!-- Modifier le -->
                                    <td class="text-center">
                                        @if ($apropo->updated_at)
                                            <span class="text-muted">{{ date('d/m/Y H:i:s'), strtotime($apropo->updated_at) }}<br>
                                                par {{ $apropo->user->email ?? ''}}
                                            </span>
                                        @else
                                            <span class='text-danger f-w-700'>Jamais modifier</span>
                                        @endif
                                    </td>

                                    <!-- Actions -->
                                    <td width="1%" class="text-center">
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-xs btn-warning" title="Modifier"
                                                onclick="openEditModal({{ $apropo->id }})"
                                                data-photo1="{{ $apropo->photo1 }}"
                                                data-photo2="{{ $apropo->photo2 }}"
                                                data-description1="{{ $apropo->description1 }}"
                                                data-description2="{{ $apropo->description2 }}"
                                                data-etat="{{ $apropo->etat }}">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                            @if($apropo->etat == 'Actif')
                                                <button type="button" class="btn btn-xs btn-danger" title="Désactiver" onclick="confirmDeactivate({{ $apropo->id }}, '{{ $apropo->nom }}')">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-xs btn-success" title="Activer" onclick="confirmActivate({{ $apropo->id }}, '{{ $apropo->nom }}')">
                                                    <i class="fa fa-check"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
							@endforeach
						</tbody>
					</table>
				</div>
			</div>
		</div>

		<!-- Section Config -->
        @include("sections.admin.config")

		<!-- Section scroll to top  -->
		<a href="javascript:;" class="btn btn-icon btn-circle btn-success btn-scroll-to-top fade" data-click="scroll-top"><i class="fa fa-angle-up"></i></a>
	</div>

	<!-- Modal d'édition -->
	<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content bg-dark text-white">
				<div class="modal-header bg-black border-secondary">
					<h5 class="modal-title text-white" id="editModalLabel">
						<i class="fa fa-edit"></i> Modifier l'apropos
					</h5>
					<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<form id="editForm" method="POST" enctype="multipart/form-data">
					@csrf
					@method('PUT')
					<div class="modal-body bg-white">
						<div class="row">
                            {{-- photo1 --}}
							<div class="col-md-6">
								<div class="form-group">
									<label for="edit_photo1" class="form-label text-dark">
										<i class="fa fa-code text-primary"></i> photo1 du apropos *
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-primary text-white">
												<i class="fa fa-code"></i>
											</span>
										</div>
										<input type="file" class="form-control" id="edit_photo1" name="photo1" placeholder="Entrez photo1 du apropos">
									</div>
								</div>
							</div>

                            {{-- photo2 --}}
							<div class="col-md-6">
								<div class="form-group">
									<label for="edit_photo2" class="form-label text-dark">
										<i class="fa fa-code text-primary"></i> photo2 du apropos *
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-primary text-white">
												<i class="fa fa-code"></i>
											</span>
										</div>
										<input type="file" class="form-control" id="edit_photo2" name="photo2" placeholder="Entrez photo2 du apropos">
									</div>
								</div>
							</div>

						</div>
						<div class="row">
                            {{-- Description 1 --}}
							<div class="col-md-12">
								<div class="form-group">
									<label for="edit_description1" class="form-label text-dark">
										<i class="fa fa-align-left text-warning"></i> Description 1
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-warning text-white">
												<i class="fa fa-align-left"></i>
											</span>
										</div>
										<textarea class="form-control" id="edit_description1" name="description1" rows="3" placeholder="Premiere Description de l'apropos"></textarea>
									</div>
								</div>
							</div>

                            {{-- Description 2 --}}
							<div class="col-md-12">
								<div class="form-group">
									<label for="edit_description2" class="form-label text-dark">
										<i class="fa fa-align-left text-warning"></i> Description 2
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-warning text-white">
												<i class="fa fa-align-left"></i>
											</span>
										</div>
										<textarea class="form-control" id="edit_description2" name="description2" rows="3" placeholder="Deuxieme Description de l'apropos"></textarea>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
                            {{-- Etat --}}
							<div class="col-md-6">
								<div class="form-group">
									<label for="edit_etat" class="form-label text-dark">
										<i class="fa fa-toggle-on text-primary"></i> État *
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-primary text-white">
												<i class="fa fa-toggle-on"></i>
											</span>
										</div>
										<select class="form-control" id="edit_etat" name="etat" required>
											<option value="">Sélectionnez l'état</option>
											<option value="Actif">Actif</option>
											<option value="Inactif">Inactif</option>
										</select>
									</div>
								</div>
							</div>
						</div>
					</div>
                    {{-- Buttons --}}
					<div class="modal-footer bg-dark border-secondary">
						<button type="button" class="btn btn-secondary btn-lg" data-dismiss="modal">
							<i class="fa fa-times-circle"></i> Annuler
						</button>
						<button type="button" class="btn btn-success btn-lg" onclick="confirmEdit()">
							<i class="fa fa-save"></i> Enregistrer les modifications
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>

    <!-- Section Script -->
    @include("sections.admin.script")

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Style CSS --}}
	<style>
		/* Améliorations du design du tableau */
		.table-hover tbody tr:hover {
			background-color: #f8f9fa !important;
			transform: scale(1.01);
			transition: all 0.2s ease;
			box-shadow: 0 2px 8px rgba(0,0,0,0.1);
		}

		.badge-pill {
			border-radius: 50rem;
			padding: 0.5em 1em;
		}

		.table thead th {
			border-bottom: 2px solid #dee2e6;
			font-weight: 600;
			text-align: center;
			font-size: 0.9rem;
			letter-spacing: 0.3px;
		}

		.table tbody td {
			vertical-align: middle;
			padding: 1rem 0.75rem;
		}

		.btn-group .btn {
			margin: 0 2px;
			border-radius: 4px;
		}

		.text-muted {
			color: #6c757d !important;
		}

		.font-weight-bold {
			font-weight: 600 !important;
		}

		/* Animation pour les badges */
		.badge {
			transition: all 0.3s ease;
		}

		.badge:hover {
			transform: translateY(-2px);
			box-shadow: 0 4px 8px rgba(0,0,0,0.2);
		}

		/* Améliorations du modal */
		.modal-content {
			border-radius: 15px;
			box-shadow: 0 10px 30px rgba(0,0,0,0.3);
		}

		.modal-header {
			border-radius: 15px 15px 0 0;
		}

		.modal-footer {
			border-radius: 0 0 15px 15px;
		}

		.input-group-text {
			border: none;
			font-weight: 600;
		}

		.form-control {
			border-left: none;
			border-radius: 0 5px 5px 0;
		}

		.form-control:focus {
			border-color: #80bdff;
			box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
		}

		.input-group-prepend .input-group-text {
			border-radius: 5px 0 0 5px;
		}

		.btn-lg {
			padding: 12px 24px;
			font-size: 16px;
			border-radius: 8px;
		}

		.form-label {
			font-weight: 600;
			margin-bottom: 8px;
		}

		.form-label i {
			margin-right: 8px;
		}

		/* Animation pour les champs */
		.form-control {
			transition: all 0.3s ease;
		}

		.form-control:focus {
			transform: translateY(-2px);
			box-shadow: 0 4px 12px rgba(0,0,0,0.15);
		}

		/* Style pour la barre de progression */
		.progress {
			background-color: #e9ecef;
			border-radius: 10px;
		}

		.progress-bar {
			font-weight: bold;
			font-size: 12px;
			line-height: 25px;
		}
	</style>

	<script>
		function openEditModal(id) {
			// Récupérer le bouton cliqué
			var button = event.target.closest('button');

			// Récupérer les données depuis les attributs data
			var photo1 = button.getAttribute('data-photo1');
			var photo2 = button.getAttribute('data-photo2');
			var description1 = button.getAttribute('data-description1');
			var description2 = button.getAttribute('data-description2');
			var etat = button.getAttribute('data-etat');

			// Remplir le formulaire avec les données
			document.getElementById('edit_photo1').file = photo1 || '';
			document.getElementById('edit_photo2').file = photo2 || '';
			document.getElementById('edit_description1').value = description1 || '';
			document.getElementById('edit_description2').value = description2 || '';
			document.getElementById('edit_etat').value = etat || '';

			// Mettre à jour l'action du formulaire
			document.getElementById('editForm').action = '/admin/apropos/' + id;

			// Afficher le modal
			$('#editModal').modal('show');
		}

        //Afficher le modal qui permet d'ajouter Un apropos
		function openAddModal() {
			// Réinitialiser le formulaire
			document.getElementById('addForm').reset();

			// Afficher le modal
			$('#addModal').modal('show');
		}

		// Fonction de confirmation pour désactiver Un apropos
		function confirmDeactivate(id, nom) {
			Swal.fire({
				title: 'Êtes-vous sûr ?',
				text: `Voulez-vous vraiment désactiver l\'apropos "${nom}" ?`,
				icon: 'warning',
				showCancelButton: true,
				confirmButtonColor: '#d33',
				cancelButtonColor: '#3085d6',
				confirmButtonText: 'Oui, désactiver !',
				cancelButtonText: 'Annuler'
			}).then((result) => {
				if (result.isConfirmed) {
					// Créer un formulaire temporaire pour l'envoi
					var form = document.createElement('form');
					form.method = 'POST';
					form.action = '/admin/apropos/' + id;

					var csrfToken = document.createElement('input');
					csrfToken.type = 'hidden';
					csrfToken.name = '_token';
					csrfToken.value = '{{ csrf_token() }}';

					var methodField = document.createElement('input');
					methodField.type = 'hidden';
					methodField.name = '_method';
					methodField.value = 'DELETE';

					form.appendChild(csrfToken);
					form.appendChild(methodField);
					document.body.appendChild(form);
					form.submit();
				}
			});
		}

		// Fonction de confirmation pour activer Un apropos
		function confirmActivate(id) {
			Swal.fire({
				title: 'Activer l\'apropos',
				text: `Voulez-vous activer l\'apropos " ?`,
				icon: 'question',
				showCancelButton: true,
				confirmButtonColor: '#28a745',
				cancelButtonColor: '#6c757d',
				confirmButtonText: 'Oui, activer !',
				cancelButtonText: 'Annuler'
			}).then((result) => {
				if (result.isConfirmed) {
					// Créer un formulaire temporaire pour l'envoi
					var form = document.createElement('form');
					form.method = 'POST';
					form.action = '/admin/apropos/' + id + '/activate';

					var csrfToken = document.createElement('input');
					csrfToken.type = 'hidden';
					csrfToken.name = '_token';
					csrfToken.value = '{{ csrf_token() }}';

					var methodField = document.createElement('input');
					methodField.type = 'hidden';
					methodField.name = '_method';
					methodField.value = 'PATCH';

					form.appendChild(csrfToken);
					form.appendChild(methodField);
					document.body.appendChild(form);
					form.submit();
				}
			});
		}

		// Fonction de confirmation pour modifier Un apropos
		function confirmEdit() {
			// Récupérer le nom depuis le formulaire
			// var nom = document.getElementById('edit_nom').value;

			Swal.fire({
				title: 'Confirmer la modification',
				text: `Voulez-vous enregistrer les modifications pour l\'apropos ?`,
				icon: 'question',
				showCancelButton: true,
				confirmButtonColor: '#28a745',
				cancelButtonColor: '#6c757d',
				confirmButtonText: 'Oui, enregistrer !',
				cancelButtonText: 'Annuler'
			}).then((result) => {
				if (result.isConfirmed) {
					// Soumettre le formulaire
					document.getElementById('editForm').submit();
				}
			});
		}
	</script>
</body>
</html>
