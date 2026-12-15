<?php

namespace App\Models;

use App\Enums\Plataforma;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class Categoria extends Model
{
    protected $table = 'categories';
    use HasFactory, Notifiable;

    protected $fillable = [
        'id',
        'nom',
    ];

    public function productes(): HasMany
    { return $this->hasMany(Producte::class); }
}
