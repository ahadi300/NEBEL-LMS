
@extends('layouts.app')

@section('title', 'Register User')

@section('content')

<div class="content-header">
    <div class="container-fluid">
        <h1 class="m-0">Register New User</h1>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        <div class="card card-primary">

            <div class="card-header">
                <h3 class="card-title">User Information</h3>
            </div>

            <form action="{{ route('users.store') }}" method="POST">
                @csrf

                <div class="card-body">

                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="Enter full name"
                               required>

                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="Enter email address"
                               required>

                        @error('email')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>User Role</label>
                        <select name="role"
                                class="form-control @error('role') is-invalid @enderror"
                                required>

                            <option value="">-- Select User Role --</option>

                            <option value="institution_admin"
                                {{ old('role') == 'institution_admin' ? 'selected' : '' }}>
                                Institution Admin
                            </option>

                            <option value="instructor"
                                {{ old('role') == 'instructor' ? 'selected' : '' }}>
                                Instructor
                            </option>

                            <option value="student"
                                {{ old('role') == 'student' ? 'selected' : '' }}>
                                Student
                            </option>

                        </select>

                        @error('role')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Institution</label>
                        <select name="institution_id"
                                class="form-control @error('institution_id') is-invalid @enderror"
                                required>

                            <option value="">-- Select Institution --</option>

                            @foreach($institutions as $institution)
                                <option value="{{ $institution->id }}"
                                    {{ old('institution_id') == $institution->id ? 'selected' : '' }}>
                                    {{ $institution->institution_name }}
                                </option>
                            @endforeach

                        </select>

                        @error('institution_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password"
                               name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Enter password"
                               required>

                        @error('password')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password"
                               name="password_confirmation"
                               class="form-control"
                               placeholder="Confirm password"
                               required>
                    </div>

                </div>

                <div class="card-footer">

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Register User
                    </button>

                    <a href="{{ route('users.index') }}"
                       class="btn btn-secondary">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>
</section>

@endsection
