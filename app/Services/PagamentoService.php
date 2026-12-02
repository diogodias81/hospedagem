<?php

namespace App\Services;

use App\Models\Pagamento;
use App\Models\Reserva;

class PagamentoService
{
    public function listarTodos()
    {
        return Pagamento::with('reserva')->get();
    }

    public function encontrarPorId($id)
    {
        return Pagamento::with('reserva')->findOrFail($id);
    }

    public function criarPendente($reservaId, string $metodo)
    {
        $reserva = Reserva::findOrFail($reservaId);

        return $reserva->pagamentos()->create([
            'valor' => $reserva->valor_total,
            'metodo' => $metodo,
            'status' => 'pendente'
        ]);
    }

    public function atualizarStatus($id, string $status)
    {
        $pagamento = Pagamento::findOrFail($id);

        $pagamento->update([
            'status' => $status,
            'data_pagamento' => $status === 'aprovado' ? now() : null
        ]);

        return $pagamento;
    }
}