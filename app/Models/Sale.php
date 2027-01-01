<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Sale extends Model
{
    protected $fillable = ['kode', 'total', 'dibayar', 'waktu', 'dibatalkan_pada'];

    protected $casts = ['waktu' => 'datetime', 'dibatalkan_pada' => 'datetime'];

    /** @param array{Carbon, Carbon}|null $period */
    public function scopeDuring(Builder $query, ?array $period): void
    {
        if ($period) {
            $query->where('waktu', '>=', $period[0])->where('waktu', '<', $period[1]);
        }
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }
}
