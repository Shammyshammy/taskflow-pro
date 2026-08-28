@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="row">

    <div class="col-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">

            <div>
                <h4 class="mb-1 fw-bold">Edit User</h4>
                <p class="text-muted mb-0">
                    Update user information
                </p>
            </div>

            <a href="{{ route('admin.manageusers') }}"
               class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Back
            </a>

        </div>
    </div>

    <div class="col-12">

        <div class="table-card">

            <form
                action="{{ route('admin.users.update', ['id' => $user->id]) }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label for="name"
                               class="form-label fw-semibold">
                            Name
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control @error('name') is-invalid @enderror"
                            id="name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            required
                        >

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>


                    <div class="col-md-6 mb-3">
                        <label for="email"
                               class="form-label fw-semibold">
                            Email
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="email"
                            class="form-control @error('email') is-invalid @enderror"
                            id="email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            required
                        >

                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>


                    <div class="col-md-6 mb-3">
                        <label for="role"
                               class="form-label fw-semibold">
                            Role
                        </label>

                        <select
                            class="form-select @error('role') is-invalid @enderror"
                            id="role"
                            name="role"
                        >

                            <option value="member"
                                {{ old('role', $user->role) == 'member' ? 'selected' : '' }}>
                                Member
                            </option>

                            <option value="manager"
                                {{ old('role', $user->role) == 'manager' ? 'selected' : '' }}>
                                Manager
                            </option>

                            <option value="admin"
                                {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                                Admin
                            </option>

                        </select>

                        @error('role')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>


                    <div class="col-md-6 mb-3">
                        <label for="status"
                               class="form-label fw-semibold">
                            Status
                        </label>

                        <select
                            class="form-select @error('status') is-invalid @enderror"
                            id="status"
                            name="status"
                        >

                            <option value="active"
                                {{ old('status', $user->status) == 'active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="blocked"
                                {{ old('status', $user->status) == 'blocked' ? 'selected' : '' }}>
                                Blocked
                            </option>

                        </select>

                        @error('status')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>


                    <div class="col-md-6 mb-3">
                        <label for="position"
                               class="form-label fw-semibold">
                            Position
                        </label>

                        <input
                            type="text"
                            class="form-control @error('position') is-invalid @enderror"
                            id="position"
                            name="position"
                            value="{{ old('position', $user->position) }}"
                        >

                        @error('position')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>


                    <div class="col-md-6 mb-3">
                        <label for="phone"
                               class="form-label fw-semibold">
                            Phone
                        </label>

                        <input
                            type="text"
                            class="form-control @error('phone') is-invalid @enderror"
                            id="phone"
                            name="phone"
                            value="{{ old('phone', $user->phone) }}"
                        >

                        @error('phone')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>


                    <div class="col-md-6 mb-3">
                        <label for="password"
                               class="form-label fw-semibold">
                            Password
                            <small class="text-muted">
                                (Leave blank to keep current)
                            </small>
                        </label>

                        <input
                            type="password"
                            class="form-control @error('password') is-invalid @enderror"
                            id="password"
                            name="password"
                            placeholder="Enter new password"
                        >

                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>


                    <div class="col-md-6 mb-3">
                        <label for="password_confirmation"
                               class="form-label fw-semibold">
                            Confirm Password
                        </label>

                        <input
                            type="password"
                            class="form-control"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Confirm new password"
                        >
                    </div>


                    <div class="col-12">
                        <hr>

                        <div class="d-flex gap-2 justify-content-end">

                            <a href="{{ route('admin.manageusers') }}"
                               class="btn btn-secondary">
                                Cancel
                            </a>

                            <button type="submit"
                                    class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>
                                Update User
                            </button>

                        </div>
                    </div>

                </div>

            </form>

        </div>
    </div>

</div>
@endsection