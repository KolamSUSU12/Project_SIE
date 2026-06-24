<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Muatan;

class Invoice extends Model
{
    protected $table = 'invoice';

    protected $primaryKey = 'id_invoice';

    protected $fillable = [
        'id_trip',
        'id_muatan',
        'tanggal_invoice',
        'total_tagihan',
        'status_invoice',
        'kode_transaksi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_invoice' => 'date',
            'total_tagihan' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (Invoice $invoice): void {
            if (empty($invoice->getRawOriginal('kode_transaksi'))) {
                $invoice->loadMissing(['muatan', 'trip.tarif']);
                $invoice->kode_transaksi = $invoice->generateKodeTransaksi();
                $invoice->saveQuietly();
            }
        });

        static::updated(function (Invoice $invoice): void {
            if ($invoice->wasChanged(['id_trip', 'id_muatan', 'tanggal_invoice'])) {
                $invoice->loadMissing(['muatan', 'trip.tarif']);
                $invoice->kode_transaksi = $invoice->generateKodeTransaksi();
                $invoice->saveQuietly();
            }
        });
    }

    public function getKodeTransaksiAttribute(): string
    {
        if (array_key_exists('kode_transaksi', $this->attributes) && $this->attributes['kode_transaksi'] !== null) {
            return $this->attributes['kode_transaksi'];
        }

        return $this->generateKodeTransaksi();
    }

    public function generateKodeTransaksi(): string
    {
        $sequence = str_pad((string) $this->id_invoice, 2, '0', STR_PAD_LEFT);
        $date = $this->tanggal_invoice?->format('ymd')
            ?? $this->trip?->tanggal_trip?->format('ymd')
            ?? now()->format('ymd');

        $route = $this->muatan?->rute
            ?? $this->trip?->tarif?->rute
            ?? '';

        return sprintf('TRX%s/%s/%s', $sequence, $date, $this->abbreviateRoute($route));
    }

    protected function abbreviateRoute(string $route): string
    {
        $route = strtolower($route);

        if (str_contains($route, 'belawan')) {
            return 'SMBL';
        }

        if (str_contains($route, 'kuwala') || str_contains($route, 'kuala')) {
            return 'SMKT';
        }

        $parts = preg_split('/[^a-z]+/', $route, -1, PREG_SPLIT_NO_EMPTY);
        if (count($parts) >= 2) {
            return strtoupper(substr($parts[0], 0, 2).substr($parts[1], 0, 2));
        }

        return strtoupper(implode('', array_map(fn($part) => substr($part, 0, 2), $parts)));
    }

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class, 'id_trip', 'id_trip');
    }

    public function muatan(): BelongsTo
    {
        return $this->belongsTo(Muatan::class, 'id_muatan', 'id_muatan');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_invoice', 'id_invoice');
    }
}
