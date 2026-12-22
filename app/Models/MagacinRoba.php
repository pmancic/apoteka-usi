<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MagacinRoba extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'magacin_id',
        'roba_id',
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
            'magacin_id' => 'integer',
            'roba_id' => 'integer',
        ];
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
