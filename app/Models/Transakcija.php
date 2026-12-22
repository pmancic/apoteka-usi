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
     * @var array
     */
    protected $fillable = [
        'zaposleni_id',
        'datum',
        'tip',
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
}
