<?php

namespace App\Enums;

enum AppointmentStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Cancelled = 'cancelled';
    case Completed = 'completed';
    case Rejected = 'rejected';
    case NoShow = 'no_show';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pendiente',
            self::Confirmed => 'Confirmado',
            self::Cancelled => 'Cancelado',
            self::Completed => 'Completado',
            self::Rejected => 'Rechazado',
            self::NoShow => 'No asistio',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this, [
            self::Cancelled,
            self::Completed,
            self::Rejected,
            self::NoShow,
        ], true);
    }

    /**
     * @return list<string>
     */
    public static function reservableStatuses(): array
    {
        return [
            self::Pending->value,
            self::Confirmed->value,
        ];
    }
}
