<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Usuário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 p-3 rounded">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('hospedagens') }}">Hospedagens</a>

        <div class="navbar-nav">
            <a class="nav-link" href="{{ route('hospedagens') }}">Hospedagens</a>
            <a class="nav-link active" href="{{ route('usuarios') }}">Usuários</a>
            <a class="nav-link" href="{{ route('reservas') }}">Reservas</a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <h2 class="mb-4 text-center fw-bold text-primary">
                Editar Usuário
            </h2>

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $erro)
                        <div>{{ $erro }}</div>
                    @endforeach
                </div>
            @endif

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">Alterar Dados do Usuário</h5>
                </div>

                <div class="card-body p-4">

                    <form action="{{ route('usuarios.update', $usuario->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nome" class="form-label fw-semibold">
                                Nome completo
                            </label>

                            <input
                                    type="text"
                                    class="form-control @error('nome') is-invalid @enderror"
                                    id="nome"
                                    name="nome"
                                    value="{{ old('nome', $usuario->nome) }}"
                                    required>

                            @error('nome')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">
                                E-mail
                            </label>

                            <input
                                    type="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    id="email"
                                    name="email"
                                    value="{{ old('email', $usuario->email) }}"
                                    required>

                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="senha" class="form-label fw-semibold">
                                Nova senha
                            </label>

                            <input
                                    type="password"
                                    class="form-control @error('senha') is-invalid @enderror"
                                    id="senha"
                                    name="senha"
                                    minlength="8"
                                    placeholder="Deixe vazio para manter a senha atual">

                            @error('senha')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="senha_confirmation" class="form-label fw-semibold">
                                Confirmar nova senha
                            </label>

                            <input
                                    type="password"
                                    class="form-control"
                                    id="senha_confirmation"
                                    name="senha_confirmation"
                                    minlength="8"
                                    placeholder="Digite novamente a nova senha">
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">

                            <button type="submit" class="btn btn-success px-4">
                                Atualizar Usuário
                            </button>

                            <a href="{{ route('usuarios') }}" class="btn btn-outline-secondary">
                                Cancelar Edição
                            </a>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
