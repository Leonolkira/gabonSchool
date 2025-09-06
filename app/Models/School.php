<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class School extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'address', 'phone'];

    protected static function booted()
    {
        static::creating(function ($schools) {
            $schools->code = mt_rand(1000, 99999); // 4 à 5 chiffres
        });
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

    // NOUVELLES RELATIONS AJOUTÉES

    /**
     * Relation avec tous les utilisateurs de cette école
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Obtenir tous les utilisateurs étudiants de cette école
     */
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
}