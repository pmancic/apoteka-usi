<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transakcija extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'zaposleni_id',
        'datum',
        'tip',
        'status',
        'razlog',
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
            'zaposleni_id' => 'integer',
            'datum' => 'datetime',
        ];
    }

    public function stavkaTransakcijes(): HasMany
    {
        return $this->hasMany(StavkaTransakcije::class);
    }

    public function zaposleni(): BelongsTo
    {
        return $this->belongsTo(Zaposleni::class);
    }

    public function tipLabel(): string
    {
        return match ($this->tip) {
            'porudzbina' => 'Porudžbina',
            'prijem' => 'Prijem',
            'prodaja' => 'Prodaja',
            'rashod' => 'Rashod',
            default => ucfirst((string) $this->tip),
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'zahtev' => 'Zahtev (čeka potvrdu)',
            'poruceno' => 'Poručeno (čeka prijem)',
            'primljeno' => 'Primljeno',
            'evidentirano' => 'Evidentirano',
            default => ucfirst((string) ($this->status ?? 'evidentirano')),
        };
    }

    public function ukupnaVrednost(): float
    {
        $stavke = $this->relationLoaded('stavkaTransakcijes')
            ? $this->stavkaTransakcijes
            : $this->stavkaTransakcijes()->get();

        return (float) $stavke->sum(fn (StavkaTransakcije $s): float => (float) $s->cena * (int) $s->kolicina);
    }
}
