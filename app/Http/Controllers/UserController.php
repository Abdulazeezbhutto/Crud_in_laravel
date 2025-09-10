<?php

namespace App\Http\Controllers;
use App\Models\student;
use Illuminate\Support\Facades\Hash;

use Illuminate\Http\Request;

class UserController extends Controller
{
    function addstudent(Request $request)
    {
        $request->validate([
            "name"          => "required|string|min:3|max:50",
            "email"         => "required|email|unique:users,email|max:100",
            "password"      => "required|string|min:6|max:20",
            "department"    => "required|string|max:50",
            "batch"         => "required||min:1|max:20",
        ]);


        $student = new student();
        $student->name          = $request->name;
        $student->email         = $request->email;
        $student->password      = Hash::make($request->password); 
        $student->department    = $request->department;
        $student->batch         = $request->batch;
        $result                 = $student->save();

        if ($result) {
            return redirect()->back()->with("success", " Record Inserted Successfully");
        } else {
            return redirect()->back()->with("error", " Failed to Insert Record");
        }

    }

    function studentslist()
    {
        $list = Student::orderBy('id', 'desc')->get();
        return view("list-students", ['list' => $list]);
    }


    function editstudent(Request $request)
    {
        // Student ko id se fetch karo
        $student = Student::find($request->id);

        if (!$student) {
            return redirect()->back()->with("error", "Student not found");
        }

        // Edit page pe bhej do (with student data)
        return view("edit-students", ['student' => $student]);
    }


    function updatestudent(Request $request)
    {
        // return "okay";
      
        $request->validate([
            'name'          => 'required|string|min:3|max:100',
            'email'         => 'required|email|unique:students,email,' . $request->id, 
            'department'    => 'required|string|max:100',
            'batch'         => 'required|string|max:50'
        ]);


        $student = Student::find($request->id);
        $student->name          = $request->name;
        $student->email         = $request->email;
        $student->department    = $request->department;
        $student->batch         = $request->batch;
        $result                 = $student->update();
        if ($result) {
            return redirect()->back()->with("success", "Record Updated Successfully");
        } else {
            return redirect()->back()->with("error", "Failed to update record. Please try again!");
        }


    }


    public function deletestudent(Request $request)
    {
        $student = Student::find($request->id);

        if (!$student) {
            return redirect()->back()->with("error", "Student not found!");
        }

        $result = $student->delete();

        if ($result) {
            return redirect()->back()->with("success", "Student deleted successfully!");
        } else {
            return redirect()->back()->with("error", "Failed to delete student. Please try again!");
        }
    }



}
