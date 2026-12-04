<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CounselingController;
use App\Http\Controllers\GuidanceController;
use App\Http\Controllers\StoryController;
use Illuminate\Support\Facades\Route;

// Halaman utama: Landing Page SudutCerita (otomatis redirect ke dashboard jika sudah login)
Route::get('/', function () {
    if (auth()->check()) {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'counselor' => redirect()->route('counselor.dashboard'),
            'rayon', 'teacher', 'teacher_general' => redirect()->route('teacher.dashboard'),
            default => redirect()->route('student.dashboard'),
        };
    }

    return view('home');
})->name('home');

// Route Guest (hanya untuk user yang belum login: Login, Register Siswa, Register Guru/BK)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');

    Route::get('/register/teacher', [AuthController::class, 'showTeacherRegister'])->name('register.teacher');
    Route::post('/register/teacher', [AuthController::class, 'registerTeacher'])->name('register.teacher.process');
});

// Route Terautentikasi (wajib login; tiap fitur dibatasi oleh middleware role)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboards per Role
    Route::get('/dashboard', [AdminController::class, 'studentDashboard'])
        ->middleware('role:student')
        ->name('student.dashboard');

    Route::get('/teacher/dashboard', [AdminController::class, 'teacherDashboard'])
        ->middleware('role:rayon,teacher,teacher_general')
        ->name('teacher.dashboard');

    Route::get('/teacher/students', [GuidanceController::class, 'rayonStudents'])
        ->middleware('role:rayon')
        ->name('teacher.students');

    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile.show');
    Route::patch('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    Route::get('/counselor/dashboard', [AdminController::class, 'counselorDashboard'])
        ->middleware('role:counselor')
        ->name('counselor.dashboard');

    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
        ->middleware('role:admin')
        ->name('admin.dashboard');

    // Stories / Aduan Siswa
    Route::prefix('stories')->name('stories.')->group(function () {
        Route::get('/', [StoryController::class, 'index'])->name('index');
        Route::get('/create', [StoryController::class, 'create'])->middleware('role:student')->name('create');
        Route::post('/', [StoryController::class, 'store'])->middleware('role:student')->name('store');
        Route::get('/report/csv', [StoryController::class, 'reportCsv'])->middleware('role:counselor,admin')->name('report.csv');
        Route::get('/report/print', [StoryController::class, 'reportPrint'])->middleware('role:counselor,admin')->name('report.print');
        Route::get('/{story}', [StoryController::class, 'show'])->name('show');
        Route::post('/{story}/reply', [StoryController::class, 'reply'])->middleware('role:student,counselor')->name('reply');
        Route::patch('/{story}/assign', [StoryController::class, 'assignCounselor'])->middleware('role:counselor')->name('assign');
        Route::patch('/{story}/status', [StoryController::class, 'updateStatus'])->middleware('role:counselor')->name('status');
        Route::post('/{story}/follow-ups', [StoryController::class, 'addFollowUp'])->middleware('role:counselor')->name('follow-ups.store');
    });

    // Follow-Ups (Tindak Lanjut Aduan)
    Route::prefix('follow-ups')->name('follow-ups.')->middleware('role:counselor,admin')->group(function () {
        Route::get('/', [GuidanceController::class, 'followUpHistory'])->name('index');
        Route::get('/report/print', [GuidanceController::class, 'reportFollowUpPrint'])->name('report.print');
        Route::patch('/{followUp}/complete', [StoryController::class, 'completeFollowUp'])->middleware('role:counselor')->name('complete');
    });

    // Counseling Schedules (Jadwal Konseling)
    Route::prefix('counseling')->name('counseling.')->group(function () {
        Route::get('/', [CounselingController::class, 'index'])->name('index');
        Route::get('/calendar-slots', [CounselingController::class, 'calendarSlots'])->name('calendar-slots');
        Route::post('/', [CounselingController::class, 'store'])->middleware('role:student,counselor')->name('store');
        Route::patch('/{schedule}/status', [CounselingController::class, 'updateStatus'])->middleware('role:student,counselor')->name('status');
        Route::get('/report/csv', [CounselingController::class, 'reportCsv'])->middleware('role:counselor,admin')->name('report.csv');
        Route::get('/report/print', [CounselingController::class, 'reportPrint'])->middleware('role:counselor,admin')->name('report.print');
    });

    // Guidances (Bimbingan Rayon & Laporan Guru)
    Route::prefix('guidances')->name('guidances.')->middleware('role:rayon,teacher,teacher_general,counselor,admin')->group(function () {
        Route::get('/', [GuidanceController::class, 'index'])->name('index');
        Route::get('/create', [GuidanceController::class, 'create'])->middleware('role:rayon,teacher,teacher_general')->name('create');
        Route::post('/', [GuidanceController::class, 'store'])->middleware('role:rayon,teacher,teacher_general')->name('store');
        Route::patch('/{guidance}', [GuidanceController::class, 'update'])->middleware('role:counselor')->name('update');
    });

    // Admin Management Routes
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/recap', [AdminController::class, 'recap'])->name('recap.index');
        Route::get('/approvals', [AdminController::class, 'approvals'])->name('approvals.index');
        Route::patch('/approvals/{user}/approve', [AdminController::class, 'approveUser'])->name('approvals.approve');
        Route::patch('/approvals/{user}/reject', [AdminController::class, 'rejectUser'])->name('approvals.reject');

        Route::get('/students', [AdminController::class, 'students'])->name('students.index');
        Route::get('/teachers', [AdminController::class, 'teachers'])->name('teachers.index');
        Route::get('/counselors', [AdminController::class, 'counselors'])->name('counselors.index');
        Route::patch('/counselors/{counselor}/toggle', [AdminController::class, 'toggleCounselorAvailability'])->name('counselors.toggle');

        Route::get('/master', [AdminController::class, 'masterData'])->name('master.index');
        Route::post('/rayons', [AdminController::class, 'storeRayon'])->name('rayons.store');
        Route::delete('/rayons/{rayon}', [AdminController::class, 'deleteRayon'])->name('rayons.destroy');
        Route::post('/majors', [AdminController::class, 'storeMajor'])->name('majors.store');
        Route::post('/tokens', [AdminController::class, 'storeToken'])->name('tokens.store');
        Route::patch('/tokens/{token}/toggle', [AdminController::class, 'toggleToken'])->name('tokens.toggle');
    });
});
