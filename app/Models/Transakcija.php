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
            'na_cekanju' => 'Na čekanju (čeka odobrenje)',
            'odobreno' => 'Odobreno (čeka prijem)',
            'odbijeno' => 'Odbijeno',
            'zavrseno' => 'Završeno',
            default => ucfirst((string) ($this->status ?? 'zavrseno')),
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'na_cekanju' => 'bg-warning-subtle text-warning-emphasis',
            'odobreno' => 'bg-info-subtle text-info-emphasis',
            'odbijeno' => 'bg-danger-subtle text-danger',
            default => 'bg-success-subtle text-success',
        };
    }

    public function jePorudzbina(): bool
    {
        return $this->tip === 'porudzbina';
    }

    /**
     * Porudžbina je zaključana kada je završena (primljena) ili odbijena.
     */
    public function mozeIzmeniti(Zaposleni $user): bool
    {
        if (! $user->mozeTipTransakcije($this->tip)) {
            return false;
        }

        if ($this->jePorudzbina()) {
            if (in_array($this->status, ['zavrseno', 'odbijeno'], true)) {
                return false;
            }

            if ($user->isApotekar() && $this->status !== 'na_cekanju') {
                return false;
            }
        }

        return true;
    }

    public function mozeObrisati(Zaposleni $user): bool
    {
        if (! $user->mozeTipTransakcije($this->tip)) {
            return false;
        }

        if ($this->jePorudzbina()) {
            if ($this->status === 'zavrseno') {
                return false;
            }

            if ($user->isApotekar() && ! in_array($this->status, ['na_cekanju', 'odbijeno'], true)) {
                return false;
            }
        }

        return true;
    }

    public function ukupnaVrednost(): float
    {
        $stavke = $this->relationLoaded('stavkaTransakcijes')
            ? $this->stavkaTransakcijes
            : $this->stavkaTransakcijes()->get();

        return (float) $stavke->sum(fn (StavkaTransakcije $s): float => (float) $s->cena * (int) $s->kolicina);
    }
}
