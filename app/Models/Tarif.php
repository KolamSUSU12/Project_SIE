<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tarif extends Model
{
    protected $table = 'tarif';

    protected $primaryKey = 'id_tarif';

    protected $fillable = [
        'asal',
        'tujuan',
        'tarif_perjalanan',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tarif_perjalanan' => 'decimal:2',
        ];
    }

    protected function rute(): Attribute
    {
        return Attribute::get(fn () => "{$this->asal} - {$this->tujuan}");
    }

    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class, 'id_tarif', 'id_tarif');
    }

    public function hitungBiayaTrip(int $beratKg): float
    {
        if ($this->hasPerTripCapacityPricing()) {
            $capPrice = $this->getCapacityTripPrice($beratKg);

            if ($capPrice !== null) {
                return $capPrice;
            }
        }

        return round(((float) $this->tarif_perjalanan / 1000) * $beratKg, 2);
    }

    public function hasPerTripCapacityPricing(): bool
    {
        $tujuan = trim(strtolower($this->tujuan));
        return trim(strtolower($this->asal)) === 'seimangke'
            && ($tujuan === 'belawan' || $tujuan === 'kuwala tanjung');
    }

    public function getCapacityTripPrice(int $beratKg): ?float
    {
        $tujuan = trim(strtolower($this->tujuan));

        if ($tujuan === 'belawan') {
            return match (true) {
                $beratKg >= 26000 && $beratKg <= 27000 => 1700000,
                $beratKg >= 28000 && $beratKg <= 29000 => 1800000,
                $beratKg >= 30000 && $beratKg <= 31000 => 1900000,
                default => null,
            };
        }

        if ($tujuan === 'kuwala tanjung') {
            return match (true) {
                $beratKg >= 26000 && $beratKg <= 27000 => 800000,
                $beratKg >= 28000 && $beratKg <= 29000 => 850000,
                $beratKg >= 30000 && $beratKg <= 31000 => 900000,
                default => null,
            };
        }

        return null;
    }

    public function tarifLabel(): string
    {
        return $this->hasPerTripCapacityPricing() ? 'per trip' : '/ton';
    }

    public function pricingHint(): string
    {
        if (! $this->hasPerTripCapacityPricing()) {
            return '';
        }

        $tujuan = trim(strtolower($this->tujuan));
        if ($tujuan === 'belawan') {
            return '26-27 ton = Rp 1.700.000/trip, 28-29 ton = Rp 1.800.000/trip, 30-31 ton = Rp 1.900.000/trip';
        }

        return '26-27 ton = Rp 800.000/trip, 28-29 ton = Rp 850.000/trip, 30-31 ton = Rp 900.000/trip';
    }

    public static function muatanKgOptions(): array
    {
        return [
            1000,
            2000,
            3000,
            5000,
            7000,
            10000,
            15000,
            20000,
        ];
    }

    public static function kualaTanjungCapacityOptions(): array
    {
        return [26000, 28000, 30000];
    }
}
