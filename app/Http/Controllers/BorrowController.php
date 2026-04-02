<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Borrowing;

class BorrowController extends Controller
{
    public function borrow(Book $book)
    {
        if (!$book->isAvailable()) {
            return back()->with('error', 'Book Currently Unavailable. Please try again later.');
        }

        Borrowing::create([
            'user_id'     => auth()->id(),
            'book_id'     => $book->id,
            'borrowed_at' => now(),
        ]);

        $book->decrement('copies');

        return back()->with('success', "You have successfully borrowed \"{$book->title}\".");
    }

    public function return(Borrowing $borrowing)
    {
        if ($borrowing->user_id !== auth()->id()) {
            abort(403, 'You can only return books you have borrowed.');
        }

        if (!$borrowing->isActive()) {
            return back()->with('error', 'This book has already been returned.');
        }

        $borrowing->update(['returned_at' => now()]);
        $borrowing->book->increment('copies');

        return back()->with('success', "You have successfully returned \"{$borrowing->book->title}\".");
    }
}
