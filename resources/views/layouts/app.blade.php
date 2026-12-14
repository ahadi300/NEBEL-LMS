<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'NEBEL LMS')</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body class="hold-transition sidebar-mini layout-fixed">

@php
    $user = auth()->user();

    $dashboardRoute = match ($user->role) {
        'super_admin' => 'dashboard',
        'institution_admin' => 'institution.dashboard',
        'instructor' => 'instructor.dashboard',
        'student' => 'student.dashboard',
        default => 'login',
    };
@endphp

<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a href="{{ route($dashboardRoute) }}" class="nav-link font-weight-bold">
                    NEBEL LMS
                </a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <span class="nav-link">
                    <i class="fas fa-user-circle"></i>
                    {{ $user->name }}
                </span>
            </li>

            <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm mt-1">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">

        <a href="{{ route($dashboardRoute) }}" class="brand-link text-center">
            <span class="brand-text font-weight-bold">NEBEL LMS</span>
        </a>

        <div class="sidebar">

            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <i class="fas fa-user-circle fa-2x text-white"></i>
                </div>

                <div class="info">
                    <span class="d-block text-white">{{ $user->name }}</span>
                    <small class="text-light">
                        {{ ucwords(str_replace('_', ' ', $user->role)) }}
                    </small>
                </div>
            </div>

            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column"
                    data-widget="treeview"
                    role="menu">

                    <!-- Super Admin Menu -->
                    @if($user->role === 'super_admin')

                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}"
                               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('institutions.index') }}"
                               class="nav-link {{ request()->routeIs('institutions.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-school"></i>
                                <p>Institutions</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('users.index') }}"
                               class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-users"></i>
                                <p>User Management</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('students.index') }}"
                               class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-user-graduate"></i>
                                <p>Student Management</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('instructors.index') }}"
                               class="nav-link {{ request()->routeIs('instructors.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-chalkboard-teacher"></i>
                                <p>Instructor Management</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('courses.index') }}"
                               class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-book"></i>
                                <p>Course Management</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('lessons.index') }}"
                               class="nav-link {{ request()->routeIs('lessons.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-book-open"></i>
                                <p>Lesson Management</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('live-sessions.index') }}"
                               class="nav-link {{ request()->routeIs('live-sessions.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-video"></i>
                                <p>Live Sessions</p>
                            </a>
                        </li>

                    @endif

                    <!-- Institution Admin Menu -->
                    @if($user->role === 'institution_admin')

                        <li class="nav-item">
                            <a href="{{ route('institution.dashboard') }}"
                               class="nav-link {{ request()->routeIs('institution.dashboard') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('students.index') }}"
                               class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-user-graduate"></i>
                                <p>Student Management</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('instructors.index') }}"
                               class="nav-link {{ request()->routeIs('instructors.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-chalkboard-teacher"></i>
                                <p>Instructor Management</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('courses.index') }}"
                               class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-book"></i>
                                <p>Course Management</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('lessons.index') }}"
                               class="nav-link {{ request()->routeIs('lessons.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-book-open"></i>
                                <p>Lesson Management</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('live-sessions.index') }}"
                               class="nav-link {{ request()->routeIs('live-sessions.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-video"></i>
                                <p>Live Sessions</p>
                            </a>
                        </li>

                    @endif

                    <!-- Instructor Menu -->
                    @if($user->role === 'instructor')

                        <li class="nav-item">
                            <a href="{{ route('instructor.dashboard') }}"
                               class="nav-link {{ request()->routeIs('instructor.dashboard') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('courses.index') }}"
                               class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-book"></i>
                                <p>My Courses</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('lessons.index') }}"
                               class="nav-link {{ request()->routeIs('lessons.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-book-open"></i>
                                <p>Lesson Management</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('live-sessions.index') }}"
                               class="nav-link {{ request()->routeIs('live-sessions.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-video"></i>
                                <p>Live Sessions</p>
                            </a>
                        </li>

                    @endif

                    <!-- Student Menu -->
                    @if($user->role === 'student')

                        <li class="nav-item">
                            <a href="{{ route('student.dashboard') }}"
                               class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                    @endif

                </ul>
            </nav>

        </div>
    </aside>

    <!-- Main Content -->
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <h1>@yield('page_title')</h1>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </section>

    </div>

    <!-- Footer -->
    <footer class="main-footer text-center">
        <strong>Copyright &copy; 2026 NEBEL LMS.</strong>
        All rights reserved.
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>


@stack('scripts')


</body>
</html>
