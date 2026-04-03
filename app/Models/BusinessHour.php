<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessHour extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'business_setting_id',
        'day_of_week',
        'opens_at',
        'closes_at',
        'is_active',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function businessSetting(): BelongsTo
    {
        return $this->belongsTo(BusinessSetting::class);
    }
}
