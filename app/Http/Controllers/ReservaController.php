<?php

namespace App\Http\Controllers;

use App\Services\ReservaService;
use App\Http\Requests\StoreReservaRequest;
use App\Models\Hospedagem;

class ReservaController extends Controller
{
    protected ReservaService $reservaService;

    public function __construct(ReservaService $reservaService)
    {
        $this->reservaService = $reservaService;
    }

    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $reservas = $this->reservaService->listarTodos();

        if (auth()->user()->tipo === 'anfitriao') {
            $reservas = $reservas->filter(function ($reserva) {
                return $reserva->hospedagem &&
                    $reserva->hospedagem->usuario_id == auth()->id();
            });
        } elseif (auth()->user()->tipo !== 'admin') {
            $reservas = $reservas->filter(function ($reserva) {
                return $reserva->usuario_id == auth()->id();
            });
        }

        return view('reservas.index', compact('reservas'));
    }

    public function create()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $hospedagens = Hospedagem::where('ativo', true)->get();

        return view('reservas.create', compact('hospedagens'));
    }

    public function store(StoreReservaRequest $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $this->reservaService->criar(
            $request->validated(),
            auth()->id()
        );

        return redirect()->route('reservas')
            ->with('sucesso', 'Reserva realizada com sucesso!');
    }

    public function show($id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $reserva = $this->reservaService->encontrarPorId($id);

        $ehAdministrador = auth()->user()->tipo === 'admin';

        $ehDonoDaReserva = $reserva->usuario_id == auth()->id();

        $ehDonoDaHospedagem = $reserva->hospedagem &&
            $reserva->hospedagem->usuario_id == auth()->id();

        abort_unless(
            $ehAdministrador || $ehDonoDaReserva || $ehDonoDaHospedagem,
            403
        );

        return view('reservas.show', compact('reserva'));
    }

    public function destroy($id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $reserva = $this->reservaService->encontrarPorId($id);

        abort_unless(
            auth()->user()->tipo === 'admin' ||
            $reserva->usuario_id == auth()->id(),
            403
        );

        $this->reservaService->cancelar($id);

        return redirect()->route('reservas')
            ->with('sucesso', 'Reserva cancelada com sucesso!');
    }
}
