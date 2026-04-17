<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointments Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; }
        h1, h2 { margin: 0 0 10px; }
        .meta { margin-bottom: 18px; }
        .stats { margin-bottom: 18px; }
        .stats td { padding: 8px 12px; border: 1px solid #cbd5e1; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; vertical-align: top; }
        th { background: #e2e8f0; text-align: left; }
        .qr svg { width: 70px; height: 70px; }
    </style>
</head>
<body>
    <h1>Clinic Appointment Report</h1>
    <div class="meta">
        <p>Generated: {{ $generatedAt->format('M d, Y h:i A') }}</p>
        <p>Filters:
            {{ $filters['status'] ?? 'All statuses' }},
            {{ $filters['from_date'] ?? 'Any start date' }} to {{ $filters['to_date'] ?? 'Any end date' }}
        </p>
    </div>

    <table class="stats">
        <tr>
            <td>Total appointments</td>
            <td>{{ $summary['totals']['total_appointments'] }}</td>
            <td>Upcoming</td>
            <td>{{ $summary['totals']['upcoming_appointments'] }}</td>
        </tr>
        <tr>
            <td>Completed</td>
            <td>{{ $summary['totals']['completed_appointments'] }}</td>
            <td>Pending</td>
            <td>{{ $summary['totals']['pending_appointments'] }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Reference</th>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Scheduled</th>
                <th>Status</th>
                <th>Reason</th>
                <th>QR</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($appointments as $appointment)
                <tr>
                    <td>{{ $appointment->reference_code }}</td>
                    <td>{{ $appointment->patient?->user?->name }}</td>
                    <td>{{ $appointment->doctor?->user?->name }}</td>
                    <td>{{ optional($appointment->scheduled_at)->format('M d, Y h:i A') }}</td>
                    <td>{{ $appointment->status->label() }}</td>
                    <td>{{ $appointment->reason }}</td>
                    <td class="qr">{!! app(\App\Services\QrCodeService::class)->svgForAppointment($appointment, 70) !!}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
