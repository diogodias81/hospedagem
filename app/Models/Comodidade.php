<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Comodidade extends Model
{
    use HasFactory;

    protected $table = 'comodidades';

    protected $fillable = [
        'nome'
    ];

    public function hospedagens(): BelongsToMany
    {
        return $this->belongsToMany(
            Hospedagem::class,
            'hospedagens_comodidades',
            'comodidade_id',
            'hospedagem_id'
        )->withTimestamps();
    }
}