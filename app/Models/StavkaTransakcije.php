<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StavkaTransakcije extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'transakcija_id',
        'magacin_id',
        'roba_id',
        'cena',
        'kolicina',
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
            'transakcija_id' => 'integer',
            'magacin_id' => 'integer',
            'roba_id' => 'integer',
            'cena' => 'decimal:2',
        ];
    }

    public function transakcija(): BelongsTo
    {
        return $this->belongsTo(Transakcija::class);
    }

    public function magacin(): BelongsTo
    {
        return $this->belongsTo(Magacin::class);
    }

    public function roba(): BelongsTo
    {
        return $this->belongsTo(Roba::class);
    }
}
