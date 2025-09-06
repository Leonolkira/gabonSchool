<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'ecole_id',
        'last_login',
        'role',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login' => 'datetime'
        ];
    }
    /**
     * Vérifier si l'utilisateur est actif
     *


     * Obtenir le nom du type d'utilisateur en français
     */
    public function getUserTypeLabel(): string
    {
        return match ($this->role) {
            'student' => 'Étudiant',
            'teacher' => 'Enseignant',
            'school_admin' => 'Administrateur d\'école',
            'parent' => 'Parent',
            'super_admin' => 'Super Administrateur',
            default => 'Utilisateur'
        };
    }


    /**
     * Enregistrer la connexion sans mettre à jour updated_at
     */
    public function recordLogin(): self
    {
        $this->timestamps = false; // Éviter de mettre à jour updated_at
        $this->update(['last_login' => now()]);
        $this->timestamps = true; // Remettre les timestamps

        return $this;
    }

    /**
     * Relation avec la table schools
     */
    public function school()
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Méthodes utilitaires
     */
    public function isActive()
    {
        return $this->is_active;
    }

    public function toggleStatus(): self
    {
        $this->update(['is_active' => !$this->is_active]);
        return $this;
    }

    public function updateLastLogin()
    {
        $this->update(['last_login' => now()]);
    }
}
