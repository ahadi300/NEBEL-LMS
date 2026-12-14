@extends('layouts.app')

@section('title', 'Course Management')
@section('page_title', 'Course Management')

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
            <h3 class="card-title">All Courses</h3>

            <div class="card-tools">
                <a href="{{ route('courses.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Add New Course
                </a>
            </div>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Course Code</th>
                        <th>Course Title</th>

                        @if(auth()->user()->isSuperAdmin())
                            <th>Institution</th>
                        @endif

                        <th>Instructor</th>
                        <th>Course Period</th>
                        <th>Duration</th>
                        <th>Level</th>
                        <th>Status</th>
                        <th width="150">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($courses as $course)
                        <tr>
                            <td>{{ $courses->firstItem() + $loop->index }}</td>
                            <td>{{ $course->course_code }}</td>
                            <td>{{ $course->title }}</td>

                            @if(auth()->user()->isSuperAdmin())
                                <td>{{ $course->institution->institution_name ?? 'N/A' }}</td>
                            @endif

                            <td>{{ $course->instructor->name ?? 'N/A' }}</td>

                            <td>
                                @if($course->start_date && $course->end_date)
                                    {{ $course->start_date->format('d M Y') }}
                                    <br>
                                    <small class="text-muted">
                                        to {{ $course->end_date->format('d M Y') }}
                                    </small>
                                @else
                                    <span class="text-muted">Not set</span>
                                @endif
                            </td>

                            <td>
                                @if($course->duration_months)
                                    {{ $course->duration_months }}
                                    {{ $course->duration_months == 1 ? 'Month' : 'Months' }}
                                @else
                                    N/A
                                @endif

                                @if($course->duration_hours)
                                    <br>
                                    <small class="text-muted">
                                        {{ $course->duration_hours }} Hours
                                    </small>
                                @endif
                            </td>

                            <td>
                                <span class="badge badge-info">
                                    {{ ucfirst($course->level) }}
                                </span>
                            </td>

                            <td>
                                @if($course->status === 'published')
                                    <span class="badge badge-success">Published</span>
                                @elseif($course->status === 'draft')
                                    <span class="badge badge-secondary">Draft</span>
                                @else
                                    <span class="badge badge-warning">Archived</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('courses.edit', $course->id) }}"
                                   class="btn btn-warning btn-xs">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                <form action="{{ route('courses.destroy', $course->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this course?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-xs">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isSuperAdmin() ? 10 : 9 }}"
                                class="text-center">
                                No courses have been registered yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $courses->links() }}
        </div>
    </div>

</div>
@endsection
