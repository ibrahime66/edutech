<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AiChatController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CourseReviewController as AdminCourseReviewController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboard;
use App\Http\Controllers\Teacher\CourseController as TeacherCourseController;
use App\Http\Controllers\Teacher\ModuleController as TeacherModuleController;
use App\Http\Controllers\Teacher\LessonController as TeacherLessonController;
use App\Http\Controllers\Teacher\StatisticsController as TeacherStatisticsController;
use App\Http\Controllers\Teacher\QuizController as TeacherQuizController;
use App\Http\Controllers\Student\DashboardController as StudentDashboard;
use App\Http\Controllers\Student\CourseController as StudentCourseController;
use App\Http\Controllers\Student\EnrollmentController;
use App\Http\Controllers\Student\LessonController as StudentLessonController;
use App\Http\Controllers\Student\ProgressController as StudentProgressController;
use App\Http\Controllers\Student\QuizController as StudentQuizController;
use App\Http\Controllers\Student\CertificateController as StudentCertificateController;
use App\Http\Controllers\CertificateVerificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

// Pages statiques publiques
Route::get('/about',   [PageController::class, 'about'])->name('about');
Route::get('/help',    [PageController::class, 'help'])->name('help');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'sendContact'])->name('contact.send')->middleware('throttle:5,1');

// Routes Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    
    // CRUD Users
    Route::post('/users/{id}/restore', [AdminUserController::class, 'restore'])->name('users.restore');
    Route::resource('users', AdminUserController::class);
    
    // CRUD Categories
    Route::post('/categories/reorder', [AdminCategoryController::class, 'reorder'])->name('categories.reorder');
    Route::resource('categories', AdminCategoryController::class);
    
    // Validation Cours
    Route::get('/courses', [AdminCourseReviewController::class, 'index'])->name('courses.index');
    Route::get('/courses/history', [AdminCourseReviewController::class, 'history'])->name('courses.history');
    Route::get('/courses/{course}/review', [AdminCourseReviewController::class, 'review'])->name('courses.review');
    Route::post('/courses/{course}/approve', [AdminCourseReviewController::class, 'approve'])->name('courses.approve');
    Route::post('/courses/{course}/reject', [AdminCourseReviewController::class, 'reject'])->name('courses.reject');
    Route::get('/courses/{course}/modules/{module}/lessons/{lesson}', [AdminCourseReviewController::class, 'lesson'])->name('courses.modules.lessons.show');
});

// Routes Teacher
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', [TeacherDashboard::class, 'index'])->name('dashboard');
    
    // CRUD Courses
    Route::get('/courses/{course}/preview', [TeacherCourseController::class, 'preview'])->name('courses.preview');
    Route::get('/courses/{course}/completion', [TeacherCourseController::class, 'completion'])->name('courses.completion');
    Route::post('/courses/{course}/submit', [TeacherCourseController::class, 'submitForReview'])->name('courses.submit');
    Route::post('/courses/{course}/duplicate', [TeacherCourseController::class, 'duplicate'])->name('courses.duplicate');
    Route::resource('courses', TeacherCourseController::class);
    
    // CRUD Modules
    Route::post('/courses/{course}/modules/reorder', [TeacherModuleController::class, 'reorder'])->name('courses.modules.reorder');
    Route::post('/courses/{course}/modules', [TeacherModuleController::class, 'store'])->name('courses.modules.store');
    Route::put('/courses/{course}/modules/{module}', [TeacherModuleController::class, 'update'])->name('courses.modules.update');
    Route::delete('/courses/{course}/modules/{module}', [TeacherModuleController::class, 'destroy'])->name('courses.modules.destroy');
    
    // CRUD Lessons
    Route::post('/courses/{course}/modules/{module}/lessons/reorder', [TeacherLessonController::class, 'reorder'])->name('courses.modules.lessons.reorder');
    Route::get('/courses/{course}/modules/{module}/lessons/{lesson}', [TeacherLessonController::class, 'show'])->name('courses.modules.lessons.show');
    Route::post('/courses/{course}/modules/{module}/lessons', [TeacherLessonController::class, 'store'])->name('courses.modules.lessons.store');
    Route::put('/courses/{course}/modules/{module}/lessons/{lesson}', [TeacherLessonController::class, 'update'])->name('courses.modules.lessons.update');
    Route::delete('/courses/{course}/modules/{module}/lessons/{lesson}', [TeacherLessonController::class, 'destroy'])->name('courses.modules.lessons.destroy');
    
    // Statistiques
    Route::get('/statistics', [TeacherStatisticsController::class, 'index'])->name('statistics.index');
    Route::get('/statistics/courses/{course}', [TeacherStatisticsController::class, 'show'])->name('statistics.show');
    
    // Quiz Management
    Route::get('/courses/{course}/modules', [TeacherQuizController::class, 'getModules'])->name('courses.modules');
    Route::resource('quizzes', TeacherQuizController::class);
    Route::post('/quizzes/{quiz}/questions', [TeacherQuizController::class, 'storeQuestion'])->name('quizzes.questions.store');
    Route::put('/quizzes/{quiz}/questions/{question}', [TeacherQuizController::class, 'updateQuestion'])->name('quizzes.questions.update');
    Route::delete('/quizzes/{quiz}/questions/{question}', [TeacherQuizController::class, 'destroyQuestion'])->name('quizzes.questions.destroy');
});

