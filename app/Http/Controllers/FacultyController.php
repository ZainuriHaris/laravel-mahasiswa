<?php
namespace App\Http\Controllers;
use App\Models\Faculty;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
    public function index()
    {
        $faculties = Faculty::all();
        return view('faculties.index', compact('faculties'));
    }

    public function create()
    {
        return view('faculties.create');
    }

    public function store(Request $request)
    {
        Faculty::create($request->all());
        return redirect()->route('faculties.index');
    }

    public function edit($id)
    {
        $faculty = Faculty::findOrFail($id);
        return view('faculties.edit', compact('faculty'));
    }

    public function update(Request $request, $id)
    {
        Faculty::find($id)->update($request->all());
        return redirect()->route('faculties.index');
    }

    public function destroy($id)
    {
        Faculty::destroy($id);
        return back();
    }
}