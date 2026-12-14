@extends('layouts.app')

@section('title', 'Lesson Management')
@section('page_title', 'Lesson Management')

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

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">All Lessons</h3>

            <div class="card-tools">
                <a href="{{ route('lessons.create') }}"
                   class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Add New Lesson
                </a>
            </div>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Lesson Title</th>
                        <th>Course</th>
                        <th>Type</th>
                        <th>Duration</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th width="150">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($lessons as $lesson)
                        <tr>
                            <td>{{ $lessons->firstItem() + $loop->index }}</td>

                            <td>{{ $lesson->title }}</td>

                            <td>
                                {{ $lesson->course->course_code ?? 'N/A' }}
                                <br>
                                <small class="text-muted">
                                    {{ $lesson->course->title ?? '' }}
                                </small>
                            </td>

                            <td>
                                @switch($lesson->lesson_type)
                                    @case('video')
                                        <span class="badge badge-info">Video</span>
                                        @break

                                    @case('live_class')
                                        <span class="badge badge-primary">Live Class</span>
                                        @break

                                    @case('pdf')
                                        <span class="badge badge-danger">PDF</span>
                                        @break

                                    @default
                                        <span class="badge badge-secondary">Text</span>
                                @endswitch
                            </td>

                            <td>
                                {{ $lesson->duration_minutes
                                    ? $lesson->duration_minutes . ' Minutes'
                                    : 'N/A' }}
                            </td>

                            <td>{{ $lesson->lesson_order }}</td>

                            <td>
                                @if($lesson->status === 'published')
                                    <span class="badge badge-success">Published</span>
                                @else
                                    <span class="badge badge-secondary">Draft</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('lessons.edit', $lesson->id) }}"
                                   class="btn btn-warning btn-xs">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                <form action="{{ route('lessons.destroy', $lesson->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this lesson?')">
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
                            <td colspan="8" class="text-center">
                                No lessons have been registered yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $lessons->links() }}
        </div>
    </div>

</div>
@endsection
