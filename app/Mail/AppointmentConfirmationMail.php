<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppointmentConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Appointment $appointment) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Appointment confirmation: '.$this->appointment->reference_code,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.appointments.confirmation',
            with: [
                'appointment' => $this->appointment->loadMissing('doctor.user', 'patient.user'),
            ],
        );
    }
}