// Routes Student
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboard::class, 'index'])->name('dashboard');
    
    // Catalogue de cours
    Route::get('/courses', [StudentCourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/autocomplete', [StudentCourseController::class, 'autocomplete'])->name('courses.autocomplete');
    Route::get('/courses/{course}', [StudentCourseController::class, 'show'])->name('courses.show');

    
    // Inscriptions
    Route::post('/courses/{course}/enroll', [EnrollmentController::class, 'enroll'])->name('courses.enroll')->middleware('throttle:enrollment');
    Route::delete('/courses/{course}/unenroll', [EnrollmentController::class, 'unenroll'])->name('courses.unenroll');
    
    // Mes cours inscrits
    Route::get('/my-courses', [EnrollmentController::class, 'index'])->name('enrollments.index');
    Route::get('/enrollments/{course}', [EnrollmentController::class, 'show'])->name('enrollments.show');
    
    
    // Quiz
    Route::get('/quizzes/{quiz}', [StudentQuizController::class, 'show'])->name('quizzes.show');
    Route::get('/quizzes/{quiz}/start', [StudentQuizController::class, 'start'])->name('quizzes.start');
    Route::post('/quizzes/{quiz}/submit', [StudentQuizController::class, 'submit'])->name('quizzes.submit')->middleware('throttle:quiz-submit');
    Route::post('/quizzes/{quiz}/autosave', [StudentQuizController::class, 'autosave'])->name('quizzes.autosave');
    Route::get('/quizzes/{quiz}/history', [StudentQuizController::class, 'history'])->name('quizzes.history');
    Route::get('/quiz-results/{result}', [StudentQuizController::class, 'result'])->name('quizzes.result');
    // Lecture des leçons
    Route::get('/courses/{course}/modules/{module}/lessons/{lesson}', [StudentLessonController::class, 'show'])->name('lessons.show');
    Route::post('/lessons/{lesson}/complete', [StudentLessonController::class, 'complete'])->name('lessons.complete');
    Route::post('/lessons/{lesson}/progress', [StudentLessonController::class, 'updateProgress'])->name('lessons.updateProgress');
    
    // Ma progression
    Route::get('/progress', [StudentProgressController::class, 'index'])->name('progress.index');
    
    // Certificats
    Route::get('/certificates', [StudentCertificateController::class, 'index'])->name('certificates.index');
    Route::post('/certificates/generate/{course}', [StudentCertificateController::class, 'generate'])->name('certificates.generate')->middleware('throttle:certificate');
    Route::get('/certificates/{certificate}', [StudentCertificateController::class, 'show'])->name('certificates.show');
    Route::get('/certificates/{certificate}/download', [StudentCertificateController::class, 'download'])->name('certificates.download');
});

// Routes publiques de vérification de certificats
Route::get('/verify', [CertificateVerificationController::class, 'index'])->name('certificates.index.public');
Route::get('/verify/{uuid}', [CertificateVerificationController::class, 'verify'])->name('certificates.verify');
Route::post('/verify/search', [CertificateVerificationController::class, 'search'])->name('certificates.search');

// Routes Profile (tous les utilisateurs authentifiés)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notifications
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
    Route::post('/notifications/{id}/read',     [NotificationController::class, 'markRead'])->name('notifications.markRead');

    // AI Chat
    Route::post('/ai/chat', [AiChatController::class, 'chat'])->name('ai.chat')->middleware('throttle:ai-chat');
});

require __DIR__.'/auth.php';
