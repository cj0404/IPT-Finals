<?php

use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DoctorController as AdminDoctorController;
use App\Http\Controllers\Admin\PatientController as AdminPatientController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\AppointmentPortalController;
use App\Http\Controllers\Doctor\AppointmentController as DoctorAppointmentController;
use App\Http\Controllers\Doctor\DashboardController as DoctorDashboardController;
use App\Http\Controllers\Doctor\ProfileController as DoctorProfileController;
use App\Http\Controllers\Doctor\ScheduleController as DoctorScheduleController;
use App\Http\Controllers\Patient\AppointmentController as PatientAppointmentController;
use App\Http\Controllers\Patient\DashboardController as PatientDashboardController;
use App\Http\Controllers\Patient\ProfileController as PatientProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::middleware('auth')->group(function () {
    Route::get('dashboard', function (Request $request) {
        $user = $request->user();

        if ($user->isAdmin()) {
            return to_route('admin.dashboard');
        }

        if ($user->isDoctor()) {
            return to_route('doctor.dashboard');
        }

        return to_route('patient.dashboard');
    })->name('dashboard');

    Route::get('appointments/{appointment}', [AppointmentPortalController::class, 'show'])
        ->name('appointments.portal.show');
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('doctors', AdminDoctorController::class)->parameters(['doctors' => 'doctorProfile']);
        Route::resource('patients', AdminPatientController::class)->parameters(['patients' => 'patientProfile']);
        Route::resource('appointments', AdminAppointmentController::class)->parameters(['appointments' => 'appointment']);

        Route::get('reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('reports/analytics', [AdminReportController::class, 'analytics'])->name('reports.analytics');
        Route::get('reports/export', [AdminReportController::class, 'export'])->name('reports.export');
    });

Route::prefix('doctor')
    ->name('doctor.')
    ->middleware(['auth', 'role:doctor'])
    ->group(function () {
        Route::get('dashboard', [DoctorDashboardController::class, 'index'])->name('dashboard');
        Route::get('profile', [DoctorProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [DoctorProfileController::class, 'update'])->name('profile.update');
        Route::resource('schedules', DoctorScheduleController::class)
            ->except(['show'])
            ->parameters(['schedules' => 'doctorSchedule']);
        Route::get('appointments', [DoctorAppointmentController::class, 'index'])->name('appointments.index');
        Route::get('appointments/{appointment}', [DoctorAppointmentController::class, 'show'])->name('appointments.show');
        Route::patch('appointments/{appointment}/status', [DoctorAppointmentController::class, 'updateStatus'])->name('appointments.status.update');
    });

Route::prefix('patient')
    ->name('patient.')
    ->middleware(['auth', 'role:patient'])
    ->group(function () {
        Route::get('dashboard', [PatientDashboardController::class, 'index'])->name('dashboard');
        Route::get('profile', [PatientProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [PatientProfileController::class, 'update'])->name('profile.update');
        Route::resource('appointments', PatientAppointmentController::class)->parameters(['appointments' => 'appointment']);
    });

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
