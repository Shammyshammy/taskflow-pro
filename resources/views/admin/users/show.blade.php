@extends('layouts.app')

@section('title', 'User Details')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-bold">User Details</h4>
                <p class="text-muted mb-0">View user information</p>
            </div>
            <a href="{{ route('admin.manageusers') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back
            </a>
        </div>
    </div>

    <div class="col-12">
        <div class="table-card">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="text-muted mb-1">Name</label>
                    <p class="fw-semibold">{{ $user->name ?? '-' }}</p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted mb-1">Email</label>
                    <p class="fw-semibold">{{ $user->email ?? '-' }}</p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted mb-1">Role</label>
                    <p>
                        <span class="badge bg-{{ $user->role == 'admin' ? 'danger' : ($user->role == 'manager' ? 'warning' : 'info') }}">
                            {{ ucfirst($user->role ?? 'member') }}
                        </span>
                    </p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted mb-1">Department</label>
                    <p class="fw-semibold">{{ $user->department->name ?? '-' }}</p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted mb-1">Status</label>
                    <p>
                        <span class="badge bg-{{ $user->status == 'active' ? 'success' : 'danger' }}">
                            {{ ucfirst($user->status ?? 'active') }}
                        </span>
                    </p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted mb-1">Joined</label>
                    <p class="fw-semibold">{{ $user->created_at ? date('M d, Y', strtotime($user->created_at)) : '-' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection