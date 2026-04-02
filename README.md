# Online Library Management System - WebSecTest Midterm

## Requirements Coverage

| # | Requirement | Implementation |
|---|-------------|----------------|
| 1 | Registration & Login pages | `AuthController` + `auth/register.blade.php` + `auth/login.blade.php` |
| 2 | Auto-assign 'Member' role on register | `AuthController::register()` → `'role' => 'Member'` |
| 3 | Admin creates Librarian accounts | `AdminController::createLibrarian()` + `admin/create-librarian.blade.php` |
| 4 | Admin views all roles & permissions | `AdminController::roles()` + `admin/roles.blade.php` + `Role` model |
| 5 | Admin & Librarians view all members | `AdminController::members()` + `admin/members.blade.php` |
| 6 | Admin & Librarians add/edit/delete books | `BookController` CRUD + middleware `role:Admin,Librarian` |
| 7 | Book fields: Title, Author, ISBN, Copies | `books` migration + validation |
| 8 | Members view book catalogue | `BookController::index()` (public) |
| 9 | Must be logged in to borrow | `middleware('auth')` + `middleware('role:Member')` in BorrowController |
| 10 | Profile shows borrow limit & status | `MemberController::profile()` + `member/profile.blade.php` |
| 11 | Borrow only if Copies > 0 | `Book::isAvailable()` check in `BorrowController::borrow()` |
| 12 | Show "Book Currently Unavailable" | Flash error message when `copies == 0` |
| 13 | Update copies count after borrow | `$book->decrement('copies')` |
| 14 | Member sees all borrowed books | `member/profile.blade.php` borrowing history table |
| 15 | Fix auth/authorization vulnerabilities | `RoleMiddleware` + constructor guards in every controller |

---

## Setup Instructions

### 1. Copy files into your WebSecTest project

Copy these folders into your existing WebSecTest Laravel project:
- `app/Http/Controllers/` → merge into your Controllers folder
- `app/Http/Middleware/RoleMiddleware.php`
- `app/Models/` → merge (Book.php, Borrowing.php, Role.php, update User.php)
- `database/migrations/` → add new migration files
- `database/seeders/DatabaseSeeder.php`
- `resources/views/` → merge all blade files
- `routes/web.php` → replace with this file
- `bootstrap/app.php` → update middleware aliases

### 2. Run migrations and seed

```bash
php artisan migrate:fresh --seed
```

### 3. Default Admin Credentials

```
Email: admin@library.com
Password: password
```

### 4. Push to GitHub branch

```bash
git add .
git commit -m "Midterm25: Complete Library Management System"
git push origin Midterm25
```

### 5. Create ZIP for submission

```bash
zip -r submission.zip app/ resources/ public/ routes/ db.sql
```

---

## Security Vulnerabilities Fixed (Requirement #15)

1. **Role-based Access Control**: `RoleMiddleware` checks user role on every protected route
2. **Authorization in Controllers**: Each controller verifies user role before executing actions
3. **CSRF Protection**: All forms use `@csrf` token
4. **Mass Assignment Protection**: Models use `$fillable` arrays
5. **Password Hashing**: `Hash::make()` used on all password creation
6. **Session Regeneration**: `$request->session()->regenerate()` on login to prevent session fixation
7. **Ownership Verification**: BorrowController verifies borrowing belongs to authenticated user
8. **Input Validation**: All forms validated with Laravel's `$request->validate()`
9. **Route Protection**: Guest middleware prevents authenticated users from accessing login/register
10. **403 Abort**: Unauthorized access returns proper HTTP 403 response
"# Midterm25" 
