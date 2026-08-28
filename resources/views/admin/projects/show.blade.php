@extends('layouts.app')

@section('title', 'Project Details')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-bold">{{ $project->name }}</h4>
                <p class="text-muted mb-0">Project details and task management</p>
            </div>
            <div>
                <a href="{{ route('admin.projects.edit', $project->id) }}" class="btn btn-warning me-2">
                    <i class="fas fa-edit me-2"></i>Edit
                </a>
                <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back
                </a>
            </div>
        </div>
    </div>

    <!-- Project Info -->
    <div class="col-lg-8 mb-4">
        <div class="table-card">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="text-muted mb-1">Department</label>
                    <p class="fw-semibold">{{ $project->department->name ?? '-' }}</p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted mb-1">Manager</label>
                    <p class="fw-semibold">{{ $project->manager->name ?? '-' }}</p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted mb-1">Status</label>
                    <p>
                        <span class="badge bg-{{ $project->status == 'active' ? 'success' : ($project->status == 'on-hold' ? 'warning' : ($project->status == 'completed' ? 'info' : 'secondary')) }}">
                            {{ ucfirst($project->status ?? 'planning') }}
                        </span>
                    </p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted mb-1">Priority</label>
                    <p>
                        <span class="badge bg-{{ $project->priority == 'critical' ? 'danger' : ($project->priority == 'high' ? 'warning' : ($project->priority == 'medium' ? 'info' : 'secondary')) }}">
                            {{ ucfirst($project->priority ?? 'medium') }}
                        </span>
                    </p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted mb-1">Start Date</label>
                    <p class="fw-semibold">{{ $project->start_date ? date('M d, Y', strtotime($project->start_date)) : '-' }}</p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted mb-1">End Date</label>
                    <p class="fw-semibold">{{ $project->end_date ? date('M d, Y', strtotime($project->end_date)) : '-' }}</p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted mb-1">Budget</label>
                    <p class="fw-semibold">${{ number_format($project->budget ?? 0, 2) }}</p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted mb-1">Progress</label>
                    <div class="d-flex align-items-center gap-3">
                        <div class="progress flex-grow-1" style="height: 8px;">
                            <div class="progress-bar bg-success" role="progressbar" 
                                 style="width: {{ $project->progress ?? 0 }}%;" 
                                 aria-valuenow="{{ $project->progress ?? 0 }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                            </div>
                        </div>
                        <span class="fw-semibold">{{ $project->progress ?? 0 }}%</span>
                    </div>
                </div>
                <div class="col-12">
                    <label class="text-muted mb-1">Description</label>
                    <p>{{ $project->description ?? 'No description provided.' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Side Stats -->
    <div class="col-lg-4 mb-4">
        <div class="table-card">
            <h6 class="fw-bold mb-3">Quick Stats</h6>
            <div class="d-flex justify-content-between py-2 border-bottom">
                <span class="text-muted">Total Tasks</span>
                <span class="fw-semibold">{{ $project->tasks->count() }}</span>
            </div>
            <div class="d-flex justify-content-between py-2 border-bottom">
                <span class="text-muted">Completed</span>
                <span class="fw-semibold text-success">{{ $project->tasks->where('status', 'completed')->count() }}</span>
            </div>
            <div class="d-flex justify-content-between py-2 border-bottom">
                <span class="text-muted">In Progress</span>
                <span class="fw-semibold text-primary">{{ $project->tasks->where('status', 'in-progress')->count() }}</span>
            </div>
            <div class="d-flex justify-content-between py-2 border-bottom">
                <span class="text-muted">Pending</span>
                <span class="fw-semibold text-warning">{{ $project->tasks->where('status', 'pending')->count() }}</span>
            </div>
            <div class="d-flex justify-content-between py-2">
                <span class="text-muted">Blocked</span>
                <span class="fw-semibold text-danger">{{ $project->tasks->where('status', 'blocked')->count() }}</span>
            </div>
        </div>
    </div>

    <!-- Tasks -->
    <div class="col-12">
        <div class="table-card">
            <div class="table-header">
                <h5><i class="fas fa-tasks me-2 text-primary"></i>Project Tasks</h5>
                <a href="{{ route('admin.tasks.create') }}?project={{ $project->id }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus-circle me-2"></i>Add Task
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Assigned To</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Due Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($project->tasks as $task)
                        <tr>
                            <td>
                                <a href="{{ route('admin.tasks.show', $task->id) }}" class="text-primary fw-semibold">
                                    {{ $task->title }}
                                </a>
                            </td>
                            <td>{{ $task->assignee->name ?? 'Unassigned' }}</td>
                            <td>
                                <span class="badge bg-{{ $task->status == 'completed' ? 'success' : ($task->status == 'in-progress' ? 'primary' : ($task->status == 'blocked' ? 'danger' : ($task->status == 'review' ? 'info' : 'warning'))) }}">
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
                            <td>
                                <a href="{{ route('admin.tasks.show', $task->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No tasks for this project.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection