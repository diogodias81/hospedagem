<?php

namespace App\Http\Controllers;

use App\Services\EnderecoHospedagemService;
use App\Http\Requests\StoreEnderecoHospedagemRequest;
use App\Models\Hospedagem;
use Illuminate\Http\Request;

class EnderecoHospedagemController extends Controller
{
    protected EnderecoHospedagemService $enderecoService;

    public function __construct(EnderecoHospedagemService $enderecoService)
    {
        $this->enderecoService = $enderecoService;
    }

    public function index()
    {
        $enderecos = $this->enderecoService->listarTodos();

        return view('enderecos.index', compact('enderecos'));
    }

    public function create()
    {
        $hospedagens = Hospedagem::where('usuario_id', auth()->id())->get();

        return view('enderecos.create', compact('hospedagens'));
    }

    public function store(StoreEnderecoHospedagemRequest $request)
    {
        $dados = $request->validated();

        $hospedagem = Hospedagem::findOrFail($dados['hospedagem_id']);

        abort_unless(
            auth()->check() &&
            (
                auth()->user()->tipo === 'admin' ||
                $hospedagem->usuario_id == auth()->id()
            ),
            403
        );

        $this->enderecoService->criar(
            $dados['hospedagem_id'],
            $dados
        );

        return redirect()->route('enderecos')
            ->with('sucesso', 'Endereço cadastrado com sucesso!');
    }

    public function show($id)
    {
        $endereco = $this->enderecoService->encontrarPorId($id);

        return view('enderecos.show', compact('endereco'));
    }

    public function edit($id)
    {
        $endereco = $this->enderecoService->encontrarPorId($id);

        $hospedagens = Hospedagem::where('usuario_id', auth()->id())->get();

        return view('enderecos.edit', compact('endereco', 'hospedagens'));
    }

    public function update(Request $request, $id)
    {
        $dados = $request->validate([
            'rua' => ['required', 'string', 'max:255'],
            'numero' => ['required', 'string', 'max:20'],
            'bairro' => ['required', 'string', 'max:100'],
            'cidade' => ['required', 'string', 'max:100'],
            'estado' => ['required', 'string', 'max:100'],
            'pais' => ['required', 'string', 'max:100'],
            'cep' => ['required', 'string', 'max:20'],
        ]);

        $endereco = $this->enderecoService->encontrarPorId($id);

        abort_unless(
            auth()->check() &&
            (
                auth()->user()->tipo === 'admin' ||
                $endereco->hospedagem->usuario_id == auth()->id()
            ),
            403
        );

        $this->enderecoService->atualizar($id, $dados);

        return redirect()->route('enderecos')
            ->with('sucesso', 'Endereço atualizado com sucesso!');
    }

    public function destroy($id)
    {
        $endereco = $this->enderecoService->encontrarPorId($id);

        abort_unless(
            auth()->check() &&
            (
                auth()->user()->tipo === 'admin' ||
                $endereco->hospedagem->usuario_id == auth()->id()
            ),
            403
        );

        $this->enderecoService->deletar($id);

        return redirect()->route('enderecos')
            ->with('sucesso', 'Endereço removido com sucesso!');
    }
}