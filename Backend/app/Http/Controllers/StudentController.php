<?php

namespace App\Http\Controllers;
use App\Models\Student;

use Illuminate\Http\Request;



class StudentController extends Controller
{
    public function index(){

        $student = Student::all();

        return view('students.list',compact('student'));
    }
    public function create()
    {
        $student = Student::all();

        return view('students.create',compact('student'));



    }
    public function store(Request $request)
    {

        Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return redirect('/students');
    }
    public function edit(string $id)
    {
        $student = Student::findOrFail($id);

        return view('students.edit', compact('student'));
    }
     public function update(Request $request, string $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string',
            'phone' => 'required|string',
        ]);

        $student->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return redirect()->route('students.index');
    }
     public function destroy(string $id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index');
    }
}
