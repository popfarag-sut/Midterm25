@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1"><i class="bi bi-journal-text me-2"></i>Book Catalogue</h2>
        <p class="text-muted mb-0">{{ $books->count() }} books in the library</p>
    </div>
    @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isLibrarian()))
    <a href="{{ route('books.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Add New Book
    </a>
    @endif
</div>

@if($books->isEmpty())
<div class="alert alert-info">No books found in the catalogue.</div>
@else
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>ISBN</th>
                    <th>Copies</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($books as $book)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td><code>{{ $book->isbn }}</code></td>
                    <td>
                        <span class="badge {{ $book->copies > 0 ? 'bg-success' : 'bg-danger' }}">
                            {{ $book->copies }} copies
                        </span>
                    </td>
                    <td>
                        @if($book->isAvailable())
                            <span class="available-badge"><i class="bi bi-check-circle me-1"></i>Available</span>
                        @else
                            <span class="unavailable-badge"><i class="bi bi-x-circle me-1"></i>Unavailable</span>
                        @endif
                    </td>
                    <td>
                        {{-- Borrow button for Members --}}
                        @auth
                            @if(auth()->user()->isMember())
                                @if($book->isAvailable())
                                    <form method="POST" action="{{ route('books.borrow', $book) }}" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-success">
                                            <i class="bi bi-bookmark-plus"></i> Borrow
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-sm btn-secondary" disabled>
                                        <i class="bi bi-bookmark-x"></i> Unavailable
                                    </button>
                                @endif
                            @endif

                            {{-- Edit/Delete for Admin & Librarian --}}
                            @if(auth()->user()->isAdmin() || auth()->user()->isLibrarian())
                                <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('books.destroy', $book) }}" class="d-inline"
                                      onsubmit="return confirm('Delete this book?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary">Login to Borrow</a>
                        @endauth
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
