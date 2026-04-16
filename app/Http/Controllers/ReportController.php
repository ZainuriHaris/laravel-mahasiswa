<?php
namespace App\Http\Controllers;
use App\Models\Student;

class ReportController extends Controller
{
    public function yearly()
    {
        $data = Student::selectRaw('YEAR(created_at) as year, count(*) as total')
            ->groupBy('year')
            ->get();

        return view('reports.yearly', compact('data'));
    }

    public function faculty()
    {
        $data = Student::with('faculty')->get()->groupBy('faculty.name');
        return view('reports.faculty', compact('data'));
    }

    public function export()
    {
        return "Export Excel/PDF (bisa pakai Laravel Excel)";
    }
}