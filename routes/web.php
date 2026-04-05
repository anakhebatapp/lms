<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Public class browsing routes
Route::get('/classes', [\App\Http\Controllers\PublicController::class, 'index'])->name('public.classes.index');
Route::get('/classes/{id}/preview', [\App\Http\Controllers\PublicController::class, 'show'])->name('public.classes.show');
Route::post('/classes/{id}/enroll', [\App\Http\Controllers\PublicController::class, 'enroll'])->middleware('auth')->name('public.classes.enroll');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/leaderboard', [HomeController::class, 'leaderboard'])->name('leaderboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dosen Management
    Route::get('/dosen', [\App\Http\Controllers\AdminController::class, 'indexDosen'])->name('dosen.index');
    Route::get('/dosen/create', [\App\Http\Controllers\AdminController::class, 'createDosen'])->name('dosen.create');
    Route::post('/dosen', [\App\Http\Controllers\AdminController::class, 'storeDosen'])->name('dosen.store');
    Route::get('/dosen/{id}/edit', [\App\Http\Controllers\AdminController::class, 'editDosen'])->name('dosen.edit');
    Route::put('/dosen/{id}', [\App\Http\Controllers\AdminController::class, 'updateDosen'])->name('dosen.update');
    Route::delete('/dosen/{id}', [\App\Http\Controllers\AdminController::class, 'destroyDosen'])->name('dosen.destroy');
    
    // Class Management
    Route::get('/classes', [\App\Http\Controllers\AdminController::class, 'indexClasses'])->name('classes.index');
    Route::get('/classes/{id}/edit', [\App\Http\Controllers\AdminController::class, 'editClass'])->name('classes.edit');
    Route::put('/classes/{id}', [\App\Http\Controllers\AdminController::class, 'updateClass'])->name('classes.update');
    Route::delete('/classes/{id}', [\App\Http\Controllers\AdminController::class, 'destroyClass'])->name('classes.destroy');
    
    // Student Management
    Route::get('/students', [\App\Http\Controllers\AdminController::class, 'indexStudents'])->name('students.index');
    Route::get('/students/create', [\App\Http\Controllers\AdminController::class, 'createStudent'])->name('students.create');
    Route::post('/students', [\App\Http\Controllers\AdminController::class, 'storeStudent'])->name('students.store');
    Route::get('/students/{id}/edit', [\App\Http\Controllers\AdminController::class, 'editStudent'])->name('students.edit');
    Route::put('/students/{id}', [\App\Http\Controllers\AdminController::class, 'updateStudent'])->name('students.update');
    Route::delete('/students/{id}', [\App\Http\Controllers\AdminController::class, 'destroyStudent'])->name('students.destroy');
    Route::get('/students/{id}', [\App\Http\Controllers\AdminController::class, 'detailStudent'])->name('students.detail');
    
    // Student Import & Template
    Route::get('/students-import/template', [\App\Http\Controllers\AdminController::class, 'downloadStudentTemplate'])->name('students.template');
    Route::post('/students/import', [\App\Http\Controllers\AdminController::class, 'importStudents'])->name('students.import');

    // Article Management (Berita & Pengumuman)
    Route::get('/articles', [\App\Http\Controllers\AdminController::class, 'indexArticles'])->name('articles.index');
    Route::get('/articles/create', [\App\Http\Controllers\AdminController::class, 'createArticle'])->name('articles.create');
    Route::post('/articles', [\App\Http\Controllers\AdminController::class, 'storeArticle'])->name('articles.store');
    Route::get('/articles/{id}/edit', [\App\Http\Controllers\AdminController::class, 'editArticle'])->name('articles.edit');
    Route::put('/articles/{id}', [\App\Http\Controllers\AdminController::class, 'updateArticle'])->name('articles.update');
    Route::delete('/articles/{id}', [\App\Http\Controllers\AdminController::class, 'destroyArticle'])->name('articles.destroy');

    // Documentation Management (Galeri)
    Route::get('/documentations', [\App\Http\Controllers\AdminController::class, 'indexDocumentations'])->name('documentations.index');
    Route::post('/documentations', [\App\Http\Controllers\AdminController::class, 'storeDocumentation'])->name('documentations.store');
    Route::delete('/documentations/{id}', [\App\Http\Controllers\AdminController::class, 'destroyDocumentation'])->name('documentations.destroy');
});

