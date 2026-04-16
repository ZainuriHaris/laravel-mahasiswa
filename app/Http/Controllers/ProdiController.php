<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Prodi;
use App\Models\Faculty;

class ProdiController extends Controller
{
    public function index()
    {
        $prodis = Prodi::with('faculty')->get();
        return view('prodi.index', compact('prodis'));
    }

    public function relation()
    {
        $faculties = Faculty::with('prodis')->get();
        return view('prodi.relation', compact('faculties'));
    }
    public function create()
{
    $faculties = Faculty::all();
    return view('prodi.create', compact('faculties'));
}

public function store(Request $request)
{
    Prodi::create($request->all());
    return redirect()->route('prodi.index')->with('success', 'Prodi berhasil ditambahkan');
}
}