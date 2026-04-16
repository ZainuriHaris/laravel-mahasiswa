<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\Admin;
use App\Http\Controllers\PemasukanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;
Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home')->middleware(Admin::class);
Route::get('home-user', function (){
    return view('home-user');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('students', StudentController::class);
Route::get('students/verify', [StudentController::class, 'verify'])->name('students.verify');

Route::resource('faculties', FacultyController::class);

Route::get('prodi', [ProdiController::class, 'index'])->name('prodi.index');
Route::get('prodi/relation', [ProdiController::class, 'relation'])->name('prodi.relation');
Route::get('prodi/create', [ProdiController::class, 'create'])->name('prodi.create');
Route::post('prodi/store', [ProdiController::class, 'store'])->name('prodi.store');
Route::get('/get-prodi/{faculty_id}', function ($faculty_id) {
    return \App\Models\Prodi::where('faculty_id', $faculty_id)->get();
});
Route::get('reports/yearly', [ReportController::class, 'yearly'])->name('reports.yearly');
Route::get('reports/faculty', [ReportController::class, 'faculty'])->name('reports.faculty');
Route::get('reports/export', [ReportController::class, 'export'])->name('reports.export');