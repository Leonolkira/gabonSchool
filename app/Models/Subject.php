<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'ecole_id', 'code'];

    protected static function booted()
    {
        static::creating(fn($subj) => $subj->code = mt_rand(1000, 99999));
    }

    public function school() { return $this->belongsTo(School::class); }
    public function students() { return $this->belongsToMany(Student::class, 'student_subject'); }
    public function professors() { return $this->belongsToMany(Professor::class, 'professor_subject'); }
}
