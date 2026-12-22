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
     * @var array
     */
    protected $fillable = [
        'sifra',
        'naziv',
        'opis',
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
}
