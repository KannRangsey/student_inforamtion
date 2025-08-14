<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;
use Illuminate\Support\Facades\Storage;

class TeacherController extends Controller
{
    // Show all teachers
    public function index()
    {
        $teachers = Teacher::paginate(10);
        return view('teacher.index', compact('teachers'));
    }

    // Store a new teacher
    public function store(Request $request)
    {
        $request->validate([
            'NameKH' => 'required|string|max:255',
            'NameEN' => 'required|string|max:255',
            'gender' => 'required|in:male,female,other',
            'dob' => 'required|date',
            'email' => 'required|email|unique:teachers,email',
            'phone' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('teacher_images', 'public');
        }

        Teacher::create([
            'NameKH' => $request->NameKH,
            'NameEN' => $request->NameEN,
            'gender' => $request->gender,
            'dob' => $request->dob,
            'email' => $request->email,
            'phone' => $request->phone,
            'image' => $imagePath,
        ]);

        return redirect()->route('teachers.index')->with('success', 'Teacher added successfully.');
    }

    // Update existing teacher
    public function update(Request $request, Teacher $teacher)
    {
        $request->validate([
            'NameKH' => 'required|string|max:255',
            'NameEN' => 'required|string|max:255',
            'gender' => 'required|in:male,female,other',
            'dob' => 'required|date',
            'email' => 'required|email|unique:teachers,email,' . $teacher->id,
            'phone' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imagePath = $teacher->image;

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($teacher->image && Storage::disk('public')->exists($teacher->image)) {
                Storage::disk('public')->delete($teacher->image);
            }

            $imagePath = $request->file('image')->store('teacher_images', 'public');
        }

        $teacher->update([
            'NameKH' => $request->NameKH,
            'NameEN' => $request->NameEN,
            'gender' => $request->gender,
            'dob' => $request->dob,
            'email' => $request->email,
            'phone' => $request->phone,
            'image' => $imagePath,
        ]);

        return redirect()->route('teachers.index')->with('success', 'Teacher updated successfully.');
    }

    // Delete a teacher
    public function destroy(Teacher $teacher)
    {
        // Delete associated image
        if ($teacher->image && Storage::disk('public')->exists($teacher->image)) {
            Storage::disk('public')->delete($teacher->image);
        }

        $teacher->delete();
        return redirect()->route('teachers.index')->with('success', 'Teacher deleted successfully.');
    }
}
