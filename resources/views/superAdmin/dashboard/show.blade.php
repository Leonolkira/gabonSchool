@extends('superAdmin.index')

@section('title', 'Détails de l\'école')

@section('content')
    <div class="content container-fluid">

        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title">Information</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('dashbaord.list') }}">Liste des écoles</a></li>
                        <li class="breadcrumb-item active">Détails</li>
                    </ul>
                </div>
                <div class="col-auto float-right ml-auto">
                    <a href="{{ route('admin.edit', $ecole->id) }}" class="btn btn-primary">
                        <i class="fa fa-edit"></i> Modifier
                    </a>
                    <a href="{{ route('dashbaord.list') }}" class="btn btn-secondary ml-2">
                        <i class="fa fa-arrow-left"></i> Retour à la liste
                    </a>
                </div>
            </div>
        </div>
        <!-- /Page Header -->

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Informations de l'école</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">Nom de l'école :</label>
                                    <p>{{ $ecole->nom_ecole }}</p>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold">Nom du Principal :</label>
                                    <p>{{ $ecole->nom_principal }}</p>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold">Email :</label>
                                    <p><a href="mailto:{{ $ecole->email_ecole }}">{{ $ecole->email_ecole }}</a></p>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold">Téléphone :</label>
                                    <p><a href="tel:{{ $ecole->telephone }}">{{ $ecole->telephone }}</a></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">Adresse complète :</label>
                                    <p>
                                        {{ $ecole->adresse }}<br>
                                        {{ $ecole->code_postal }} {{ $ecole->ville }}
                                    </p>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold">Type d'école :</label>
                                    <p>
                                        <span class="badge badge-info">
                                            {{ ucfirst(str_replace('_', ' ', $ecole->type_ecole)) }}
                                        </span>
                                    </p>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold">Status :</label>
                                    <p>
                                        @switch($ecole->status)
                                            @case('active')
                                                <span class="badge badge-success">Active</span>
                                                @break
                                            @case('inactive')
                                                <span class="badge badge-danger">Inactive</span>
                                                @break
                                            @case('en_attente')
                                                <span class="badge badge-warning">En attente</span>
                                                @break
                                            @case('suspendue')
                                                <span class="badge badge-secondary">Suspendue</span>
                                                @break
                                            @default
                                                <span class="badge badge-light">{{ $ecole->status }}</span>
                                        @endswitch
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Informations système</h4>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label class="font-weight-bold">Créée le :</label>
                            <p>{{ $ecole->created_at->format('d/m/Y à H:i') }}</p>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Dernière mise à jour :</label>
                            <p>{{ $ecole->updated_at->format('d/m/Y à H:i') }}</p>
                        </div>
                        @if($ecole->user)
                            <div class="form-group">
                                <label class="font-weight-bold">Créée par :</label>
                                <p>{{ $ecole->user->name }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h4 class="card-title">Actions rapides</h4>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.edit', $ecole->id) }}" class="btn btn-primary btn-block mb-2">
                                <i class="fa fa-edit"></i> Modifier l'école
                            </a>
                            <button type="button" class="btn btn-danger btn-block" data-toggle="modal" data-target="#delete_ecole">
                                <i class="fa fa-trash"></i> Supprimer l'école
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation de suppression -->
    <div class="modal fade" id="delete_ecole" tabindex="-1" role="dialog" aria-labelledby="deleteEcoleLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteEcoleLabel">Confirmer la suppression</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer l'école <strong>{{ $ecole->nom_ecole }}</strong> ?</p>
                    <p class="text-muted">Cette action peut être annulée ultérieurement (suppression logique).</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    <form action="{{ route('admin.destroy', $ecole->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection