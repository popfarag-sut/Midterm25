<?php

namespace App\Http\Controllers;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
     // ─── Requirement #8: Members can view all available books ──────────────────
    // ─── Requirement #6: Admin/Librarian can manage books ─────────────────────
    public function index()
    {
        $books = Book::all();
        return view('books.index', compact('books'));
    }

    // ─── Admin/Librarian only ─────────────────────────────────────────────────
    public function create()
    {
        $this->authorizeStaff();
        return view('books.create');
    }

    public function store(Request $request)
    {
        $this->authorizeStaff();

        $request->validate([
            'title'  => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn'   => ['required', 'string', 'max:20', 'unique:books'],
            'copies' => ['required', 'integer', 'min:0'],
        ]);

        Book::create($request->only('title', 'author', 'isbn', 'copies'));

        return redirect()->route('books.index')->with('success', 'Book added successfully.');
    }

    public function edit(Book $book)
    {
        $this->authorizeStaff();
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $this->authorizeStaff();

        $request->validate([
            'title'  => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn'   => ['required', 'string', 'max:20', 'unique:books,isbn,' . $book->id],
            'copies' => ['required', 'integer', 'min:0'],
        ]);

        $book->update($request->only('title', 'author', 'isbn', 'copies'));

        return redirect()->route('books.index')->with('success', 'Book updated successfully.');
    }

    public function destroy(Book $book)
    {
        $this->authorizeStaff();
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
    }

    // ─── Helper ───────────────────────────────────────────────────────────────
    private function authorizeStaff(): void
    {
        $user = auth()->user();
        if (!$user || (!$user->isAdmin() && !$user->isLibrarian())) {
            abort(403, 'Only Admin or Librarian can manage books.');
        }
    }
}
