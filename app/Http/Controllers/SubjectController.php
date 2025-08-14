<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SubjectController extends Controller
{
    //
    public function index()
    {
        $subjects = Subject::all();
        return view('subjects.index');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $subject = new Subject();
        $subject->name = $request->name;
        $subject->save();
        return redirect()->route('subjects.index');
    }
}
