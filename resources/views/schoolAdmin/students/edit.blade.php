@extends('base')

@section('title', 'Modifier un étudiant')

@section('content')
    <div class="page-wrapper">
        <div class="content container-fluid">

            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col-sm-12">
                        <div class="page-sub-header">
                            <h3 class="page-title">Modifier un Étudiant</h3>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('schooladmin.students.list') }}">Étudiants</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('schooladmin.students.show', $student) }}">{{ $student->full_name }}</a></li>
                                <li class="breadcrumb-item active">Modifier</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Messages d'erreur -->
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Message de succès -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-sm-12">
                    <div class="card comman-shadow">
                        <div class="card-body">
                            <form method="POST" action="{{ route('schooladmin.students.update', $student) }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-12">
                                        <h5 class="form-title student-info">Informations de l'Étudiant 
                                            <span><a href="javascript:;"><i class="feather-more-vertical"></i></a></span>
                                        </h5>
                                    </div>

                                    <!-- Numéro Étudiant (lecture seule) -->
                                    <div class="col-12 col-sm-4">
                                        <div class="form-group local-forms">
                                            <label>Numéro Étudiant <span class="text-muted">*</span></label>
                                            <input class="form-control bg-light" type="text" value="{{ $student->student_number }}" readonly>
                                            <small class="text-muted">Le numéro étudiant ne peut pas être modifié</small>
                                        </div>
                                    </div>

                                    <!-- Prénom -->
                                    <div class="col-12 col-sm-4">
                                        <div class="form-group local-forms">
                                            <label>Prénom <span class="login-danger">*</span></label>
                                            <input class="form-control @error('first_name') is-invalid @enderror" 
                                                   type="text" name="first_name" 
                                                   value="{{ old('first_name', $student->first_name) }}" required>
                                            @error('first_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Nom -->
                                    <div class="col-12 col-sm-4">
                                        <div class="form-group local-forms">
                                            <label>Nom <span class="login-danger">*</span></label>
                                            <input class="form-control @error('last_name') is-invalid @enderror" 
                                                   type="text" name="last_name" 
                                                   value="{{ old('last_name', $student->last_name) }}" required>
                                            @error('last_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Email -->
                                    <div class="col-12 col-sm-4">
                                        <div class="form-group local-forms">
                                            <label>Email <span class="login-danger">*</span></label>
                                            <input class="form-control @error('email') is-invalid @enderror" 
                                                   type="email" name="email" 
                                                   value="{{ old('email', $student->email) }}" required>
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Téléphone -->
                                    <div class="col-12 col-sm-4">
                                        <div class="form-group local-forms">
                                            <label>Téléphone</label>
                                            <input class="form-control @error('phone') is-invalid @enderror" 
                                                   type="text" name="phone" 
                                                   value="{{ old('phone', $student->phone) }}">
                                            @error('phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Genre -->
                                    <div class="col-12 col-sm-4">
                                        <div class="form-group local-forms">
                                            <label>Genre <span class="login-danger">*</span></label>
                                            <select class="form-control select @error('gender') is-invalid @enderror" name="gender" required>
                                                <option value="">Sélectionner le genre</option>
                                                <option value="Masculin" {{ old('gender', $student->gender) == 'Masculin' ? 'selected' : '' }}>Masculin</option>
                                                <option value="Féminin" {{ old('gender', $student->gender) == 'Féminin' ? 'selected' : '' }}>Féminin</option>
                                                <option value="Autre" {{ old('gender', $student->gender) == 'Autre' ? 'selected' : '' }}>Autre</option>
                                            </select>
                                            @error('gender')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Date de Naissance -->
                                    <div class="col-12 col-sm-4">
                                        <div class="form-group local-forms calendar-icon">
                                            <label>Date de Naissance <span class="login-danger">*</span></label>
                                            <input class="form-control datetimepicker @error('birth_date') is-invalid @enderror" 
                                                   type="date" name="birth_date" 
                                                   value="{{ old('birth_date', $student->birth_date?->format('Y-m-d')) }}" 
                                                   max="{{ date('Y-m-d') }}" required>
                                            @error('birth_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Photo -->
                                    <div class="col-12 col-sm-4">
                                        <div class="form-group students-up-files">
                                            <label>Photo de l'Étudiant (150px X 150px)</label>
                                            <div class="uplod">
                                                <label class="file-upload image-upbtn mb-0">
                                                    Choisir un nouveau fichier 
                                                    <input type="file" name="photo" accept="image/*" 
                                                           class="@error('photo') is-invalid @enderror"
                                                           id="photo-input">
                                                </label>
                                                @if($student->photo)
                                                    <div class="current-photo mt-2">
                                                        <img src="{{ $student->photo_url }}" alt="Photo actuelle" 
                                                             class="img-thumbnail current-photo-img" 
                                                             width="100" height="100"
                                                             style="object-fit: cover;">
                                                        <small class="d-block text-muted">Photo actuelle</small>
                                                    </div>
                                                @endif
                                                <div class="photo-preview-container mt-2" style="display: none;">
                                                    <img id="photo-preview" class="img-thumbnail" 
                                                         style="max-width: 150px; max-height: 150px;">
                                                    <small class="d-block text-success">Nouvelle photo sélectionnée</small>
                                                </div>
                                            </div>
                                            @error('photo')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- École -->
                                    <div class="col-12 col-sm-4">
                                        <div class="form-group local-forms">
                                            <label>École <span class="login-danger">*</span></label>
                                            <select class="form-control select @error('school_id') is-invalid @enderror" 
                                                    name="school_id" id="school_id" required>
                                                <option value="">Sélectionner l'école</option>
                                                @foreach($schools as $school)
                                                    <option value="{{ $school->id }}" 
                                                            {{ old('school_id', $student->school_id) == $school->id ? 'selected' : '' }}>
                                                        {{ $school->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('school_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Classe -->
                                    <div class="col-12 col-sm-4">
                                        <div class="form-group local-forms">
                                            <label>Classe <span class="login-danger">*</span></label>
                                            <select class="form-control select @error('class_id') is-invalid @enderror" 
                                                    name="class_id" id="class_id" required>
                                                <option value="">Chargement des classes...</option>
                                                @foreach($classes as $class)
                                                    <option value="{{ $class->id }}" 
                                                            {{ old('class_id', $student->class_id) == $class->id ? 'selected' : '' }}>
                                                        {{ $class->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('class_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <h5 class="form-title student-info mt-4">Informations des Parents</h5>
                                    </div>

                                    <!-- Nom du Père -->
                                    <div class="col-12 col-sm-4">
                                        <div class="form-group local-forms">
                                            <label>Nom du Père</label>
                                            <input class="form-control @error('father_name') is-invalid @enderror" 
                                                   type="text" name="father_name" 
                                                   value="{{ old('father_name', $student->father_name) }}">
                                            @error('father_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Téléphone du Père -->
                                    <div class="col-12 col-sm-4">
                                        <div class="form-group local-forms">
                                            <label>Téléphone du Père</label>
                                            <input class="form-control @error('father_phone') is-invalid @enderror" 
                                                   type="text" name="father_phone" 
                                                   value="{{ old('father_phone', $student->father_phone) }}">
                                            @error('father_phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Nom de la Mère -->
                                    <div class="col-12 col-sm-4">
                                        <div class="form-group local-forms">
                                            <label>Nom de la Mère</label>
                                            <input class="form-control @error('mother_name') is-invalid @enderror" 
                                                   type="text" name="mother_name" 
                                                   value="{{ old('mother_name', $student->mother_name) }}">
                                            @error('mother_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Téléphone de la Mère -->
                                    <div class="col-12 col-sm-4">
                                        <div class="form-group local-forms">
                                            <label>Téléphone de la Mère</label>
                                            <input class="form-control @error('mother_phone') is-invalid @enderror" 
                                                   type="text" name="mother_phone" 
                                                   value="{{ old('mother_phone', $student->mother_phone) }}">
                                            @error('mother_phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Adresse -->
                                    <div class="col-12 col-sm-8">
                                        <div class="form-group local-forms">
                                            <label>Adresse</label>
                                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                                      name="address" rows="3" 
                                                      placeholder="Entrer l'adresse complète">{{ old('address', $student->address) }}</textarea>
                                            @error('address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Boutons -->
                                    <div class="col-12">
                                        <div class="student-submit d-flex justify-content-between">
                                            <div>
                                                <a href="{{ route('schooladmin.students.show', $student) }}" class="btn btn-secondary me-2">
                                                    <i class="fas fa-times"></i> Annuler
                                                </a>
                                                <button type="button" class="btn btn-warning me-2" onclick="resetForm()">
                                                    <i class="fas fa-undo"></i> Réinitialiser
                                                </button>
                                            </div>
                                            <div>
                                                <button type="button" class="btn btn-danger me-2" onclick="confirmDelete()">
                                                    <i class="fas fa-trash"></i> Supprimer
                                                </button>
                                                <button type="submit" class="btn btn-primary" id="submit-btn">
                                                    <i class="fas fa-save"></i> Mettre à jour
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                            <!-- Formulaire de suppression caché -->
                            <form id="delete-form" action="{{ route('schooladmin.students.destroy', $student) }}" method="POST" style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // Charger les classes selon l'école sélectionnée
    document.getElementById('school_id').addEventListener('change', function() {
        const schoolId = this.value;
        const classSelect = document.getElementById('class_id');
        
        // Conserver la classe actuelle
        const currentClassId = '{{ old("class_id", $student->class_id) }}';
        
        // Vider les options existantes
        classSelect.innerHTML = '<option value="">Chargement...</option>';
        
        if (schoolId) {
            fetch(`/schooladmin/api/classes-by-school?school_id=${schoolId}`)
                .then(response => response.json())
                .then(classes => {
                    classSelect.innerHTML = '<option value="">Sélectionner la classe</option>';
                    classes.forEach(class_item => {
                        const selected = (class_item.id == currentClassId) ? 'selected' : '';
                        classSelect.innerHTML += `<option value="${class_item.id}" ${selected}>${class_item.name}</option>`;
                    });
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    classSelect.innerHTML = '<option value="">Erreur de chargement</option>';
                });
        } else {
            classSelect.innerHTML = '<option value="">Sélectionner d\'abord une école</option>';
        }
    });
    
    // Preview de la nouvelle image
    document.getElementById('photo-input').addEventListener('change', function() {
        const file = this.files[0];
        const previewContainer = document.querySelector('.photo-preview-container');
        const preview = document.getElementById('photo-preview');
        const currentPhoto = document.querySelector('.current-photo');
        
        if (file) {
            // Vérifier le type de fichier
            if (!file.type.startsWith('image/')) {
                alert('Veuillez sélectionner un fichier image.');
                this.value = '';
                previewContainer.style.display = 'none';
                return;
            }
            
            // Vérifier la taille (2MB max)
            if (file.size > 2048 * 1024) {
                alert('L\'image ne doit pas dépasser 2MB.');
                this.value = '';
                previewContainer.style.display = 'none';
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                previewContainer.style.display = 'block';
                // Masquer la photo actuelle quand une nouvelle est sélectionnée
                if (currentPhoto) {
                    currentPhoto.style.opacity = '0.5';
                }
            };
            reader.readAsDataURL(file);
        } else {
            previewContainer.style.display = 'none';
            // Remettre l'opacité normale de la photo actuelle
            if (currentPhoto) {
                currentPhoto.style.opacity = '1';
            }
        }
    });
    
    // Validation du formulaire avant soumission
    document.querySelector('form').addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submit-btn');
        const requiredFields = document.querySelectorAll('[required]');
        let isValid = true;
        
        // Vérifier tous les champs requis
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
            } else {
                field.classList.remove('is-invalid');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Veuillez remplir tous les champs obligatoires.');
            return false;
        }
        
        // Confirmation avant modification
        if (!confirm('Êtes-vous sûr de vouloir modifier cet étudiant ?')) {
            e.preventDefault();
            return false;
        }
        
        // Désactiver le bouton pour éviter les doubles soumissions
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mise à jour...';
    });
    
    // Validation de l'email en temps réel
    const emailInput = document.querySelector('input[name="email"]');
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            const email = this.value.trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (email && !emailRegex.test(email)) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });
    }
    
    // Validation des numéros de téléphone
    const phoneInputs = document.querySelectorAll('input[type="text"][name*="phone"]');
    phoneInputs.forEach(input => {
        input.addEventListener('input', function() {
            this.value = this.value.replace(/[^\d\+\s\-\(\)]/g, '');
        });
    });
});

// Fonction pour réinitialiser le formulaire aux valeurs originales
function resetForm() {
    if (confirm('Êtes-vous sûr de vouloir réinitialiser le formulaire ? Toutes les modifications seront perdues.')) {
        // Recharger la page pour remettre les valeurs originales
        window.location.reload();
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

// Détection des changements non sauvegardés
let formChanged = false;
document.querySelector('form').addEventListener('input', function() {
    formChanged = true;
});

window.addEventListener('beforeunload', function(e) {
    if (formChanged) {
        e.preventDefault();
        e.returnValue = 'Vous avez des modifications non sauvegardées. Êtes-vous sûr de vouloir quitter ?';
    }
});

// Réinitialiser le flag quand le formulaire est soumis
document.querySelector('form').addEventListener('submit', function() {
    formChanged = false;
});
</script>
@endsection