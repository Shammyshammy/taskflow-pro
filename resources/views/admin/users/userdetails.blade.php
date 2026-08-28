@extends('layouts.app')

@section('title', $title)

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-bold">User Details</h4>
                <p class="text-muted mb-0">View and manage user information</p>
            </div>
            <a href="{{ route('admin.manageusers') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Users
            </a>
        </div>
    </div>

    <!-- User Info Card -->
    <div class="col-md-4 mb-4">
        <div class="table-card">
            <div class="text-center mb-3">
                <div class="avatar-lg mx-auto mb-2" style="width: 80px; height: 80px; background: #4f46e5; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 32px; font-weight: 600;">
                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                </div>
                <h5 class="fw-bold mb-0">{{ $user->name }}</h5>
                <p class="text-muted small">{{ $user->email }}</p>
                <span class="badge bg-{{ $user->status == 'active' ? 'success' : 'danger' }}">
                    {{ ucfirst($user->status ?? 'active') }}
                </span>
                <span class="badge bg-{{ $user->role == 'admin' ? 'danger' : ($user->role == 'manager' ? 'warning' : 'info') }} ms-1">
                    {{ ucfirst($user->role ?? 'member') }}
                </span>
            </div>
            <hr>
            <div class="row">
                <div class="col-6">
                    <small class="text-muted d-block">Phone</small>
                    <span class="fw-semibold">{{ $user->phone ?? '-' }}</span>
                </div>
                <div class="col-6">
                    <small class="text-muted d-block">Department</small>
                    <span class="fw-semibold">{{ $user->department->name ?? '-' }}</span>
                </div>
                <div class="col-6 mt-2">
                    <small class="text-muted d-block">Position</small>
                    <span class="fw-semibold">{{ $user->position ?? '-' }}</span>
                </div>
                <div class="col-6 mt-2">
                    <small class="text-muted d-block">Joined</small>
                    <span class="fw-semibold">{{ $user->created_at ? date('M d, Y', strtotime($user->created_at)) : '-' }}</span>
                </div>
            </div>
            <hr>
            <div class="d-grid gap-2">
                <a href="{{ route('edituser', $user->id) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit me-2"></i>Edit User
                </a>
                <button class="btn btn-danger btn-sm" onclick="if(confirm('Are you sure?')) { document.getElementById('delete-user-form').submit(); }">
                    <i class="fas fa-trash me-2"></i>Delete User
                </button>
                <form id="delete-user-form" action="{{ url('admin/dashboard/delsystemuser/' . $user->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="col-md-8 mb-4">
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Total Tasks</div>
                            <div class="stat-value">{{ $total_tasks ?? 0 }}</div>
                        </div>
                        <div class="stat-icon" style="background: #4f46e5;">
                            <i class="fas fa-tasks"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Completed Tasks</div>
                            <div class="stat-value text-success">{{ $completed_tasks ?? 0 }}</div>
                        </div>
                        <div class="stat-icon" style="background: #10b981;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Projects Managed</div>
                            <div class="stat-value">{{ $total_projects ?? 0 }}</div>
                        </div>
                        <div class="stat-icon" style="background: #3b82f6;">
                            <i class="fas fa-project-diagram"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Task Status Breakdown -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Pending Tasks</div>
                            <div class="stat-value text-warning">{{ $pending_tasks ?? 0 }}</div>
                        </div>
                        <div class="stat-icon" style="background: #f59e0b;">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">In Progress</div>
                            <div class="stat-value text-primary">{{ $in_progress_tasks ?? 0 }}</div>
                        </div>
                        <div class="stat-icon" style="background: #3b82f6;">
                            <i class="fas fa-spinner"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tasks Assigned -->
        <div class="table-card mt-3">
            <h6 class="fw-bold mb-3"><i class="fas fa-list-check me-2 text-primary"></i>Assigned Tasks</h6>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Project</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Due Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($user->tasks ?? [] as $task)
                        <tr>
                            <td>
                                <a href="{{ route('admin.tasks.show', $task->id) }}" class="text-primary">
                                    {{ $task->title }}
                                </a>
                            </td>
                            <td>{{ $task->project->name ?? '-' }}</td>
                            <td>
                                <span class="badge bg-{{ $task->status == 'completed' ? 'success' : ($task->status == 'in-progress' ? 'primary' : ($task->status == 'blocked' ? 'danger' : 'warning')) }}">
                                    {{ ucfirst(str_replace('-', ' ', $task->status ?? 'pending')) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $task->priority == 'critical' ? 'danger' : ($task->priority == 'high' ? 'warning' : ($task->priority == 'medium' ? 'info' : 'secondary')) }}">
                                    {{ ucfirst($task->priority ?? 'medium') }}
                                </span>
                            </td>
                            <td>
                                @if($task->due_date)
                                    @if($task->isOverdue)
                                        <span class="text-danger"><i class="fas fa-exclamation-circle me-1"></i>{{ date('M d, Y', strtotime($task->due_date)) }}</span>
                                    @else
                                        {{ date('M d, Y', strtotime($task->due_date)) }}
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-3 text-muted">No tasks assigned.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .avatar-lg {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        font-weight: 600;
        color: white;
    }
</style>
@endpush
@endsection