// Dosen Routes
Route::middleware(['auth', 'role:dosen'])->prefix('dosen')->name('dosen.')->group(function () {
    Route::get('/classes/create', function () {
        return view('dosen.classes.create');
    })->name('classes.create');
    Route::post('/classes', [\App\Http\Controllers\DosenController::class, 'storeClass'])->name('classes.store');
    Route::put('/classes/{id}', [\App\Http\Controllers\DosenController::class, 'updateClass'])->name('classes.update');
    Route::put('/classes/{id}/certificate-settings', [\App\Http\Controllers\DosenController::class, 'updateCertificateSettings'])->name('classes.certificate.update');
    Route::get('/classes/{id}/certificate-settings', function ($id) {
        return redirect()->route('dosen.classes.materials', $id);
    });
    Route::delete('/classes/{id}', [\App\Http\Controllers\DosenController::class, 'destroyClass'])->name('classes.destroy');
    Route::get('/classes/{id}/students', [\App\Http\Controllers\DosenController::class, 'manageStudents'])->name('classes.students');
    Route::post('/classes/{id}/students', [\App\Http\Controllers\DosenController::class, 'addStudent'])->name('classes.students.add');
    Route::delete('/classes/{id}/students/{studentId}', [\App\Http\Controllers\DosenController::class, 'removeStudent'])->name('classes.students.remove');
    Route::get('/students/search', [\App\Http\Controllers\DosenController::class, 'searchStudents'])->name('students.search');
    
    // Enrollment Approval
    Route::get('/classes/{id}/enrollment-requests', [\App\Http\Controllers\DosenController::class, 'showEnrollmentRequests'])->name('classes.enrollment-requests');
    Route::post('/classes/{classId}/students/{studentId}/approve', [\App\Http\Controllers\DosenController::class, 'approveEnrollment'])->name('classes.students.approve');
    Route::post('/classes/{classId}/students/{studentId}/reject', [\App\Http\Controllers\DosenController::class, 'rejectEnrollment'])->name('classes.students.reject');
    
    // Student Recap
    Route::get('/students/recap', [\App\Http\Controllers\DosenController::class, 'recapStudents'])->name('students.recap');
    Route::get('/students/recap/export', [\App\Http\Controllers\DosenController::class, 'exportRecapStudents'])->name('students.recap.export');
    
    Route::get('/classes/{id}/materials', [\App\Http\Controllers\DosenController::class, 'showMaterials'])->name('classes.materials');
    Route::get('/classes/{id}/grades', [\App\Http\Controllers\DosenController::class, 'classGrades'])->name('classes.grades');
    Route::get('/classes/{id}/student/{studentId}', [\App\Http\Controllers\DosenController::class, 'studentDetail'])->name('classes.student.detail');

    // Chapter management
    Route::post('/chapters', [\App\Http\Controllers\ChapterController::class, 'store'])->name('chapters.store');
    Route::put('/chapters/{id}', [\App\Http\Controllers\ChapterController::class, 'update'])->name('chapters.update');
    Route::delete('/chapters/{id}', [\App\Http\Controllers\ChapterController::class, 'destroy'])->name('chapters.destroy');

    // Material management
    Route::post('/materials', [\App\Http\Controllers\DosenController::class, 'storeMaterial'])->name('materials.store');
    Route::put('/materials/{id}', [\App\Http\Controllers\DosenController::class, 'updateMaterial'])->name('materials.update');
    Route::delete('/materials/{id}', [\App\Http\Controllers\DosenController::class, 'deleteMaterial'])->name('materials.destroy');
    Route::get('/quizzes/{id}/preview', [\App\Http\Controllers\DosenController::class, 'previewQuiz'])->name('quizzes.preview');
    Route::post('/quizzes', [\App\Http\Controllers\DosenController::class, 'storeQuiz'])->name('quizzes.store');
    Route::delete('/quizzes/{id}', [\App\Http\Controllers\DosenController::class, 'destroyQuiz'])->name('quizzes.destroy');
    Route::get('/quizzes/{id}/questions', [\App\Http\Controllers\QuestionController::class, 'manage'])->name('questions.manage');
    Route::post('/questions', [\App\Http\Controllers\QuestionController::class, 'store'])->name('questions.store');
    Route::put('/questions/{id}', [\App\Http\Controllers\QuestionController::class, 'update'])->name('questions.update');
    Route::delete('/questions/{id}', [\App\Http\Controllers\QuestionController::class, 'destroy'])->name('questions.destroy');
    Route::get('/classes/{id}/preview', [\App\Http\Controllers\DosenController::class, 'previewClass'])->name('classes.preview');
    Route::get('/classes/{id}/preview/chapters/{chapterId}', [\App\Http\Controllers\DosenController::class, 'previewChapter'])->name('classes.preview.chapter');
    Route::get('/classes/{id}/preview/chapters/{chapterId}/materials/{materialId}', [\App\Http\Controllers\DosenController::class, 'previewMaterial'])->name('classes.preview.material');

    // Certificate Settings
    Route::get('/certificate-settings', [\App\Http\Controllers\CertificateSettingController::class, 'edit'])->name('certificate-settings.edit');
    Route::post('/certificate-settings', [\App\Http\Controllers\CertificateSettingController::class, 'update'])->name('certificate-settings.update');
    Route::get('/certificate-settings/preview', [\App\Http\Controllers\CertificateSettingController::class, 'preview'])->name('certificate-settings.preview');

    // Banners
    Route::resource('banners', \App\Http\Controllers\BannerController::class);

    // Dosen Preview Dashboard (Student View)
    Route::get('/preview-dashboard', [App\Http\Controllers\HomeController::class, 'dosenPreviewDashboard'])->name('preview.dashboard');
});

