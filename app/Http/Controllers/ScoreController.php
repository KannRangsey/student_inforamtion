<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ScoreModel;
use App\Models\StudentModel as Student;
use App\Models\AcademicYear;
use App\Models\Program;
use Barryvdh\DomPDF\Facade\Pdf;
class ScoreController extends Controller
{
    public function index(Request $request)
{
    $academicYearId = $request->input('academic_year_id');
    $programId = $request->input('program_id');
    $from = $request->input('from');
    $to = $request->input('to');

    $academicYears = AcademicYear::all();
    $programs = Program::all();
    $selectedAcademicYear = AcademicYear::find($academicYearId);

    $studentsQuery = Student::query();

    if ($programId) {
        $studentsQuery->where('program_id', $programId);
    }

    if ($from && $to) {
        $studentsQuery->whereBetween('enrollment_date', [$from, $to]);
    }

    $students = $studentsQuery->with(['scores' => function ($query) use ($academicYearId) {
        $query->where('academic_year_id', $academicYearId);
    }])->get();

    return view('Score.index', [
        'students' => $students,
        'academicYears' => $academicYears,
        'programs' => $programs,
        'selectedAcademicYear' => $selectedAcademicYear,
        'selectedYearId' => $academicYearId,
        'selectedProgramId' => $programId,
        'from' => $from,
        'to' => $to,
    ]);
}

    public function storeScores(Request $request){
        $request->validate([
            'academic_year_id' => 'required|exists:acdemicyear,id',  // your exact table name
            'student_ids' => 'required|array',
            'word' => 'array',
            'excel' => 'array',
            'power_point' => 'array',
            'internet' => 'array',
        ]);

        $academicYearId = $request->input('academic_year_id');
        $studentIds = $request->input('student_ids');
        $word = $request->input('word');
        $excel = $request->input('excel');
        $powerPoint = $request->input('power_point');
        $internet = $request->input('internet');

        foreach ($studentIds as $index => $studentId) {
            $student = Student::find($studentId);

            ScoreModel::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'academic_year_id' => $academicYearId,
                ],
                [
                    'word' => $word[$index] ?? null,
                    'excel' => $excel[$index] ?? null,
                    'power_point' => $powerPoint[$index] ?? null,
                    'internet' => $internet[$index] ?? null,
                    'program_id' => $student->program_id,
                ]
            );
        }

        return redirect()->route('scores.index', ['academic_year_id' => $academicYearId])
                         ->with('success', 'Scores saved successfully!');
    }

    public function updateScores(Request $request, $studentId, $academicYearId){
    $request->validate([
        'word' => 'nullable|numeric|min:0',
        'excel' => 'nullable|numeric|min:0',
        'power_point' => 'nullable|numeric|min:0',
        'internet' => 'nullable|numeric|min:0',
    ]);

    $student = Student::findOrFail($studentId);

    ScoreModel::updateOrCreate(
        [
            'student_id' => $studentId,
            'academic_year_id' => $academicYearId,
        ],
        [
            'word' => $request->input('word'),
            'excel' => $request->input('excel'),
            'power_point' => $request->input('power_point'),
            'internet' => $request->input('internet'),
            'program_id' => $student->program_id,
        ]
    );

    return redirect()
        ->route('scores.index', ['academic_year_id' => $academicYearId])
        ->with('success', 'Scores updated successfully!');
}

    public function editScores($studentId, $academicYearId) {
        $student = Student::with('scores')->findOrFail($studentId);
        $academicYear = AcademicYear::findOrFail($academicYearId);

        return view('Score.edit', compact('student', 'academicYear'));
  }

    public function deleteScores($studentId, $academicYearId){
        ScoreModel::where('student_id', $studentId)
            ->where('academic_year_id', $academicYearId)
            ->delete();

        return redirect()->route('scores.index', ['academic_year_id' => $academicYearId])
                         ->with('success', 'Scores deleted successfully!');
    }
    public function showResult(Request $request){
        $academicYearId = $request->input('academic_year_id');
        $programId = $request->input('program_id');
        $from = $request->input('from');
        $to = $request->input('to');
        $academicYears = AcademicYear::all();
        $programs = Program::all();
        $selectedAcademicYear = $academicYearId ? AcademicYear::find($academicYearId) : null;
        $selectedProgramId = $programId;

        $query = Student::with(['scores' => function ($query) use ($academicYearId) {
            $query->where('academic_year_id', $academicYearId);
        }]);

        if ($programId) {
            $query->where('program_id', $programId);
        }
        if ($from && $to) {
            $query->whereBetween('enrollment_date', [$from, $to]);
        }
        if ($academicYearId) {
            $query->whereHas('scores', function ($q) use ($academicYearId) {
                $q->where('academic_year_id', $academicYearId);
            });
        }

        $students = $query->get();

        return view('Score.result', compact(
            'academicYears',
            'programs',
            'selectedAcademicYear',
            'selectedProgramId',
            'academicYearId',
            'students'
        ));
}
    public function exportPdf(Request $request){
        $academicYearId = $request->input('academic_year_id');
        $programId = $request->input('program_id');
        $from = $request->input('from');
        $to = $request->input('to');

        $selectedAcademicYear = AcademicYear::findOrFail($academicYearId);

        $studentsQuery = Student::query();

        if ($programId) {
            $studentsQuery->where('program_id', $programId);
        }

        if ($from && $to) {
            $studentsQuery->whereBetween('enrollment_date', [$from, $to]);
        }

        $students = $studentsQuery->with(['scores' => function ($query) use ($academicYearId) {
            $query->where('academic_year_id', $academicYearId);
        }])->get();
        

        $pdf = PDF::loadView('Score.pdf', [
            'students' => $students,
            'selectedAcademicYear' => $selectedAcademicYear,
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('student_results.pdf');
    }
    
}


