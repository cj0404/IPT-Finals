<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MapsAppointmentData;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AppointmentPortalController extends Controller
{
    use MapsAppointmentData;

    public function show(Request $request, Appointment $appointment): Response
    {
        $this->authorize('view', $appointment);

        return Inertia::render('appointments/Show', [
            'appointment' => $this->appointmentData($appointment, true),
            'can' => [
                'manage_status' => $request->user()->can('manageStatus', $appointment),
                'edit' => $request->user()->can('update', $appointment),
                'delete' => $request->user()->can('delete', $appointment),
            ],
            'back_url' => $this->backUrl($request->user()),
            'role' => $request->user()->role->value,
        ]);
    }

    protected function backUrl(User $user): string
    {
        if ($user->isAdmin()) {
            return route('admin.appointments.index');
        }

        if ($user->isDoctor()) {
            return route('doctor.appointments.index');
        }

        return route('patient.appointments.index');
    }
}
