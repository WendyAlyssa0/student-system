<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Models\Student;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', function () {

    $totalStudents = Student::count();

    $totalCourses = Student::select('course')
        ->distinct()
        ->count();

    $recentStudents = Student::latest()
        ->take(5)
        ->get();

    $courseData = Student::selectRaw('course, COUNT(*) as total')
        ->groupBy('course')
        ->get();

    return view('dashboard', compact(
        'totalStudents',
        'totalCourses',
        'recentStudents',
        'courseData'
    ));
});

Route::resource('students', StudentController::class);