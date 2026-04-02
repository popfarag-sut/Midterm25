@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold mb-1"><i class="bi bi-person-circle me-2"></i>My Profile</h2>
    <p class="text-muted">Manage your borrowing activity and account details.</p>
</div>

<div class="row g-4 mb-4">
    {{-- Requirement #10: Show borrow limit and status --}}
    <div class="col-md-4">
        <div class="card p-4 text-center h-100">
            <i class="bi bi-person-circle fs-1 text-primary mb-3"></i>
            <h5 class="fw-bold">{{ $user->name }}</h5>
            <p class="text-muted mb-2">{{ $user->email }}</p>
            <span class="badge bg-success fs-6">{{ $user->role }}</span>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4 text-center h-100">
            <i class="bi bi-bookmark-check fs-1 text-success mb-3"></i>
            <h3 class="fw-bold">{{ $active->count() }}</h3>
            <p class="text-muted mb-1">Currently Borrowed</p>
            <small class="text-muted">Limit: {{ $user->borrow_limit }} books</small>
            <div class="mt-2">
                @if($active->count() >= $user->borrow_limit)
                    <span class="badge bg-danger">Limit Reached</span>
                @else
                    <span class="badge bg-success">{{ $user->borrow_limit - $active->count() }} slots available</span>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4 text-center h-100">
            <i class="bi bi-clock-history fs-1 text-warning mb-3"></i>
            <h3 class="fw-bold">{{ $borrowings->count() }}</h3>
            <p class="text-muted mb-1">Total Books Borrowed</p>
            <small class="text-muted">All time history</small>
        </div>
    </div>
</div>

{{-- Requirement #14: List of currently borrowed books --}}
<div class="card mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold"><i class="bi bi-bookmark-fill me-2 text-primary"></i>Currently Borrowed Books</h5>
    </div>
    @if($active->isEmpty())
    <div class="card-body text-center py-5">
        <i class="bi bi-bookmark fs-1 text-muted"></i>
        <p class="text-muted mt-2">You have no active borrowings.</p>
        <a href="{{ route('books.index') }}" class="btn btn-primary btn-sm">Browse Catalogue</a>
    </div>
    @else
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Book Title</th>
                    <th>Author</th>
                    <th>Borrowed On</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($active as $borrowing)
                <tr>
                    <td class="fw-semibold">{{ $borrowing->book->title }}</td>
                    <td>{{ $borrowing->book->author }}</td>
                    <td>{{ $borrowing->borrowed_at->format('d M Y') }}</td>
                    <td>
                        <form method="POST" action="{{ route('borrowings.return', $borrowing) }}">
                            @csrf
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-arrow-return-left me-1"></i>Return
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

{{-- Full borrow history --}}
<div class="card">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2 text-warning"></i>Borrowing History</h5>
    </div>
    @if($borrowings->isEmpty())
    <div class="card-body text-center py-4 text-muted">No borrowing history yet.</div>
    @else
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Book Title</th>
                    <th>Author</th>
                    <th>Borrowed On</th>
                    <th>Returned On</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($borrowings as $borrowing)
                <tr>
                    <td class="fw-semibold">{{ $borrowing->book->title }}</td>
                    <td>{{ $borrowing->book->author }}</td>
                    <td>{{ $borrowing->borrowed_at->format('d M Y') }}</td>
                    <td>{{ $borrowing->returned_at ? $borrowing->returned_at->format('d M Y') : '—' }}</td>
                    <td>
                        @if($borrowing->isActive())
                            <span class="badge bg-primary">Active</span>
                        @else
                            <span class="badge bg-secondary">Returned</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
