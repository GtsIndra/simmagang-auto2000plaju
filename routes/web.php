<?php

use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\AdminLeaveRequestController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ParticipantProfileController;
use App\Http\Controllers\ParticipantRekapController;
use App\Http\Controllers\UserController;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('attendance.index');
    }

    return view('welcome');
});

// DEBUG TIMEZONE (TEMPORARY - REMOVE AFTER VERIFICATION)
Route::get('/debug-timezone', function() {
    return response()->json([
        'config_timezone' => config('app.timezone'),
        'env_timezone' => env('APP_TIMEZONE'),
        'now()' => now()->format('Y-m-d H:i:s (e)'),
        'Carbon::now()' => \Carbon\Carbon::now()->format('Y-m-d H:i:s (e)'),
        'date()' => date('Y-m-d H:i:s'),
        'php_timezone' => date_default_timezone_get(),
        'timestamp' => now()->timestamp,
        'iso_8601' => now()->toIso8601String(),
    ]);
});

Route::get('/dashboard', function() {
    if(auth()->check() && auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('attendance.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', function (Request $request) {
        if ($request->user()->role === 'admin') {
            return app(AdminProfileController::class)->edit($request);
        }

        return app(ParticipantProfileController::class)->edit($request);
    })->name('profile.edit');

    Route::patch('/profile', function (ProfileUpdateRequest $request) {
        if ($request->user()->role === 'admin') {
            return app(AdminProfileController::class)->update($request);
        }

        return app(ParticipantProfileController::class)->update($request);
    })->name('profile.update');

    Route::delete('/profile', function (Request $request) {
        if ($request->user()->role === 'admin') {
            return app(AdminProfileController::class)->destroy($request);
        }

        return app(ParticipantProfileController::class)->destroy($request);
    })->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/admin/user-report', [AttendanceController::class, 'userReport'])
        ->name('admin.user.report');
        
    Route::get('/admin/user-report/export', [AttendanceController::class, 'exportUserExcel'])
        ->name('admin.user.report.export');
        
    Route::get('/export-pdf', [AttendanceController::class, 'exportPdf'])
        ->name('export.pdf');

    Route::get('/admin/report', [AttendanceController::class, 'report'])
        ->name('admin.report');

    Route::get('/admin/report/export-monthly', [AttendanceController::class, 'exportMonthlyExcel'])
        ->name('admin.report.export');

    // Rekap pages
    Route::get('/admin/report/daily', [AttendanceController::class, 'dailyReport'])->name('admin.report.daily');
    Route::get('/admin/report/weekly', [AttendanceController::class, 'weeklyReport'])->name('admin.report.weekly');
    Route::get('/admin/report/monthly', [AttendanceController::class, 'monthlyReport'])->name('admin.report.monthly');

    // Exports for daily and weekly
    Route::get('/admin/report/export-daily', [AttendanceController::class, 'exportDailyExcel'])->name('admin.report.export.daily');
    Route::get('/admin/report/export-weekly', [AttendanceController::class, 'exportWeeklyExcel'])->name('admin.report.export.weekly');
    Route::get('/admin/report/export-weekly-pdf', [AttendanceController::class, 'exportWeeklyPdf'])->name('admin.report.export.weekly.pdf');

    Route::get('/admin/settings', [AttendanceController::class, 'settings'])
        ->name('admin.settings');

    Route::post('/admin/settings', [AttendanceController::class, 'updateSettings'])
        ->name('admin.settings.update');

    Route::get('/admin/attendance', [AttendanceController::class, 'attendanceData'])
        ->name('admin.attendance');

    Route::post('/admin/attendance/recalculate', [AttendanceController::class, 'recalculateAttendanceStatus'])
        ->name('admin.attendance.recalculate');

    Route::get('/admin/attendance/request/{leaveRequest}', [AdminLeaveRequestController::class, 'show'])
        ->name('admin.attendance.request.detail');

    Route::delete('/admin/attendance/request/{leaveRequest}', [AdminLeaveRequestController::class, 'destroy'])
        ->name('admin.attendance.request.destroy');

    // Admin attendance detail page (HTML view)
    Route::get('/admin/attendance/{attendance}', function (App\Models\Attendance $attendance) {
        if(auth()->user()->role != 'admin') {
            abort(403);
        }
        $attendance->load(['user', 'updatedBy']);
        return view('admin.attendance-show', compact('attendance'));
    })->name('admin.attendance.detail');

    // JSON endpoint for attendance detail (used by AJAX)
    Route::get('/admin/attendance/{attendance}/json', [AttendanceController::class, 'showAttendanceDetail'])
        ->name('admin.attendance.json');

    Route::put('/admin/attendance/{attendance}', [AttendanceController::class, 'updateAttendance'])
        ->name('admin.attendance.update');

    Route::delete('/admin/attendance/{attendance}', [AttendanceController::class, 'destroyAttendance'])
        ->name('admin.attendance.destroy');

    Route::get('/admin/users', [UserController::class, 'userData'])
        ->name('admin.users');

    Route::get('/admin/users/create', [UserController::class, 'createUser'])
        ->name('admin.users.create');

    Route::post('/admin/users', [UserController::class, 'storeUser'])
        ->name('admin.users.store');

    Route::get('/admin/users/{user}/edit', [UserController::class, 'editUser'])
        ->name('admin.users.edit');

    Route::get('/admin/users/{user}', [UserController::class, 'showUser'])
        ->name('admin.users.show');

    Route::put('/admin/users/{user}', [UserController::class, 'updateUser'])
        ->name('admin.users.update');

    Route::delete('/admin/users/{user}', [UserController::class, 'deleteUser'])
        ->name('admin.users.destroy');

    Route::get('/admin', [AttendanceController::class, 'admin'])
        ->name('admin.dashboard');

    // Kalender Libur (Admin)
    Route::get('/admin/holidays', [App\Http\Controllers\HolidayController::class, 'index'])->name('admin.holidays.index');
    Route::get('/admin/holidays/create', [App\Http\Controllers\HolidayController::class, 'create'])->name('admin.holidays.create');
    Route::post('/admin/holidays', [App\Http\Controllers\HolidayController::class, 'store'])->name('admin.holidays.store');
    Route::get('/admin/holidays/{holiday}/edit', [App\Http\Controllers\HolidayController::class, 'edit'])->name('admin.holidays.edit');
    Route::put('/admin/holidays/{holiday}', [App\Http\Controllers\HolidayController::class, 'update'])->name('admin.holidays.update');
    Route::delete('/admin/holidays/{holiday}', [App\Http\Controllers\HolidayController::class, 'destroy'])->name('admin.holidays.destroy');

    Route::get('/attendance', [AttendanceController::class, 'index'])
        ->name('attendance.index');

    Route::get('/attendance/form', [AttendanceController::class, 'form'])
        ->name('attendance.form');

    Route::get('/attendance/leave', [AttendanceController::class, 'leave'])
        ->name('attendance.leave');

    Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])
        ->name('attendance.checkIn');
    
    Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut'])
        ->name('attendance.checkOut');

    Route::post('/attendance/request', [AttendanceController::class, 'submitLeaveRequest'])
        ->name('attendance.request');

    // Riwayat Absensi (user)
    Route::get('/history/attendance', [AttendanceController::class, 'attendanceHistory'])
        ->name('history.attendance.index');
    Route::get('/history/attendance/{attendance}', [AttendanceController::class, 'attendanceHistoryShow'])
        ->name('history.attendance.show');

    // Rekap (participant)
    Route::get('/participant/rekap', [ParticipantRekapController::class, 'index'])
        ->name('participant.rekap.index');

    Route::get('/participant/rekap/daily', [ParticipantRekapController::class, 'daily'])
        ->name('participant.rekap.daily');
    Route::get('/participant/rekap/daily/export', [ParticipantRekapController::class, 'exportDaily'])
        ->name('participant.rekap.daily.export');

    Route::get('/participant/rekap/weekly', [ParticipantRekapController::class, 'weekly'])
        ->name('participant.rekap.weekly');
    Route::get('/participant/rekap/weekly/export', [ParticipantRekapController::class, 'exportWeekly'])
        ->name('participant.rekap.weekly.export');

    Route::get('/participant/rekap/monthly', [ParticipantRekapController::class, 'monthly'])
        ->name('participant.rekap.monthly');
    Route::get('/participant/rekap/monthly/export', [ParticipantRekapController::class, 'exportMonthly'])
        ->name('participant.rekap.monthly.export');

});

require __DIR__.'/auth.php';
