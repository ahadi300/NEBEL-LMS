
@extends('layouts.app')

@section('title', 'Institution Dashboard')

@section('content')

<div class="container-fluid">

    <div class="card card-primary">
        <div class="card-body">
            <h3 class="font-weight-bold">
                {{ $institution->institution_name }}
            </h3>

            <p>
                <strong>Institution Code:</strong>
                {{ $institution->institution_code }}
            </p>

            <p>
                <strong>Institution Type:</strong>
                {{ $institution->institution_type ?? 'Not specified' }}
            </p>

            <p>
                <strong>Status:</strong>
                <span class="badge badge-success">
                    {{ ucfirst($institution->status) }}
                </span>
            </p>
        </div>
    </div>

    <div class="row">

        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $totalUsers }}</h3>
                    <p>Total Users</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $totalStudents }}</h3>
                    <p>Total Students</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $totalInstructors }}</h3>
                    <p>Total Instructors</p>
                </div>
                <div class="icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ $totalAdmins }}</h3>
                    <p>Institution Admins</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-shield"></i>
                </div>
            </div>
        </div>

    </div>

    <div class="card">
        <div class="card-body">
            <h5>
                <i class="fas fa-graduation-cap text-primary"></i>
                Welcome to NEBEL LMS
            </h5>

            <p>
                Manage your institution's students, instructors,
                courses and learning activities from one platform.
            </p>
        </div>
    </div>

</div>

@endsection
