<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NationalityModel;

class NationalityController extends Controller
{
    // Display all nationalities with pagination
    public function index()
    {
        $Nationalitys = NationalityModel::orderBy('id', 'desc')->paginate(10);
        return view('nationality.index', compact('Nationalitys'));
    }

    // Store a new nationality
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $nationality = new NationalityModel();
        $nationality->name = $request->name;
        $nationality->status = $request->has('status') ? 1 : 0;
        $nationality->save();

        return redirect()->route('nationality.index')->with('success', 'Nationality added successfully!');
    }

    // Update existing nationality
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $nationality = NationalityModel::findOrFail($id);
        $nationality->name = $request->name;
        $nationality->status = $request->has('status') ? 1 : 0;
        $nationality->save();

        return redirect()->route('nationality.index')->with('success', 'Nationality updated successfully!');
    }

    // Delete nationality
    public function destroy($id)
    {
        $nationality = NationalityModel::findOrFail($id);
        $nationality->delete();

        return redirect()->route('nationality.index')->with('success', 'Nationality deleted successfully!');
    }
}
