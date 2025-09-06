<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Professor extends Model
{
    use HasFactory;

    protected $fillable = ['first_name','last_name','full_name','email','phone','ecole_id','numero_professeur'];

    protected static function booted()
    {
        static::creating(function ($prof) {
            $prof->numero_professeur = mt_rand(1000000000, 9999999999); // 10 chiffres
            $prof->full_name = $prof->first_name.' '.$prof->last_name;
        });
    }

    public function school() { return $this->belongsTo(School::class); }
    public function students() { return $this->belongsToMany(Student::class, 'professor_student'); }
    public function subjects() { return $this->belongsToMany(Subject::class, 'professor_subject'); }
    public function classes() { return $this->belongsToMany(SchoolClass::class, 'class_professor'); }
}