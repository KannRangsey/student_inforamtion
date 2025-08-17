<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudentModel as Student;
use App\Models\AcademicYear as AcdemicYear;
use App\Models\StudentTypeModle as StudentType;
use App\Models\Program;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\StudentExport;
use Maatwebsite\Excel\Facades\Excel;
use Mpdf\Mpdf;
class StudentListController extends Controller
{
        public function index(Request $request){
        $academicyear = AcdemicYear::all();
        $programs = Program::all();

        $selectedYearId = $request->input('academic_year_id');
        $selectedProgramId = $request->input('program_id');
        $from = $request->input('from');
        $to = $request->input('to');

        $query = Student::with(['nationality', 'studentType', 'academicYear', 'program']);

        if ($selectedYearId) {
            $query->where('academic_year_id', $selectedYearId);
        }

        if ($selectedProgramId) {
            $query->where('program_id', $selectedProgramId);
        }

        if ($from && $to) {
            $query->whereBetween('enrollment_date', [$from, $to]);
        }

        $students = $query->paginate(20);

        // Summary counts
        $allFiltered = $query->get(); // This is only used for stats
        $totalMaleStudents = $allFiltered->where('gender', 'male')->count();
        $totalFemaleStudents = $allFiltered->where('gender', 'female')->count();
        $totalStudentType = $allFiltered->groupBy('student_type_id')->count();

        $studentTypeCounts = $allFiltered->groupBy('student_type_id')->map(function ($group) {
            return [
                'name' => optional($group->first()->studentType)->name ?? 'Unknown',
                'count' => $group->count()
            ];
        });

        $nationalityCounts = $allFiltered->groupBy('nationality_id')->map(function ($group) {
            return [
                'name' => optional($group->first()->nationality)->name ?? 'Unknown',
                'count' => $group->count()
            ];
        });

        return view('studentlist.index', compact(
            'students',
            'academicyear',
            'programs',
            'selectedYearId',
            'selectedProgramId',
            'totalMaleStudents',
            'totalFemaleStudents',
            'totalStudentType',
            'studentTypeCounts',
            'nationalityCounts'
        ));
    }
    //export
    public function exportPDF(Request $request){
        $selectedYearId = $request->input('academic_year_id');
        $from = $request->input('from');
        $to = $request->input('to');
        $selectedProgramId = $request->input('program_id');

        $query = Student::with(['academicYear', 'nationality', 'studentType',]);
        
        if ($selectedYearId) $query->where('academic_year_id', $selectedYearId);
        if ($from) $query->whereDate('created_at', '>=', $from);
        if ($to) $query->whereDate('created_at', '<=', $to);
        if ($selectedProgramId) $query->where('program_id', $selectedProgramId);
    
        $students = $query->get();
        $academicyear=AcdemicYear::findOrFail($selectedYearId);
        $html = view('studentlist.pdf', compact('students', 'academicyear'))->render();

        // Clean invalid chars
        $html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');  

        $mpf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'default_font' => 'khmeros',
            'format' => 'A4-L',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 10,
            'margin_bottom' => 10,
            'tempDir' => storage_path('app/mpdf_tmp'),
        ]);

        $mpf->SetDisplayMode('fullpage');

        $mpf->WriteHTML($html);

        return response($mpf->Output('studentlist.pdf', 'I'))
            ->header('Content-Type', 'application/pdf');
    }


   // Export Excel
    public function exportExcel(Request $request){
        $selectedYearId = $request->input('academic_year_id');
        $from = $request->input('from') ?: null;
        $to = $request->input('to') ?: null;
        $selectedProgramId = $request->input('program_id');

        // Query students with same filters as index()
        $query = Student::with(['academicYear', 'nationality', 'studentType']);

        if (!empty($selectedYearId)) {
            $query->where('academic_year_id', $selectedYearId);
        }

        if (!empty($from)) {
            $query->whereDate('enrollment_date', '>=', $from);
        }

        if (!empty($to)) {
            $query->whereDate('enrollment_date', '<=', $to);
        }

        if (!empty($selectedProgramId)) {
            $query->where('program_id', $selectedProgramId);
        }

        $students = $query->orderBy('enrollment_date', 'asc')->get();

        // Export to Excel
        return Excel::download(
        new StudentExport(
            $request->input('from'),
            $request->input('to'),
            $request->input('academic_year_id'),
            $request->input('program_id')
        ),
        'student_report.xlsx');

    }

}
