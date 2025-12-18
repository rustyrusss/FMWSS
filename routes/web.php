<?php

use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\SemesterController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeachingAssignmentController;
use App\Http\Controllers\WorkloadAdjustmentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Landing Page)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    // If user is already logged in, redirect to dashboard
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
})->name('welcome');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Notifications
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('/{notification}/read', [NotificationController::class, 'markAsRead'])->name('read');
        Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
        Route::delete('/{notification}', [NotificationController::class, 'destroy'])->name('destroy');
        Route::get('/unread-count', [NotificationController::class, 'getUnreadCount'])->name('unread-count');
    });

    // Workload Adjustments (accessible by all authenticated users)
    Route::resource('adjustments', WorkloadAdjustmentController::class)->except(['edit', 'update']);
    Route::post('/adjustments/{adjustment}/approve', [WorkloadAdjustmentController::class, 'approve'])->name('adjustments.approve');
    Route::post('/adjustments/{adjustment}/reject', [WorkloadAdjustmentController::class, 'reject'])->name('adjustments.reject');

    // Reports - My Workload (accessible by all authenticated users)
    Route::get('/reports/my-workload', [ReportController::class, 'facultyWorkload'])->name('reports.my-workload');
    
    // PDF Export - Individual Faculty Report (accessible by all - controller checks authorization)
    Route::get('/reports/faculty/{faculty}/pdf', [ReportController::class, 'exportFacultyPdf'])
        ->name('reports.faculty.pdf');

    /*
    |--------------------------------------------------------------------------
    | Admin Only Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['admin'])->group(function () {
        
        // Faculty Management
        Route::resource('faculty', FacultyController::class);

        // Subject Management
        Route::resource('subjects', SubjectController::class);

        // Section Management
        Route::resource('sections', SectionController::class);

        // Room Management
        Route::resource('rooms', RoomController::class);
        Route::get('/rooms/{room}/availability', [RoomController::class, 'availability'])->name('rooms.availability');

        // Department Management
        Route::resource('departments', DepartmentController::class);

        // Academic Year Management
        Route::resource('academic-years', AcademicYearController::class)->except(['show']);

        // Semester Management
        Route::resource('semesters', SemesterController::class)->except(['show']);
        Route::post('/semesters/{semester}/set-current', [SemesterController::class, 'setCurrent'])->name('semesters.set-current');

        // Teaching Assignments
        Route::resource('assignments', TeachingAssignmentController::class);
        Route::post('/assignments/check-conflicts', [TeachingAssignmentController::class, 'checkConflicts'])->name('assignments.check-conflicts');

        // Reports (Admin only)
        Route::get('/reports/department/{department}', [ReportController::class, 'departmentSummary'])->name('reports.department');
        Route::get('/reports/overall', [ReportController::class, 'overallSummary'])->name('reports.overall');
        
        // PDF Export - All Faculty Summary (Admin only)
        Route::get('/reports/faculty-summary/pdf', [ReportController::class, 'exportAllFacultyPdf'])
            ->name('reports.faculty-summary.pdf');
    });
});