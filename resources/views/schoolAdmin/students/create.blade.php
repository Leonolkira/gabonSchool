@extends('base')

@section('title', 'Ajouter un étudiant')

@section('content')
    <div class="page-wrapper">
        <div class="content container-fluid">

            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col-sm-12">
                        <div class="page-sub-header">
                            <h3 class="page-title">Ajouter un Étudiant</h3>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('schooladmin.students.list') }}">Étudiants</a></li>
                                <li class="breadcrumb-item active">Ajouter un Étudiant</li>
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

            <div class="row">
                <div class="col-sm-12">
                    <div class="card comman-shadow">
                        <div class="card-body">
                            <form method="POST" action="{{ route('schooladmin.students.store') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-12">
                                        <h5 class="form-title student-info">Informations de l'Étudiant 
                                            <span><a href="javascript:;"><i class="feather-more-vertical"></i></a></span>
                                        </h5>
                                    </div>

                                    <!-- Prénom -->
                                    <div class="col-12 col-sm-4">
                                        <div class="form-group local-forms">
                                            <label>Prénom <span class="login-danger">*</span></label>
                                            <input class="form-control @error('first_name') is-invalid @enderror" 
                                                   type="text" name="first_name" value="{{ old('first_name') }}"
                                                   placeholder="Entrer le prénom" required>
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
                                                   type="text" name="last_name" value="{{ old('last_name') }}"
                                                   placeholder="Entrer le nom" required>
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
                                                   type="email" name="email" value="{{ old('email') }}"
                                                   placeholder="Entrer l'adresse email" required>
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
                                                   type="text" name="phone" value="{{ old('phone') }}"
                                                   placeholder="Entrer le numéro de téléphone">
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
                                                <option value="Masculin" {{ old('gender') == 'Masculin' ? 'selected' : '' }}>Masculin</option>
                                                <option value="Féminin" {{ old('gender') == 'Féminin' ? 'selected' : '' }}>Féminin</option>
                                                <option value="Autre" {{ old('gender') == 'Autre' ? 'selected' : '' }}>Autre</option>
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
                                                   type="date" name="birth_date" value="{{ old('birth_date') }}" 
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
                                                    Choisir un Fichier 
                                                    <input type="file" name="photo" accept="image/*" 
                                                           class="@error('photo') is-invalid @enderror" 
                                                           id="photo-input">
                                                </label>
                                                <div class="photo-preview-container mt-2" style="display: none;">
                                                    <img id="photo-preview" class="img-thumbnail" 
                                                         style="max-width: 150px; max-height: 150px;">
                                                </div>
                                            </div>
                                            @error('photo')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- École - CORRIGÉ -->
                                    <div class="col-12 col-sm-4">
                                        <div class="form-group local-forms">
                                            <label>École <span class="login-danger">*</span></label>
                                            <select class="form-control select @error('ecole_id') is-invalid @enderror" 
                                                    name="ecole_id" id="ecole_id" required>
                                                <option value="">Sélectionner l'école</option>
                                                @foreach($schools as $school)
                                                    <option value="{{ $school->id }}" {{ old('ecole_id') == $school->id ? 'selected' : '' }}>
                                                        {{ $school->nom_ecole }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('ecole_id')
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
                                                <option value="">Sélectionner d'abord une école</option>
                                                @if(old('ecole_id'))
                                                    @foreach($classes as $class)
                                                        <option value="{{ $class->id }}" 
                                                                {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                                            {{ $class->name }}
                                                        </option>
                                                    @endforeach
                                                @endif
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
                                                   type="text" name="father_name" value="{{ old('father_name') }}"
                                                   placeholder="Entrer le nom du père">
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
                                                   type="text" name="father_phone" value="{{ old('father_phone') }}"
                                                   placeholder="Entrer le téléphone du père">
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
                                                   type="text" name="mother_name" value="{{ old('mother_name') }}"
                                                   placeholder="Entrer le nom de la mère">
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
                                                   type="text" name="mother_phone" value="{{ old('mother_phone') }}"
                                                   placeholder="Entrer le téléphone de la mère">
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
                                                      placeholder="Entrer l'adresse complète">{{ old('address') }}</textarea>
                                            @error('address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Boutons -->
                                    <div class="col-12">
                                        <div class="student-submit d-flex justify-content-between">
                                            <a href="{{ route('schooladmin.students.list') }}" class="btn btn-secondary me-2">
                                                <i class="fas fa-times"></i> Annuler
                                            </a>
                                            <button type="submit" class="btn btn-primary" id="submit-btn">
                                                <i class="fas fa-save"></i> Enregistrer
                                            </button>
                                        </div>
                                    </div>
                                </div>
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
    
    // Charger les classes selon l'école sélectionnée - CORRIGÉ
    document.getElementById('ecole_id').addEventListener('change', function() {
        const ecoleId = this.value;
        const classSelect = document.getElementById('class_id');
        
        // Vider les options existantes
        classSelect.innerHTML = '<option value="">Chargement...</option>';
        
        if (ecoleId) {
            fetch(`/schooladmin/api/classes-by-school?school_id=${ecoleId}`)
                .then(response => response.json())
                .then(classes => {
                    classSelect.innerHTML = '<option value="">Sélectionner la classe</option>';
                    classes.forEach(class_item => {
                        classSelect.innerHTML += `<option value="${class_item.id}">${class_item.name}</option>`;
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
    
    // Preview de l'image uploadée
    document.getElementById('photo-input').addEventListener('change', function() {
        const file = this.files[0];
        const previewContainer = document.querySelector('.photo-preview-container');
        const preview = document.getElementById('photo-preview');
        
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
            };
            reader.readAsDataURL(file);
        } else {
            previewContainer.style.display = 'none';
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
        
        // Désactiver le bouton pour éviter les doubles soumissions
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enregistrement...';
    });
    
    // Auto-remplissage du nom complet (optionnel, en temps réel)
    const firstNameInput = document.querySelector('input[name="first_name"]');
    const lastNameInput = document.querySelector('input[name="last_name"]');
    
    function updateFullName() {
        const firstName = firstNameInput.value.trim();
        const lastName = lastNameInput.value.trim();
        
        if (firstName && lastName) {
            console.log('Nom complet:', firstName + ' ' + lastName);
        }
    }
    
    if (firstNameInput) {
        firstNameInput.addEventListener('input', updateFullName);
    }
    
    if (lastNameInput) {
        lastNameInput.addEventListener('input', updateFullName);
    }
    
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
            // Supprimer tous les caractères non numériques sauf + et espaces
            this.value = this.value.replace(/[^\d\+\s\-\(\)]/g, '');
        });
    });
    
    // Contrôle de la date de naissance (ne peut pas être dans le futur)
    const birthDateInput = document.querySelector('input[name="birth_date"]');
    if (birthDateInput) {
        birthDateInput.addEventListener('change', function() {
            const selectedDate = new Date(this.value);
            const today = new Date();
            
            if (selectedDate > today) {
                this.classList.add('is-invalid');
                alert('La date de naissance ne peut pas être dans le futur.');
                this.value = '';
            } else {
                this.classList.remove('is-invalid');
            }
        });
    }
});

// Fonction pour réinitialiser le formulaire
function resetForm() {
    if (confirm('Êtes-vous sûr de vouloir réinitialiser le formulaire ? Toutes les données saisies seront perdues.')) {
        document.querySelector('form').reset();
        document.querySelector('.photo-preview-container').style.display = 'none';
        document.getElementById('class_id').innerHTML = '<option value="">Sélectionner d\'abord une école</option>';
        
        // Supprimer les classes d'erreur
        document.querySelectorAll('.is-invalid').forEach(element => {
            element.classList.remove('is-invalid');
        });
    }
}
</script>
@endsection