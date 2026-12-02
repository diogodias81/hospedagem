<?php

namespace App\Http\Controllers;

use App\Services\PrecoHospedagemService;
use App\Http\Requests\StorePrecoHospedagemRequest;
use App\Models\Hospedagem;
use Illuminate\Http\Request;

class PrecoHospedagemController extends Controller
{
    protected PrecoHospedagemService $precoService;

    public function __construct(PrecoHospedagemService $precoService)
    {
        $this->precoService = $precoService;
    }

    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        abort_unless(
            in_array(auth()->user()->tipo, ['admin', 'anfitriao']),
            403
        );

        $precos = $this->precoService->listarTodos();

        if (auth()->user()->tipo !== 'admin') {
            $precos = $precos->filter(function ($preco) {
                return $preco->hospedagem &&
                    $preco->hospedagem->usuario_id == auth()->id();
            });
        }

        return view('precos.index', compact('precos'));
    }

    public function create()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        abort_unless(
            in_array(auth()->user()->tipo, ['admin', 'anfitriao']),
            403
        );

        if (auth()->user()->tipo === 'admin') {
            $hospedagens = Hospedagem::all();
        } else {
            $hospedagens = Hospedagem::where('usuario_id', auth()->id())->get();
        }

        return view('precos.create', compact('hospedagens'));
    }

    public function store(StorePrecoHospedagemRequest $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        abort_unless(
            in_array(auth()->user()->tipo, ['admin', 'anfitriao']),
            403
        );

        $dados = $request->validated();

        $hospedagem = Hospedagem::findOrFail($dados['hospedagem_id']);

        abort_unless(
            auth()->user()->tipo === 'admin' ||
            $hospedagem->usuario_id == auth()->id(),
            403
        );

        $this->precoService->criar($dados);

        return redirect()->route('precos')
            ->with('sucesso', 'Preço cadastrado com sucesso!');
    }

    public function show($id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        abort_unless(
            in_array(auth()->user()->tipo, ['admin', 'anfitriao']),
            403
        );

        $preco = $this->precoService->encontrarPorId($id);

        abort_unless(
            auth()->user()->tipo === 'admin' ||
            $preco->hospedagem->usuario_id == auth()->id(),
            403
        );

        return view('precos.show', compact('preco'));
    }

    public function edit($id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        abort_unless(
            in_array(auth()->user()->tipo, ['admin', 'anfitriao']),
            403
        );

        $preco = $this->precoService->encontrarPorId($id);

        abort_unless(
            auth()->user()->tipo === 'admin' ||
            $preco->hospedagem->usuario_id == auth()->id(),
            403
        );

        return view('precos.edit', compact('preco'));
    }

    public function update(Request $request, $id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        abort_unless(
            in_array(auth()->user()->tipo, ['admin', 'anfitriao']),
            403
        );

        $preco = $this->precoService->encontrarPorId($id);

        abort_unless(
            auth()->user()->tipo === 'admin' ||
            $preco->hospedagem->usuario_id == auth()->id(),
            403
        );

        $dados = $request->validate([
            'data_inicio' => ['sometimes', 'required', 'date'],
            'data_fim' => ['sometimes', 'required', 'date'],
            'valor_diaria' => ['sometimes', 'required', 'numeric', 'min:0.01']
        ]);

        $this->precoService->atualizar($id, $dados);

        return redirect()->route('precos')
            ->with('sucesso', 'Preço atualizado com sucesso!');
    }

    public function destroy($id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        abort_unless(
            in_array(auth()->user()->tipo, ['admin', 'anfitriao']),
            403
        );

        $preco = $this->precoService->encontrarPorId($id);

        abort_unless(
            auth()->user()->tipo === 'admin' ||
            $preco->hospedagem->usuario_id == auth()->id(),
            403
        );

        $this->precoService->deletar($id);

        return redirect()->route('precos')
            ->with('sucesso', 'Preço removido com sucesso!');
    }
}
