@extends('base')

@section('title', 'Liste des étudiants')

@section('content')
    <div class="page-wrapper">
        <div class="content container-fluid">

            <div class="page-header">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-sub-header">
                            <h3 class="page-title">Étudiants</h3>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('schooladmin.dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active">Tous les étudiants</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Messages d'alerte -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Formulaire de recherche -->
            <div class="student-group-form">
                <form method="GET" action="{{ route('schooladmin.students.index') }}">
                    <div class="row">
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <input type="text" class="form-control" name="search_number" 
                                       placeholder="Rechercher par numéro..." 
                                       value="{{ request('search_number') }}">
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <input type="text" class="form-control" name="search_name" 
                                       placeholder="Rechercher par nom..." 
                                       value="{{ request('search_name') }}">
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="search-student-btn">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-search"></i> RECHERCHER
                                </button>
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <a href="{{ route('schooladmin.students.list') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> RÉINITIALISER
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="row">
                <div class="col-sm-12">
                    <div class="card card-table comman-shadow">
                        <div class="card-body">

                            <div class="page-header">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h3 class="page-title">Étudiants ({{ $students->total() }})</h3>
                                    </div>

                                    <div class="col-auto text-end float-end ms-auto download-grp">
                                        <a href="#" class="btn btn-outline-primary me-2">
                                            <i class="fas fa-download"></i> Télécharger
                                        </a>
                                        <a href="{{ route('schooladmin.students.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus"></i> Ajouter
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table border-0 star-student table-hover table-center mb-0 datatable table-striped">
                                    <thead class="student-thread" style="background: linear-gradient(135deg, #007bff 0%, #6fc3ff 100%); color: white;">
                                        <tr>
                                            <th>
                                                <div class="form-check check-tables">
                                                    <input class="form-check-input" type="checkbox" id="select-all">
                                                </div>
                                            </th>
                                            <th>Photo</th>
                                            <th>Numéro</th>
                                            <th>Nom Complet</th>
                                            <th>Email</th>
                                            <th>Téléphone</th>
                                            <th>Genre</th>
                                            <th>Classe</th>
                                            <th>École</th>
                                            <th>Statut</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($students as $student)
                                            <tr>
                                                <td>
                                                    <div class="form-check check-tables">
                                                        <input class="form-check-input student-checkbox" 
                                                               type="checkbox" value="{{ $student->id }}">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="profile-img-container">
                                                        <img src="{{ $student->photo_url }}" 
                                                             alt="{{ $student->full_name }}"
                                                             class="rounded-circle" width="40" height="40">
                                                    </div>
                                                </td>
                                                <td class="text-nowrap">
                                                    <strong class="text-primary">{{ $student->student_number }}</strong>
                                                </td>
                                                <td class="text-nowrap">
                                                    <a href="{{ route('schooladmin.students.show', $student) }}" 
                                                       class="text-decoration-none">
                                                        {{ $student->full_name }}
                                                    </a>
                                                </td>
                                                <td>{{ $student->email }}</td>
                                                <td>{{ $student->phone ?: 'N/A' }}</td>
                                                <td>{{ $student->gender }}</td>
                                                <td>
                                                    @if($student->class)
                                                        <span class="badge bg-info text-white">
                                                            {{ $student->class->name }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">Non assigné</span>
                                                    @endif
                                                </td>
                                                <td><td>{{ $student->ecole->name ?? 'N/A' }}</td></td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input status-toggle" 
                                                               type="checkbox" 
                                                               {{ $student->is_active ? 'checked' : '' }}
                                                               data-student-id="{{ $student->id }}">
                                                        <label class="form-check-label">
                                                            <span class="badge {{ $student->is_active ? 'bg-success' : 'bg-danger' }}">
                                                                {{ $student->is_active ? 'Actif' : 'Inactif' }}
                                                            </span>
                                                        </label>
                                                    </div>
                                                </td>
                                                <td class="text-end">
                                                    <div class="actions">
                                                        <a href="{{ route('schooladmin.students.show', $student) }}" 
                                                           class="btn btn-sm btn-info me-2"
                                                           title="Voir les détails"
                                                           style="border-radius: 50%; width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center;">
                                                            <i class="feather-eye"></i>
                                                        </a>
                                                        <a href="{{ route('schooladmin.students.edit', $student) }}" 
                                                           class="btn btn-sm btn-warning me-2"
                                                           title="Modifier"
                                                           style="border-radius: 50%; width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center;">
                                                            <i class="feather-edit"></i>
                                                        </a>
                                                        <button class="btn btn-sm btn-danger delete-student" 
                                                                data-student-id="{{ $student->id }}"
                                                                data-student-name="{{ $student->full_name }}"
                                                                title="Supprimer"
                                                                style="border-radius: 50%; width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center;">
                                                            <i class="feather-trash-2"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="11" class="text-center py-4">
                                                    <div class="empty-state">
                                                        <i class="fas fa-user-graduate fa-3x text-muted mb-3"></i>
                                                        <h5>Aucun étudiant trouvé</h5>
                                                        <p class="text-muted">
                                                            @if(request()->hasAny(['search_number', 'search_name']))
                                                                Aucun résultat pour votre recherche.
                                                            @else
                                                                Vous n'avez pas encore d'étudiants enregistrés.
                                                            @endif
                                                        </p>
                                                        <a href="{{ route('schooladmin.students.create') }}" 
                                                           class="btn btn-primary">
                                                            <i class="fas fa-plus"></i> Ajouter un étudiant
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            @if($students->hasPages())
                                <div class="row mt-3">
                                    <div class="col-sm-12">
                                        <nav aria-label="Page navigation">
                                            {{ $students->withQueryString()->links('pagination::bootstrap-4') }}
                                        </nav>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de suppression -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer l'étudiant <strong id="student-name"></strong> ?</p>
                    <p class="text-danger"><small>Cette action est irréversible.</small></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="delete-form" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gestion du statut toggle
    document.querySelectorAll('.status-toggle').forEach(function(toggle) {
        toggle.addEventListener('change', function() {
            const studentId = this.dataset.studentId;
            const isActive = this.checked;
            
            fetch(`/schooladmin/students/${studentId}/toggle-status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    is_active: isActive
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Mettre à jour le badge
                    const badge = this.parentElement.querySelector('.badge');
                    if (data.is_active) {
                        badge.className = 'badge bg-success';
                        badge.textContent = 'Actif';
                    } else {
                        badge.className = 'badge bg-danger';
                        badge.textContent = 'Inactif';
                    }
                    
                    // Afficher un message de succès
                    showAlert('success', data.message);
                } else {
                    // Remettre l'ancien état en cas d'erreur
                    this.checked = !isActive;
                    showAlert('error', 'Erreur lors de la mise à jour du statut.');
                }
            })
            .catch(error => {
                this.checked = !isActive;
                showAlert('error', 'Erreur de connexion.');
            });
        });
    });

    // Gestion de la suppression
    document.querySelectorAll('.delete-student').forEach(function(button) {
        button.addEventListener('click', function() {
            const studentId = this.dataset.studentId;
            const studentName = this.dataset.studentName;
            
            document.getElementById('student-name').textContent = studentName;
            document.getElementById('delete-form').action = `/schooladmin/students/${studentId}`;
            
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        });
    });

    // Select all checkbox
    document.getElementById('select-all').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.student-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });
});

function showAlert(type, message) {
    const alertHtml = `
        <div class="alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    const container = document.querySelector('.page-header');
    container.insertAdjacentHTML('afterend', alertHtml);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        const alert = document.querySelector('.alert');
        if (alert) {
            alert.remove();
        }
    }, 5000);
}
</script>
@endsection