<?php

namespace App\Notifications;

use App\Models\Promotion;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PromotionPublishedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Promotion $promotion,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject('Nueva promocion en '.config('app.name'))
            ->greeting(config('app.name'))
            ->line($this->promotion->title)
            ->line($this->promotion->body ?? '')
            ->action($this->promotion->cta_label ?: 'Ver mas', url($this->promotion->cta_url ?: '/'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'promotion_id' => $this->promotion->id,
            'message' => $this->promotion->title,
        ];
    }
}
