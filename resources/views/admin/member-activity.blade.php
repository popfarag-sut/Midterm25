@extends('layouts.app')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.members') }}" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-left me-2"></i>Back to Members
    </a>
</div>

<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h2 class="card-title fw-bold mb-3">
                    <i class="bi bi-person-circle me-2"></i>{{ $member->name }}
                </h2>
                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <p class="text-muted small mb-1">Email</p>
                        <p class="mb-0">{{ $member->email }}</p>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <p class="text-muted small mb-1">Role</p>
                        <p class="mb-0">
                            @if($member->role === 'Admin')
                                <span class="badge bg-danger">Admin</span>
                            @elseif($member->role === 'Librarian')
                                <span class="badge bg-primary">Librarian</span>
                            @else
                                <span class="badge bg-success">Member</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <p class="text-muted small mb-1">Borrow Limit</p>
                        <p class="mb-0">{{ $member->borrow_limit }} books</p>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <p class="text-muted small mb-1">Member Since</p>
                        <p class="mb-0">{{ $member->created_at->format('d M Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-light">
            <div class="card-body text-center">
                <h5 class="card-title text-muted">Borrowing Summary</h5>
                <div class="mb-3">
                    <p class="mb-1">
                        <span class="badge bg-warning text-dark" style="font-size: 1.2rem; padding: 0.5rem 1rem;">
                            {{ $activeBorrowings->count() }}
                        </span>
                    </p>
                    <p class="text-muted small">Currently Borrowed</p>
                </div>
                <div>
                    <p class="mb-1">
                        <span class="badge bg-secondary" style="font-size: 1.2rem; padding: 0.5rem 1rem;">
                            {{ $returnedBorrowings->count() }}
                        </span>
                    </p>
                    <p class="text-muted small">Books Returned</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Currently Borrowed Books -->
@if($activeBorrowings->count() > 0)
<div class="card mb-4">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0"><i class="bi bi-exclamation-circle me-2"></i>Currently Borrowed Books ({{ $activeBorrowings->count() }})</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Book Title</th>
                    <th>ISBN</th>
                    <th>Author</th>
                    <th>Borrowed Date</th>
                    <th>Days Borrowed</th>
                </tr>
            </thead>
            <tbody>
                @foreach($activeBorrowings as $borrowing)
                <tr>
                    <td class="fw-semibold">{{ $borrowing->book->title }}</td>
                    <td>{{ $borrowing->book->isbn }}</td>
                    <td>{{ $borrowing->book->author }}</td>
                    <td>{{ $borrowing->borrowed_at->format('d M Y') }}</td>
                    <td>
                        <span class="badge bg-info">{{ now()->diffInDays($borrowing->borrowed_at) }} days</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@else
<div class="card mb-4 border-success">
    <div class="card-body text-center text-success py-4">
        <i class="bi bi-check-circle" style="font-size: 2rem;"></i>
        <p class="mb-0 mt-2">No current active borrowings</p>
    </div>
</div>
@endif

<!-- Borrowing History -->
<div class="card">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Borrowing History ({{ $borrowings->count() }} total)</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead>
                <tr>
                    <th>Book Title</th>
                    <th>Author</th>
                    <th>Borrowed</th>
                    <th>Returned</th>
                    <th>Duration</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($borrowings as $borrowing)
                <tr>
                    <td class="fw-semibold">{{ $borrowing->book->title }}</td>
                    <td>{{ $borrowing->book->author }}</td>
                    <td>{{ $borrowing->borrowed_at->format('d M Y') }}</td>
                    <td>
                        @if($borrowing->returned_at)
                            {{ $borrowing->returned_at->format('d M Y') }}
                        @else
                            <span class="text-warning">—</span>
                        @endif
                    </td>
                    <td>
                        @if($borrowing->returned_at)
                            {{ $borrowing->returned_at->diffInDays($borrowing->borrowed_at) }} days
                        @else
                            <span class="badge bg-warning text-dark">Still borrowed</span>
                        @endif
                    </td>
                    <td>
                        @if($borrowing->returned_at)
                            <span class="badge bg-success">Returned</span>
                        @else
                            <span class="badge bg-warning text-dark">Active</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        <i class="bi bi-inbox"></i> No borrowing history
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
