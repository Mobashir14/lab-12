<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\Student;
use App\Models\Course; // Assuming this exists from previous lab
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $teachers = Teacher::count();
        $students = Student::count();
        $courses = Course::count(); // Adjust if Course model name differs

        return view('dashboard', compact('teachers', 'students', 'courses'));
    }
}