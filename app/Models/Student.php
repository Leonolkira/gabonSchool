<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'numero_etudiant',
        'first_name',
        'last_name',
        'full_name',
        'email',
        'phone',
        'gender',
        'birth_date',
        'photo',
        'ecole_id', // Changé de school_id à ecole_id
        'class_id',
        'father_name',
        'father_phone',
        'mother_name',
        'mother_phone',
        'address',
        'is_active'
    ];

    protected $casts = [
        'birth_date' => 'date', // ou 'datetime'
        'is_active' => 'boolean'
    ];


    protected static function booted()
    {
        static::creating(function ($student) {
            // Générer le numéro étudiant (10 chiffres)
            $student->numero_etudiant = self::generateUniqueStudentNumber();
            $student->full_name = $student->first_name . ' ' . $student->last_name;
            $student->is_active = true; // Par défaut actif
        });

        static::updating(function ($student) {
            // Mettre à jour le nom complet si prénom ou nom change
            if ($student->isDirty(['first_name', 'last_name'])) {
                $student->full_name = $student->first_name . ' ' . $student->last_name;
            }
        });
    }
    public function school()
    {
        return $this->ecole(); // Alias pour compatibilité
    }

    // Relations
    public function ecole()
    {
        return $this->belongsTo(Ecole::class, 'ecole_id'); // Relation avec le modèle Ecole
    }

    public function class()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function professors()
    {
        return $this->belongsToMany(Professor::class, 'professor_student');
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'student_subject');
    }

    public function parents()
    {
        return $this->belongsToMany(ParentModel::class, 'parent_student');
    }

    // Accesseurs
    public function getAgeAttribute(): ?int
    {
        if (!$this->birth_date || !$this->birth_date instanceof \Carbon) {
            return null;
        }

        return $this->birth_date->age;
    }

    public function getFormattedBirthDateAttribute(): string
    {
        if (!$this->birth_date || !$this->birth_date instanceof \Carbon) {
            return '';
        }

        return $this->birth_date->format('d/m/Y');
    }

    public function getPhotoUrlAttribute()
    {
        return $this->photo
            ? asset('storage/students/' . $this->photo)
            : asset('res/assets/img/profiles/avatar-default.jpg');
    }

    public function getStudentNumberAttribute()
    {
        return $this->numero_etudiant; // Alias pour compatibilité
    }

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByEcole($query, $ecoleId) // Changé de BySchool à ByEcole
    {
        return $query->where('ecole_id', $ecoleId);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('numero_etudiant', 'like', "%{$search}%")
                ->orWhere('first_name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%")
                ->orWhere('full_name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        });
    }

    // Méthodes utilitaires
    public static function generateUniqueStudentNumber()
    {
        do {
            $number = mt_rand(1000000000, 9999999999); // 10 chiffres
        } while (self::where('numero_etudiant', $number)->exists());

        return $number;
    }

    public function isActive()
    {
        return $this->is_active;
    }

    public function activate()
    {
        $this->update(['is_active' => true]);
        return $this;
    }

    public function deactivate()
    {
        $this->update(['is_active' => false]);
        return $this;
    }

    public function toggleStatus()
    {
        $this->update(['is_active' => !$this->is_active]);
        return $this;
    }
}