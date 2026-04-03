<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessDayException extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'business_setting_id',
        'exception_date',
        'is_closed',
        'opens_at',
        'closes_at',
        'reason',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'exception_date' => 'date',
            'is_closed' => 'boolean',
        ];
    }

    public function businessSetting(): BelongsTo
    {
        return $this->belongsTo(BusinessSetting::class);
    }
}
