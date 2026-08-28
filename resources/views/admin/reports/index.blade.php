@extends('layouts.app')

@section('title', 'Reports')

@section('content')

<div class="row">

```
<div class="col-12 mb-4">

    <div class="d-flex justify-content-between align-items-center">

        <div>
            <h4 class="mb-1 fw-bold">
                Reports & Analytics
            </h4>

            <p class="text-muted mb-0">
                View project and task analytics
            </p>
        </div>

    </div>

</div>


<!-- Stats -->

<div class="col-xl-3 col-lg-6 col-md-6 mb-4">

    <div class="stat-card">

        <div class="d-flex justify-content-between align-items-center">

            <div>
                <div class="stat-label">
                    Total Projects
                </div>

                <div class="stat-value">
                    {{ \App\Models\Project::count() }}
                </div>
            </div>

            <div class="stat-icon"
                 style="background: #4f46e5;">

                <i class="fas fa-folder-open"></i>

            </div>

        </div>

    </div>

</div>


<div class="col-xl-3 col-lg-6 col-md-6 mb-4">

    <div class="stat-card">

        <div class="d-flex justify-content-between align-items-center">

            <div>
                <div class="stat-label">
                    Total Tasks
                </div>

                <div class="stat-value">
                    {{ \App\Models\Task::count() }}
                </div>
            </div>

            <div class="stat-icon"
                 style="background: #10b981;">

                <i class="fas fa-tasks"></i>

            </div>

        </div>

    </div>

</div>


<div class="col-xl-3 col-lg-6 col-md-6 mb-4">

    <div class="stat-card">

        <div class="d-flex justify-content-between align-items-center">

            <div>

                <div class="stat-label">
                    Completion Rate
                </div>

                <div class="stat-value">

                    @php

                        $total = \App\Models\Task::count();

                        $completed = \App\Models\Task::where(
                            'status',
                            'completed'
                        )->count();

                        $rate = $total > 0
                            ? round(($completed / $total) * 100)
                            : 0;

                    @endphp

                    {{ $rate }}%

                </div>

            </div>

            <div class="stat-icon"
                 style="background: #3b82f6;">

                <i class="fas fa-percentage"></i>

            </div>

        </div>

    </div>

</div>


<div class="col-xl-3 col-lg-6 col-md-6 mb-4">

    <div class="stat-card">

        <div class="d-flex justify-content-between align-items-center">

            <div>

                <div class="stat-label">
                    Team Members
                </div>

                <div class="stat-value">
                    {{ \App\Models\User::count() }}
                </div>

            </div>

            <div class="stat-icon"
                 style="background: #f59e0b;">

                <i class="fas fa-users"></i>

            </div>

        </div>

    </div>

</div>
```

</div>

<!-- Charts -->

<div class="row">

```
<div class="col-xl-6 mb-4">

    <div class="table-card">

        <div class="table-header">

            <h5>
                <i class="fas fa-chart-bar me-2 text-primary"></i>
                Task Status
            </h5>

        </div>

        <div style="height: 250px;">

            <canvas id="taskChart"></canvas>

        </div>

    </div>

</div>


<div class="col-xl-6 mb-4">

    <div class="table-card">

        <div class="table-header">

            <h5>
                <i class="fas fa-chart-pie me-2 text-primary"></i>
                Project Status
            </h5>

        </div>

        <div style="height: 250px;">

            <canvas id="projectChart"></canvas>

        </div>

    </div>

</div>
```

</div>

<!-- All Projects -->

<div class="row">

