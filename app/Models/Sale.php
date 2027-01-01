<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    protected $fillable = ['kode', 'total', 'dibayar', 'waktu', 'dibatalkan_pada'];

    protected $casts = ['waktu' => 'datetime', 'dibatalkan_pada' => 'datetime'];

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }
}
