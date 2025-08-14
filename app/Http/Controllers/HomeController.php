<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\StudentModel as Student;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(Request $request)
{
    $fromDate = $request->input('from_date', now()->startOfMonth()->toDateString());
    $toDate = $request->input('to_date', now()->toDateString());

    // Validate or parse dates if needed, else fallback to defaults above

    $teachers_count = Teacher::count();

    // Filter students enrolled between from_date and to_date (inclusive)
    $studentsQuery = Student::whereBetween('enrollment_date', [$fromDate, $toDate]);

    $total_students = $studentsQuery->count();

    $students_by_gender = (clone $studentsQuery)
        ->select('gender', DB::raw('COUNT(*) as total'))
        ->groupBy('gender')
        ->get()
        ->mapWithKeys(fn($row) => [strtolower($row->gender) => $row->total]);

    $total_male = $students_by_gender['male'] ?? 0;
    $total_female = $students_by_gender['female'] ?? 0;

    $students_by_type = (clone $studentsQuery)
        ->with('studentType')
        ->select('student_type_id', DB::raw('COUNT(*) as total'))
        ->groupBy('student_type_id')
        ->get()
        ->map(fn($row) => [
            'type_name' => $row->studentType->name ?? 'N/A',
            'total' => $row->total,
        ]);

    $students_by_nationality = (clone $studentsQuery)
        ->with('nationality')
        ->select('nationality_id', DB::raw('COUNT(*) as total'))
        ->groupBy('nationality_id')
        ->get()
        ->map(fn($row) => [
            'nationality_name' => $row->nationality->name ?? 'N/A',
            'total' => $row->total,
        ]);
    
    return view('home', compact(
        'fromDate',
        'toDate',
        'teachers_count',
        'total_students',
        'total_male',
        'total_female',
        'students_by_type',
        'students_by_nationality'
    ));
}

}
