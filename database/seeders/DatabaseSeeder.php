<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Book;
use App\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed roles with permissions
        Role::create([
            'name' => 'Admin',
            'permissions' => json_encode([
                'view_roles', 'view_members', 'manage_books',
                'create_librarian', 'view_catalogue', 'borrow_books'
            ]),
        ]);

        Role::create([
            'name' => 'Librarian',
            'permissions' => json_encode([
                'view_members', 'manage_books', 'view_catalogue'
            ]),
        ]);

        Role::create([
            'name' => 'Member',
            'permissions' => json_encode([
                'view_catalogue', 'borrow_books'
            ]),
        ]);

        // Create Admin user
        User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@library.com',
            'password' => Hash::make('password'),
            'role'     => 'Admin',
        ]);

        // Sample books
        Book::insert([
            ['title' => 'Clean Code',          'author' => 'Robert C. Martin', 'isbn' => '978-0132350884', 'copies' => 3],
            ['title' => 'The Pragmatic Programmer', 'author' => 'Andrew Hunt', 'isbn' => '978-0135957059', 'copies' => 2],
            ['title' => 'Design Patterns',     'author' => 'Gang of Four',     'isbn' => '978-0201633610', 'copies' => 0],
            ['title' => 'Laravel Up & Running','author' => 'Matt Stauffer',    'isbn' => '978-1491936085', 'copies' => 5],
        ]);
    }
}
