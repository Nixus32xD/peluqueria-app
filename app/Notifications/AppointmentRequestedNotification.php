<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentRequestedNotification extends Notification implements ShouldQueue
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
            ->subject($this->internal ? 'Nuevo turno pendiente en '.config('app.name') : 'Recibimos tu solicitud de turno')
            ->greeting(config('app.name'))
            ->line($this->internal
                ? 'Se registro un turno pendiente que requiere revision.'
                : 'Tu solicitud de turno fue registrada correctamente.')
            ->line('Fecha: '.$this->appointment->starts_at->format('d/m/Y H:i'))
            ->line('Estado actual: '.$this->appointment->status->label());
    }

    public function toArray(object $notifiable): array
    {
        return [
            'appointment_id' => $this->appointment->id,
            'status' => $this->appointment->status->value,
            'message' => $this->internal
                ? 'Hay un turno pendiente para revisar.'
                : 'Tu solicitud de turno fue registrada.',
        ];
    }
}
