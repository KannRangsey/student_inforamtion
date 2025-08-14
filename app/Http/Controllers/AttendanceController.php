<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\StudentModel;
use Illuminate\Http\Request;
use App\Models\TimeModel as Time;
use App\Models\AcademicYear;
use App\Models\Program;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AttendanceExport;
use Carbon\Carbon;  // <-- Added Carbon import

class AttendanceController extends Controller
{
    public function index(Request $request)   {
        // Get month and year from request or default to current
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        // Get other filters
        $timeId = $request->input('time_id');
        $academicYearId = $request->input('academic_year_id');
        $programId = $request->input('program_id');

        // Calculate number of days in the month
        $daysInMonth = Carbon::create($year, $month)->daysInMonth;

        // Prepare student query with attendance filtered by month/year
        $query = StudentModel::with(['attendances' => function ($query) use ($month, $year) {
            $query->whereMonth('attendance_date', $month)
                  ->whereYear('attendance_date', $year);               
        }]);

        if ($timeId) {
            $query->where('time_id', $timeId);
        }

        if ($academicYearId) {
            $query->where('academic_year_id', $academicYearId);
        }

        if ($programId) {
            $query->where('program_id', $programId);
        }

        $students = $query->get();
        $students= $query->paginate(16);

        // Get dropdown/filter data
        $times = Time::all();
        $academicYears = AcademicYear::all();
        $programs = Program::all();

        // Return view with all variables including daysInMonth
        return view('attendance.index', compact(
            'students',
            'month',
            'year',
            'daysInMonth',
            'times',
            'academicYears',
            'programs',
            'timeId',
            'academicYearId',
            'programId'
        ));
    }

    public function create()
    {
        $students = StudentModel::all();
        return view('attendance.create', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'attendance_date' => 'required|date',
            'status' => 'required|in:present,absent,late',
        ]);

        $exists = Attendance::where('student_id', $request->student_id)
            ->whereDate('attendance_date', $request->attendance_date)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Attendance already recorded for this student on this date.');
        }

        Attendance::create($request->all());

        return redirect()->route('attendances.index')->with('success', 'Attendance recorded successfully');
    }

    public function exportPDF(Request $request){
        $year = $request->input('year', now()->year);
        $month = $request->input('month', now()->month);
        $daysInMonth = Carbon::create($year, $month)->daysInMonth;

        $timeId = $request->input('time_id');
        $programId = $request->input('program_id');
        $academicYearId = $request->input('academic_year_id');

        // Filter students with conditions
        $query = StudentModel::with(['attendances' => function ($q) use ($year, $month) {
            $q->whereYear('date', $year)
            ->whereMonth('date', $month);
        }]);

        if ($timeId) {
            $query->where('time_id', $timeId);
        }

        if ($programId) {
            $query->where('program_id', $programId);
        }

        if ($academicYearId) {
            $query->where('academic_year_id', $academicYearId);
        }

        $students = $query->get();
        $times = Time::all();
        $programs = Program::all();
        $academicYears = AcademicYear::all();

        $pdf = PDF::loadView('attendance.pdf', compact(
            'students',
            'times',
            'programs',
            'academicYears',
            'year',
            'month',
            'daysInMonth',
            'timeId',
            'programId',
            'academicYearId'
        ))->setPaper('A4', 'landscape');

        return $pdf->download('attendance.pdf');
    }
     public function exportExcel(Request $request)
    {
        return Excel::download(new AttendanceExport, 'Attendance.xlsx');
    }
}
