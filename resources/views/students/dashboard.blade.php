@extends('layouts.app')

@section('title', 'Student Dashboard')
@section('page_title', 'Student Dashboard')

@section('content')

<div class="container-fluid">

    @if($student)

        <div class="row">

            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ $courseCount }}</h3>
                        <p>My Courses</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-book"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>0</h3>
                        <p>Assignments</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>0</h3>
                        <p>Examinations</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3>0</h3>
                        <p>Certificates</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                </div>
            </div>

        </div>

        <div class="row">

            <div class="col-md-8">

                <div class="card card-primary card-outline">

                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-graduation-cap mr-2"></i>
                            Welcome to NEBEL LMS
                        </h3>
                    </div>

                    <div class="card-body">

                        <h4>
                            Welcome, {{ $student->full_name }}!
                        </h4>

                        <p class="text-muted">
                            Your learning dashboard. Access your courses,
                            assignments, examinations and learning progress
                            from this page.
                        </p>

                        <div class="alert alert-info">
                            You are currently enrolled in
                            <strong>{{ $courseCount }}</strong> course(s).
                        </div>

                    </div>

                </div>

                <div class="card card-success card-outline">

                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-video mr-2"></i>
                            Completed Live Sessions & Recordings
                        </h3>
                    </div>

                    <div class="card-body">

                        @forelse($completedSessions as $session)

                            <div class="card card-light">

                                <div class="card-header">
                                    <h3 class="card-title">
                                        <strong>{{ $session->title }}</strong>
                                    </h3>

                                    <span class="badge badge-success float-right">
                                        Completed
                                    </span>
                                </div>

                                <div class="card-body">

                                    <p>
                                        <strong>Course:</strong>
                                        {{ $session->course->title ?? 'N/A' }}
                                    </p>

                                    <p>
                                        <strong>Instructor:</strong>
                                        {{ $session->instructor->name ?? 'N/A' }}
                                    </p>

                                    @if($session->actual_end_at)
                                        <p>
                                            <strong>Completed:</strong>
                                            {{ $session->actual_end_at->format('d M Y, h:i A') }}
                                        </p>
                                    @endif

                                    <hr>

                                    <h6>
                                        <i class="fas fa-film mr-1"></i>
                                        Available Recordings
                                    </h6>

                                    @foreach($session->recordings as $recording)

                                        <div class="border rounded p-3 mb-3">

                                            <strong>
                                                {{ $recording->title ?? 'Session Recording' }}
                                            </strong>

                                            <div class="mt-2">

                                                <a href="{{ route('live-sessions.recordings.watch', [$session, $recording]) }}"
                                                   class="btn btn-primary btn-sm"
                                                   target="_blank">
                                                    <i class="fas fa-play mr-1"></i>
                                                    Watch Recording
                                                </a>

                                                <a href="{{ route('live-sessions.recordings.download', [$session, $recording]) }}"
                                                   class="btn btn-success btn-sm">
                                                    <i class="fas fa-download mr-1"></i>
                                                    Download
                                                </a>

                                            </div>

                                        </div>

                                    @endforeach

                                    <a href="{{ route('live-sessions.classroom', $session) }}"
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-door-open mr-1"></i>
                                        Open Session Classroom
                                    </a>

                                </div>

                            </div>

                        @empty

                            <div class="alert alert-info">
                                <i class="fas fa-info-circle mr-1"></i>
                                No completed live session recordings are
                                currently available for your enrolled courses.
                            </div>

                        @endforelse

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card card-primary card-outline">

                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-user-graduate mr-2"></i>
                            My Profile
                        </h3>
                    </div>

                    <div class="card-body">

                        <strong>Full Name</strong>
                        <p class="text-muted">
                            {{ $student->full_name }}
                        </p>

                        <hr>

                        <strong>Admission Number</strong>
                        <p class="text-muted">
                            {{ $student->admission_number }}
                        </p>

                        <hr>

                        <strong>Institution</strong>
                        <p class="text-muted">
                            {{ $student->institution->institution_name ?? 'Not assigned' }}
                        </p>

                        <hr>

                        <strong>Class / Course</strong>
                        <p class="text-muted">
                            {{ $student->class_name ?? 'Not assigned' }}
                        </p>

                        <hr>

                        <strong>Status</strong>
                        <p>
                            @if($student->status === 'active')
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-secondary">Inactive</span>
                            @endif
                        </p>

                    </div>

                </div>

            </div>

        </div>

    @else

        <div class="alert alert-warning">
            Your student profile is not linked to your account.
            Please contact your institution administrator.
        </div>

    @endif

</div>

@endsection
