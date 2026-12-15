<?php

namespace App\Models;

use App\Enums\Plataforma;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;

class Producte extends Model
{
    protected $table = 'productes';

    use HasFactory, Notifiable;
    protected $fillable = [
        'id',
        'sku',
        'nom',
        'plataforma',
        'preu_venda',
        'categoria_id',
    ];

    protected function casts(): array
    {
        return [
            'plataforma' => Plataforma::class,
            'categoria' => Categoria::class,
        ];
    }

    public function categoria(): BelongsTo
    { return $this->belongsTo(Categoria::class); }
}
