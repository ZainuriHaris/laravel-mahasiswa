<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    protected $fillable = [
        'name'
    ];

    // 🔗 Relasi ke Prodi
    public function prodis()
    {
        return $this->hasMany(Prodi::class);
    }

    // 🔗 Relasi ke Student
    public function students()
    {
        return $this->hasMany(Student::class);
    }
}