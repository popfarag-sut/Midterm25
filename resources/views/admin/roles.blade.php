@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold mb-1"><i class="bi bi-shield-check me-2"></i>Roles & Permissions</h2>
    <p class="text-muted">Overview of all system roles and their associated permissions.</p>
</div>

<div class="row g-4">
    @foreach($roles as $role)
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    @if($role->name === 'Admin')
                        <span class="badge bg-danger fs-6 me-2"><i class="bi bi-shield-fill me-1"></i>Admin</span>
                    @elseif($role->name === 'Librarian')
                        <span class="badge bg-primary fs-6 me-2"><i class="bi bi-person-badge me-1"></i>Librarian</span>
                    @else
                        <span class="badge bg-success fs-6 me-2"><i class="bi bi-person me-1"></i>Member</span>
                    @endif
                </div>

                <h6 class="fw-semibold text-muted mb-3">PERMISSIONS</h6>
                <ul class="list-unstyled">
                    @foreach($role->permissions as $permission)
                    <li class="mb-1">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        {{ str_replace('_', ' ', ucfirst($permission)) }}
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
