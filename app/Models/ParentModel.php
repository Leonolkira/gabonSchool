<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParentModel extends Model
{
    use HasFactory;

    protected $table = 'parents';

    protected $fillable = ['first_name', 'last_name', 'full_name', 'phone', 'email'];

    protected static function booted()
    {
        static::creating(function ($parent) {
            $parent->full_name = $parent->first_name . ' ' . $parent->last_name;
        });
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'parent_student');
    }
}
