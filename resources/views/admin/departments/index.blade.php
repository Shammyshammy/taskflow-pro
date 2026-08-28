@extends('layouts.app')

@section('title', 'Departments')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-bold">Departments</h4>
                <p class="text-muted mb-0">Manage departments and their members</p>
            </div>
            <a href="{{ route('admin.departments.create') }}" class="btn btn-primary">
                <i class="fas fa-plus-circle me-2"></i>New Department
            </a>
        </div>
    </div>

    <div class="col-12">
        <div class="table-card">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Manager</th>
                            <th>Members</th>
                            <th>Projects</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($departments as $department)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $department->name }}</strong></td>
                            <td>{{ Str::limit($department->description, 50) ?? '-' }}</td>
                            <td>{{ $department->manager->name ?? '-' }}</td>
                            <td>
                                <span class="badge bg-primary">{{ $department->members->count() }}</span>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $department->projects->count() }}</span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.departments.edit', $department->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="btn btn-sm btn-danger" onclick="if(confirm('Are you sure?')) { document.getElementById('delete-dept-{{ $department->id }}').submit(); }" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <form id="delete-dept-{{ $department->id }}" action="{{ route('admin.departments.destroy', $department->id) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No departments found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection