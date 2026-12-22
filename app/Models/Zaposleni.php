<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Zaposleni extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'ime',
        'prezime',
        'username',
        'password',
        'uloga',
        'magacin_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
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
            'magacin_id' => 'integer',
            'password' => 'hashed',
        ];
    }

    public function magacin(): BelongsTo
    {
        return $this->belongsTo(Magacin::class);
    }

    public function transakcijas(): HasMany
    {
        return $this->hasMany(Transakcija::class);
    }

    public function izvestajs(): HasMany
    {
        return $this->hasMany(Izvestaj::class);
    }

    public function getPunoImeAttribute(): string
    {
        return trim("{$this->ime} {$this->prezime}");
    }

    public function ulogaLabel(): string
    {
        return match ($this->uloga) {
            'magacioner' => 'Magacioner',
            'apotekar' => 'Apotekar',
            'magistar_farmacije' => 'Magistar farmacije',
            default => ucfirst(str_replace('_', ' ', (string) $this->uloga)),
        };
    }

    public function isMagacioner(): bool
    {
        return $this->uloga === 'magacioner';
    }

    public function isApotekar(): bool
    {
        return $this->uloga === 'apotekar';
    }

    public function isMagistar(): bool
    {
        return $this->uloga === 'magistar_farmacije';
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->uloga, $roles, true);
    }

    /**
     * @return array<int, string>
     */
    public function dozvoljeniTipoviTransakcija(): array
    {
        return match ($this->uloga) {
            'magacioner' => ['prijem'],
            'apotekar' => ['prodaja', 'rashod', 'porudzbina'],
            'magistar_farmacije' => ['porudzbina', 'prijem', 'prodaja', 'rashod'],
            default => [],
        };
    }

    public function mozeTipTransakcije(string $tip): bool
    {
        return in_array($tip, $this->dozvoljeniTipoviTransakcija(), true);
    }
}
