<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InstitutionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\LiveSessionController;
use App\Http\Controllers\LiveKitController;
use App\Http\Controllers\LiveSessionAttachmentController;
use App\Http\Controllers\LiveSessionRecordingController;
use App\Http\Controllers\InstitutionDashboardController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\InstructorDashboardController;

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.submit');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {

    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    // Dashboards
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:super_admin')
        ->name('dashboard');

    Route::get('/institution/dashboard', [InstitutionDashboardController::class, 'index'])
        ->middleware('role:institution_admin')
        ->name('institution.dashboard');

    Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])
        ->middleware('role:student')
        ->name('student.dashboard');

    Route::get('/instructor/dashboard', [InstructorDashboardController::class, 'index'])
        ->middleware('role:instructor')
        ->name('instructor.dashboard');

    // Course Management
    Route::middleware('role:super_admin,institution_admin,instructor')->group(function () {
        Route::resource('courses', CourseController::class)
            ->except(['show']);
    });

    // Lesson Management
    Route::middleware('role:super_admin,institution_admin,instructor')->group(function () {
        Route::resource('lessons', LessonController::class)
            ->except(['show']);
    });

    // Live Session Management
    Route::middleware('role:super_admin,institution_admin,instructor')->group(function () {
        Route::resource('live-sessions', LiveSessionController::class);
    });

    // Classroom Viewing
    Route::middleware('role:super_admin,institution_admin,instructor,student')->group(function () {

        Route::get(
            '/live-sessions/{liveSession}/classroom',
            [LiveKitController::class, 'classroom']
        )->name('live-sessions.classroom');

    });

    // LiveKit Room Access
    Route::middleware('role:super_admin,institution_admin,instructor')->group(function () {

        Route::post(
            '/live-sessions/{liveSession}/token',
            [LiveKitController::class, 'token']
        )->name('live-sessions.token');

    });

    // Classroom Attachments Management
    Route::middleware('role:super_admin,institution_admin,instructor')->group(function () {

        Route::post(
            '/live-sessions/{liveSession}/attachments',
            [LiveSessionAttachmentController::class, 'store']
        )->name('live-sessions.attachments.store');

        Route::get(
            '/live-sessions/{liveSession}/attachments/{attachment}/download',
            [LiveSessionAttachmentController::class, 'download']
        )->name('live-sessions.attachments.download');

        Route::get(
            '/live-sessions/{liveSession}/attachments/{attachment}/preview',
            [LiveSessionAttachmentController::class, 'preview']
        )->name('live-sessions.attachments.preview');

        Route::delete(
            '/live-sessions/{liveSession}/attachments/{attachment}',
            [LiveSessionAttachmentController::class, 'destroy']
        )->name('live-sessions.attachments.destroy');

    });

    // Recording Viewing and Downloading
    Route::middleware('role:super_admin,institution_admin,instructor,student')->group(function () {

        Route::get(
            '/live-sessions/{liveSession}/recordings/{recording}/watch',
            [LiveSessionRecordingController::class, 'watch']
        )->name('live-sessions.recordings.watch');

        Route::get(
            '/live-sessions/{liveSession}/recordings/{recording}/download',
            [LiveSessionRecordingController::class, 'download']
        )->name('live-sessions.recordings.download');

    });

    // Recording Upload and Deletion
    Route::middleware('role:super_admin,institution_admin,instructor')->group(function () {

        Route::post(
            '/live-sessions/{liveSession}/recordings',
            [LiveSessionRecordingController::class, 'store']
        )->name('live-sessions.recordings.store');

        Route::delete(
            '/live-sessions/{liveSession}/recordings/{recording}',
            [LiveSessionRecordingController::class, 'destroy']
        )->name('live-sessions.recordings.destroy');

    });

    // Student and Instructor Management
    Route::middleware('role:super_admin,institution_admin')->group(function () {

        Route::resource('students', StudentController::class)
            ->except(['show']);

        Route::resource('instructors', InstructorController::class)
            ->except(['show']);
    });

    // Super Admin Management
    Route::middleware('role:super_admin')->group(function () {

        Route::resource('institutions', InstitutionController::class)
            ->except(['show']);

        Route::patch(
            '/institutions/{institution}/activate',
            [InstitutionController::class, 'activate']
        )->name('institutions.activate');

        Route::patch(
            '/institutions/{institution}/deactivate',
            [InstitutionController::class, 'deactivate']
        )->name('institutions.deactivate');

        Route::resource('users', UserController::class)
            ->except(['show']);
    });
});
