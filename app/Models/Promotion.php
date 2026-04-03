<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'subtitle',
        'body',
        'starts_on',
        'ends_on',
        'image_url',
        'cta_label',
        'cta_url',
        'is_active',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->where(function (Builder $query): void {
                $query
                    ->whereNull('starts_on')
                    ->orWhereDate('starts_on', '<=', now()->toDateString());
            })
            ->where(function (Builder $query): void {
                $query
                    ->whereNull('ends_on')
                    ->orWhereDate('ends_on', '>=', now()->toDateString());
            });
    }
}
