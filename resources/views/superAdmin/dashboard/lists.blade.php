@php use Illuminate\Support\Facades\Storage; @endphp
@extends('superAdmin.index')

@section('title', 'Liste des écoles')

@section('content')
<div class="content container-fluid">

    <!-- Page Header -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h3 class="page-title">Liste des écoles</h3>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Listes</li>
                </ul>
            </div>
            <div class="col-auto float-right ml-auto">
                <a href="{{ route('admin.create') }}" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Ajouter une école
                </a>
            </div>
        </div>
    </div>
    <!-- /Page Header -->

    <!-- Messages -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    <!-- Search Filter -->
    <form method="GET" action="">
        <div class="row filter-row mb-3">
            <div class="col-sm-6 col-md-3">
                <div class="form-group">
                    <label>Nom de l'école</label>
                    <input type="text" name="nom_ecole" class="form-control"
                        value="{{ request('nom_ecole') }}">
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="form-group">
                    <label>Nom du Principal</label>
                    <input type="text" name="nom_principal" class="form-control"
                        value="{{ request('nom_principal') }}">
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="">Tous les status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="en_attente" {{ request('status') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                        <option value="suspendue" {{ request('status') == 'suspendue' ? 'selected' : '' }}>Suspendue</option>
                    </select>
                </div>
            </div>
            <div class="col-sm-6 col-md-3 d-flex align-items-end">
                <div class="w-100">
                    <button type="submit" class="btn btn-success btn-block">
                        <i class="fa fa-search"></i> Rechercher
                    </button>
                    @if(request()->hasAny(['nom_ecole','nom_principal','status']))
                        <a href="{{ route('dashbaord.list') }}" class="btn btn-secondary btn-block mt-2">
                            <i class="fa fa-refresh"></i> Réinitialiser
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </form>
    <!-- /Search Filter -->

    <!-- Table -->
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th>
                                <a href="{{ route('dashbaord.list', array_merge(request()->all(), ['sort' => 'nom_ecole', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc'])) }}">
                                    Nom de l'école
                                    @if(request('sort') === 'nom_ecole')
                                        @if(request('direction') === 'asc')
                                            <i class="fa fa-sort-up"></i>
                                        @else
                                            <i class="fa fa-sort-down"></i>
                                        @endif
                                    @else
                                        <i class="fa fa-sort"></i>
                                    @endif
                                </a>
                            </th>
                            <th>Nom du Principal</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Ville</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($ecoles as $ecole)
                            <tr>
                                <td>
                                    <h6 class="mb-0 d-flex align-items-center">
                                        @if($ecole->photo)
                                        
                                            <img src="{{ $ecole->photo ? Storage::url($ecole->photo) : asset('images/default_school.png')  }}" 
                                                 alt="{{ $ecole->nom_ecole }}" 
                                                 style="width:70px; height:70px; object-fit:cover; border-radius:50%; margin-right:8px;">
                                        @else
                                            <img src="{{ asset('images/default_school.png') }}" 
                                                 alt="Photo par défaut" 
                                                 style="width:70px; height:70px; object-fit:cover; border-radius:50%; margin-right:8px;">
                                        @endif
                                        <a href="{{ route('admin.show', $ecole->id) }}">
                                            {{ $ecole->nom_ecole }}
                                        </a>
                                    </h6>
                                </td>
                                <td>{{ $ecole->nom_principal }}</td>
                                <td><a href="mailto:{{ $ecole->email_ecole }}">{{ $ecole->email_ecole }}</a></td>
                                <td><a href="tel:{{ $ecole->telephone }}">{{ $ecole->telephone }}</a></td>
                                <td>
                                    <span class="badge badge-info">{{ $ecole->ville }}</span><br>
                                    <small class="text-muted">{{ $ecole->code_postal }}</small>
                                </td>
                                <td>
                                    <span class="badge badge-secondary">
                                        {{ ucfirst(str_replace('_',' ',$ecole->type_ecole)) }}
                                    </span>
                                </td>
                                <td>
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
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('admin.show', $ecole->id) }}" class="btn btn-sm btn-info">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.edit', $ecole->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fa fa-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.destroy', $ecole->id) }}" method="POST"
                                        style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Supprimer {{ $ecole->nom_ecole }} ?')">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Aucune école trouvée.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Laravel -->
            @if($ecoles->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <p class="text-muted mb-0">
                        Affichage de {{ $ecoles->firstItem() }} à {{ $ecoles->lastItem() }} sur {{ $ecoles->total() }} écoles
                    </p>
                    <div>
                        {{ $ecoles->onEachSide(1)->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
