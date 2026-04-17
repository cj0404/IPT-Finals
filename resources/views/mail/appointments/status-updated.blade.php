<x-mail::message>
# Appointment Status Update

Your appointment has a new status.

- Reference: {{ $appointment->reference_code }}
- Status: {{ $appointment->status->label() }}
- Schedule: {{ optional($appointment->scheduled_at)->format('M d, Y h:i A') }}
- Notes: {{ $appointment->status_notes ?: 'No additional notes were added.' }}

<x-mail::button :url="route('appointments.portal.show', $appointment)">
Open appointment
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
