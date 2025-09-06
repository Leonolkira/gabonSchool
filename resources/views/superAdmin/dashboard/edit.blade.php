@extends('superAdmin.index')

@section('title', 'Modifier une école')

@section('content')
    <div class="content container-fluid">

        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col-sm-12">
                    <h3 class="page-title">Modification de l'école : {{ $ecole->nom_ecole }}</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('dashbaord.list') }}">Listes</a></li>
                        <li class="breadcrumb-item active">Modifier</li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- /Page Header -->

        <!-- Messages d'erreur globaux -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Message de succès -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Row -->
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <form action="{{ route('admin.update', $ecole->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="form-row">
                                        <!-- Photo de l'école -->
                                        <div class="col-md-6 mb-3">
                                            <label for="photo">Photo de l'école</label>
                                            <input type="file" 
                                                   class="form-control @error('photo') is-invalid @enderror" 
                                                   id="photo" 
                                                   name="photo"
                                                   accept="image/*">
                                            @if ($ecole->photo)
                                                <small class="form-text text-muted">Photo actuelle : {{ $ecole->photo }}</small>
                                            @endif
                                            @error('photo')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        <!-- Nom de l'école -->
                                        <div class="col-md-6 mb-3">
                                            <label for="nom_ecole">Nom de l'école <span class="text-danger">*</span></label>
                                            <input type="text" 
                                                   class="form-control @error('nom_ecole') is-invalid @enderror" 
                                                   id="nom_ecole" 
                                                   name="nom_ecole"
                                                   placeholder="Nom de l'école" 
                                                   value="{{ old('nom_ecole', $ecole->nom_ecole) }}" 
                                                   required>
                                            @error('nom_ecole')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <!-- Nom du Principal -->
                                        <div class="col-md-6 mb-3">
                                            <label for="nom_principal">Nom du Principal <span class="text-danger">*</span></label>
                                            <input type="text" 
                                                   class="form-control @error('nom_principal') is-invalid @enderror" 
                                                   id="nom_principal" 
                                                   name="nom_principal"
                                                   placeholder="Nom complet du principal" 
                                                   value="{{ old('nom_principal', $ecole->nom_principal) }}" 
                                                   required>
                                            @error('nom_principal')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        <!-- Email de l'école -->
                                        <div class="col-md-6 mb-3">
                                            <label for="email_ecole">Email de l'école <span class="text-danger">*</span></label>
                                            <input type="email" 
                                                   class="form-control @error('email_ecole') is-invalid @enderror" 
                                                   id="email_ecole" 
                                                   name="email_ecole"
                                                   placeholder="contact@ecole.com" 
                                                   value="{{ old('email_ecole', $ecole->email_ecole) }}" 
                                                   required>
                                            @error('email_ecole')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <!-- Téléphone -->
                                        <div class="col-md-6 mb-3">
                                            <label for="telephone">Téléphone <span class="text-danger">*</span></label>
                                            <input type="tel" 
                                                   class="form-control @error('telephone') is-invalid @enderror" 
                                                   id="telephone" 
                                                   name="telephone"
                                                   placeholder="+241 12345678" 
                                                   value="{{ old('telephone', $ecole->telephone) }}" 
                                                   required>
                                            @error('telephone')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        <!-- Adresse -->
                                        <div class="col-md-8 mb-3">
                                            <label for="adresse">Adresse <span class="text-danger">*</span></label>
                                            <input type="text" 
                                                   class="form-control @error('adresse') is-invalid @enderror" 
                                                   id="adresse" 
                                                   name="adresse"
                                                   placeholder="Adresse complète de l'école" 
                                                   value="{{ old('adresse', $ecole->adresse) }}" 
                                                   required>
                                            @error('adresse')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        <!-- Code postal -->
                                        <div class="col-md-4 mb-3">
                                            <label for="code_postal">Code postal <span class="text-danger">*</span></label>
                                            <input type="text" 
                                                   class="form-control @error('code_postal') is-invalid @enderror" 
                                                   id="code_postal" 
                                                   name="code_postal"
                                                   placeholder="Code postal" 
                                                   value="{{ old('code_postal', $ecole->code_postal) }}" 
                                                   required>
                                            @error('code_postal')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <!-- Ville -->
                                        <div class="col-md-6 mb-3">
                                            <label for="ville">Ville <span class="text-danger">*</span></label>
                                            <input type="text" 
                                                   class="form-control @error('ville') is-invalid @enderror" 
                                                   id="ville" 
                                                   name="ville"
                                                   placeholder="Ville de l'école" 
                                                   value="{{ old('ville', $ecole->ville) }}" 
                                                   required>
                                            @error('ville')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        <!-- Type d'école -->
                                        <div class="col-md-6 mb-3">
                                            <label for="type_ecole">Type d'école <span class="text-danger">*</span></label>
                                            <select class="form-control @error('type_ecole') is-invalid @enderror" 
                                                    id="type_ecole" 
                                                    name="type_ecole" 
                                                    required>
                                                <option value="">Choisir un type d'école</option>
                                                <option value="publique" {{ old('type_ecole', $ecole->type_ecole) == 'publique' ? 'selected' : '' }}>Publique</option>
                                                <option value="privee" {{ old('type_ecole', $ecole->type_ecole) == 'privee' ? 'selected' : '' }}>Privée</option>
                                                <option value="internationale" {{ old('type_ecole', $ecole->type_ecole) == 'internationale' ? 'selected' : '' }}>Internationale</option>
                                                <option value="mixte" {{ old('type_ecole', $ecole->type_ecole) == 'mixte' ? 'selected' : '' }}>Mixte</option>
                                            </select>
                                            @error('type_ecole')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <!-- Statut -->
                                        <div class="col-md-6 mb-3">
                                            <label for="status">Status <span class="text-danger">*</span></label>
                                            <select class="form-control @error('status') is-invalid @enderror" 
                                                    id="status" 
                                                    name="status" 
                                                    required>
                                                <option value="">Choisir un status</option>
                                                <option value="active" {{ old('status', $ecole->status) == 'active' ? 'selected' : '' }}>Active</option>
                                                <option value="inactive" {{ old('status', $ecole->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                <option value="en_attente" {{ old('status', $ecole->status) == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                                <option value="suspendue" {{ old('status', $ecole->status) == 'suspendue' ? 'selected' : '' }}>Suspendue</option>
                                            </select>
                                            @error('status')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Checkbox de confirmation -->
                                    <div class="form-group">
                                        <div class="form-check">
                                            <input class="form-check-input @error('confirmation') is-invalid @enderror" 
                                                   type="checkbox" 
                                                   value="1" 
                                                   id="confirmation" 
                                                   name="confirmation"
                                                   {{ old('confirmation') ? 'checked' : '' }} 
                                                   required>
                                            <label class="form-check-label" for="confirmation">
                                                Je confirme que toutes les modifications sont exactes <span class="text-danger">*</span>
                                            </label>
                                            @error('confirmation')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Boutons -->
                                    <div class="form-group">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fas fa-save"></i> Mettre à jour l'école
                                        </button>
                                        <a href="{{ route('dashbaord.list') }}" class="btn btn-secondary ml-2">
                                            <i class="fas fa-times"></i> Annuler
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
