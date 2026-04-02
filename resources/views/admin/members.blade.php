@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1"><i class="bi bi-people me-2"></i>All Members</h2>
        <p class="text-muted mb-0">{{ $users->count() }} registered users in the system</p>
    </div>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('admin.librarian.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-2"></i>Create Librarian
    </a>
    @endif
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Borrow Limit</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @if($user->role === 'Admin')
                            <span class="badge bg-danger">Admin</span>
                        @elseif($user->role === 'Librarian')
                            <span class="badge bg-primary">Librarian</span>
                        @else
                            <span class="badge bg-success">Member</span>
                        @endif
                    </td>
                    <td>{{ $user->borrow_limit }} books</td>
                    <td>{{ $user->created_at->format('d M Y') }}</td>
                    <td>
                        @if($user->role === 'Member' || $user->role === 'Librarian')
                        <a href="{{ route('admin.member.activity', $user->id) }}" class="btn btn-sm btn-info">
                            <i class="bi bi-eye me-1"></i>View Activity
                        </a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
