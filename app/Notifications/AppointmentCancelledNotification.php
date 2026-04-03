<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentCancelledNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Appointment $appointment,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject('Turno cancelado en '.config('app.name'))
            ->greeting(config('app.name'))
            ->line('El turno fue cancelado.')
            ->line('Fecha original: '.$this->appointment->starts_at->format('d/m/Y H:i'))
            ->line('Motivo: '.($this->appointment->cancellation_reason ?: 'Sin detalle.'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'appointment_id' => $this->appointment->id,
            'status' => $this->appointment->status->value,
            'message' => 'El turno fue cancelado.',
        ];
    }
}
