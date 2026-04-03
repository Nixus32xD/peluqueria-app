<?php

namespace App\Models;

use App\Enums\AppointmentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Appointment extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'customer_id',
        'requested_barber_id',
        'barber_id',
        'status',
        'starts_at',
        'ends_at',
        'total_duration_minutes',
        'total_price',
        'customer_name_snapshot',
        'customer_email_snapshot',
        'customer_phone_snapshot',
        'notes',
        'internal_notes',
        'assigned_by',
        'assigned_at',
        'confirmed_at',
        'cancelled_at',
        'completed_at',
        'cancellation_reason',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => AppointmentStatus::class,
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'total_duration_minutes' => 'integer',
            'total_price' => 'decimal:2',
            'assigned_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function requestedBarber(): BelongsTo
    {
        return $this->belongsTo(BarberProfile::class, 'requested_barber_id');
    }

    public function barber(): BelongsTo
    {
        return $this->belongsTo(BarberProfile::class, 'barber_id');
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function services(): HasMany
    {
        return $this->hasMany(AppointmentService::class);
    }

    public function statusHistory(): HasMany
    {
        return $this->hasMany(AppointmentStatusHistory::class);
    }

    public function isPending(): bool
    {
        return $this->status === AppointmentStatus::Pending;
    }
}
