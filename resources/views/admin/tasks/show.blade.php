@extends('layouts.app')

@section('title', 'Task Details')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-bold">{{ $task->title }}</h4>
                <p class="text-muted mb-0">Task details and progress</p>
            </div>
            <div>
                <a href="{{ route('admin.tasks.edit', $task->id) }}" class="btn btn-warning me-2">
                    <i class="fas fa-edit me-2"></i>Edit
                </a>
                <a href="{{ route('admin.tasks.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back
                </a>
            </div>
        </div>
    </div>

    <!-- Task Info -->
    <div class="col-lg-8 mb-4">
        <div class="table-card">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="text-muted mb-1">Project</label>
                    <p class="fw-semibold">
                        <a href="{{ route('admin.projects.show', $task->project_id) }}" class="text-primary">
                            {{ $task->project->name ?? '-' }}
                        </a>
                    </p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted mb-1">Assigned To</label>
                    <p class="fw-semibold">{{ $task->assignee->name ?? 'Unassigned' }}</p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted mb-1">Created By</label>
                    <p class="fw-semibold">{{ $task->creator->name ?? '-' }}</p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted mb-1">Status</label>
                    <p>
                        <span class="badge bg-{{ $task->status == 'completed' ? 'success' : ($task->status == 'in-progress' ? 'primary' : ($task->status == 'blocked' ? 'danger' : ($task->status == 'review' ? 'info' : 'warning'))) }}">
                            {{ ucfirst(str_replace('-', ' ', $task->status ?? 'pending')) }}
                        </span>
                    </p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted mb-1">Priority</label>
                    <p>
                        <span class="badge bg-{{ $task->priority == 'critical' ? 'danger' : ($task->priority == 'high' ? 'warning' : ($task->priority == 'medium' ? 'info' : 'secondary')) }}">
                            {{ ucfirst($task->priority ?? 'medium') }}
                        </span>
                    </p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted mb-1">Due Date</label>
                    <p class="fw-semibold">
                        @if($task->due_date)
                            @if($task->isOverdue)
                                <span class="text-danger"><i class="fas fa-exclamation-circle me-1"></i>{{ date('M d, Y', strtotime($task->due_date)) }}</span>
                            @else
                                {{ date('M d, Y', strtotime($task->due_date)) }}
                            @endif
                        @else
                            -
                        @endif
                    </p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted mb-1">Estimated Hours</label>
                    <p class="fw-semibold">{{ $task->estimated_hours ?? '-' }}</p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted mb-1">Actual Hours</label>
                    <p class="fw-semibold">{{ $task->actual_hours ?? '-' }}</p>
                </div>
                <div class="col-12">
                    <label class="text-muted mb-1">Description</label>
                    <p>{{ $task->description ?? 'No description provided.' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-4 mb-4">
        <div class="table-card">
            <h6 class="fw-bold mb-3">Quick Actions</h6>

            <form action="{{ route('admin.tasks.status', $task->id) }}" method="POST" class="mb-3">
                @csrf
                <label class="form-label fw-semibold">Update Status</label>
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="in-progress" {{ $task->status == 'in-progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="review" {{ $task->status == 'review' ? 'selected' : '' }}>Review</option>
                    <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="blocked" {{ $task->status == 'blocked' ? 'selected' : '' }}>Blocked</option>
                </select>
            </form>

            <form action="{{ route('admin.tasks.assign', $task->id) }}" method="POST">
                @csrf
                <label class="form-label fw-semibold">Assign User</label>
                <select name="user_id" class="form-select" onchange="this.form.submit()">
                    <option value="">Select User</option>
                    @foreach($users ?? [] as $user)
                        <option value="{{ $user->id }}" {{ $task->assigned_to == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>

        <!-- Time Logs -->
        <div class="table-card mt-3">
            <h6 class="fw-bold mb-3"><i class="fas fa-clock me-2 text-primary"></i>Time Logs</h6>
            @if($task->timeLogs->count() > 0)
                @foreach($task->timeLogs as $log)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <strong>{{ $log->user->name ?? 'Unknown' }}</strong>
                            <small class="d-block text-muted">{{ $log->description ?? 'No description' }}</small>
                        </div>
                        <span class="badge bg-primary">{{ $log->hours }}h</span>
                    </div>
                @endforeach
                <div class="mt-2 text-end">
                    <strong>Total: {{ $task->timeLogs->sum('hours') }}h</strong>
                </div>
            @else
                <p class="text-muted text-center py-2">No time logs recorded.</p>
            @endif
        </div>
    </div>
</div>
@endsection