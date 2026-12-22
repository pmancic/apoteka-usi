<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Roba extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'sifra',
        'naziv',
        'opis',
        'cena',
        'rok_trajanja',
        'min_kolicina',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'cena' => 'decimal:2',
            'rok_trajanja' => 'date',
            'min_kolicina' => 'integer',
        ];
    }

    public function magacinRobas(): HasMany
    {
        return $this->hasMany(MagacinRoba::class);
    }

    public function stavkaTransakcijes(): HasMany
    {
        return $this->hasMany(StavkaTransakcije::class);
    }

    public function ukupnaKolicina(): int
    {
        if ($this->relationLoaded('magacinRobas')) {
            return (int) $this->magacinRobas->sum('kolicina');
        }

        return (int) $this->magacinRobas()->sum('kolicina');
    }

    public function istekaoRok(): bool
    {
        return $this->rok_trajanja !== null && $this->rok_trajanja->isPast();
    }

    public function uskoroIstice(int $dani = 30): bool
    {
        if ($this->rok_trajanja === null || $this->istekaoRok()) {
            return false;
        }

        return $this->rok_trajanja->lessThanOrEqualTo(now()->addDays($dani));
    }
}
