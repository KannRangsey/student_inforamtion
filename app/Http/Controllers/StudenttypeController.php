<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudenttypeModle as StudnettypeModle;
class StudenttypeController extends Controller
{
    //
    public function index()
    {
        $studenttypes = StudnettypeModle::orderBy('id', 'desc')->paginate(10);
        return view('studenttypes.index', compact('studenttypes'));
    }

    // Store a new nationality
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $studenttypes = new StudnettypeModle();
        $studenttypes->name = $request->name;
        $studenttypes->status = $request->has('status') ? 1 : 0;
        $studenttypes->save();

        return redirect()->route('studenttypes.index')->with('success', 'studenttypes added successfully!');
    }

    // Update existing studenttypes
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $studenttypes = StudnettypeModle::findOrFail($id);
        $studenttypes->name = $request->name;
        $studenttypes->status = $request->has('status') ? 1 : 0;
        $studenttypes->save();

        return redirect()->route('studenttypes.index')->with('success', 'studenttypes updated successfully!');
    }

    // Delete studenttypes
    public function destroy($id)
    {
        $studenttypes = StudnettypeModle::findOrFail($id);
        $studenttypes->delete();

        return redirect()->route('studenttypes.index')->with('success', 'studenttypes deleted successfully!');
    }
}
