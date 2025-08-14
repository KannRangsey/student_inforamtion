<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TimeModel; // Make sure this model exists

class TimeController extends Controller
{
    /**
     * Display a listing of time records.
     */
    public function index()
    {
        $times = TimeModel::paginate(10);
        return view('Times.index', compact('times'));
    }

    /**
     * Store a newly created time entry.
     */
    public function store(Request $request)
    {
        $request->validate([
            'time' => 'required|string|max:255',
        ]);

        $time = new TimeModel();
        $time->time = $request->time; // Make sure your field is called 'name'
        $time->status = $request->has('status') ? 1 : 0;
        $time->save();

        return redirect()->route('Times.index')->with('success', 'Time created successfully.');
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'time' => 'required|string|max:255',
        ]);

        $time = TimeModel::findOrFail($id);
        $time->time = $request->time;
        $time->status = $request->has('status') ? 1 : 0;
        $time->save();

        return redirect()->route('Times.index')->with('success', 'Time updated successfully.');
    }
}
