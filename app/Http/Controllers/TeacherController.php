<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;

class TeacherController extends Controller
{
    // READ
    public function index()
    {
        $teachers = Teacher::orderBy('id')->paginate(10);

        return view('teachers.index', compact('teachers'));
    }

    // CREATE FORM
    public function create()
    {
        return view('teachers.create');
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required',
            'gender' => 'required',
            'tel' => 'required'
        ]);

        Teacher::create($request->all());

        return redirect('/teachers')
            ->with('success', 'Teacher created successfully!');
    }

    // SHOW
    public function show(string $id)
    {
        $teacher = Teacher::findOrFail($id);

        return view('teachers.show', compact('teacher'));
    }

    // EDIT FORM
    public function edit(string $id)
    {
        $teacher = Teacher::findOrFail($id);

        return view('teachers.edit', compact('teacher'));
    }

    // UPDATE
    public function update(Request $request, string $id)
    {
        $request->validate([
            'full_name' => 'required',
            'gender' => 'required',
            'tel' => 'required'
        ]);

        $teacher = Teacher::findOrFail($id);

        $teacher->update($request->all());

        return redirect('/teachers')
            ->with('success', 'Teacher updated successfully!');
    }

    // DELETE
    public function destroy(string $id)
    {
        $teacher = Teacher::findOrFail($id);

        $teacher->delete();

        return redirect('/teachers')
            ->with('success', 'Teacher deleted successfully!');
    }
}
