<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentConfirmedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Appointment $appointment,
        public bool $internal = false,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject($this->internal ? 'Tienes un turno asignado' : 'Tu turno en '.config('app.name').' fue confirmado')
            ->greeting(config('app.name'))
            ->line($this->internal
                ? 'Se te asigno un turno en agenda.'
                : 'Tu turno fue confirmado y ya figura en agenda.')
            ->line('Fecha: '.$this->appointment->starts_at->format('d/m/Y H:i'))
            ->line('Servicios: '.$this->appointment->services->pluck('service_name_snapshot')->implode(', '));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'appointment_id' => $this->appointment->id,
            'status' => $this->appointment->status->value,
            'message' => $this->internal
                ? 'Se asigno un turno a tu agenda.'
                : 'Tu turno fue confirmado.',
        ];
    }
}
