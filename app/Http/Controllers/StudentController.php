<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
  public function index(){
    $students =   Student::all();
     return response()->json([
                        'status' => 'success',
                        'data' => $students
                    ]);
  }
    public function create(){
    
        return view('Student.create');
    }

    public function store(Request $request){
    
        $request->validate([
            'name'        => 'required|string|regex:/^[a-zA-Z\s]+$/',
            'gender'      => 'required|in:male,female',
            'email' =>'required',
            'course_name' => 'required|string',
            
        ]);

       $student = Student::create([
            'name'        => $request->name,
            'gender'      => $request->gender,
            'email' =>$request->email,
            'course_name' => $request->course_name,
        ]);

        return response()->json([

             'stutus'=>'success',
             'message'=>'Student Addes Successfully!',
             'data' => $student

        ],201);
    }

}