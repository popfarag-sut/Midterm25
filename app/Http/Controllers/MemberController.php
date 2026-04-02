<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function profile()
    {
        $user       = auth()->user();
        $borrowings = $user->borrowings()->with('book')->latest()->get();
        $active     = $user->activeBorrowings()->with('book')->get();

        return view('member.profile', compact('user', 'borrowings', 'active'));
    }
}