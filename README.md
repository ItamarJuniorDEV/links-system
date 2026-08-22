# LinksSystem

Aplicação web em Laravel para criar uma página pública de links, com perfil personalizável, autenticação por sessão e métricas de visitas e cliques.

![ci](https://github.com/ItamarJuniorDEV/links-system/actions/workflows/ci.yml/badge.svg)

## Funcionalidades

- cadastro, login, logout, verificação de e-mail e recuperação de senha;
- edição de nome, descrição, foto e handle público;
- criação, edição, exclusão e reordenação de links;
- autorização por proprietário para alteração dos links;
- página pública em `/{handle}`;
- redirecionamento por `/l/{link}` com registro de clique;
- analytics de cliques e visualizações de perfil;
- rate limit no login;
- validação com Form Requests e regra própria para handles.

## Stack

- PHP 8.2+
- Laravel 12
- Blade
- Tailwind CSS 4 + DaisyUI 5
- Vite
- SQLite
- PHPUnit
- Docker
- GitHub Actions

## Como executar

```bash
git clone https://github.com/ItamarJuniorDEV/links-system.git
cd links-system
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan storage:link
```

Em terminais separados:

```bash
npm run dev
php artisan serve
```

A aplicação fica disponível em `http://localhost:8000`.

Também é possível iniciar o ambiente com Docker:

```bash
docker compose up --build
```

## Rotas principais

| Método | Rota | Acesso | Uso |
| --- | --- | --- | --- |
| GET/POST | `/register`, `/login` | público | Cadastro e autenticação |
| GET/POST | `/forgot-password`, `/reset-password` | público | Recuperação de senha |
| GET | `/` | verificado | Dashboard |
| GET/POST | `/links/create` | verificado | Cadastro de link |
| GET/PUT | `/links/{link}/edit` | proprietário | Edição |
| DELETE | `/links/{link}` | proprietário | Exclusão |
| PATCH | `/links/{link}/up`, `/links/{link}/down` | proprietário | Reordenação |
| GET/PUT | `/profile` | verificado | Perfil |
| GET | `/analytics` | verificado | Métricas |
| GET | `/l/{link}` | público | Registra clique e redireciona |
| GET | `/{handle}` | público | Perfil público |

## Integridade e segurança

A autorização de alteração dos links é feita pela `LinkPolicy`. Os models mantêm listas explícitas de atributos graváveis, evitando liberação global de mass assignment. A reordenação bloqueia e atualiza os links do usuário dentro de uma transação para que a troca de posições não fique parcialmente persistida.

Os dados de analytics guardam um hash do IP, em vez do endereço bruto. O login possui limitação de tentativas por combinação de e-mail e IP.

## Testes e CI

```bash
php artisan test
```

A suíte cobre autenticação, verificação de e-mail, recuperação de senha, autorização entre usuários, CRUD e reordenação de links, perfil público, registro de cliques/visitas e analytics.

O CI executa build dos assets, Pint e testes. O workflow de segurança executa auditoria do `composer.lock` e Gitleaks no histórico do repositório.

## Licença

MIT. Consulte `LICENSE`.
