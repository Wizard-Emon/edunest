<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\CourseWebController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Student\AssignmentController as StudentAssignments;
use App\Http\Controllers\Student\DashboardController as StudentDashboard;
use App\Http\Controllers\Student\CertificateController as StudentCertificates;
use App\Http\Controllers\Student\GradeController as StudentGrades;
use App\Http\Controllers\Student\QuizController as StudentQuizzes;
use App\Http\Controllers\Teacher\AssignmentController as TeacherAssignments;
use App\Http\Controllers\Teacher\CourseController as TeacherCourses;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboard;
use App\Http\Controllers\Teacher\QuizController as TeacherQuizzes;
use App\Http\Controllers\Teacher\StudentController as TeacherStudents;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/courses', [CourseWebController::class, 'index'])->name('courses.index');
Route::get('/courses/{slug}', [CourseWebController::class, 'show'])->name('courses.show');

// Auth (Livewire / Breeze-style manual auth routes)
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::view('/register', 'auth.register')->name('register');
});

Route::post('/login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->validate(['email' => 'required|email', 'password' => 'required']);
    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        $user = Auth::user();
        return redirect()->intended(match ($user->role) {
            'admin' => route('admin.dashboard'),
            'teacher' => route('teacher.dashboard'),
            default => route('student.dashboard'),
        });
    }
    return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
})->name('login.post');

Route::post('/register', function (\Illuminate\Http\Request $request) {
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::min(8)],
        'role' => 'nullable|in:student,teacher',
    ]);
    $user = \App\Models\User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => $data['password'],
        'role' => $data['role'] ?? 'student',
    ]);
    Auth::login($user);
    return redirect()->route(match ($user->role) {
        'teacher' => 'teacher.dashboard',
        default => 'student.dashboard',
    })->with('success', 'Welcome to EduNest!');
})->name('register.post');

Route::post('/logout', function (\Illuminate\Http\Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('home');
})->middleware('auth')->name('logout');

