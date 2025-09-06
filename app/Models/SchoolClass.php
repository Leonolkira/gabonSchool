<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'ecole_id', 'code'];

    protected static function booted()
    {
        static::creating(fn($cls) => $cls->code = mt_rand(1000, 99999));
    }

    public function school() { return $this->belongsTo(School::class); }
    public function students() { return $this->hasMany(Student::class); }
    public function professors() { return $this->belongsToMany(Professor::class, 'class_professor'); }
}
