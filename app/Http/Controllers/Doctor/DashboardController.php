<?php

namespace App\Http\Controllers\Doctor;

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
        $doctorProfile = $request->user()->doctorProfile;

        return Inertia::render('doctor/Dashboard', [
            'summary' => $reportService->summarizeDoctor($doctorProfile),
            'todayAppointments' => $doctorProfile->appointments()
                ->with(['doctor.user', 'patient.user'])
                ->whereDate('scheduled_at', now()->toDateString())
                ->orderBy('scheduled_at')
                ->get()
                ->map(fn ($appointment) => $this->appointmentData($appointment)),
        ]);
    }
}
