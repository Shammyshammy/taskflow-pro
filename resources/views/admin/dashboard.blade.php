@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<!-- Page Header -->
<div class="row">
    <div class="col-12 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h4 class="mb-1 fw-bold">Dashboard</h4>
                <p class="text-muted mb-0">
                    Welcome back, {{ Auth('admin')->user()->firstName ?? Auth('admin')->user()->name ?? 'Admin' }}!
                </p>
            </div>
            <span class="badge bg-primary px-3 py-2 rounded-pill">
                <i class="fas fa-calendar-alt me-1"></i>
                {{ date('F j, Y') }}
            </span>
        </div>
    </div>
</div>

<!-- Statistics Row 1 -->
<div class="row g-4">
    <!-- Total Projects -->
    <div class="col-xl-3 col-lg-6 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Total Projects</div>
                    <div class="stat-value">{{ $stats['total_projects'] ?? 0 }}</div>
                    <small class="text-success">
                        <i class="fas fa-arrow-up me-1"></i>
                        Active: {{ $stats['active_projects'] ?? 0 }}
                    </small>
                </div>
                <div class="stat-icon" style="background: #4f46e5;">
                    <i class="fas fa-folder-open"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Tasks -->
    <div class="col-xl-3 col-lg-6 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Total Tasks</div>
                    <div class="stat-value">{{ $stats['total_tasks'] ?? 0 }}</div>
                    <small class="text-success">
                        <i class="fas fa-check-circle me-1"></i>
                        Done: {{ $stats['completed_tasks'] ?? 0 }}
                    </small>
                </div>
                <div class="stat-icon" style="background: #10b981;">
                    <i class="fas fa-list-check"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Tasks -->
    <div class="col-xl-3 col-lg-6 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Pending Tasks</div>
                    <div class="stat-value">{{ $stats['pending_tasks'] ?? 0 }}</div>
                    <small class="text-warning">
                        <i class="fas fa-spinner me-1"></i>
                        In Progress: {{ $stats['in_progress_tasks'] ?? 0 }}
                    </small>
                </div>
                <div class="stat-icon" style="background: #f59e0b;">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Overdue Tasks -->
    <div class="col-xl-3 col-lg-6 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Overdue Tasks</div>
                    <div class="stat-value">{{ $stats['overdue_tasks'] ?? 0 }}</div>
                    <small class="text-danger">
                        <i class="fas fa-users me-1"></i>
                        Team: {{ $stats['active_users'] ?? 0 }}
                    </small>
                </div>
                <div class="stat-icon" style="background: #ef4444;">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Row 2 -->
<div class="row g-4 mt-2">
    <!-- Team Members -->
    <div class="col-xl-3 col-lg-6 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Team Members</div>
                    <div class="stat-value">{{ $stats['user_count'] ?? 0 }}</div>
                    <small class="text-info">
                        <i class="fas fa-user-check me-1"></i>
                        Active: {{ $stats['active_users'] ?? 0 }}
                    </small>
                </div>
                <div class="stat-icon" style="background: #3b82f6;">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Departments -->
    <div class="col-xl-3 col-lg-6 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Departments</div>
                    <div class="stat-value">{{ $stats['department_count'] ?? 0 }}</div>
                    <small class="text-secondary">
                        <i class="fas fa-building me-1"></i>
                        Active
                    </small>
                </div>
                <div class="stat-icon" style="background: #6b7280;">
                    <i class="fas fa-building"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- On Hold Projects -->
    <div class="col-xl-3 col-lg-6 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">On Hold</div>
                    <div class="stat-value">{{ $stats['on_hold_projects'] ?? 0 }}</div>
                    <small class="text-warning">
                        <i class="fas fa-pause-circle me-1"></i>
                        Paused
                    </small>
                </div>
                <div class="stat-icon" style="background: #f59e0b;">
                    <i class="fas fa-pause-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Completed Projects -->
    <div class="col-xl-3 col-lg-6 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Completed</div>
                    <div class="stat-value">{{ $stats['completed_projects'] ?? 0 }}</div>
                    <small class="text-success">
                        <i class="fas fa-flag-checkered me-1"></i>
                        Done
                    </small>
                </div>
                <div class="stat-icon" style="background: #10b981;">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row g-4 mt-2">
    <!-- Task Status Chart -->
    <div class="col-xl-8">
        <div class="table-card h-100">
            <div class="table-header">
                <h5>
                    <i class="fas fa-chart-bar me-2 text-primary"></i>
                    Task Status Distribution
                </h5>
            </div>
            <div style="height: 280px;">
                <canvas id="taskChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Project Status Chart -->
    <div class="col-xl-4">
        <div class="table-card h-100">
            <div class="table-header">
                <h5>
                    <i class="fas fa-chart-pie me-2 text-primary"></i>
                    Project Status
                </h5>
            </div>
            <div style="height: 280px;">
                <canvas id="projectChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Recent Projects -->
