<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\SchoolClassController;
use App\Http\Controllers\Api\SubjectController;
use App\Http\Controllers\Api\TeacherController;
use App\Http\Controllers\Api\ParentController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\ClassSubjectController;
use App\Http\Controllers\Api\MaterialController;
use App\Http\Controllers\Api\AssignmentController;
use App\Http\Controllers\Api\AssignmentRecordController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\GradeController;

// Public Auth Routes
Route::post('/auth/login', [AuthController::class, 'login']);

// Authenticated Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Classes & Subjects (Semua role terautentikasi dapat melihat)
    Route::get('/classes', [SchoolClassController::class, 'index']);
    Route::get('/classes/{id}', [SchoolClassController::class, 'show']);
    Route::get('/subjects', [SubjectController::class, 'index']);
    Route::get('/subjects/{id}', [SubjectController::class, 'show']);

    // Admin Only Management
    Route::middleware('role:admin')->group(function () {
        Route::apiResource('/admin/classes', SchoolClassController::class)->except(['index', 'show']);
        Route::apiResource('/admin/subjects', SubjectController::class)->except(['index', 'show']);
        Route::apiResource('/teachers', TeacherController::class);
        Route::apiResource('/parents', ParentController::class);
        Route::apiResource('/students', StudentController::class);
        Route::apiResource('/class-subjects', ClassSubjectController::class)->only(['index', 'store', 'destroy']);
    });

    // Students read-only for Teachers and Parents
    Route::get('/students', [StudentController::class, 'index']);
    Route::get('/students/{id}', [StudentController::class, 'show']);

    // Learning Management: Materials & Assignments (Akses terproteksi per-role di dalam controller)
    Route::apiResource('/materials', MaterialController::class);
    Route::apiResource('/assignments', AssignmentController::class);
    Route::put('/assignment-records/{id}', [AssignmentRecordController::class, 'update']);
    Route::post('/assignment-records/batch', [AssignmentRecordController::class, 'batchUpdate']);

    // Academic Management: Presensi & Nilai
    Route::get('/attendances', [AttendanceController::class, 'index']);
    Route::get('/attendances/recap', [AttendanceController::class, 'recap']);
    Route::post('/attendances/batch', [AttendanceController::class, 'batchSave']);

    Route::apiResource('/grades', GradeController::class);
});
