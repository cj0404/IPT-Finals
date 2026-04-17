<x-mail::message>
# Appointment Confirmed

Your appointment request has been received.

- Reference: {{ $appointment->reference_code }}
- Doctor: {{ $appointment->doctor?->user?->name }}
- Specialty: {{ $appointment->doctor?->specialty }}
- Schedule: {{ optional($appointment->scheduled_at)->format('M d, Y h:i A') }}
- Reason: {{ $appointment->reason }}

<x-mail::button :url="route('appointments.portal.show', $appointment)">
View appointment
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
