<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AutenticacaoController extends Controller
{
    public function create()
    {
        if (Auth::check()) {
            return redirect()->route('hospedagens');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('hospedagens');
        }

        $dados = $request->validate([
            'email' => ['required', 'email'],
            'senha' => ['required', 'string']
        ]);

        $credenciais = [
            'email' => $dados['email'],
            'password' => $dados['senha']
        ];

        if (!Auth::attempt($credenciais)) {
            throw ValidationException::withMessages([
                'email' => 'E-mail ou senha incorretos.'
            ]);
        }

        $request->session()->regenerate();

        return redirect()->route('hospedagens');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('sucesso', 'Você saiu da sua conta.');
    }
}
