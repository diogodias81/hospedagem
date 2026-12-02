<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EnderecoHospedagem extends Model
{
    use HasFactory;

    protected $table = 'enderecos_hospedagens';


    protected $fillable = [
        'hospedagem_id',
        'rua',
        'numero',
        'bairro',
        'cidade',
        'estado',
        'pais',
        'cep'
    ];


    public function hospedagem(): BelongsTo
    {
        return $this->belongsTo(Hospedagem::class, 'hospedagem_id');
    }
}