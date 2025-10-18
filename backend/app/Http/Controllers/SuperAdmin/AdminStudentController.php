<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class AdminStudentController extends Controller
{
    function show()
    {
        $data = Student::latest('id')->paginate(10);
        return response()->json(["status" => true, "message" => "Students List", "data" => $data], 200);
    }
}
