# API Biblioteca (Trabalho 3)

API em Laravel para o sistema de biblioteca. Empresas terceiras podem usar a API para gerenciar livros, leitores e empréstimos. Todas as respostas são em JSON e a autenticação é feita com Laravel Sanctum.

## Requisitos

* PHP 8.3 ou superior (com SQLite habilitado) e Composer
* Ou apenas o Docker

O banco de dados é o SQLite, então não é preciso instalar servidor de banco. O PHP 8.2, presente em algumas versões do XAMPP, não é suficiente para esta versão do Laravel.

## Instalação

Dentro da pasta `api`:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Se o `migrate` perguntar se deve criar o arquivo do banco, responda `yes`. A API fica em `http://localhost:8000/api`.

### Com Docker (sem instalar PHP)

Dentro da pasta `api`:

```bash
docker run --rm -it -p 8000:8000 -v "${PWD}:/app" -w /app composer sh -c "composer install && cp .env.example .env && php artisan key:generate && php artisan migrate:fresh --seed --force && php artisan serve --host=0.0.0.0"
```

Para voltar o banco aos dados de teste: `php artisan migrate:fresh --seed`.

## Autenticação

Faça o login e envie o token recebido no cabeçalho de todas as outras requisições:

```
Authorization: Bearer SEU_TOKEN
Accept: application/json
```

Usuário de teste: `teste@biblioteca.com` / `senha123`

## Padrão de resposta

```json
{
    "status": "sucesso",
    "message": "Livro cadastrado com sucesso.",
    "data": {}
}
```

Em erros o `status` é `erro`. Códigos usados: 200, 201, 401 (não autenticado), 404 (não encontrado), 409 (regra de negócio) e 422 (dados inválidos, com os campos em `data`).

## Rotas

| Método | Rota | Descrição |
|---|---|---|
| POST | /api/register | Cadastra usuário (`name`, `email`, `password`, `password_confirmation`) |
| POST | /api/login | Login (`email`, `password`) |
| POST | /api/logout | Revoga o token atual |
| GET | /api/livros | Lista os livros |
| POST | /api/livros | Cadastra livro (`titulo`, `autor`, `ano`) |
| GET | /api/livros/{id} | Consulta um livro |
| PUT | /api/livros/{id} | Atualiza um livro |
| DELETE | /api/livros/{id} | Exclui um livro |
| GET | /api/leitores | Lista os leitores |
| POST | /api/leitores | Cadastra leitor (`nome`, `email`, `telefone`) |
| GET | /api/leitores/{id} | Consulta um leitor |
| PUT | /api/leitores/{id} | Atualiza um leitor |
| DELETE | /api/leitores/{id} | Exclui um leitor |
| GET | /api/emprestimos | Lista os empréstimos |
| POST | /api/emprestimos | Registra empréstimo (`livro_id`, `leitor_id`, `data_prevista`) |
| GET | /api/emprestimos/{id} | Consulta um empréstimo |
| PUT | /api/emprestimos/{id} | Registra devolução (`data_devolucao`) ou muda a `data_prevista` |
| DELETE | /api/emprestimos/{id} | Exclui um empréstimo já devolvido |

Apenas `register` e `login` não exigem token. Datas no formato `AAAA-MM-DD`.

## Regras

* Um livro emprestado não pode ser emprestado de novo.
* Cada leitor pode ter no máximo 3 empréstimos ativos e, se tiver atrasos, não pode pegar outro livro.
* O prazo máximo de um empréstimo é de 30 dias.
* Livros e leitores com empréstimos não podem ser excluídos.

## Testes (Postman)

1. Com a API rodando, abra o [Postman](https://www.postman.com) e clique em **Import**.
2. Selecione o arquivo `postman/biblioteca.postman_collection.json`.
3. Execute as requisições na ordem das pastas, ou use **Run collection** na coleção.

O token e os IDs criados são salvos automaticamente em variáveis da coleção, por isso o **Login** deve ser executado antes das outras requisições. A coleção traz os dados de teste e também os casos de erro. Se a API estiver em outro endereço, altere a variável `base_url`.

## Deploy na Vercel (opcional)

O deploy usa o arquivo `Dockerfile.vercel` (container runtime da Vercel) e um banco Postgres, por exemplo o [Neon](https://neon.tech).

1. Na Vercel, importe o repositório e defina **Root Directory** como `api`.
2. Crie um banco Postgres (aba **Storage**, Neon) e copie a connection string.
3. Cadastre as variáveis de ambiente do projeto:

| Variável | Valor |
|---|---|
| `APP_KEY` | gerada com `php artisan key:generate --show` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `DB_CONNECTION` | `pgsql` |
| `DB_URL` | connection string do Postgres |
| `LOG_CHANNEL` | `stderr` |
| `SESSION_DRIVER` | `array` |

4. Crie as tabelas uma vez, a partir da sua máquina, apontando para o banco online:

```bash
DB_CONNECTION=pgsql DB_URL="connection-string" php artisan migrate --force
```

5. Faça o deploy. Não rode o `--seed` no banco online, pois o usuário de teste tem senha pública; use a rota `register`.

Na coleção do Postman, altere a variável `base_url` para `https://SEU-PROJETO.vercel.app/api`.
