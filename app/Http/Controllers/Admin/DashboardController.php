<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\MapsAppointmentData;
use App\Http\Controllers\Controller;
use App\Models\DoctorProfile;
use App\Models\PatientProfile;
use App\Services\AppointmentReportService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    use MapsAppointmentData;

    public function index(Request $request, AppointmentReportService $reportService): Response
    {
        $summary = $reportService->summarizeAdmin();

        return Inertia::render('admin/Dashboard', [
            'summary' => $summary,
            'recentAppointments' => $reportService
                ->recentAppointments()
                ->map(fn ($appointment) => $this->appointmentData($appointment)),
            'meta' => [
                'doctor_count' => DoctorProfile::count(),
                'patient_count' => PatientProfile::count(),
            ],
        ]);
    }
}
