# Sistema de Hospedagens

Projeto desenvolvido em Laravel para cadastro e gerenciamento de hospedagens, reservas, preços, disponibilidades, comodidades, pagamentos e avaliações.

## 1. Requisitos

- Docker Desktop instalado e em execução.
- Docker Compose disponível.
- PHP e Laravel instalados no ambiente Docker.

## 2. Como iniciar o projeto

Abra o PowerShell na pasta do projeto e execute:

```powershell
docker compose up -d --build
```

A aplicação estará disponível em:

http://localhost:8080

Para gerar a chave da aplicação, execute:

```powershell
docker compose exec app php artisan key:generate
```

Para executar as migrations:

```powershell
docker compose exec app php artisan migrate
```

**Importante:** não utilize `migrate:fresh` se quiser preservar os dados cadastrados no banco.

## 3. Tipos de conta

O sistema possui três tipos de usuários:

### Usuário

Pode:
- Visualizar hospedagens.
- Realizar reservas.
- Consultar suas próprias reservas.
- Efetuar pagamentos.
- Avaliar reservas concluídas.

### Anfitrião

Pode:
- Cadastrar suas próprias hospedagens.
- Editar e excluir suas hospedagens.
- Cadastrar endereços.
- Vincular comodidades.
- Cadastrar preços das diárias.
- Gerenciar disponibilidades.
- Consultar reservas relacionadas às suas hospedagens.

### Administrador

Pode:
- Gerenciar usuários.
- Visualizar e administrar os cadastros gerais.
- Gerenciar comodidades.
- Consultar hospedagens.
- Gerenciar preços e disponibilidades.
- Consultar reservas e pagamentos.
- Administrar as informações do sistema conforme as permissões configuradas.

## 4. Como criar uma conta de usuário

1. Acesse: http://localhost:8080/usuarios/create
2. Informe seu nome completo.
3. Informe seu e-mail.
4. Selecione o tipo de conta **Usuário**.
5. Cadastre uma senha com pelo menos 8 caracteres.
6. Confirme a senha.
7. Clique em Cadastrar.

Após o cadastro, acesse:

http://localhost:8080/login

Informe seu e-mail e sua senha.

## 5. Como criar uma conta de anfitrião

1. Acesse: http://localhost:8080/usuarios/create
2. Informe seu nome completo.
3. Informe seu e-mail.
4. Selecione o tipo de conta **Anfitrião**.
5. Cadastre uma senha com pelo menos 8 caracteres.
6. Confirme a senha.
7. Clique em Cadastrar.

Após o cadastro, faça login normalmente.

O anfitrião poderá acessar a opção **Nova Hospedagem** e cadastrar suas próprias hospedagens.

Cada hospedagem será vinculada automaticamente ao anfitrião que realizou o cadastro.

## 6. Como criar uma conta de administrador

A conta de administrador não pode ser criada pelo formulário público.

Para criar um administrador, abra o PowerShell na pasta do projeto e execute:

```powershell
docker compose exec app php artisan tinker
```

Dentro do Tinker, execute:

```php
App\Models\Usuario::create([
    'nome' => 'Administrador',
    'email' => 'admin@seudominio.com',
    'senha' => 'SUA_SENHA_FORTE',
    'tipo' => 'admin'
]);
```

Substitua o e-mail e a senha pelos dados desejados.

A senha será criptografada automaticamente pelo Model Usuario.

Para sair do Tinker:

```php
exit
```

Depois, acesse:

http://localhost:8080/login

Entre com o e-mail e a senha cadastrados.

## 7. Como funciona o login

O sistema utiliza a tabela `usuarios` para autenticação.

Na tela de login são solicitados somente:

- E-mail.
- Senha.

O sistema identifica automaticamente o tipo de conta cadastrado no banco de dados.

Não é necessário selecionar o tipo de usuário durante o login.

## 8. Estrutura do projeto

O projeto está organizado da seguinte forma:

- `app/Http/Controllers`: controla as requisições e permissões.
- `app/Http/Requests`: realiza as validações dos formulários.
- `app/Models`: representa as tabelas e seus relacionamentos.
- `app/Services`: contém as regras de negócio.
- `database/migrations`: contém as migrations do banco de dados.
- `resources/views`: contém as páginas Blade.
- `routes/web.php`: contém as rotas do sistema.

## 9. Banco de dados

O projeto utiliza SQLite.

O banco de dados está localizado em:

`database/database.sqlite`

Para verificar as migrations:

```powershell
docker compose exec app php artisan migrate:status
```

Para executar migrations pendentes:

```powershell
docker compose exec app php artisan migrate
```

A tabela `usuarios` possui os seguintes campos principais:

- `id`
- `nome`
- `email`
- `senha`
- `tipo`
- `created_at`
- `updated_at`

Os tipos de conta são:

- `usuario`
- `anfitriao`
- `admin`

As contas antigas recebem o tipo padrão `usuario`, quando a coluna é criada com