```
<div class="col-12">

    <div class="table-card">

        <div class="table-header">

            <h5>
                <i class="fas fa-list me-2 text-primary"></i>
                All Projects
            </h5>

        </div>


        <div class="table-responsive">

            <table class="table table-hover">

                <thead>

                    <tr>

                        <th>Project</th>
                        <th>Status</th>
                        <th>Tasks</th>
                        <th>Progress</th>

                    </tr>

                </thead>


                <tbody>

                    @forelse(\App\Models\Project::with('tasks')->get() as $project)

                    <tr>

                        <td>

                            <a href="{{ route('admin.projects.show', $project->id) }}"
                               class="text-primary fw-semibold">

                                {{ Str::limit($project->name, 30) }}

                            </a>

                        </td>


                        <td>

                            <span class="badge bg-{{ $project->status == 'active' ? 'success' : ($project->status == 'on-hold' ? 'warning' : ($project->status == 'completed' ? 'info' : 'secondary')) }}">

                                {{ ucfirst($project->status ?? 'planning') }}

                            </span>

                        </td>


                        <td>

                            <span class="badge bg-primary">

                                {{ $project->tasks->count() }}

                            </span>

                        </td>


                        <td>

                            <div class="progress"
                                 style="height: 6px;">

                                <div class="progress-bar bg-success"
                                     role="progressbar"
                                     style="width: {{ $project->progress ?? 0 }}%;"
                                     aria-valuenow="{{ $project->progress ?? 0 }}"
                                     aria-valuemin="0"
                                     aria-valuemax="100">
                                </div>

                            </div>

                            <small>
                                {{ $project->progress ?? 0 }}%
                            </small>

                        </td>

                    </tr>


                    @empty

                    <tr>

                        <td colspan="4"
                            class="text-center py-4 text-muted">

                            No projects found.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>
```

</div>

@endsection

@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | Task Status Chart
    |--------------------------------------------------------------------------
    */

    const taskCanvas = document.getElementById('taskChart');

    if (taskCanvas && typeof Chart !== 'undefined') {

        const taskCtx = taskCanvas.getContext('2d');

        new Chart(taskCtx, {

            type: 'bar',

            data: {

                labels: [
                    'Pending',
                    'In Progress',
                    'Review',
                    'Completed',
                    'Blocked'
                ],

                datasets: [{

                    data: [
                        {{ \App\Models\Task::where('status', 'pending')->count() }},
                        {{ \App\Models\Task::where('status', 'in-progress')->count() }},
                        {{ \App\Models\Task::where('status', 'review')->count() }},
                        {{ \App\Models\Task::where('status', 'completed')->count() }},
                        {{ \App\Models\Task::where('status', 'blocked')->count() }}
                    ],

                    backgroundColor: [
                        '#f59e0b',
                        '#3b82f6',
                        '#6b7280',
                        '#10b981',
                        '#ef4444'
                    ],

                    borderWidth: 0,
                    borderRadius: 4

                }]

            },

            options: {

                responsive: true,
                maintainAspectRatio: false,

                plugins: {

                    legend: {
                        display: false
                    }

                },

                scales: {

                    y: {

                        beginAtZero: true,

                        ticks: {
                            stepSize: 1
                        }

                    },

                    x: {

                        grid: {
                            display: false
                        }

                    }

                }

            }

        });

    }


    /*
    |--------------------------------------------------------------------------
    | Project Status Chart
    |--------------------------------------------------------------------------
    */

    const projectCanvas = document.getElementById('projectChart');

    if (projectCanvas && typeof Chart !== 'undefined') {

        const projectCtx = projectCanvas.getContext('2d');

        new Chart(projectCtx, {

            type: 'doughnut',

            data: {

                labels: [
                    'Planning',
                    'Active',
                    'On Hold',
                    'Completed',
                    'Cancelled'
                ],

                datasets: [{

                    data: [
                        {{ \App\Models\Project::where('status', 'planning')->count() }},
                        {{ \App\Models\Project::where('status', 'active')->count() }},
                        {{ \App\Models\Project::where('status', 'on-hold')->count() }},
                        {{ \App\Models\Project::where('status', 'completed')->count() }},
                        {{ \App\Models\Project::where('status', 'cancelled')->count() }}
                    ],

                    backgroundColor: [
                        '#6b7280',
                        '#10b981',
                        '#f59e0b',
                        '#3b82f6',
                        '#ef4444'
                    ],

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
                            padding: 10

                        }

                    }

                }

            }

        });

    }

});

</script>

@endpush
