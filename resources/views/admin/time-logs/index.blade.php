@extends('layouts.app')

@section('title', 'Time Logs')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-bold">Time Logs</h4>
                <p class="text-muted mb-0">Track time spent on tasks</p>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="col-xl-6 col-lg-6 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Total Hours Logged</div>
                    <div class="stat-value">{{ number_format($stats['total_hours'] ?? 0, 1) }}</div>
                </div>
                <div class="stat-icon" style="background: #4f46e5;">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-6 col-lg-6 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Total Entries</div>
                    <div class="stat-value">{{ $stats['total_entries'] ?? 0 }}</div>
                </div>
                <div class="stat-icon" style="background: #10b981;">
                    <i class="fas fa-list"></i>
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
                            <th>Task</th>
                            <th>User</th>
                            <th>Hours</th>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($timeLogs as $log)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <a href="{{ route('admin.tasks.show', $log->task_id) }}" class="text-primary">
                                    {{ $log->task->title ?? '-' }}
                                </a>
                            </td>
                            <td>{{ $log->user->name ?? '-' }}</td>
                            <td><span class="badge bg-primary">{{ $log->hours }}h</span></td>
                            <td>{{ $log->log_date ? date('M d, Y', strtotime($log->log_date)) : '-' }}</td>
                            <td>{{ Str::limit($log->description, 30) ?? '-' }}</td>
                            <td>
                                <button class="btn btn-sm btn-danger" onclick="if(confirm('Are you sure?')) { document.getElementById('delete-log-{{ $log->id }}').submit(); }" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <form id="delete-log-{{ $log->id }}" action="{{ route('admin.time-logs.destroy', $log->id) }}" method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No time logs found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection