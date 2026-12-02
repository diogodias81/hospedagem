<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Hospedagem extends Model
{
    use HasFactory;

    protected $table = 'hospedagens';

    protected $fillable = [
        'titulo',
        'descricao',
        'tipo_propriedade',
        'capacidade_hospedes',
        'quantidade_quartos',
        'quantidade_camas',
        'quantidade_banheiros',
        'ativo'
    ];

    protected $casts = [
        'capacidade_hospedes' => 'integer',
        'quantidade_quartos' => 'integer',
        'quantidade_camas' => 'integer',
        'quantidade_banheiros' => 'integer',
        'ativo' => 'boolean'
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function endereco(): HasOne
    {
        return $this->hasOne(EnderecoHospedagem::class, 'hospedagem_id');
    }

    public function precos(): HasMany
    {
        return $this->hasMany(PrecoHospedagem::class, 'hospedagem_id');
    }

    public function disponibilidades(): HasMany
    {
        return $this->hasMany(DisponibilidadeHospedagem::class, 'hospedagem_id');
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class, 'hospedagem_id');
    }

    public function comodidades(): BelongsToMany
    {
        return $this->belongsToMany(
            Comodidade::class,
            'hospedagens_comodidades',
            'hospedagem_id',
            'comodidade_id'
        )->withTimestamps();
    }
}
