<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Models\PatientProfile;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AppointmentReportService
{
    public function summarizeAdmin(array $filters = []): array
    {
        return $this->summary($filters);
    }

    public function summarizeDoctor(DoctorProfile $doctorProfile, array $filters = []): array
    {
        return $this->summary($filters, $doctorProfile);
    }

    public function summarizePatient(PatientProfile $patientProfile, array $filters = []): array
    {
        return $this->summary($filters, null, $patientProfile);
    }

    public function paginateAppointments(
        array $filters = [],
        int $perPage = 12,
        ?DoctorProfile $doctorProfile = null,
        ?PatientProfile $patientProfile = null
    ): LengthAwarePaginator {
        return $this->filteredQuery($filters, $doctorProfile, $patientProfile)
            ->paginate($perPage)
            ->withQueryString();
    }

    public function recentAppointments(
        int $limit = 6,
        ?DoctorProfile $doctorProfile = null,
        ?PatientProfile $patientProfile = null
    ): Collection {
        return $this->filteredQuery([], $doctorProfile, $patientProfile)
            ->limit($limit)
            ->get();
    }

    public function doctorsForSelect(): Collection
    {
        return DoctorProfile::query()
            ->with('user')
            ->get()
            ->sortBy(fn (DoctorProfile $doctor) => $doctor->user?->name)
            ->values()
            ->map(fn (DoctorProfile $doctor) => [
                'id' => $doctor->id,
                'name' => $doctor->user?->name,
                'specialty' => $doctor->specialty,
            ]);
    }

    protected function summary(
        array $filters = [],
        ?DoctorProfile $doctorProfile = null,
        ?PatientProfile $patientProfile = null
    ): array {
        $base = $this->filteredQuery($filters, $doctorProfile, $patientProfile);

        $statusBreakdown = (clone $base)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->orderBy('status')
            ->get()
            ->map(fn ($row) => [
                'status' => is_string($row->status) ? $row->status : $row->status->value,
                'label' => is_string($row->status) ? str($row->status)->replace('_', ' ')->title()->value() : $row->status->label(),
                'total' => (int) $row->total,
            ]);

        $perDoctor = (clone $base)
            ->join('doctor_profiles', 'appointments.doctor_profile_id', '=', 'doctor_profiles.id')
            ->join('users', 'doctor_profiles.user_id', '=', 'users.id')
            ->select('doctor_profiles.id', 'users.name', 'doctor_profiles.specialty', DB::raw('count(*) as total'))
            ->groupBy('doctor_profiles.id', 'users.name', 'doctor_profiles.specialty')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($row) => [
                'id' => (int) $row->id,
                'name' => $row->name,
                'specialty' => $row->specialty,
                'total' => (int) $row->total,
            ]);

        $monthlyStats = (clone $base)
            ->select(DB::raw($this->monthExpression().' as month_key'), DB::raw('count(*) as total'))
            ->groupBy('month_key')
            ->orderBy('month_key')
            ->get()
            ->map(fn ($row) => [
                'month' => $row->month_key,
                'total' => (int) $row->total,
            ]);

        return [
            'totals' => [
                'total_appointments' => (clone $base)->count(),
                'upcoming_appointments' => (clone $base)->where('scheduled_at', '>=', now())->count(),
                'completed_appointments' => (clone $base)->where('status', 'completed')->count(),
                'pending_appointments' => (clone $base)->where('status', 'pending')->count(),
            ],
            'status_breakdown' => $statusBreakdown,
            'appointments_per_doctor' => $perDoctor,
            'monthly_stats' => $monthlyStats,
        ];
    }

    protected function filteredQuery(
        array $filters = [],
        ?DoctorProfile $doctorProfile = null,
        ?PatientProfile $patientProfile = null
    ): Builder {
        return Appointment::query()
            ->with(['doctor.user', 'patient.user'])
            ->when($doctorProfile, fn (Builder $query) => $query->where('doctor_profile_id', $doctorProfile->id))
            ->when($patientProfile, fn (Builder $query) => $query->where('patient_profile_id', $patientProfile->id))
            ->when($filters['doctor_id'] ?? null, fn (Builder $query, $doctorId) => $query->where('doctor_profile_id', $doctorId))
            ->when($filters['patient_id'] ?? null, fn (Builder $query, $patientId) => $query->where('patient_profile_id', $patientId))
            ->when($filters['status'] ?? null, fn (Builder $query, $status) => $query->where('status', $status))
            ->when($filters['from_date'] ?? null, fn (Builder $query, $date) => $query->whereDate('scheduled_at', '>=', $date))
            ->when($filters['to_date'] ?? null, fn (Builder $query, $date) => $query->whereDate('scheduled_at', '<=', $date))
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $nested) use ($search): void {
                    $nested
                        ->where('reference_code', 'like', "%{$search}%")
                        ->orWhere('reason', 'like', "%{$search}%")
                        ->orWhereHas('doctor.user', fn (Builder $doctorQuery) => $doctorQuery->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('patient.user', fn (Builder $patientQuery) => $patientQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderBy('scheduled_at');
    }

    protected function monthExpression(): string
    {
        return match (DB::connection()->getDriverName()) {
            'sqlite' => "strftime('%Y-%m', scheduled_at)",
            'pgsql' => "to_char(scheduled_at, 'YYYY-MM')",
            default => "DATE_FORMAT(scheduled_at, '%Y-%m')",
        };
    }
}
