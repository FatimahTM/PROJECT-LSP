<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'service_id', 'service_date', 'address', 'quantity', 'total', 'note', 'status', 'completed_at',
    ];

    protected function casts(): array
    {
        return ['service_date' => 'date', 'completed_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /** Pesanan boleh dibayar jika sudah diterima dan belum ada pembayaran aktif. */
    public function canBePaid(): bool
    {
        return $this->status === 'diterima'
            && ! $this->payments()->whereIn('status', ['menunggu', 'diterima'])->exists();
    }

    /** Pelanggan boleh konfirmasi selesai jika pesanan diterima dan pembayarannya sudah diterima admin. */
    public function canBeCompleted(): bool
    {
        return $this->status === 'diterima'
            && $this->payments()->where('status', 'diterima')->exists();
    }

    /** Pelanggan boleh membatalkan pesanan selama belum diverifikasi admin. */
    public function canBeCancelled(): bool
    {
        return $this->status === 'menunggu';
    }
}
