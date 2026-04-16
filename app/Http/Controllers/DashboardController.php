<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Faculty;
use App\Models\Prodi;

class DashboardController extends Controller
{
    public function index()
{
    $totalMahasiswa = Student::count();
    $totalFakultas = Faculty::count();
    $totalProdi = Prodi::count();

    return view('dashboard', compact(
        'totalMahasiswa',
        'totalFakultas',
        'totalProdi'
    ));
}
}
