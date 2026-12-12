<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'code', 'user_id', 'name', 'phone', 'email', 'address', 'city', 'postal_code', 'notes',
        'subtotal', 'discount', 'coupon_code', 'total', 'status',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public static function generateCode(): string
    {
        do {
            $kode = 'AERU-' . now()->format('ymd') . '-' . strtoupper(Str::random(4));
        } while (static::where('code', $kode)->exists());

        return $kode;
    }

    public function getStatusLabelAttribute(): string
    {
        return config('shop.statuses')[$this->status] ?? $this->status;
    }

    /** Teks pesan WhatsApp berisi rincian pesanan untuk admin. */
    public function whatsappMessage(): string
    {
        $baris = ["Halo Aeru Studio, saya ingin melanjutkan pesanan:", '', "*No. Pesanan: {$this->code}*", ''];

        foreach ($this->items as $i => $item) {
            $ukuran = $item->size ? " (Ukuran {$item->size})" : '';
            $baris[] = ($i + 1) . ". {$item->product_name}{$ukuran} x{$item->qty} = " . rupiah($item->subtotal);
        }

        $baris[] = '';
        $baris[] = 'Subtotal: ' . rupiah($this->subtotal);
        if ($this->discount > 0) {
            $baris[] = "Diskon ({$this->coupon_code}): -" . rupiah($this->discount);
        }
        $baris[] = '*Total: ' . rupiah($this->total) . '*';
        $baris[] = '(Ongkos kirim dikonfirmasi admin)';
        $baris[] = '';
        $baris[] = "Nama: {$this->name}";
        $baris[] = "No. HP: {$this->phone}";
        $baris[] = "Alamat: {$this->address}, {$this->city} {$this->postal_code}";
        if ($this->notes) {
            $baris[] = "Catatan: {$this->notes}";
        }
        $baris[] = '';
        $baris[] = 'Mohon info total akhir dan cara pembayarannya. Terima kasih!';

        return implode("\n", $baris);
    }

    public function whatsappUrl(): string
    {
        return 'https://wa.me/' . wa_number(config('shop.whatsapp')) . '?text=' . rawurlencode($this->whatsappMessage());
    }
}
