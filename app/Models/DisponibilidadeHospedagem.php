<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DisponibilidadeHospedagem extends Model
{
    use HasFactory;

    protected $table = 'disponibilidades_hospedagens';

    protected $fillable = [
        'hospedagem_id',
        'data_inicio',
        'data_fim',
        'status'
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_fim' => 'date'
    ];

    public function hospedagem(): BelongsTo
    {
        return $this->belongsTo(Hospedagem::class, 'hospedagem_id');
    }
}