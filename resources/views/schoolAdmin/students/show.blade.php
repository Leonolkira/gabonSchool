@extends('base')

@section('title', 'Détail de l\'étudiant')

@section('content')
    <div class="page-wrapper">
        <div class="content container-fluid">
            <div class="page-header"
                style="background: linear-gradient(135deg, #007bff 0%, #6fc3ff 100%); color: white; padding: 20px; border-radius: 10px; margin-bottom: 20px;">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title" style="color: white; margin: 0;">Profil Étudiant</h3>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb" style="background: transparent; margin: 0; padding: 0;">
                                <li class="breadcrumb-item"><a href="{{ route('schooladmin.dashboard') }}" 
                                    style="color: rgba(255, 255, 255, 1);">Dashboard</a></li>
                                <li class="breadcrumb-item" style="color: rgba(255,255,255,0.8);">/</li>
                                <li class="breadcrumb-item"><a href="{{ route('schooladmin.students.list') }}"
                                    style="color: rgba(255, 255, 255, 0.98);">Liste des étudiants</a></li>
                                <li class="breadcrumb-item" style="color: rgba(255,255,255,0.8);">/</li>
                                <li class="breadcrumb-item active" style="color: white;">{{ $student->full_name }}</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('schooladmin.students.edit', $student) }}" class="btn btn-light me-2" style="color: #007bff;">
                            <i class="feather-edit"></i> Modifier
                        </a>
                        <a href="{{ route('schooladmin.students.list') }}" class="btn btn-secondary"
                            style="background-color: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.3); color: white;">
                            <i class="feather-arrow-left"></i> Retour à la liste
                        </a>
                    </div>
                </div>
            </div>

            <!-- Messages de succès -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="about-info">
                                <h3>Informations personnelles</h3>
                            </div>
                            <div class="student-profile-head">
                                <div class="profile-bg-img" style="position: relative;">
                                    <img src="{{ asset('res/assets/img/profile-bg.jpg') }}" alt="Profile Background">
                                </div>
                                <div class="row">
                                    <div class="col-lg-4 col-md-4">
                                        <div class="profile-user-box">
                                            <div class="profile-user-img">
                                                <img src="{{ $student->photo_url }}" alt="{{ $student->full_name }}"
                                                     style="width: 120px; height: 120px; object-fit: cover;">
                                            </div>
                                            <div class="names-profiles">
                                                <h4>{{ $student->full_name }}</h4>
                                                <h5>
                                                    @if($student->class)
                                                        {{ $student->class->name }}
                                                    @else
                                                        <span class="text-muted">Classe non assignée</span>
                                                    @endif
                                                </h5>
                                                <div class="mt-2">
                                                    <span class="badge {{ $student->is_active ? 'bg-success' : 'bg-danger' }} fs-6 px-3 py-2">
                                                        {{ $student->is_active ? 'Actif' : 'Inactif' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-8 col-md-8 d-flex align-items-center">
                                        <div class="follow-group w-100">
                                            <div class="students-follows">
                                                <h4>{{ $student->school->name ?? 'École non assignée' }}</h4>
                                                <div class="row mt-3">
                                                    <div class="col-md-6">
                                                        <div class="card bg-light">
                                                            <div class="card-body text-center">
                                                                <h5 class="text-primary">{{ $student->student_number }}</h5>
                                                                <small class="text-muted">Numéro Étudiant</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="card bg-light">
                                                            <div class="card-body text-center">
                                                                <h5 class="text-success">
                                                                    @if($student->birth_date)
                                                                        {{ $student->age }} ans
                                                                    @else
                                                                        N/A
                                                                    @endif
                                                                </h5>
                                                                <small class="text-muted">Âge</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6">
                            <div class="student-personals-grp">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="heading-detail">
                                            <h4>Informations personnelles</h4>
                                        </div>

                                        <!-- Numéro Étudiant -->
                                        <div class="personal-activity">
                                            <div class="personal-icons">
                                                <i class="feather-hash" style="color: #007bff;"></i>
                                            </div>
                                            <div class="views-personal">
                                                <h4>Numéro Étudiant</h4>
                                                <h5 style="color: #007bff; font-weight: 600;">{{ $student->student_number }}</h5>
                                            </div>
                                        </div>

                                        <!-- Prénom -->
                                        <div class="personal-activity">
                                            <div class="personal-icons">
                                                <i class="feather-user" style="color: #28a745;"></i>
                                            </div>
                                            <div class="views-personal">
                                                <h4>Prénom</h4>
                                                <h5>{{ $student->first_name }}</h5>
                                            </div>
                                        </div>

                                        <!-- Nom -->
                                        <div class="personal-activity">
                                            <div class="personal-icons">
                                                <i class="feather-user" style="color: #28a745;"></i>
                                            </div>
                                            <div class="views-personal">
                                                <h4>Nom</h4>
                                                <h5>{{ $student->last_name }}</h5>
                                            </div>
                                        </div>

                                        <!-- Email -->
                                        <div class="personal-activity">
                                            <div class="personal-icons">
                                                <i class="feather-mail" style="color: #ffc107;"></i>
                                            </div>
                                            <div class="views-personal">
                                                <h4>Email</h4>
                                                <h5 style="color: #007bff;">
                                                    <a href="mailto:{{ $student->email }}">{{ $student->email }}</a>
                                                </h5>
                                            </div>
                                        </div>

                                        <!-- Téléphone -->
                                        <div class="personal-activity">
                                            <div class="personal-icons">
                                                <i class="feather-phone-call" style="color: #28a745;"></i>
                                            </div>
                                            <div class="views-personal">
                                                <h4>Téléphone</h4>
                                                <h5>
                                                    @if($student->phone)
                                                        <a href="tel:{{ $student->phone }}">{{ $student->phone }}</a>
                                                    @else
                                                        <span class="text-muted">Non renseigné</span>
                                                    @endif
                                                </h5>
                                            </div>
                                        </div>

                                        <!-- Genre -->
                                        <div class="personal-activity">
                                            <div class="personal-icons">
                                                <i class="feather-user" style="color: #6f42c1;"></i>
                                            </div>
                                            <div class="views-personal">
                                                <h4>Genre</h4>
                                                <h5>{{ $student->gender }}</h5>
                                            </div>
                                        </div>

                                        <!-- Date de Naissance -->
                                        <div class="personal-activity">
                                            <div class="personal-icons">
                                                <i class="feather-calendar" style="color: #dc3545;"></i>
                                            </div>
                                            <div class="views-personal">
                                                <h4>Date de Naissance</h4>
                                                <h5>
                                                    @if($student->birth_date)
                                                        {{ $student->formatted_birth_date }}
                                                        <small class="text-muted">({{ $student->age }} ans)</small>
                                                    @else
                                                        <span class="text-muted">Non renseignée</span>
                                                    @endif
                                                </h5>
                                            </div>
                                        </div>

                                        <!-- Adresse -->
                                        <div class="personal-activity mb-3">
                                            <div class="personal-icons">
                                                <i class="feather-map-pin" style="color: #fd7e14;"></i>
                                            </div>
                                            <div class="views-personal">
                                                <h4>Adresse</h4>
                                                <h5>
                                                    @if($student->address)
                                                        {{ $student->address }}
                                                    @else
                                                        <span class="text-muted">Non renseignée</span>
                                                    @endif
                                                </h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="student-personals-grp">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="heading-detail">
                                            <h4>Informations Scolaires</h4>
                                        </div>

                                        <!-- École -->
                                        <div class="personal-activity">
                                            <div class="personal-icons">
                                                <i class="feather-home" style="color: #fd7e14;"></i>
                                            </div>
                                            <div class="views-personal">
                                                <h4>École</h4>
                                                <h5 style="color: #28a745; font-weight: 600;">
                                                    {{ $student->school->name ?? 'Non assignée' }}
                                                </h5>
                                            </div>
                                        </div>

                                        <!-- Classe -->
                                        <div class="personal-activity">
                                            <div class="personal-icons">
                                                <i class="feather-book-open" style="color: #007bff;"></i>
                                            </div>
                                            <div class="views-personal">
                                                <h4>Classe</h4>
                                                <h5>
                                                    @if($student->class)
                                                        <span class="badge bg-primary fs-6 px-3 py-2">
                                                            {{ $student->class->name }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">Non assignée</span>
                                                    @endif
                                                </h5>
                                            </div>
                                        </div>

                                        <div class="heading-detail mt-4">
                                            <h4>Informations des Parents</h4>
                                        </div>

                                        <!-- Nom du Père -->
                                        <div class="personal-activity">
                                            <div class="personal-icons">
                                                <i class="feather-user" style="color: #6c757d;"></i>
                                            </div>
                                            <div class="views-personal">
                                                <h4>Nom du Père</h4>
                                                <h5>{{ $student->father_name ?: 'Non renseigné' }}</h5>
                                            </div>
                                        </div>

                                        <!-- Téléphone du Père -->
                                        <div class="personal-activity">
                                            <div class="personal-icons">
                                                <i class="feather-phone" style="color: #28a745;"></i>
                                            </div>
                                            <div class="views-personal">
                                                <h4>Téléphone du Père</h4>
                                                <h5>
                                                    @if($student->father_phone)
                                                        <a href="tel:{{ $student->father_phone }}">{{ $student->father_phone }}</a>
                                                    @else
                                                        <span class="text-muted">Non renseigné</span>
                                                    @endif
                                                </h5>
                                            </div>
                                        </div>

                                        <!-- Nom de la Mère -->
                                        <div class="personal-activity">
                                            <div class="personal-icons">
                                                <i class="feather-user" style="color: #e83e8c;"></i>
                                            </div>
                                            <div class="views-personal">
                                                <h4>Nom de la Mère</h4>
                                                <h5>{{ $student->mother_name ?: 'Non renseigné' }}</h5>
                                            </div>
                                        </div>

                                        <!-- Téléphone de la Mère -->
                                        <div class="personal-activity">
                                            <div class="personal-icons">
                                                <i class="feather-phone" style="color: #e83e8c;"></i>
                                            </div>
                                            <div class="views-personal">
                                                <h4>Téléphone de la Mère</h4>
                                                <h5>
                                                    @if($student->mother_phone)
                                                        <a href="tel:{{ $student->mother_phone }}">{{ $student->mother_phone }}</a>
                                                    @else
                                                        <span class="text-muted">Non renseigné</span>
                                                    @endif
                                                </h5>
                                            </div>
                                        </div>

                                        <!-- Dates importantes -->
                                        <div class="heading-detail mt-4">
                                            <h4>Informations système</h4>
                                        </div>

                                        <div class="personal-activity">
                                            <div class="personal-icons">
                                                <i class="feather-calendar" style="color: #17a2b8;"></i>
                                            </div>
                                            <div class="views-personal">
                                                <h4>Date d'inscription</h4>
                                                <h5>{{ $student->created_at->format('d/m/Y à H:i') }}</h5>
                                            </div>
                                        </div>

                                        <div class="personal-activity mb-3">
                                            <div class="personal-icons">
                                                <i class="feather-edit" style="color: #ffc107;"></i>
                                            </div>
                                            <div class="views-personal">
                                                <h4>Dernière modification</h4>
                                                <h5>{{ $student->updated_at->format('d/m/Y à H:i') }}</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Actions</h5>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ route('schooladmin.students.edit', $student) }}" 
                                           class="btn btn-primary">
                                            <i class="feather-edit"></i> Modifier les informations
                                        </a>
                                        
                                        <button type="button" class="btn btn-outline-{{ $student->is_active ? 'warning' : 'success' }}"
                                                onclick="toggleStatus({{ $student->id }}, {{ $student->is_active ? 'false' : 'true' }})">
                                            <i class="feather-{{ $student->is_active ? 'eye-off' : 'eye' }}"></i> 
                                            {{ $student->is_active ? 'Désactiver' : 'Activer' }}
                                        </button>
                                        
                                        <a href="mailto:{{ $student->email }}" class="btn btn-outline-info">
                                            <i class="feather-mail"></i> Envoyer un email
                                        </a>
                                        
                                        <button type="button" class="btn btn-outline-danger" onclick="confirmDelete()">
                                            <i class="feather-trash-2"></i> Supprimer l'étudiant
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulaire de suppression caché -->
        <form id="delete-form" action="{{ route('schooladmin.students.destroy', $student) }}" method="POST" style="display: none;">
            @csrf
            @method('DELETE')
        </form>

        <footer>
            <p>Copyright © {{ date('Y') }} École Management System.</p>
        </footer>
    </div>
@endsection

@section('scripts')
<script>
// Fonction pour basculer le statut de l'étudiant
function toggleStatus(studentId, newStatus) {
    const action = newStatus ? 'activer' : 'désactiver';
    
    if (confirm(`Êtes-vous sûr de vouloir ${action} cet étudiant ?`)) {
        fetch(`/schooladmin/students/${studentId}/toggle-status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                is_active: newStatus
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Recharger la page pour mettre à jour l'affichage
                location.reload();
            } else {
                alert('Erreur lors de la mise à jour du statut.');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur de connexion.');
        });
    }
}

// Fonction pour confirmer la suppression
function confirmDelete() {
    const studentName = '{{ $student->full_name }}';
    const confirmMessage = `Êtes-vous vraiment sûr de vouloir supprimer l'étudiant "${studentName}" ?\n\nCette action est définitive et ne peut pas être annulée.`;
    
    if (confirm(confirmMessage)) {
        // Double confirmation pour la suppression
        if (confirm('DERNIÈRE CONFIRMATION : Supprimer définitivement cet étudiant ?')) {
            document.getElementById('delete-form').submit();
        }
    }
}

// Amélioration de l'expérience utilisateur
document.addEventListener('DOMContentLoaded', function() {
    // Ajouter des tooltips Bootstrap si disponible
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
    
    // Animation d'apparition des cartes
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
});
</script>
@endsection