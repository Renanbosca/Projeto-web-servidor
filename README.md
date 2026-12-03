# PROJETO GERENCIAMENTO SISTEMA BIBLIOTECA

## Integrantes e atividades
* **Renan Henrique dos Santos Bosca:**
  * PARTE 1: Desenvolvimento front-end (views), escrita do README e revisão de códigos.
  * PARTE 2: Reestruturação para Orientação a Objetos (OO), integração com PDO e criação da base de dados relacional (MySQL).
  * PARTE 3: coleção de testes do Postman, preparação do deploy (estava em pc diferente por isso nao fez commit, enviou por Whatsapp sua parte).
* **Henrique Menezes Tressoldi:**
  * PARTE 1: Desenvolvimento back-end (Lógica, Controladores e Regras de Negócio).
  * PARTE 2: Integração do composer ao projeto e implementação do sistema de Rotas.
  * PARTE 3: API em Laravel (migrations, models, controllers, validações, autenticação com Sanctum e rotas)  e documentação.

## Aplicação publicada
| Aplicação | Endereço |
|---|---|
| Sistema web (telas) | https://biblioteca-web-mocha.vercel.app |
| API | https://biblioteca-api-one.vercel.app/api |

Publicados na Vercel, os dois usam o mesmo banco PostgreSQL (Neon): o que é cadastrado no site aparece na API, e uma conta criada no site também faz login na API. O endereço da API sem uma rota não tem página.

## Sobre o Projeto
Sistema para o controle de livros, leitores, usuários e empréstimos de uma biblioteca, dividido em duas aplicações:

* **Sistema web (partes 1 e 2), na raiz do repositório:** desenvolvido em PHP no padrão MVC (Model-View-Controller). Na segunda fase, foi refatorado para Orientação a Objetos e passou a utilizar PDO com banco de dados MySQL.
* **API (parte 3), na pasta `api/`:** Web Service em Laravel para que empresas terceiras se conectem ao sistema. Todas as respostas são em JSON e a autenticação é feita com Laravel Sanctum.

Rodando localmente, cada aplicação tem o seu próprio banco de dados (MySQL no sistema web e SQLite na API). Na versão publicada, as duas compartilham o mesmo banco.

## Funcionalidades
* **Autenticação:** registro de usuários e login. No sistema web as páginas são protegidas por sessão; na API, por token.
* **Painel (web):** resumo com o total de livros, leitores, empréstimos ativos e alerta de atrasos.
* **Livros:** gestão completa do acervo (CRUD).
* **Leitores:** gestão de leitores.
* **Empréstimos:** registro de empréstimos, prazos, atrasos e devoluções.

### Regras de negócio
* Um livro emprestado não pode ser emprestado de novo.
* Cada leitor pode ter no máximo 3 empréstimos ativos e, se tiver atrasos, não pode pegar outro livro.
* O prazo máximo de um empréstimo é de 30 dias.
* Livros e leitores com empréstimos não podem ser excluídos.

## Estrutura de pastas
| Pasta ou arquivo | Conteúdo |
|---|---|
| `controller/`, `models/`, `views/`, `includes/`, `css/` | Sistema web |
| `index.php` | Rotas do sistema web |
| `bibliotecaphp.sql` | Banco de dados do sistema web |
| `api/app/` | Models e controllers da API |
| `api/routes/api.php` | Rotas da API |
| `api/database/` | Migrations e dados de teste da API |
| `api/postman/` | Coleção de testes do Postman |

## Sistema web

### Requisitos
* PHP 8.0 ou superior.
* Servidor Web (Apache através do XAMPP).
* Servidor de banco de dados (MySQL através do XAMPP).
* Composer (gerenciador de dependências do PHP).

### Como executar
1. Clone este repositório na pasta raiz do seu servidor web (ex: pasta `htdocs` no XAMPP).
2. Ligue os serviços **Apache** e **MySQL** no painel de controle do XAMPP.
3. Abra o gerenciador de banco de dados (ex: `http://localhost/phpmyadmin`) e crie um banco chamado `bibliotecaphp`.
4. Importe o arquivo `bibliotecaphp.sql` para criar as tabelas e inserir os dados de teste.
5. Na pasta raiz do projeto, instale as dependências:
   ```bash
   composer install
   ```
6. Acesse pelo navegador (ex: `http://localhost/login`, ajustando a porta ou o caminho conforme o seu ambiente).

## API

### Requisitos
* PHP 8.3 ou superior (com SQLite habilitado) e Composer, ou apenas o Docker.

O banco de dados é o SQLite, então não é preciso instalar servidor de banco. O PHP 8.2, presente em algumas versões do XAMPP, não é suficiente para esta versão do Laravel.

### Como executar
Dentro da pasta `api`:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Se o `migrate` perguntar se deve criar o arquivo do banco, responda `yes`. A API fica em `http://localhost:8000/api`.

Com Docker, sem instalar o PHP (também dentro da pasta `api`):

```bash
docker run --rm -it -p 8000:8000 -v "${PWD}:/app" -w /app composer sh -c "composer install && cp .env.example .env && php artisan key:generate && php artisan migrate:fresh --seed --force && php artisan serve --host=0.0.0.0"
```

Para voltar o banco aos dados de teste: `php artisan migrate:fresh --seed`.

### Autenticação
Faça o login e envie o token recebido no cabeçalho das outras requisições:

```
Authorization: Bearer SEU_TOKEN
Accept: application/json
```

Usuário de teste: `teste@biblioteca.com` / `senha123`

### Padrão de resposta
```json
{
    "status": "sucesso",
    "message": "Livro cadastrado com sucesso.",
    "data": {}
}
```

Em erros o `status` é `erro`. Códigos usados: 200, 201, 401 (não autenticado), 404 (não encontrado), 409 (regra de negócio) e 422 (dados inválidos, com os campos em `data`).

### Rotas
Apenas `register` e `login` não exigem token. Datas no formato `AAAA-MM-DD`.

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

### Testes (Postman)
1. Com a API rodando, abra o [Postman](https://www.postman.com) e clique em **Import**.
2. Selecione o arquivo `api/postman/biblioteca.postman_collection.json`.
3. Execute as requisições na ordem das pastas, ou use **Run collection** na coleção.

O token e os IDs criados são salvos automaticamente em variáveis da coleção, por isso o **Login** deve ser executado antes das outras requisições. A coleção traz os dados de teste e também os casos de erro. Se a API estiver em outro endereço, altere a variável `base_url`.

### Deploy na Vercel (opcional)
O deploy usa o arquivo `api/Dockerfile.vercel` (container runtime da Vercel) e um banco Postgres, por exemplo o [Neon](https://neon.tech).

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

### Deploy do sistema web
O sistema web é um segundo projeto na Vercel, na raiz do repositório, usando `Dockerfile.vercel` e `Caddyfile.vercel`. Basta conectar a ele o mesmo banco Postgres da API (variável `DATABASE_URL`), depois de rodar as migrations da API.

## Bugs e particularidades
* **Views (web):** ao abrir a pasta `views` no VS Code, pode aparecer o aviso de variáveis não inicializadas, mas o sistema funciona normalmente.
* **Banco de dados:** localmente, a API (SQLite) não compartilha dados com o MySQL do sistema web. Isso só acontece na versão publicada.
* **Sessão no site publicado:** depois de um tempo sem uso, pode ser necessário fazer login novamente, e o primeiro acesso é mais lento.
* **Usuário de teste:** `teste@biblioteca.com` existe apenas na execução local. Online, crie uma conta.
* **Validação na API:** as mensagens de validação de cada campo estão em inglês, o padrão do Laravel.
