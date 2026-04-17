<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Concerns\MapsAppointmentData;
use App\Http\Controllers\Controller;
use App\Services\AppointmentReportService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    use MapsAppointmentData;

    public function index(Request $request, AppointmentReportService $reportService): Response
    {
        $patientProfile = $request->user()->patientProfile;

        return Inertia::render('patient/Dashboard', [
            'summary' => $reportService->summarizePatient($patientProfile),
            'upcomingAppointments' => $patientProfile->appointments()
                ->with(['doctor.user', 'patient.user'])
                ->where('scheduled_at', '>=', now())
                ->orderBy('scheduled_at')
                ->limit(5)
                ->get()
                ->map(fn ($appointment) => $this->appointmentData($appointment)),
        ]);
    }
}
