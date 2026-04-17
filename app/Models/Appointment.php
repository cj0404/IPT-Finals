<?php

namespace App\Models;

use App\Enums\AppointmentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Appointment extends Model
{
    /** @use HasFactory<\Database\Factories\AppointmentFactory> */
    use HasFactory;

    protected $fillable = [
        'doctor_profile_id',
        'patient_profile_id',
        'reference_code',
        'scheduled_at',
        'duration_minutes',
        'status',
        'reason',
        'notes',
        'internal_notes',
        'status_notes',
        'confirmed_at',
        'completed_at',
        'cancelled_at',
        'rescheduled_at',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $appointment): void {
            if (! $appointment->reference_code) {
                $appointment->reference_code = (string) Str::ulid();
            }
        });
    }

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'rescheduled_at' => 'datetime',
            'status' => AppointmentStatus::class,
        ];
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(DoctorProfile::class, 'doctor_profile_id');
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(PatientProfile::class, 'patient_profile_id');
    }

    public function getRouteKeyName(): string
    {
        return 'reference_code';
    }
}
