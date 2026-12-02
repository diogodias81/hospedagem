<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Reserva extends Model
{
    use HasFactory;

    protected $table = 'reservas';

    protected $fillable = [
        'usuario_id',
        'hospedagem_id',
        'data_entrada',
        'data_saida',
        'quantidade_hospedes',
        'valor_total',
        'status'
    ];

    protected $casts = [
        'data_entrada' => 'date',
        'data_saida' => 'date',
        'valor_total' => 'decimal:2'
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function hospedagem(): BelongsTo
    {
        return $this->belongsTo(Hospedagem::class, 'hospedagem_id');
    }

    public function pagamentos(): HasMany
    {
        return $this->hasMany(Pagamento::class, 'reserva_id');
    }

    public function avaliacao(): HasOne
    {
        return $this->hasOne(Avaliacao::class, 'reserva_id');
    }
}