<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Ecole extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Le nom de la table associée au modèle.
     */
    protected $table = 'ecoles';

    /**
     * Les attributs qui peuvent être assignés en masse.
     */
    protected $fillable = [
        'code',
        'nom_ecole',
        'nom_principal',
        'email_ecole',
        'telephone',
        'adresse',
        'code_postal',
        'ville',
        'type_ecole',
        'status',
        'photo',
        'user_id',
    ];

    /**
     * Les attributs qui doivent être castés.
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Les attributs qui doivent être cachés pour la sérialisation.
     */
    protected $hidden = [];

    protected static function booted()
    {
        static::creating(function ($school) {
            $school->code = mt_rand(1000, 99999); // 4 à 5 chiffres
        });
    }
    /**
     * Relation avec le modèle User (qui a créé l'école)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    /**
     * Relation avec tous les utilisateurs de cette école
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function userStudents()
    {
        return $this->hasMany(User::class)->where('user_type', 'student');
    }

    
    /**
     * Obtenir tous les utilisateurs enseignants de cette école
     */
    public function userTeachers()
    {
        return $this->hasMany(User::class)->where('user_type', 'teacher');
    }

    /**
     * Obtenir tous les administrateurs de cette école
     */
    public function schoolAdmins()
    {
        return $this->hasMany(User::class)->where('user_type', 'school_admin');
    }

    /**
     * Obtenir les utilisateurs actifs de cette école
     */
    public function activeUsers()
    {
        return $this->hasMany(User::class)->where('is_active', true);
    }

    /**
     * Obtenir les utilisateurs connectés récemment
     */
    public function recentUsers()
    {
        return $this->hasMany(User::class)
            ->whereNotNull('last_login')
            ->where('last_login', '>=', now()->subDays(30))
            ->orderBy('last_login', 'desc');
    }
    /**
     * Scope pour filtrer les écoles actives
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope pour filtrer par status
     */
    public function scopeOfStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope pour filtrer par type d'école
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type_ecole', $type);
    }

    /**
     * Scope pour filtrer par ville
     */
    public function scopeInCity($query, $ville)
    {
        return $query->where('ville', $ville);
    }

    /**
     * Accesseur pour le nom complet de l'école avec le principal
     */
    public function getNomCompletAttribute()
    {
        return $this->nom_ecole . ' - Principal: ' . $this->nom_principal;
    }

    /**
     * Accesseur pour l'adresse complète
     */
    public function getAdresseCompleteAttribute()
    {
        return $this->adresse . ', ' . $this->code_postal . ' ' . $this->ville;
    }

    public function getPhotoUrlAttribute()
    {
        return $this->photo ? Storage::url($this->photo) : asset('images/default_school.png');
    }

      public function classes() 
    { 
        return $this->hasMany(SchoolClass::class); 
    }

    public function students() 
    { 
        return $this->hasMany(Student::class); 
    }

    public function professors() 
    { 
        return $this->hasMany(Professor::class); 
    }

    public function subjects() 
    { 
        return $this->hasMany(Subject::class); 
    }


}