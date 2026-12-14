
@extends('layouts.app')

@section('title', 'View Live Session')
@section('page_title', 'Live Session Details')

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

    <div class="row">

        <div class="col-md-8">

            <div class="card card-primary card-outline">

                <div class="card-header">

                    <h3 class="card-title">
                        <i class="fas fa-video mr-1"></i>
                        {{ $liveSession->title }}
                    </h3>

                    <div class="card-tools">

                        <a href="{{ route('live-sessions.index') }}"
                           class="btn btn-secondary btn-sm">

                            <i class="fas fa-arrow-left"></i>
                            Back

                        </a>

                    </div>

                </div>

                <div class="card-body">

                    <h5 class="font-weight-bold">
                        Session Information
                    </h5>

                    <table class="table table-bordered">

                        <tr>
                            <th width="35%">Session Title</th>
                            <td>{{ $liveSession->title }}</td>
                        </tr>

                        <tr>
                            <th>Course Code</th>
                            <td>{{ $liveSession->course->course_code ?? 'N/A' }}</td>
                        </tr>

                        <tr>
                            <th>Course Name</th>
                            <td>{{ $liveSession->course->title ?? 'N/A' }}</td>
                        </tr>

                        <tr>
                            <th>Lesson</th>
                            <td>{{ $liveSession->lesson->title ?? 'General Session' }}</td>
                        </tr>

                        <tr>
                            <th>Instructor</th>
                            <td>{{ $liveSession->instructor->name ?? 'N/A' }}</td>
                        </tr>

                        <tr>
                            <th>Start Time</th>
                            <td>
                                {{ $liveSession->scheduled_start_at->format('d M Y, h:i A') }}
                            </td>
                        </tr>

                        <tr>
                            <th>End Time</th>
                            <td>
                                {{ $liveSession->scheduled_end_at->format('d M Y, h:i A') }}
                            </td>
                        </tr>

                        <tr>
                            <th>Actual Start</th>
                            <td>
                                {{ $liveSession->actual_start_at
                                    ? $liveSession->actual_start_at->format('d M Y, h:i A')
                                    : 'Not started' }}
                            </td>
                        </tr>

                        <tr>
                            <th>Actual End</th>
                            <td>
                                {{ $liveSession->actual_end_at
                                    ? $liveSession->actual_end_at->format('d M Y, h:i A')
                                    : 'Not completed' }}
                            </td>
                        </tr>

                        <tr>
                            <th>Recording</th>
                            <td>
                                @if($liveSession->recording_enabled)
                                    <span class="badge badge-success">Enabled</span>
                                @else
                                    <span class="badge badge-secondary">Disabled</span>
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <th>Status</th>
                            <td>
                                @switch($liveSession->status)

                                    @case('scheduled')
                                        <span class="badge badge-info">Scheduled</span>
                                        @break

                                    @case('live')
                                        <span class="badge badge-success">Live</span>
                                        @break

                                    @case('completed')
                                        <span class="badge badge-primary">Completed</span>
                                        @break

                                    @case('cancelled')
                                        <span class="badge badge-danger">Cancelled</span>
                                        @break

                                    @default
                                        <span class="badge badge-secondary">
                                            {{ ucfirst($liveSession->status) }}
                                        </span>

                                @endswitch
                            </td>
                        </tr>

                    </table>

                    <h5 class="font-weight-bold mt-4">
                        Session Description
                    </h5>

                    <div class="border rounded p-3 bg-light">
                        {!! nl2br(e($liveSession->description ?? 'No description provided.')) !!}
                    </div>

                </div>

                <div class="card-footer">

                    @if(in_array($liveSession->status, ['scheduled', 'live']))

                        <a href="{{ route('live-sessions.classroom', $liveSession->id) }}"
                           class="btn btn-success">

                            <i class="fas fa-video"></i>
                            Join Classroom

                        </a>

                    @endif

                    @if($liveSession->status === 'scheduled')

                        <a href="{{ route('live-sessions.edit', $liveSession->id) }}"
                           class="btn btn-warning">

                            <i class="fas fa-edit"></i>
                            Edit Session

                        </a>

                    @endif

                    <a href="{{ route('live-sessions.index') }}"
                       class="btn btn-secondary">

                        <i class="fas fa-arrow-left"></i>
                        Back to Sessions

                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card card-info card-outline">

                <div class="card-header">

                    <h3 class="card-title">
                        <i class="fas fa-paperclip mr-1"></i>
                        Classroom Attachments
                    </h3>

                </div>

                <div class="card-body">

                    @forelse($liveSession->attachments as $attachment)

                        <div class="border rounded p-2 mb-3">

                            <div class="d-flex align-items-center">

                                <i class="fas fa-file-alt fa-2x text-info mr-3"></i>

                                <div class="flex-grow-1">

                                    <strong>
                                        {{ $attachment->title }}
                                    </strong>

                                    <br>

                                    <small class="text-muted">
                                        {{ $attachment->file_name }}
                                    </small>

                                    <br>

                                    <small class="text-muted">
                                        {{ number_format($attachment->file_size / 1024, 1) }} KB
                                    </small>

                                </div>

                            </div>

                            <hr>

                            <a href="{{ route('live-sessions.attachments.download', [
                                $liveSession->id,
                                $attachment->id
                            ]) }}"
                               class="btn btn-primary btn-sm btn-block">

                                <i class="fas fa-download"></i>
                                Download

                            </a>

                        </div>

                    @empty

                        <div class="text-center py-4">

                            <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>

                            <p class="text-muted">
                                No attachments have been uploaded yet.
                            </p>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>

    </div>

</div>

@endsection