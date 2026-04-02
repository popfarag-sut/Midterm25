<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminController extends Controller
{
    public function roles()
    {
        $roles = Role::all();
        return view('admin.roles', compact('roles'));
    }

    public function members()
    {
        $users = User::all();
        return view('admin.members', compact('users'));
    }

    public function showCreateLibrarian()
    {
        return view('admin.create-librarian');
    }

    public function createLibrarian(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'Librarian',
        ]);

        return redirect()->route('admin.members')->with('success', 'Librarian account created successfully.');
    }

    public function viewMemberActivity($userId)
    {
        $member = User::findOrFail($userId);
        
        // Get all borrowing records for this member
        $borrowings = $member->borrowings()->with('book')->orderBy('borrowed_at', 'desc')->get();
        
        // Separate active and returned borrowings
        $activeBorrowings = $borrowings->filter(fn($b) => $b->isActive());
        $returnedBorrowings = $borrowings->filter(fn($b) => !$b->isActive());

        return view('admin.member-activity', compact('member', 'borrowings', 'activeBorrowings', 'returnedBorrowings'));
    }
}
