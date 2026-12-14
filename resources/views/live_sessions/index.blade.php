@extends('layouts.app')

@section('title', 'Live Sessions')
@section('page_title', 'Live Sessions Management')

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

            <h3 class="card-title">
                <i class="fas fa-video mr-1"></i>
                Scheduled Live Sessions
            </h3>

            <div class="card-tools">
                <a href="{{ route('live-sessions.create') }}"
                   class="btn btn-primary btn-sm">

                    <i class="fas fa-plus"></i>
                    Schedule Live Session

                </a>
            </div>

        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Session Title</th>
                        <th>Course</th>
                        <th>Lesson</th>
                        <th>Instructor</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Recording</th>
                        <th>Status</th>
                        <th width="280">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($liveSessions as $session)

                        <tr>

                            <td>
                                {{ $liveSessions->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <strong>{{ $session->title }}</strong>
                            </td>

                            <td>
                                {{ $session->course->course_code ?? 'N/A' }}

                                <br>

                                <small class="text-muted">
                                    {{ $session->course->title ?? '' }}
                                </small>
                            </td>

                            <td>
                                {{ $session->lesson->title ?? 'General Session' }}
                            </td>

                            <td>
                                {{ $session->instructor->name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $session->scheduled_start_at->format('d M Y, h:i A') }}
                            </td>

                            <td>
                                {{ $session->scheduled_end_at->format('d M Y, h:i A') }}
                            </td>

                            <td>

                                @if($session->recording_enabled)

                                    <span class="badge badge-success">
                                        Enabled
                                    </span>

                                @else

                                    <span class="badge badge-secondary">
                                        Disabled
                                    </span>

                                @endif

                            </td>

                            <td>

                                @switch($session->status)

                                    @case('scheduled')
                                        <span class="badge badge-info">
                                            Scheduled
                                        </span>
                                        @break

                                    @case('live')
                                        <span class="badge badge-success">
                                            Live
                                        </span>
                                        @break

                                    @case('completed')
                                        <span class="badge badge-primary">
                                            Completed
                                        </span>
                                        @break

                                    @case('cancelled')
                                        <span class="badge badge-danger">
                                            Cancelled
                                        </span>
                                        @break

                                    @default
                                        <span class="badge badge-secondary">
                                            {{ ucfirst($session->status) }}
                                        </span>

                                @endswitch

                            </td>

                            <td>

                                <a href="{{ route('live-sessions.show', $session->id) }}"
                                   class="btn btn-info btn-xs mb-1">

                                    <i class="fas fa-eye"></i>
                                    View

                                </a>

                                @if(in_array($session->status, ['scheduled', 'live']))

                                    <a href="{{ route('live-sessions.classroom', $session->id) }}"
                                       class="btn btn-success btn-xs mb-1">

                                        <i class="fas fa-video"></i>
                                        Join Classroom

                                    </a>

                                @endif

                                @if($session->status === 'scheduled')

                                    <a href="{{ route('live-sessions.edit', $session->id) }}"
                                       class="btn btn-warning btn-xs mb-1">

                                        <i class="fas fa-edit"></i>
                                        Edit

                                    </a>

                                    <form action="{{ route('live-sessions.destroy', $session->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this scheduled session?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-xs mb-1">

                                            <i class="fas fa-trash"></i>
                                            Delete

                                        </button>

                                    </form>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10" class="text-center py-4">

                                <i class="fas fa-calendar-times fa-2x text-muted mb-2"></i>

                                <p class="mb-0">
                                    No live sessions have been scheduled yet.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="card-footer">

            {{ $liveSessions->links() }}

        </div>

    </div>

</div>

@endsection