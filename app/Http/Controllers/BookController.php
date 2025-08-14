<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BookModel;

class BookController extends Controller
{
    // Show paginated list of books
    public function index()
    {
        $books = BookModel::paginate(10);
        return view('books.index', compact('books'));
    }

    // Store new book using image upload and external file file
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'file'  => 'required|url', // Now validating as a file, not a file
            'description' => 'required|string',
            'status' => 'nullable|boolean',
        ]);

        $imagePath = $request->file('image')->store('books/images', 'public');

        BookModel::create([
            'name' => $request->name,
            'image' => 'storage/' . $imagePath,
            'file'  => $request->file, // Store external file
            'description' => $request->description,
            'status' => $request->has('status'),
        ]);

        return redirect()->route('books.index')->with('success', 'Book created successfully.');
    }

    // Update existing book
    public function update(Request $request, BookModel $book)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'file'  => 'nullable|url',
            'status' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('books/images', 'public');
            $book->image = 'storage/' . $imagePath;
        }

        if ($request->filled('file')) {
            $book->file = $request->file; // Update the external file file
        }

        $book->name = $request->name;
        $book->description = $request->description;
        $book->status = $request->has('status');

        $book->save();

        return redirect()->route('books.index')->with('success', 'Book updated successfully.');
    }

    public function destroy(BookModel $book)
    {
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
    }
}
