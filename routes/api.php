<?php

use App\Http\Controllers\Api\V1\AdminController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CertificateController;
use App\Http\Controllers\Api\V1\ChatController;
use App\Http\Controllers\Api\V1\CourseController;
use App\Http\Controllers\Api\V1\LessonController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\QuizController;
use App\Http\Controllers\Api\V1\SubmissionController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // Public auth routes
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

    // Public course browsing
    Route::get('/courses', [CourseController::class, 'index']);
    Route::get('/courses/{slug}', [CourseController::class, 'show']);
    Route::get('/courses/{id}/reviews', [CourseController::class, 'reviews']);

    // Authenticated routes
    Route::middleware('auth:sanctum')->group(function () {

        // Auth
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/profile', [AuthController::class, 'profile']);
        Route::put('/profile', [AuthController::class, 'updateProfile']);

        // Courses
        Route::post('/courses', [CourseController::class, 'store']);
        Route::put('/courses/{course}', [CourseController::class, 'update']);
        Route::delete('/courses/{course}', [CourseController::class, 'destroy']);
        Route::post('/courses/{id}/review', [CourseController::class, 'storeReview']);

        // Enrollments
        Route::post('/courses/{id}/enroll', [CourseController::class, 'enroll']);
        Route::get('/my-courses', [CourseController::class, 'myCourses']);

        // Lessons
        Route::get('/courses/{courseId}/lessons', [LessonController::class, 'index']);
        Route::get('/lessons/{id}', [LessonController::class, 'show']);
        Route::post('/courses/{courseId}/lessons', [LessonController::class, 'store']);
        Route::post('/lessons/{id}/complete', [LessonController::class, 'complete']);

        // Assignments
        Route::get('/courses/{courseId}/assignments', [CourseController::class, 'assignments']);
        Route::post('/courses/{courseId}/assignments', [CourseController::class, 'storeAssignment']);
        Route::post('/assignments/{id}/submit', [SubmissionController::class, 'submit']);
        Route::post('/submissions/{id}/grade', [SubmissionController::class, 'grade']);

        // Quizzes
        Route::get('/courses/{courseId}/quizzes', [QuizController::class, 'index']);
        Route::post('/courses/{courseId}/quizzes', [QuizController::class, 'store']);
        Route::post('/quizzes/{id}/start', [QuizController::class, 'start']);
        Route::post('/quiz-attempts/{id}/submit', [QuizController::class, 'submit']);

        // Notifications
        Route::get('/notifications', [NotificationController::class, 'index']);
        Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead']);
        Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead']);

        // Certificates
        Route::get('/certificates', [CertificateController::class, 'index']);
        Route::get('/certificates/{id}/download', [CertificateController::class, 'download']);

        // Chat
        Route::get('/courses/{courseId}/chat', [ChatController::class, 'index']);
        Route::post('/courses/{courseId}/chat', [ChatController::class, 'send']);

        // Admin
        Route::middleware('role:admin')->prefix('admin')->group(function () {
            Route::get('/stats', [AdminController::class, 'stats']);
            Route::get('/users', [AdminController::class, 'users']);
            Route::put('/users/{id}/toggle-status', [AdminController::class, 'toggleUserStatus']);
            Route::get('/courses/pending', [AdminController::class, 'pendingCourses']);
            Route::post('/courses/{id}/approve', [AdminController::class, 'approveCourse']);
            Route::post('/courses/{id}/reject', [AdminController::class, 'rejectCourse']);
        });
    });
});