// Authenticated
Route::middleware(['auth'])->group(function () {
    Route::get('/notifications', function () {
        $user = auth()->user();
        $notifications = $user->notifications()->latest()->paginate(20);
        $unreadCount = $user->unreadNotifications()->count();
        return view('notifications', compact('notifications', 'unreadCount'));
    })->name('notifications');

    Route::post('/notifications/mark-all-read', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return back()->with('success', 'All notifications marked as read.');
    })->name('notifications.mark-all-read');

    Route::post('/notifications/{id}/read', function ($id) {
        $n = auth()->user()->notifications()->findOrFail($id);
        $n->markAsRead();
        return back();
    })->name('notifications.read');

    // Enrollment (any auth user acting as student)
    Route::post('/courses/{course}/enroll', function (\Illuminate\Http\Request $request, \App\Models\Course $course) {
        $user = auth()->user();
        if ($course->enrollments()->where('student_id', $user->id)->exists()) {
            return back()->with('info', 'You are already enrolled.');
        }
        \App\Models\Enrollment::create([
            'student_id' => $user->id,
            'course_id'  => $course->id,
            'enrolled_at' => now(),
        ]);
        return back()->with('success', 'Successfully enrolled! Happy learning.');
    })->name('courses.enroll');

    // Student routes
    Route::middleware('role:student')->prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [StudentDashboard::class, 'index'])->name('dashboard');
        Route::get('/assignments', [StudentAssignments::class, 'index'])->name('assignments');
        Route::post('/assignments/{assignment}/submit', [StudentAssignments::class, 'submit'])->name('assignments.submit');
        Route::get('/quizzes', [StudentQuizzes::class, 'index'])->name('quizzes');
        Route::get('/quizzes/{quiz}', [StudentQuizzes::class, 'show'])->name('quizzes.show');
        Route::post('/quizzes/{quiz}/submit', [StudentQuizzes::class, 'submit'])->name('quizzes.submit');
        Route::get('/quizzes/{quiz}/result', [StudentQuizzes::class, 'result'])->name('quizzes.result');
        Route::get('/grades', [StudentGrades::class, 'index'])->name('grades');
        Route::get('/certificates', [StudentCertificates::class, 'index'])->name('certificates');
        Route::get('/certificates/{certificate}/download', [StudentCertificates::class, 'download'])->name('certificates.download');
        Route::get('/certificates/{certificate}/view', [StudentCertificates::class, 'view'])->name('certificates.view');
    });

    // Teacher routes
    Route::middleware('role:teacher')->prefix('teacher')->name('teacher.')->group(function () {
        Route::get('/dashboard', [TeacherDashboard::class, 'index'])->name('dashboard');

        // Courses
        Route::get('/courses', [TeacherCourses::class, 'index'])->name('courses');
        Route::get('/courses/create', [TeacherCourses::class, 'create'])->name('courses.create');
        Route::post('/courses', [TeacherCourses::class, 'store'])->name('courses.store');
        Route::get('/courses/{course}', [TeacherCourses::class, 'show'])->name('courses.show');
        Route::get('/courses/{course}/edit', [TeacherCourses::class, 'edit'])->name('courses.edit');
        Route::put('/courses/{course}', [TeacherCourses::class, 'update'])->name('courses.update');
        Route::post('/courses/{course}/publish', [TeacherCourses::class, 'publish'])->name('courses.publish');

        // Lessons (nested under course)
        Route::post('/courses/{course}/lessons', [TeacherCourses::class, 'storeLesson'])->name('courses.lessons.store');
        Route::put('/courses/{course}/lessons/{lesson}', [TeacherCourses::class, 'updateLesson'])->name('courses.lessons.update');
        Route::delete('/courses/{course}/lessons/{lesson}', [TeacherCourses::class, 'destroyLesson'])->name('courses.lessons.destroy');

        // Assignments
        Route::get('/assignments', [TeacherAssignments::class, 'index'])->name('assignments');
        Route::get('/assignments/create', [TeacherAssignments::class, 'create'])->name('assignments.create');
        Route::post('/assignments', [TeacherAssignments::class, 'store'])->name('assignments.store');
        Route::get('/assignments/{assignment}/edit', [TeacherAssignments::class, 'edit'])->name('assignments.edit');
        Route::put('/assignments/{assignment}', [TeacherAssignments::class, 'update'])->name('assignments.update');
        Route::get('/assignments/{assignment}/submissions', [TeacherAssignments::class, 'submissions'])->name('assignments.submissions');
        Route::post('/assignments/{assignment}/submissions/{submission}/grade', [TeacherAssignments::class, 'grade'])->name('assignments.grade');

        // Quizzes
        Route::get('/quizzes', [TeacherQuizzes::class, 'index'])->name('quizzes');
        Route::get('/quizzes/create', [TeacherQuizzes::class, 'create'])->name('quizzes.create');
        Route::post('/quizzes', [TeacherQuizzes::class, 'store'])->name('quizzes.store');
        Route::get('/quizzes/{quiz}', [TeacherQuizzes::class, 'show'])->name('quizzes.show');
        Route::post('/quizzes/{quiz}/toggle', [TeacherQuizzes::class, 'toggleActive'])->name('quizzes.toggle');
        Route::post('/quizzes/{quiz}/questions', [TeacherQuizzes::class, 'storeQuestion'])->name('quizzes.questions.store');
        Route::delete('/quizzes/{quiz}/questions/{question}', [TeacherQuizzes::class, 'destroyQuestion'])->name('quizzes.questions.destroy');
        Route::get('/quizzes/{quiz}/attempts', [TeacherQuizzes::class, 'attempts'])->name('quizzes.attempts');

        // Students
        Route::get('/students', [TeacherStudents::class, 'index'])->name('students');
    });

    // Admin routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    });
});
