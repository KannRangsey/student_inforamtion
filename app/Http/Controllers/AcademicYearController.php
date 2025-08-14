<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AcademicYear;

class AcademicYearController extends Controller
{
    public function index()
    {
        $academicYears = AcademicYear::paginate(10);
        return view('academicyear.index', compact('academicYears'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'year' => 'required|string',
        ]);

        $year = new AcademicYear();
        $year->year = $request->year;
        $year->status = $request->has('status') ? 1 : 0;
        $year->save();

        return redirect()->route('academicyear.index')->with('success', 'Academic Year created successfully.');
    }

    public function update(Request $request,$id){
        $academicYear = AcademicYear::find($id);
        $validated = $request->validate([
            'year' => 'required|string',
        ]);

        $academicYear->update($validated);

        $academicYear->status = $request->has('status') ? 1 : 0;
        $academicYear->save();

        return redirect()->route('academicyear.index')->with('success', 'Academic Year updated successfully.');
    }

    public function destroy(AcademicYear $academicYear)
    {
        $academicYear->delete();

        return redirect()->route('academicyear.index')->with('success', 'Academic Year deleted successfully.');
    }
}
