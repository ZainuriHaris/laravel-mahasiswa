<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'name',
        'nik',
        'address',
        'birth_place',
        'birth_date',
        'gender',
        'phone',
        'email',
        'faculty_id',
        'prodi_id',
        'nim'
    ];

    // 🔗 Relasi ke Faculty
    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    // 🔗 Relasi ke Prodi
    public function prodi()
    {
        return $this->belongsTo(Prodi::class);
    }
}