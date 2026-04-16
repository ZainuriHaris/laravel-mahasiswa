<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    protected $fillable = [
        'name',
        'faculty_id'
    ];

    // 🔗 Relasi ke Faculty
    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    // 🔗 Relasi ke Student
    public function students()
    {
        return $this->hasMany(Student::class);
    }
}