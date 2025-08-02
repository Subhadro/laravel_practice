<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class studentController extends Controller
{
    function getStudents(){
        $students = Student::all();
        return $students;
    }
}
