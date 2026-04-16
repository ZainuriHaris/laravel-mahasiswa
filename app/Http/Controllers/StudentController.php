<?php
namespace App\Http\Controllers;
use App\Models\Student;
use App\Models\Faculty;
use App\Models\Prodi;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with(['faculty','prodi'])->latest()->get();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        $faculties = Faculty::all();
        return view('students.create', compact('faculties'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'nik' => 'required|unique:students',
            'email' => 'required|email|unique:students'
        ]);

        // Simpan dulu tanpa NIM
        $student = Student::create($request->except('nim'));

        // 🔥 Generate NIM
        $faculty_id = $student->faculty_id;
        $prodi_id = $student->prodi_id;

        // hitung urutan
        $count = Student::where('faculty_id', $faculty_id)
            ->where('prodi_id', $prodi_id)
            ->count();

        $urutan = str_pad($count, 4, '0', STR_PAD_LEFT);

        $nim = $faculty_id . $prodi_id . $urutan;

        // update nim
        $student->update(['nim' => $nim]);

        return redirect()->route('students.index')->with('success', 'Mahasiswa berhasil ditambahkan');
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $faculties = Faculty::all();
        $prodis = Prodi::all();
        return view('students.edit', compact('student','faculties','prodis'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $student->update($request->all());
        return redirect()->route('students.index');
    }

    public function destroy($id)
    {
        Student::destroy($id);
        return back();
    }

    public function verify()
    {
        $students = Student::where('status','pending')->get();
        return view('students.verify', compact('students'));
    }
}