<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Faker\Guesser\Name;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

use function Laravel\Prompts\title;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['students'] = Student::all();
        $data['title'] = "students list";
        // dd($data);
       return view('student.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('student.create');
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $student = new Student;

    $student->create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'gender' => $request->gender,
    ]);

  return redirect('/students');
}

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student, $id)
    {
          $student = Student::find($id);
        //   dd($student);

    return view('student.edit', compact('student'));
      
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student, $id)
    {
         $student = Student::find($id);

    $student->name = $request->name;
    $student->email = $request->email;
    $student->phone = $request->phone;
    $student->gender = $request->gender;

    $student->save();

    return redirect('/students');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student, $id)
    {
        $student = Student::find($id);
        $student->delete();
        return redirect('/students');
     
    }
}
