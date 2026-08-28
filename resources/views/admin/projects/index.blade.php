@extends('layouts.app')

@section('title', 'Projects')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-bold">Projects</h4>
                <p class="text-muted mb-0">Manage all your projects in one place</p>
            </div>
            <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
                <i class="fas fa-plus-circle me-2"></i>New Project
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Total</div>
                    <div class="stat-value">{{ $stats['total'] ?? 0 }}</div>
                </div>
                <div class="stat-icon" style="background: #4f46e5;">
                    <i class="fas fa-folder-open"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Active</div>
                    <div class="stat-value text-success">{{ $stats['active'] ?? 0 }}</div>
                </div>
                <div class="stat-icon" style="background: #10b981;">
                    <i class="fas fa-play-circle"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">On Hold</div>
                    <div class="stat-value text-warning">{{ $stats['on_hold'] ?? 0 }}</div>
                </div>
                <div class="stat-icon" style="background: #f59e0b;">
                    <i class="fas fa-pause-circle"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Completed</div>
                    <div class="stat-value text-info">{{ $stats['completed'] ?? 0 }}</div>
                </div>
                <div class="stat-icon" style="background: #3b82f6;">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="col-12">
        <div class="table-card">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Project Name</th>
                            <th>Department</th>
                            <th>Manager</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Progress</th>
                            <th>Due Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projects as $project)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <a href="{{ route('admin.projects.show', $project->id) }}" class="text-primary fw-semibold">
                                    {{ $project->name }}
                                </a>
                            </td>
                            <td>{{ $project->department->name ?? '-' }}</td>
                            <td>{{ $project->manager->name ?? '-' }}</td>
                            <td>
                                <span class="badge bg-{{ $project->status == 'active' ? 'success' : ($project->status == 'on-hold' ? 'warning' : ($project->status == 'completed' ? 'info' : 'secondary')) }}">
                                    {{ ucfirst($project->status ?? 'planning') }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $project->priority == 'critical' ? 'danger' : ($project->priority == 'high' ? 'warning' : ($project->priority == 'medium' ? 'info' : 'secondary')) }}">
                                    {{ ucfirst($project->priority ?? 'medium') }}
                                </span>
                            </td>
                            <td>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-success" role="progressbar" 
                                         style="width: {{ $project->progress ?? 0 }}%;" 
                                         aria-valuenow="{{ $project->progress ?? 0 }}" 
                                         aria-valuemin="0" 
                                         aria-valuemax="100">
                                    </div>
                                </div>
                                <small>{{ $project->progress ?? 0 }}%</small>
                            </td>
                            <td>
                                @if($project->end_date)
                                    @php $daysLeft = $project->daysRemaining; @endphp
                                    @if($daysLeft < 0)
                                        <span class="text-danger"><i class="fas fa-exclamation-circle"></i> Overdue</span>
                                    @elseif($daysLeft <= 7)
                                        <span class="text-warning">{{ $daysLeft }} days</span>
                                    @else
                                        <span class="text-muted">{{ $daysLeft }} days</span>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.projects.show', $project->id) }}" class="btn btn-sm btn-primary" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.projects.edit', $project->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="btn btn-sm btn-danger" onclick="if(confirm('Are you sure?')) { document.getElementById('delete-project-{{ $project->id }}').submit(); }" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <form id="delete-project-{{ $project->id }}" action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">No projects found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection