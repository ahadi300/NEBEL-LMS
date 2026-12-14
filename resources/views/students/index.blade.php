
@extends('layouts.app')

@section('title', 'Student Management')
@section('page_title', 'Student Management')

@section('content')

<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <div class="card">

        <div class="card-header">
            <h3 class="card-title">Registered Students</h3>

            <div class="card-tools">
                <a href="{{ route('students.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-user-plus"></i> Register Student
                </a>
            </div>
        </div>

        <div class="card-body table-responsive p-0">

            <table class="table table-hover text-nowrap">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Admission Number</th>
                        <th>Full Name</th>

                        @if(auth()->user()->isSuperAdmin())
                            <th>Institution</th>
                        @endif

                        <th>Gender</th>
                        <th>Class / Course</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($students as $student)

                        <tr>
                            <td>
                                {{ $loop->iteration + ($students->currentPage() - 1) * $students->perPage() }}
                            </td>

                            <td>{{ $student->admission_number }}</td>

                            <td>{{ $student->full_name }}</td>

                            @if(auth()->user()->isSuperAdmin())
                                <td>
                                    {{ $student->institution->institution_name ?? 'N/A' }}
                                </td>
                            @endif

                            <td>{{ $student->gender ?? 'N/A' }}</td>

                            <td>{{ $student->class_name ?? 'N/A' }}</td>

                            <td>{{ $student->phone ?? 'N/A' }}</td>

                            <td>
                                @if($student->status === 'active')
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-secondary">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('students.edit', $student->id) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                <form action="{{ route('students.destroy', $student->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this student?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>

                                </form>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="{{ auth()->user()->isSuperAdmin() ? 9 : 8 }}"
                                class="text-center text-muted p-4">
                                <i class="fas fa-user-graduate fa-2x mb-2"></i>
                                <p>No students have been registered yet.</p>
                                <a href="{{ route('students.create') }}"
                                   class="btn btn-primary btn-sm">
                                    Register First Student
                                </a>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="card-footer clearfix">
            {{ $students->links('pagination::bootstrap-4') }}
        </div>

    </div>

</div>

@endsection
