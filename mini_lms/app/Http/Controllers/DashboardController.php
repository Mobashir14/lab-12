<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\Course; // If this model doesn't exist, see Step 4

class DashboardController extends Controller
{
    public function index()
    {
        $teachers = Teacher::count();
        $students = Student::count();
        $courses = Course::count() ?? 0; // Fallback to 0 if no courses table/model

        return view('dashboard', compact('teachers', 'students', 'courses'));
    }
}