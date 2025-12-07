<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        // Check if book is currently borrowed (status = 'borrowed')
        $books = Book::with('category')
                     ->withExists(['transactions as is_borrowed' => function ($query) {
                         $query->where('status', 'borrowed');
                     }])
                     ->latest()
                     ->paginate(10);

        return view('books.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'isbn' => 'nullable|string|max:255',
            'author' => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'total_copies' => 'required|integer|min:1',
            'isActive' => 'sometimes|boolean',
        ]);

        $data['date_added'] = now();
        $data['available_copies'] = $data['total_copies'];
        Book::create($data);
        return redirect()->route('books.index')->with('success', 'Book added');
    }

    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();
        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'isbn' => 'nullable|string|max:255',
            'author' => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'total_copies' => 'required|integer|min:1',
            'isActive' => 'sometimes|boolean',
        ]);

        // Adjust available copies if total changed
        $borrowed = $book->total_copies - $book->available_copies;
        $data['available_copies'] = $data['total_copies'] - $borrowed;

        $book->update($data);
        return redirect()->route('books.index')->with('success', 'Book updated');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Book deleted');
    }
}
