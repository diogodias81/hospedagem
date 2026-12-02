<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\HospedagemController;
use App\Http\Controllers\EnderecoHospedagemController;
use App\Http\Controllers\ComodidadeController;
use App\Http\Controllers\PrecoHospedagemController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\PagamentoController;
use App\Http\Controllers\DisponibilidadeHospedagemController;
use App\Http\Controllers\AvaliacaoController;
use App\Http\Controllers\AutenticacaoController;


Route::get('/', function () {
    return redirect()->route('hospedagens');
});


Route::get('/login', [AutenticacaoController::class, 'create'])->name('login');
Route::post('/login', [AutenticacaoController::class, 'login'])->name('login.entrar');
Route::post('/logout', [AutenticacaoController::class, 'logout'])->name('logout');


Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios');
Route::get('/usuarios/create', [UsuarioController::class, 'create'])->name('usuarios.create');
Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
Route::get('/usuarios/{id}', [UsuarioController::class, 'show'])->name('usuarios.show');
Route::get('/usuarios/{id}/edit', [UsuarioController::class, 'edit'])->name('usuarios.edit');
Route::put('/usuarios/{id}', [UsuarioController::class, 'update'])->name('usuarios.update');
Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');


Route::get('/hospedagens', [HospedagemController::class, 'index'])->name('hospedagens');
Route::get('/hospedagens/create', [HospedagemController::class, 'create'])->name('hospedagens.create');
Route::post('/hospedagens', [HospedagemController::class, 'store'])->name('hospedagens.store');
Route::get('/hospedagens/{id}', [HospedagemController::class, 'show'])->name('hospedagens.show');
Route::get('/hospedagens/{id}/edit', [HospedagemController::class, 'edit'])->name('hospedagens.edit');
Route::put('/hospedagens/{id}', [HospedagemController::class, 'update'])->name('hospedagens.update');
Route::delete('/hospedagens/{id}', [HospedagemController::class, 'destroy'])->name('hospedagens.destroy');

Route::post('/hospedagens/{id}/comodidades', [HospedagemController::class, 'vincularComodidades'])->name('hospedagens.comodidades');


Route::get('/enderecos', [EnderecoHospedagemController::class, 'index'])->name('enderecos');
Route::get('/enderecos/create', [EnderecoHospedagemController::class, 'create'])->name('enderecos.create');
Route::post('/enderecos', [EnderecoHospedagemController::class, 'store'])->name('enderecos.store');
Route::get('/enderecos/{id}', [EnderecoHospedagemController::class, 'show'])->name('enderecos.show');
Route::get('/enderecos/{id}/edit', [EnderecoHospedagemController::class, 'edit'])->name('enderecos.edit');
Route::put('/enderecos/{id}', [EnderecoHospedagemController::class, 'update'])->name('enderecos.update');
Route::delete('/enderecos/{id}', [EnderecoHospedagemController::class, 'destroy'])->name('enderecos.destroy');


Route::get('/comodidades', [ComodidadeController::class, 'index'])->name('comodidades');
Route::get('/comodidades/create', [ComodidadeController::class, 'create'])->name('comodidades.create');
Route::post('/comodidades', [ComodidadeController::class, 'store'])->name('comodidades.store');
Route::get('/comodidades/{id}', [ComodidadeController::class, 'show'])->name('comodidades.show');
Route::get('/comodidades/{id}/edit', [ComodidadeController::class, 'edit'])->name('comodidades.edit');
Route::put('/comodidades/{id}', [ComodidadeController::class, 'update'])->name('comodidades.update');
Route::delete('/comodidades/{id}', [ComodidadeController::class, 'destroy'])->name('comodidades.destroy');


Route::get('/precos', [PrecoHospedagemController::class, 'index'])->name('precos');
Route::get('/precos/create', [PrecoHospedagemController::class, 'create'])->name('precos.create');
Route::post('/precos', [PrecoHospedagemController::class, 'store'])->name('precos.store');
Route::get('/precos/{id}', [PrecoHospedagemController::class, 'show'])->name('precos.show');
Route::get('/precos/{id}/edit', [PrecoHospedagemController::class, 'edit'])->name('precos.edit');
Route::put('/precos/{id}', [PrecoHospedagemController::class, 'update'])->name('precos.update');
Route::delete('/precos/{id}', [PrecoHospedagemController::class, 'destroy'])->name('precos.destroy');


Route::get('/reservas', [ReservaController::class, 'index'])->name('reservas');
Route::get('/reservas/create', [ReservaController::class, 'create'])->name('reservas.create');
Route::post('/reservas', [ReservaController::class, 'store'])->name('reservas.store');
Route::get('/reservas/{id}', [ReservaController::class, 'show'])->name('reservas.show');
Route::delete('/reservas/{id}', [ReservaController::class, 'destroy'])->name('reservas.destroy');


Route::get('/pagamentos', [PagamentoController::class, 'index'])->name('pagamentos');
Route::get('/pagamentos/create', [PagamentoController::class, 'create'])->name('pagamentos.create');
Route::post('/pagamentos', [PagamentoController::class, 'store'])->name('pagamentos.store');
Route::get('/pagamentos/{id}', [PagamentoController::class, 'show'])->name('pagamentos.show');


Route::get('/disponibilidades', [DisponibilidadeHospedagemController::class, 'index'])->name('disponibilidades');
Route::get('/disponibilidades/create', [DisponibilidadeHospedagemController::class, 'create'])->name('disponibilidades.create');
Route::post('/disponibilidades', [DisponibilidadeHospedagemController::class, 'store'])->name('disponibilidades.store');
Route::get('/disponibilidades/{id}', [DisponibilidadeHospedagemController::class, 'show'])->name('disponibilidades.show');
Route::get('/disponibilidades/{id}/edit', [DisponibilidadeHospedagemController::class, 'edit'])->name('disponibilidades.edit');
Route::put('/disponibilidades/{id}', [DisponibilidadeHospedagemController::class, 'update'])->name('disponibilidades.update');
Route::delete('/disponibilidades/{id}', [DisponibilidadeHospedagemController::class, 'destroy'])->name('disponibilidades.destroy');


Route::get('/avaliacoes', [AvaliacaoController::class, 'index'])->name('avaliacoes');
Route::get('/avaliacoes/create', [AvaliacaoController::class, 'create'])->name('avaliacoes.create');
Route::post('/avaliacoes', [AvaliacaoController::class, 'store'])->name('avaliacoes.store');
Route::get('/avaliacoes/{id}', [AvaliacaoController::class, 'show'])->name('avaliacoes.show');