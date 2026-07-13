<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PPDBController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ppdb', [PPDBController::class, 'index'])->name('ppdb.index');
Route::post('/ppdb', [PPDBController::class, 'store'])->name('ppdb.store');

Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->hasRole('Admin')) {
        return view('dashboard.admin');
    } elseif ($user->hasRole('Guru')) {
        return view('dashboard.teacher');
    } elseif ($user->hasRole('Siswa')) {
        return view('dashboard.student');
    } elseif ($user->hasRole('OrangTua')) {
        return view('dashboard.parent');
    }
    return view('dashboard'); // fallback
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('teachers', TeacherController::class);
    Route::get('students/export', [StudentController::class, 'export'])->name('students.export');
    Route::resource('students', StudentController::class);

    // New modules
    Route::get('admin/ppdb', [\App\Http\Controllers\AdminPPDBController::class, 'index'])->name('admin.ppdb.index');
    Route::patch('admin/ppdb/{registration}', [\App\Http\Controllers\AdminPPDBController::class, 'update'])->name('admin.ppdb.update');
    
    Route::resource('school_classes', \App\Http\Controllers\SchoolClassController::class);
    Route::resource('subjects', \App\Http\Controllers\SubjectController::class);
    
    Route::get('students/create', [\App\Http\Controllers\AdminPPDBController::class, 'createStudent'])->name('students.create');
    Route::post('students', [\App\Http\Controllers\AdminPPDBController::class, 'storeStudent'])->name('students.store');
    
    // Setting
    Route::get('settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [\App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');
});

// Teacher Portal Routes
Route::middleware(['auth', 'role:Admin|Guru'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('dashboard', [\App\Http\Controllers\TeacherPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('profile', [\App\Http\Controllers\TeacherPortalController::class, 'profile'])->name('profile');
    
    // Manajemen Kelas
    Route::get('schedule', [\App\Http\Controllers\TeacherPortalController::class, 'schedule'])->name('schedule');
    Route::get('attendance', [\App\Http\Controllers\TeacherPortalController::class, 'attendance'])->name('attendance');
    Route::post('attendance', [\App\Http\Controllers\TeacherPortalController::class, 'storeAttendance'])->name('attendance.store');
    Route::get('grades', [\App\Http\Controllers\TeacherPortalController::class, 'grades'])->name('grades');
    Route::post('grades', [\App\Http\Controllers\TeacherPortalController::class, 'storeGrades'])->name('grades.store');
    
    // E-Learning
    Route::resource('materials', \App\Http\Controllers\LearningMaterialController::class);
    Route::resource('assignments', \App\Http\Controllers\AssignmentController::class);
    Route::get('submissions', [\App\Http\Controllers\TeacherPortalController::class, 'submissions'])->name('submissions');
    Route::post('submissions/{submission}/grade', [\App\Http\Controllers\TeacherPortalController::class, 'gradeSubmission'])->name('submissions.grade');
    
    // Komunikasi
    Route::get('announcements', [\App\Http\Controllers\TeacherPortalController::class, 'announcements'])->name('announcements');
    Route::post('announcements', [\App\Http\Controllers\TeacherPortalController::class, 'storeAnnouncement'])->name('announcements.store');
    Route::delete('announcements/{announcement}', [\App\Http\Controllers\TeacherPortalController::class, 'deleteAnnouncement'])->name('announcements.destroy');
    Route::get('discussions', [\App\Http\Controllers\TeacherPortalController::class, 'discussions'])->name('discussions');
    Route::post('discussions', [\App\Http\Controllers\TeacherPortalController::class, 'storeDiscussion'])->name('discussions.store');

    // Laporan
    Route::get('reports/grades', [\App\Http\Controllers\TeacherPortalController::class, 'reportGrades'])->name('reports.grades');
    Route::get('reports/attendance', [\App\Http\Controllers\TeacherPortalController::class, 'reportAttendance'])->name('reports.attendance');

    Route::get('password', [\App\Http\Controllers\TeacherPortalController::class, 'password'])->name('password');
    Route::post('password', [\App\Http\Controllers\TeacherPortalController::class, 'updatePassword'])->name('password.update');
});

// Student Portal Routes
Route::middleware(['auth', 'role:Admin|Siswa'])->prefix('student')->name('student.')->group(function () {
    Route::get('dashboard', [\App\Http\Controllers\StudentPortalController::class, 'dashboard'])->name('dashboard');
    
    // Utama
    Route::get('profile', [\App\Http\Controllers\StudentPortalController::class, 'profile'])->name('profile');
    Route::get('announcements', [\App\Http\Controllers\StudentPortalController::class, 'announcements'])->name('announcements');
    
    // Akademik
    Route::get('schedule', [\App\Http\Controllers\StudentPortalController::class, 'schedule'])->name('schedule');
    Route::get('attendance', [\App\Http\Controllers\StudentPortalController::class, 'attendance'])->name('attendance');
    Route::get('grades', [\App\Http\Controllers\StudentPortalController::class, 'grades'])->name('grades');
    
    // E-Learning
    Route::get('materials', [\App\Http\Controllers\StudentPortalController::class, 'materials'])->name('materials');
    Route::get('assignments', [\App\Http\Controllers\StudentPortalController::class, 'assignments'])->name('assignments');
    Route::get('assignments/{assignment}/submit', [\App\Http\Controllers\StudentPortalController::class, 'submitAssignment'])->name('assignments.submit');
    Route::post('assignments/{assignment}/submit', [\App\Http\Controllers\StudentPortalController::class, 'storeSubmission'])->name('assignments.store_submission');
    Route::get('calendar', [\App\Http\Controllers\StudentPortalController::class, 'calendar'])->name('calendar');
    
    // Administrasi
    Route::get('billing', [\App\Http\Controllers\StudentPortalController::class, 'billing'])->name('billing');
    Route::get('payments', [\App\Http\Controllers\StudentPortalController::class, 'payments'])->name('payments');
    
    Route::get('password', [\App\Http\Controllers\StudentPortalController::class, 'password'])->name('password');
    Route::post('password', [\App\Http\Controllers\StudentPortalController::class, 'updatePassword'])->name('password.update');
});

require __DIR__.'/auth.php';
