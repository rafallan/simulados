# Sistema de Simulados

Aplicação web para criação, administração e aplicação de simulados online. O sistema permite que administradores cadastrem provas com perguntas e alternativas, publiquem simulados para usuários autenticados, acompanhem tentativas respondidas e consultem métricas de desempenho.

## Visão Geral

O projeto foi construído com Laravel, Inertia.js e Vue, usando uma experiência de SPA sem abrir mão das rotas, controllers, validações e recursos do ecossistema Laravel.

O sistema possui dois fluxos principais:

- **Usuário comum:** acessa simulados publicados, responde provas dentro do limite de tentativas e consulta seus resultados.
- **Administrador:** gerencia simulados, usuários, papéis, permissões, relatórios e regras de negócio do sistema.

## Funcionalidades

### Área do Usuário

- Dashboard com simulados disponíveis, tentativas finalizadas, melhor nota e média pessoal.
- Listagem de simulados publicados.
- Resposta de simulados com perguntas e alternativas.
- Bloqueio automático quando o limite de tentativas é atingido.
- Visualização do resultado com acertos, erros, nota e correção.

### Administração

- Dashboard operacional com métricas gerais do sistema.
- Cadastro, edição, visualização e exclusão de simulados.
- Controle de status dos simulados: `Rascunho`, `Publicado` e `Arquivado`.
- Gerenciamento de usuários.
- Gerenciamento de papéis e permissões com Spatie Laravel Permission.
- Relatório de simulados respondidos.
- Página interna de documentação com regras de negócio.

### Autenticação e Segurança

- Login, cadastro, recuperação de senha e confirmação de senha com Laravel Fortify.
- Suporte a autenticação em dois fatores.
- Suporte a passkeys.
- Áreas administrativas protegidas por role `Admin`.

## Stack

- **PHP:** 8.3+
- **Laravel:** 13
- **Inertia Laravel:** 3
- **Vue:** 3
- **Inertia Vue:** 3
- **Tailwind CSS:** 4
- **Laravel Fortify:** autenticação
- **Laravel Wayfinder:** geração de rotas TypeScript
- **Spatie Laravel Permission:** papéis e permissões
- **Pest:** testes automatizados
- **MySQL:** banco de dados da aplicação

## Requisitos

- PHP 8.3 ou superior
- Composer
- Node.js e npm
- MySQL 8 ou compatível

Durante o desenvolvimento local deste projeto, a aplicação foi usada em:

- Aplicação: `http://localhost:8000`
- Banco MySQL: `localhost:3306`

## Instalação

Clone o repositório:

```bash
git clone <url-do-repositorio>
cd simulados
```

Instale as dependências PHP:

```bash
composer install
```

Instale as dependências JavaScript:

```bash
npm install
```

Crie o arquivo de ambiente:

```bash
cp .env.example .env
```

Gere a chave da aplicação:

```bash
php artisan key:generate
```

Configure o banco no `.env`:

```env
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=simulados
DB_USERNAME=root
DB_PASSWORD=
```

Crie o banco no MySQL antes de rodar as migrations.

Execute as migrations:

```bash
php artisan migrate
```

Gere as rotas TypeScript do Wayfinder, caso necessário:

```bash
php artisan wayfinder:generate
```

## Executando o Projeto

Em um terminal, inicie o servidor Laravel:

```bash
php artisan serve --host=localhost --port=8000
```

Em outro terminal, inicie o Vite:

```bash
npm run dev
```

Acesse:

```text
http://localhost:8000
```

## Scripts Úteis

Rodar build dos assets:

```bash
npm run build
```

Formatar arquivos do frontend:

```bash
npm run format
```

Verificar tipos do Vue/TypeScript:

```bash
npm run types:check
```

Formatar PHP com Pint:

```bash
vendor/bin/pint
```

Rodar testes:

```bash
php artisan test
```

## Regras de Negócio

### Simulados

Cada simulado possui:

- Nome
- Assunto
- Descrição opcional
- Quantidade de perguntas
- Quantidade de respostas por pergunta
- Limite de tentativas por usuário
- Status

Status disponíveis:

- **Rascunho:** usado durante a criação; não fica disponível para resposta.
- **Publicado:** disponível para usuários autenticados responderem.
- **Arquivado:** mantém o registro histórico, mas bloqueia novas respostas.

Regras principais:

- A quantidade de perguntas cadastradas deve ser exatamente igual ao total definido no simulado.
- Cada pergunta deve ter exatamente a quantidade de alternativas definida no simulado.
- Cada pergunta deve ter exatamente uma resposta correta.
- Cada pergunta pode ter explicação opcional para exibição na correção.
- A quantidade de alternativas por pergunta deve ficar entre 3 e 5.
- O limite de tentativas por usuário deve ficar entre 1 e 100.
- Apenas simulados publicados podem ser respondidos.

### Tentativas

Cada tentativa registra:

- Simulado respondido
- Usuário
- Data de início
- Data de fim
- Quantidade de acertos
- Quantidade de erros
- Nota

Regras principais:

- Uma tentativa só é contabilizada no relatório quando possui data de fim.
- A nota é calculada em escala de 0 a 10.
- A nota considera a proporção entre acertos e total de perguntas.
- O usuário não pode responder além do limite configurado no simulado.
- Cada pergunta respondida fica vinculada à alternativa selecionada.

### Relatórios

O relatório administrativo de simulados respondidos exibe:

- Total de tentativas finalizadas
- Quantidade de usuários distintos que responderam
- Média geral das notas
- Simulado respondido
- Usuário que respondeu
- Acertos
- Erros
- Nota
- Data da resposta

### Acessos

As áreas administrativas são liberadas apenas para usuários com a role:

```text
Admin
```

Administradores podem gerenciar:

- Simulados
- Relatórios
- Usuários
- Papéis
- Permissões
- Documentação interna de regras do sistema

## Estrutura Principal

```text
app/
  Http/Controllers/
    Admin/
    DashboardController.php
    SimuladoController.php
    SimuladoRespostaController.php
  Models/
    Simulado.php
    Pergunta.php
    Resposta.php
    TentativaSimulado.php
    RespostaTentativaSimulado.php

resources/js/
  pages/
    Dashboard.vue
    Welcome.vue
    simulados/
    admin/
    auth/
  components/
  routes/
  actions/

routes/
  web.php

database/
  migrations/
  factories/
```

## Rotas Principais

- `/` - página inicial pública
- `/login` - autenticação
- `/register` - cadastro
- `/dashboard` - painel do usuário ou administrador
- `/simulados` - listagem de simulados publicados
- `/simulados/{simulado}/responder` - resposta e correção de simulado
- `/tentativas-simulado/{tentativa}` - resultado de tentativa
- `/admin/simulados` - gestão de simulados
- `/admin/users` - gestão de usuários
- `/admin/roles` - gestão de papéis
- `/admin/permissions` - gestão de permissões
- `/admin/relatorios/simulados-respondidos` - relatório de respostas
- `/admin/documentacao` - regras do sistema

## Observações para Desenvolvimento

- Sempre que alterar rotas Laravel usadas no frontend, gere novamente o Wayfinder:

```bash
php artisan wayfinder:generate
```

- Sempre que alterar arquivos Vue/TypeScript em produção, gere o build:

```bash
npm run build
```

- O projeto usa MySQL no ambiente local. Caso os testes estejam configurados para SQLite em memória, o PHP precisa ter `pdo_sqlite` habilitado.

## Licença

Este projeto utiliza a licença MIT.
