<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrecoHospedagem extends Model
{
    use HasFactory;

    protected $table = 'precos_hospedagens';

    protected $fillable = [
        'hospedagem_id',
        'data_inicio',
        'data_fim',
        'valor_diaria'
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_fim' => 'date',
        'valor_diaria' => 'decimal:2'
    ];

    public function hospedagem(): BelongsTo
    {
        return $this->belongsTo(Hospedagem::class, 'hospedagem_id');
    }
}