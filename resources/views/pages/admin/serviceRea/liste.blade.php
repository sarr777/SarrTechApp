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

            <ol class="breadcrumb float-xl-right">
				<li class="breadcrumb-item">
                    <a href="javascript:;" class="btn btn-dark text-white fw-bold" onclick="openAddModal()">
                        <i class="fa fa-plus"></i> &nbsp;
                        Ajouter Un service ou réalisation
                    </a>
                </li>
			</ol>

			<h1 class="page-header fw-bold">Gestion Des Services ou Réalisations</h1>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

			<div class="panel panel-inverse">
				<div class="panel-heading">
					<h4 class="panel-title">Liste Des Services ou Realisations</h4>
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
								<th class="text-nowrap text-center">Photo</th>
								<th class="text-nowrap text-center">Nom</th>
								<th class="text-nowrap">Description </th>
								<th class="text-nowrap text-center">Type </th>
								<th class="text-nowrap">Date</th>
								<th class="text-nowrap">Technologie</th>
								<th class="text-nowrap">Niveau</th>
								<th class="text-nowrap text-center">État</th>
								<th class="text-nowrap text-center">Créér le</th>
								<th class="text-nowrap text-center">Modifié le</th>
								<th width="1%" data-orderable="false" class="text-center">Actions</th>
							</tr>
						</thead>
						<tbody>
							@foreach($serviceReas as $serviceRea)
                                <tr class="odd gradeX hover-highlight">
                                    <!-- Numéro d'ordre -->
                                    <td width="1%" class="f-w-600 text-inverse text-center">{{ $loop->iteration }}</td>

                                    <!-- Photo  du Service ou Realisation -->
                                    <td class="text-center">
                                        @if ($photo = $serviceRea->photo1 ?? $serviceRea->photo2)
                                            <img src="{{ asset($photo) }}"
                                            alt="{{ $serviceRea->nom }}" class="img-thumbnail"
                                            style="width: 60px; height:60px; object-fit:cover; border-radius:5px;">
                                        @else
                                            <span class="badge badge-secondary badge-pill">
                                                <i class="fa fa-image"></i>Aucune photo
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Non -->
                                    <td>
                                        <span class="text-muted">{{ $serviceRea->nom }}</span>
                                    </td>

                                    <!-- Description  -->
                                    <td>
                                        <span data-toggle="tooltip" data-placement="top" title="{{$serviceRea->description}}" class="text-muted">
                                            {{ Str::limit($serviceRea->description, 50) ?? 'Non renseigné' }}
                                        </span>
                                    </td>

                                    <!-- Type -->
                                    <td class="text-center">
                                        <span class="badge badge-{{ $serviceRea->type == 'Service' ? 'primary' : ($serviceRea->type == 'Realisation' ? 'info' : 'success') }} badge-pill">
                                            {{ $serviceRea->type }}
                                        </span>
                                    </td>

                                    <!-- Date  -->
                                    <td class="text-center">
                                        <span class="text-muted">{{ date('d/m/Y H:i:s'), strtotime($serviceRea->date) }}</span>
                                    </td>

                                    <!-- Technologie -->
                                    <td>
                                        <span class="text-muted">{{ $serviceRea->technologie }}</span>
                                    </td>

                                    <!-- Niveau -->
                                    <td class="text-center">
                                        <div class="progress" style="height: 25px;">
                                            <div class="progress-bar
                                                @if($serviceRea->niveau >= 80) bg-success
                                                @elseif($serviceRea->niveau >= 60) bg-info
                                                @elseif($serviceRea->niveau >= 40) bg-warning
                                                @else bg-danger
                                                @endif"
                                                role="progressbar"
                                                style="width: {{ $serviceRea->niveau }}%;"
                                                aria-valuenow="{{ $serviceRea->niveau }}"
                                                aria-valuemin="0"
                                                aria-valuemax="100">
                                                {{ $serviceRea->niveau }}%
                                            </div>
                                        </div>
                                    </td>

                                    <!-- État -->
                                    <td class="text-center">
                                        <span class="badge badge-{{ $serviceRea->etat == 'Actif' ? 'success' : 'danger' }} badge-pill">
                                            <i class="fa fa-{{ $serviceRea->etat == 'Actif' ? 'check-circle' : 'times-circle' }}"></i>
                                            {{ $serviceRea->etat }}
                                        </span>
                                    </td>

                                    <!-- Créer le -->
                                    <td class="text-center">
                                        <span class="text-muted">{{ date('d/m/Y H:i:s'), strtotime($serviceRea->created_at) }}<br>
                                            par {{ $serviceRea->user->email ?? ''}}
                                        </span>
                                    </td>

                                    <!-- Modifier le -->
                                    <td class="text-center">
                                        @if ($serviceRea->updated_at)
                                            <span class="text-muted">{{ date('d/m/Y H:i:s'), strtotime($serviceRea->updated_at) }}<br>
                                                par {{ $serviceRea->user->email ?? ''}}
                                            </span>
                                        @else
                                            <span class='text-danger f-w-700'>Jamais modifier</span>
                                        @endif
                                    </td>

                                    <!-- Actions -->
                                    <td width="1%" class="text-center">
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-xs btn-warning" title="Modifier"
                                                onclick="openEditModal({{ $serviceRea->id }})"
                                                data-photo1="{{ $serviceRea->photo1 }}"
                                                data-photo2="{{ $serviceRea->photo2 }}"
                                                data-nom="{{ $serviceRea->nom }}"
                                                data-description="{{ $serviceRea->description }}"
                                                data-type="{{ $serviceRea->type }}"
                                                data-date="{{ $serviceRea->date }}"
                                                data-technologie="{{ $serviceRea->technologie }}"
                                                data-niveau="{{ $serviceRea->niveau }}"
                                                data-etat="{{ $serviceRea->etat }}">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                            @if($serviceRea->etat == 'Actif')
                                                <button type="button" class="btn btn-xs btn-danger" title="Désactiver" onclick="confirmDeactivate({{ $serviceRea->id }}, '{{ $serviceRea->nom }}')">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-xs btn-success" title="Activer" onclick="confirmActivate({{ $serviceRea->id }}, '{{ $serviceRea->nom }}')">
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
	<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content bg-dark text-white">
				<div class="modal-header bg-black border-secondary">
					<h5 class="modal-title text-white" id="editModalLabel">
						<i class="fa fa-edit"></i> Modifier l'utilisateur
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
										<i class="fa fa-code text-primary"></i> photo1 du utilisateur *
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-primary text-white">
												<i class="fa fa-code"></i>
											</span>
										</div>
										<input type="file" class="form-control" id="edit_photo1" name="photo1" placeholder="Entrez photo1 du utilisateur">
									</div>
								</div>
							</div>

                            {{-- photo2 --}}
							<div class="col-md-6">
								<div class="form-group">
									<label for="edit_photo2" class="form-label text-dark">
										<i class="fa fa-code text-primary"></i> photo2 du utilisateur *
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-primary text-white">
												<i class="fa fa-code"></i>
											</span>
										</div>
										<input type="file" class="form-control" id="edit_photo2" name="photo2" placeholder="Entrez photo2 du utilisateur">
									</div>
								</div>
							</div>

						</div>
						<div class="row">
                            {{-- Nom --}}
							<div class="col-md-6">
								<div class="form-group">
									<label for="edit_nom" class="form-label text-dark">
										<i class="fa fa-align-left text-warning"></i> Nom
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-warning text-white">
												<i class="fa fa-align-left"></i>
											</span>
										</div>
                                        <input type="text" class="form-control" id="edit_nom" name="nom" placeholder="Entrez le nom">
									</div>
								</div>
							</div>

                            {{-- Date --}}
							<div class="col-md-6">
								<div class="form-group">
									<label for="edit_date" class="form-label text-dark">
										<i class="fa fa-align-left text-warning"></i> Date
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-warning text-white">
												<i class="fa fa-align-left"></i>
											</span>
										</div>
                                        <input type="date" class="form-control" id="edit_date" name="date" placeholder="Entrez le date">
									</div>
								</div>
							</div>
						</div>
						<div class="row">
                            {{-- Description --}}
							<div class="col-md-12">
								<div class="form-group">
									<label for="edit_description" class="form-label text-dark">
										<i class="fa fa-align-left text-warning"></i> Description
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-warning text-white">
												<i class="fa fa-align-left"></i>
											</span>
										</div>
										<textarea class="form-control" id="edit_description" name="description" rows="3" placeholder="Description du Service ou Realisation"></textarea>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
                            {{-- Type --}}
							<div class="col-md-6">
								<div class="form-group">
									<label for="edit_type" class="form-label text-dark">
										<i class="fa fa-toggle-on text-primary"></i> Type *
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-primary text-white">
												<i class="fa fa-toggle-on"></i>
											</span>
										</div>
										<select class="form-control" id="edit_type" name="type" required>
											<option value="">Sélectionnez le type</option>
											<option value="Service">Service</option>
											<option value="Realisation">Réalisation</option>
										</select>
									</div>
								</div>
							</div>

                            {{-- Téchnologie --}}
							<div class="col-md-6">
								<div class="form-group">
									<label for="edit_technologie" class="form-label text-dark">
										<i class="fa fa-align-left text-warning"></i> Téchnologie
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-warning text-white">
												<i class="fa fa-align-left"></i>
											</span>
										</div>
                                        <input type="text" class="form-control" id="edit_technologie" name="technologie" placeholder="Entrez le téchnologie">
									</div>
								</div>
							</div>
						</div>
						<div class="row">
                            {{-- Niveau --}}
							<div class="col-md-6">
								<div class="form-group">
									<label for="edit_niveau" class="form-label text-dark">
										<i class="fa fa-align-left text-warning"></i> Niveau
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-warning text-white">
												<i class="fa fa-align-left"></i>
											</span>
										</div>
                                        <input type="text" class="form-control" id="edit_niveau" name="niveau" placeholder="Entrez le niveau">
									</div>
								</div>
							</div>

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

    <!-- Modal d'ajout -->
	<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content bg-dark text-white">
				<div class="modal-header bg-black border-secondary">
					<h5 class="modal-title text-white" id="addModalLabel">
						<i class="fa fa-plus"></i> Ajouter une nouvelle categorie
					</h5>
					<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<form id="addForm" method="POST" action="{{ route('serviceReas.store') }}" enctype="multipart/form-data">
					@csrf
					<div class="modal-body bg-white">
						<div class="row">
                            {{-- photo1 --}}
							<div class="col-md-6">
								<div class="form-group">
									<label for="photo1" class="form-label text-dark">
										<i class="fa fa-code text-primary"></i> photo1 du utilisateur *
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-primary text-white">
												<i class="fa fa-code"></i>
											</span>
										</div>
										<input type="file" class="form-control" id="photo1" name="photo1" placeholder="Entrez photo1 du utilisateur">
									</div>
								</div>
							</div>

                            {{-- photo2 --}}
							<div class="col-md-6">
								<div class="form-group">
									<label for="photo2" class="form-label text-dark">
										<i class="fa fa-code text-primary"></i> photo2 du utilisateur *
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-primary text-white">
												<i class="fa fa-code"></i>
											</span>
										</div>
										<input type="file" class="form-control" id="photo2" name="photo2" placeholder="Entrez photo2 du utilisateur">
									</div>
								</div>
							</div>

						</div>
						<div class="row">
                            {{-- Nom --}}
							<div class="col-md-6">
								<div class="form-group">
									<label for="nom" class="form-label text-dark">
										<i class="fa fa-align-left text-warning"></i> Nom
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-warning text-white">
												<i class="fa fa-align-left"></i>
											</span>
										</div>
                                        <input type="text" class="form-control" id="nom" name="nom" placeholder="Entrez le nom">
									</div>
								</div>
							</div>

                            {{-- Date --}}
							<div class="col-md-6">
								<div class="form-group">
									<label for="date" class="form-label text-dark">
										<i class="fa fa-align-left text-warning"></i> Date
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-warning text-white">
												<i class="fa fa-align-left"></i>
											</span>
										</div>
                                        <input type="date" class="form-control" id="date" name="date" placeholder="Entrez le date">
									</div>
								</div>
							</div>
						</div>
						<div class="row">
                            {{-- Description --}}
							<div class="col-md-12">
								<div class="form-group">
									<label for="description" class="form-label text-dark">
										<i class="fa fa-align-left text-warning"></i> Description
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-warning text-white">
												<i class="fa fa-align-left"></i>
											</span>
										</div>
										<textarea class="form-control" id="description" name="description" rows="3" placeholder="Description du Service ou Realisation"></textarea>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
                            {{-- Type --}}
							<div class="col-md-6">
								<div class="form-group">
									<label for="type" class="form-label text-dark">
										<i class="fa fa-toggle-on text-primary"></i> Type *
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-primary text-white">
												<i class="fa fa-toggle-on"></i>
											</span>
										</div>
										<select class="form-control" id="type" name="type" required>
											<option value="">Sélectionnez le type</option>
											<option value="Service">Service</option>
											<option value="Realisation">Réalisation</option>
										</select>
									</div>
								</div>
							</div>

                            {{-- Technologie --}}
							<div class="col-md-6">
								<div class="form-group">
									<label for="technologie" class="form-label text-dark">
										<i class="fa fa-align-left text-warning"></i> Technologie
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-warning text-white">
												<i class="fa fa-align-left"></i>
											</span>
										</div>
                                        <input type="text" class="form-control" id="technologie" name="technologie" placeholder="Entrez le technologie">
									</div>
								</div>
							</div>
						</div>
						<div class="row">
                            {{-- Niveau --}}
							<div class="col-md-6">
								<div class="form-group">
									<label for="niveau" class="form-label text-dark">
										<i class="fa fa-align-left text-warning"></i> Niveau
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-warning text-white">
												<i class="fa fa-align-left"></i>
											</span>
										</div>

                                        <input type="number" class="form-control" id="niveau" name="niveau" min="1" max="100" placeholder="Entrer un niveau entre 1 et 100">
									</div>
								</div>
							</div>

                            {{-- Etat --}}
							<div class="col-md-6">
								<div class="form-group">
									<label for="etat" class="form-label text-dark">
										<i class="fa fa-toggle-on text-primary"></i> État *
									</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-primary text-white">
												<i class="fa fa-toggle-on"></i>
											</span>
										</div>
										<select class="form-control" id="etat" name="etat" required>
											<option value="">Sélectionnez l'état</option>
											<option value="Actif">Actif</option>
											<option value="Inactif">Inactif</option>
										</select>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="modal-footer bg-dark border-secondary">
						<button type="button" class="btn btn-secondary btn-lg" data-dismiss="modal">
							<i class="fa fa-times-circle"></i> Annuler
						</button>
						<button type="submit" class="btn btn-success btn-lg">
							<i class="fa fa-plus"></i> Ajouter le service/réalisation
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
			var nom = button.getAttribute('data-nom');
			var description = button.getAttribute('data-description');
			var type = button.getAttribute('data-type');
			var date = button.getAttribute('data-date');
			var technologie = button.getAttribute('data-technologie');
			var niveau = button.getAttribute('data-niveau');
			var etat = button.getAttribute('data-etat');

			// Remplir le formulaire avec les données
			document.getElementById('edit_photo1').file = photo1 || '';
			document.getElementById('edit_photo2').file = photo2 || '';
			document.getElementById('edit_nom').value = nom || '';
			document.getElementById('edit_description').value = description || '';
			document.getElementById('edit_type').value = type || '';
			document.getElementById('edit_date').value = date || '';
			document.getElementById('edit_technologie').value = technologie || '';
			document.getElementById('edit_niveau').value = niveau || '';
			document.getElementById('edit_etat').value = etat || '';

			// Mettre à jour l'action du formulaire
			document.getElementById('editForm').action = '/admin/serviceReas/' + id;

			// Afficher le modal
			$('#editModal').modal('show');
		}

        //Afficher le modal qui permet d'ajouter Un utilisateur
		function openAddModal() {
			// Réinitialiser le formulaire
			document.getElementById('addForm').reset();

			// Afficher le modal
			$('#addModal').modal('show');
		}

		// Fonction de confirmation pour désactiver Un utilisateur
		function confirmDeactivate(id, nom) {
			Swal.fire({
				title: 'Êtes-vous sûr ?',
				text: `Voulez-vous vraiment désactiver "${nom}" ?`,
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
					form.action = '/admin/serviceReas/' + id;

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

		// Fonction de confirmation pour activer Un utilisateur
		function confirmActivate(id) {
			Swal.fire({
				title: 'Activer',
				text: `Voulez-vous activer " ?`,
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
					form.action = '/admin/serviceReas/' + id + '/activate';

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

		// Fonction de confirmation pour modifier Un utilisateur
		function confirmEdit() {
			// Récupérer le nom depuis le formulaire
			var nom = document.getElementById('edit_nom').value;

			Swal.fire({
				title: 'Confirmer la modification',
				text: `Voulez-vous enregistrer les modifications pour "${nom}" ?`,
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
