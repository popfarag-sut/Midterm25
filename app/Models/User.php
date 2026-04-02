<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
     use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'borrow_limit',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    // Role helpers
    public function isAdmin(): bool
    {
        return $this->role === 'Admin';
    }

    public function isLibrarian(): bool
    {
        return $this->role === 'Librarian';
    }

    public function isMember(): bool
    {
        return $this->role === 'Member';
    }

    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    // Relationships
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    public function activeBorrowings()
    {
        return $this->borrowings()->whereNull('returned_at');
    }

    public function borrowedBooks()
    {
        return $this->belongsToMany(Book::class, 'borrowings')
                    ->withPivot('borrowed_at', 'returned_at')
                    ->withTimestamps();
    }
}
