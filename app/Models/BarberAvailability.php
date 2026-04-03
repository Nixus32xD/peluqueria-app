<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BarberAvailability extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'barber_profile_id',
        'day_of_week',
        'starts_at',
        'ends_at',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function barberProfile(): BelongsTo
    {
        return $this->belongsTo(BarberProfile::class);
    }
}