<div class="row mt-4">
    <div class="col-12">
        <div class="table-card">
            <div class="table-header">
                <h5>
                    <i class="fas fa-clock me-2 text-primary"></i>
                    Recent Projects
                </h5>
                <a href="{{ route('admin.projects.index') }}" class="btn btn-primary btn-sm">
                    View All
                    <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Project</th>
                            <th>Manager</th>
                            <th>Status</th>
                            <th>Progress</th>
                            <th>Tasks</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recent_projects ?? [] as $project)
                        <tr>
                            <td>
                                <a href="{{ route('admin.projects.show', $project->id) }}" class="text-primary fw-semibold text-decoration-none">
                                    {{ Str::limit($project->name, 30) }}
                                </a>
                            </td>
                            <td>{{ $project->manager->name ?? '-' }}</td>
                            <td>
                                <span class="badge bg-{{ $project->status == 'active' ? 'success' : ($project->status == 'on-hold' ? 'warning' : ($project->status == 'completed' ? 'info' : 'secondary')) }}">
                                    {{ ucfirst($project->status ?? 'planning') }}
                                </span>
                            </td>
                            <td style="min-width: 150px;">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height: 7px;">
                                        <div class="progress-bar bg-success" role="progressbar" 
                                             style="width: {{ $project->progress ?? 0 }}%;" 
                                             aria-valuenow="{{ $project->progress ?? 0 }}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                        </div>
                                    </div>
                                    <small class="text-muted">{{ $project->progress ?? 0 }}%</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-primary">{{ $project->tasks->count() }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.projects.show', $project->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                No recent projects found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Task Status Chart
    const taskChartElement = document.getElementById('taskChart');
    if (taskChartElement) {
        const taskCtx = taskChartElement.getContext('2d');
        new Chart(taskCtx, {
            type: 'bar',
            data: {
                labels: ['Pending', 'In Progress', 'Review', 'Completed', 'Blocked'],
                datasets: [{
                    data: [
                        {{ $task_status_counts['pending'] ?? 0 }},
                        {{ $task_status_counts['in_progress'] ?? 0 }},
                        {{ $task_status_counts['review'] ?? 0 }},
                        {{ $task_status_counts['completed'] ?? 0 }},
                        {{ $task_status_counts['blocked'] ?? 0 }}
                    ],
                    backgroundColor: ['#f59e0b', '#3b82f6', '#6b7280', '#10b981', '#ef4444'],
                    borderWidth: 0,
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

    // Project Status Chart
    const projectChartElement = document.getElementById('projectChart');
    if (projectChartElement) {
        const projectCtx = projectChartElement.getContext('2d');
        new Chart(projectCtx, {
            type: 'doughnut',
            data: {
                labels: ['Planning', 'Active', 'On Hold', 'Completed', 'Cancelled'],
                datasets: [{
                    data: [
                        {{ $project_status_counts['planning'] ?? 0 }},
                        {{ $project_status_counts['active'] ?? 0 }},
                        {{ $project_status_counts['on-hold'] ?? 0 }},
                        {{ $project_status_counts['completed'] ?? 0 }},
                        {{ $project_status_counts['cancelled'] ?? 0 }}
                    ],
                    backgroundColor: ['#6b7280', '#10b981', '#f59e0b', '#3b82f6', '#ef4444'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 10,
                            padding: 12
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush