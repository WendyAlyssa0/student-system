<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // SHOW ALL STUDENTS
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    // SHOW CREATE FORM
    public function create()
    {
        return view('students.create');
    }

    // STORE NEW STUDENT
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'course' => 'required',
            'year_level' => 'required',
            'email' => 'required|email|unique:students,email',
        ]);

        Student::create([
            'name' => $request->name,
            'course' => $request->course,
            'year_level' => $request->year_level,
            'email' => $request->email,
        ]);

        return redirect('/students');
    }

    // SHOW SINGLE STUDENT (not used yet)
    public function show(string $id)
    {
        //
    }

    // EDIT FORM (not yet implemented)
    public function edit(string $id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    // UPDATE STUDENT (not yet implemented)
public function update(Request $request, string $id)
{
    $request->validate([
        'name' => 'required',
        'course' => 'required',
        'year_level' => 'required',
        'email' => 'required|email',
    ]);

    $student = Student::findOrFail($id);

    $student->update([
        'name' => $request->name,
        'course' => $request->course,
        'year_level' => $request->year_level,
        'email' => $request->email,
    ]);

    return redirect('/students');
}

    // DELETE STUDENT (not yet implemented)
    public function destroy(string $id)
    {
         $student = Student::findOrFail($id);
    $student->delete();

    return redirect('/students');
    }
}