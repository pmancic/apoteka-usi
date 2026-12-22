<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Izvestaj extends Model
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
        'opis',
        'tip',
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

    public function zaposleni(): BelongsTo
    {
        return $this->belongsTo(Zaposleni::class);
    }
}