// Shared Learning Routes (Mahasiswa + Dosen Preview)
Route::middleware(['auth'])->group(function () {
    Route::get('/chapters/{id}', [\App\Http\Controllers\MahasiswaController::class, 'showChapter'])->name('chapters.show');
    Route::get('/chapters/{chapterId}/materials/{materialId}', [\App\Http\Controllers\MahasiswaController::class, 'showMaterial'])->name('materials.show');
    Route::post('/materials/{id}/respond', [\App\Http\Controllers\MahasiswaController::class, 'storeResponse'])->name('materials.respond');
    
    Route::get('/quizzes/{id}/take', [\App\Http\Controllers\MahasiswaController::class, 'showQuiz'])->name('quizzes.take');
    Route::post('/quizzes/{id}/submit', [\App\Http\Controllers\MahasiswaController::class, 'submitQuiz'])->name('quizzes.submit');
    Route::get('/quizzes/{id}/result', [\App\Http\Controllers\MahasiswaController::class, 'showResult'])->name('quizzes.result');

    Route::get('/simulations', function () {
        return view('mahasiswa.simulations.index');
    })->name('simulations.index');
});

// Mahasiswa Routes
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/classes/{id}', [\App\Http\Controllers\MahasiswaController::class, 'showClass'])->name('mahasiswa.classes.show');

    Route::get('/quizzes', [\App\Http\Controllers\MahasiswaController::class, 'index'])->name('quizzes.index');
    Route::get('/certificates', function () {
        return view('mahasiswa.certificates.index');
    })->name('certificates.index');
    Route::post('/classes/{id}/certificate/claim', [\App\Http\Controllers\MahasiswaController::class, 'claimCertificate'])->name('certificates.claim');
    Route::get('/certificates/{id}/download', [\App\Http\Controllers\MahasiswaController::class, 'downloadCertificate'])->name('certificates.download');

    // Global Certificate
    Route::post('/certificate/global/claim', [\App\Http\Controllers\MahasiswaController::class, 'claimGlobalCertificate'])->name('certificates.global.claim');
    Route::get('/certificate/global/{id}/download', [\App\Http\Controllers\MahasiswaController::class, 'downloadGlobalCertificate'])->name('certificates.global.download');
});

require __DIR__ . '/auth.php';
