<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BarberBlock extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'barber_profile_id',
        'starts_at',
        'ends_at',
        'reason',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function barberProfile(): BelongsTo
    {
        return $this->belongsTo(BarberProfile::class);
    }
}
