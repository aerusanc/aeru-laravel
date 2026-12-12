<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = ['code', 'type', 'value', 'min_subtotal', 'max_uses', 'used', 'expires_at', 'is_active'];

    protected function casts(): array
    {
        return ['expires_at' => 'datetime', 'is_active' => 'boolean'];
    }

    /** Pesan kesalahan jika kupon tidak bisa dipakai, atau null jika valid. */
    public function problem(int $subtotal): ?string
    {
        if (! $this->is_active) {
            return 'Kupon sudah tidak aktif.';
        }
        if ($this->expires_at && $this->expires_at->isPast()) {
            return 'Kupon sudah kedaluwarsa.';
        }
        if ($this->max_uses !== null && $this->used >= $this->max_uses) {
            return 'Kuota kupon sudah habis.';
        }
        if ($subtotal < $this->min_subtotal) {
            return 'Minimal belanja untuk kupon ini ' . rupiah($this->min_subtotal) . '.';
        }
        return null;
    }

    public function discountFor(int $subtotal): int
    {
        $diskon = $this->type === 'percent'
            ? (int) floor($subtotal * $this->value / 100)
            : $this->value;

        return min($diskon, $subtotal);
    }
}
