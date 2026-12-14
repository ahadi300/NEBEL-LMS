
@extends('layouts.app')

@section('title', 'Instructor Dashboard')
@section('page_title', 'Instructor Dashboard')

@section('content')

<div class="container-fluid">

    <div class="row">

        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>0</h3>
                    <p>My Courses</p>
                </div>
                <div class="icon">
                    <i class="fas fa-book"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>0</h3>
                    <p>Lessons</p>
                </div>
                <div class="icon">
                    <i class="fas fa-play-circle"></i>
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
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>0</h3>
                    <p>Examinations</p>
                </div>
                <div class="icon">
                    <i class="fas fa-file-alt"></i>
                </div>
            </div>
        </div>

    </div>

    <div class="row">

        <div class="col-md-8">

            <div class="card card-primary card-outline">

                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chalkboard-teacher mr-2"></i>
                        Welcome to NEBEL LMS
                    </h3>
                </div>

                <div class="card-body">

                    <h4>
                        Welcome, {{ $instructor->name }}!
                    </h4>

                    <p class="text-muted">
                        Manage your courses, create lessons,
                        upload learning materials, prepare assignments
                        and conduct online examinations.
                    </p>

                    <div class="alert alert-info">
                        Your teaching activities will appear here
                        as learning modules become available.
                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card card-primary card-outline">

                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user mr-2"></i>
                        Instructor Profile
                    </h3>
                </div>

                <div class="card-body">

                    <strong>Full Name</strong>
                    <p class="text-muted">
                        {{ $instructor->name }}
                    </p>

                    <hr>

                    <strong>Email Address</strong>
                    <p class="text-muted">
                        {{ $instructor->email }}
                    </p>

                    <hr>

                    <strong>Institution</strong>
                    <p class="text-muted">
                        {{ $instructor->institution->institution_name ?? 'Not assigned' }}
                    </p>

                    <hr>

                    <strong>Account Role</strong>
                    <p>
                        <span class="badge badge-primary">
                            Instructor
                        </span>
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
