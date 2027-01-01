<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

class PeriodRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'dari' => 'required_with:sampai|date',
            'sampai' => 'required_with:dari|date|after:dari',
        ];
    }

    /**
     * Awal dan akhir periode, akhirnya tidak termasuk. Zona waktu ikut dari
     * aplikasi, karena pergantian hari mengikuti jam toko, bukan jam server.
     *
     * @return array{Carbon, Carbon}|null
     */
    public function period(): ?array
    {
        return $this->filled('dari')
            ? [Carbon::parse($this->validated('dari'))->utc(), Carbon::parse($this->validated('sampai'))->utc()]
            : null;
    }
}
