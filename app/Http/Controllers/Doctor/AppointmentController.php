<?php

namespace App\Http\Controllers\Doctor;

use App\Enums\AppointmentStatus;
use App\Http\Controllers\Concerns\InteractsWithAppointmentStatus;
use App\Http\Controllers\Concerns\MapsAppointmentData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Doctor\UpdateAppointmentStatusRequest;
use App\Models\Appointment;
use App\Services\AppointmentReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AppointmentController extends Controller
{
    use InteractsWithAppointmentStatus;
    use MapsAppointmentData;

    public function index(Request $request, AppointmentReportService $reportService): Response|JsonResponse
    {
        $doctorProfile = $request->user()->doctorProfile;
        $filters = $request->only(['search', 'status', 'from_date', 'to_date']);
        $appointments = $reportService->paginateAppointments($filters, 12, $doctorProfile);

        if ($request->wantsJson()) {
            return response()->json($appointments->through(fn ($appointment) => $this->appointmentData($appointment)));
        }

        return Inertia::render('doctor/Appointments/Index', [
            'filters' => $filters,
            'appointments' => $appointments->through(fn ($appointment) => $this->appointmentData($appointment)),
            'statusOptions' => collect(AppointmentStatus::cases())->map(fn (AppointmentStatus $status) => [
                'value' => $status->value,
                'label' => $status->label(),
            ]),
        ]);
    }

    public function show(Appointment $appointment): RedirectResponse
    {
        $this->authorize('view', $appointment);

        return to_route('appointments.portal.show', $appointment);
    }

    public function updateStatus(UpdateAppointmentStatusRequest $request, Appointment $appointment): JsonResponse|RedirectResponse
    {
        $this->authorize('manageStatus', $appointment);

        $appointment->update($this->applyStatusMetadata($request->validated(), $appointment));
        $appointment->refresh();

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Appointment updated successfully.',
                'appointment' => $this->appointmentData($appointment),
            ]);
        }

        return back()->with('success', 'Appointment updated successfully.');
    }
}
