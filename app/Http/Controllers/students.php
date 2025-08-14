<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudentModel as Student;
use App\Models\Program;
use App\Models\AcademicYear;
use App\Models\NationalityModel;
use App\Models\StudenttypeModle as StudentType;
use Illuminate\Support\Facades\Storage;
use App\Models\TimeModel;

class Students extends Controller
{
    public function index()
    {
        $students = Student::with(['program', 'academicYear', 'nationality', 'studentType', 'time'])->paginate(10);
        $programs = Program::all();
        $academicYears = AcademicYear::all();
        $studenttypes = StudentType::all();
        $times = TimeModel::all();
        $nationalities = NationalityModel::all();

        return view('students.index', compact('students', 'programs', 'academicYears', 'studenttypes', 'nationalities', 'times'));

    }

    public function store(Request $request){
    $validated = $request->validate([
        'NameKH' => 'required|string|max:100',
        'NameEN' => 'required|string|max:100',
        'gender' => 'required|in:male,female,other',
        'date_of_birth' => 'required|date',
        'email' => 'nullable|email',
        'phone' => 'nullable|string|max:20',
        'address' => 'nullable|string|max:255',
        'enrollment_date' => 'required|date',
        'academic_year_id' => 'required|exists:acdemicyear,id', // fixed table name
        'program_id' => 'required|exists:programs,id',
        'nationality_id' => 'required|exists:nationality,id',
        'student_type_id' => 'required|exists:studnettype,id', // fixed typo
        'time_id' => 'required|exists:time,id',
        'image' => 'nullable|image|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')->store('students', 'public');
    }

    Student::create($validated);

    return redirect()->route('students.index')->with('success', 'Student added successfully!');
}


    public function show($id){
        $student = Student::findOrFail($id);
        return view('students.show', compact('student'));
    }

    public function update(Request $request, Student $student){
    $validated = $request->validate([
        'NameKH' => 'required|string|max:100',
        'NameEN' => 'required|string|max:100',
        'gender' => 'required|in:male,female,other',
        'date_of_birth' => 'required|date',
        'email' => 'nullable|email',
        'phone' => 'nullable|string|max:20',
        'address' => 'nullable|string|max:255',
        'enrollment_date' => 'required|date',
        'academic_year_id' => 'required|exists:acdemicyear,id',
        'program_id' => 'required|exists:programs,id',
        'nationality_id' => 'required|exists:nationality,id',
        'student_type_id' => 'required|exists:studnettype,id',
        'time_id' => 'required|exists:time,id',
        'image' => 'nullable|image|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')->store('students', 'public');
    }

    $student->update($validated);

    return redirect()->back()->with('success', 'Student updated successfully.');
}



    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        if ($student->image) {
            Storage::disk('public')->delete($student->image);
        }

        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }
    
}
