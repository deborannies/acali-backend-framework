# ACALI — Sistema de Gerenciamento de Projetos de Pesquisa

![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat-square&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=flat-square&logo=php)
![TailwindCSS](https://img.shields.io/badge/TailwindCSS-4.x-06B6D4?style=flat-square&logo=tailwindcss)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-16-4169E1?style=flat-square&logo=postgresql)

## 1. Descrição da Aplicação

### O que a aplicação faz e para que serve?
O **ACALI** é uma plataforma web acadêmica voltada para o gerenciamento centralizado de projetos de pesquisa científica. Atualmente, o acompanhamento de orientações acadêmicas ocorre de forma fragmentada em ferramentas genéricas (aplicativos de mensagem instantânea para dúvidas, planilhas avulsas para prazos e pastas dispersas em serviços de nuvem para entregas), provocando perda de histórico, falhas de versionamento e falta de visibilidade sobre o andamento das pesquisas.

O ACALI soluciona esse problema ao integrar, em um único ambiente estruturado:
- **Gestão do Portfólio de Pesquisa:** Criação, edição e acompanhamento do progresso percentual dos projetos ativos e finalizados (**RF_01**, **RF_02**).
- **Gestão de Equipes de Orientação:** Vinculação de estudantes orientandos aos projetos com controle estrito de acesso (**RF_07**).
- **Delegação e Avaliação de Atividades:** Criação de tarefas categorizadas (*Modelagem*, *Fundamentação*, *Documentação*, *Desenvolvimento*) com prazos, indicação de responsável e parecer de avaliação pelo professor orientador (**RF_10**, **RF_12**).
- **Repositório Centralizado de Entregas:** Submissão de arquivos pelos estudantes diretamente nas atividades, com validação de formato/tamanho, atualização automática do status da tarefa e listagem unificada dos documentos do projeto (**RF_13**, **RF_18**).

### Público-Alvo
1. **Professores Pesquisadores (Orientadores / Coordenadores):** Docentes que coordenam grupos de pesquisa, projetos de Iniciação Científica (IC) ou Trabalhos de Conclusão de Curso (TCC) e necessitam de previsibilidade, controle de entregas e histórico organizado.
2. **Estudantes (Orientandos):** Alunos de graduação e pós-graduação vinculados aos projetos que precisam de clareza sobre suas demandas, prazos, critérios de avaliação e local único para submissão de entregas.

---

## 2. Demonstração Visual da Interface

Abaixo está a tela de **Gerenciamento de Atividades e Indicadores de Desempenho do Projeto**, que consolida o cronograma de entregas da equipe, o progresso visual por tarefa, os cartões de métricas (*Taxa de Conclusão*, *Tarefas Ativas* e *Correções Pendentes*) e o formulário de delegação de atividades:

<img width="1284" height="1379" alt="Tela de Gerenciamento de Atividades e Indicadores do Projeto no ACALI" src="https://github.com/user-attachments/assets/3dabb9fa-1f7b-405c-85f2-2f7d9cc42f66" />

> Outras telas da aplicação (Painel *Meus Projetos*, *Visão Geral do Projeto* e *Repositório de Documentos*) podem ser consultadas em [`docs/prototipos.md`](docs/prototipos.md).

---

## 3. Módulos da Disciplina Aplicados na Implementação

Abaixo estão listados os módulos práticos da disciplina aplicados no desenvolvimento do **ACALI** (na mesma ordem em que são apresentados na defesa em vídeo):

1. **Módulo 04 | Roteamento e Ciclo de Vida de uma Request**
   - Organização e separação de responsabilidades entre rotas Web ([`routes/web.php`](routes/web.php)) e API ([`routes/api.php`](routes/api.php)), Controllers enxutos ([`app/Http/Controllers/`](app/Http/Controllers/)), camada de Services dedicada ([`ProjectMetricsService.php`](app/Services/ProjectMetricsService.php) e [`SubmissionStorageService.php`](app/Services/SubmissionStorageService.php)) e Models.
   - Uso integral de **rotas nomeadas** (`projects.index`, `projects.show`, `projects.activities.store`, `submissions.download`, etc.) e agrupamento por recurso e middleware.
   - Manipulação do objeto `Request` para leitura de query strings de filtragem (`?status=active|finished`, `?tab=overview|activities|team|documents`), corpo da requisição e sessão.

2. **Módulo 05 & Módulo 06 | Views com Blade e Estilização com TailwindCSS**
   - Uso do Blade como template engine com acesso seguro a configurações via `config('app.name')`, diretivas condicionais e de repetição aninhadas (`@if`, `@forelse` com `@empty`, `@auth`, `@guest`, `@can`, `@error`).
   - Criação de **Componentes Blade customizados** compostos por classe PHP + view Blade:
     - [`ProjectCard`](app/View/Components/ProjectCard.php) + [`project-card.blade.php`](resources/views/components/project-card.blade.php)
     - [`StatusBadge`](app/View/Components/StatusBadge.php) + [`status-badge.blade.php`](resources/views/components/status-badge.blade.php)
     - [`MetricCard`](app/View/Components/MetricCard.php) + [`metric-card.blade.php`](resources/views/components/metric-card.blade.php)
   - Estilização responsiva com **TailwindCSS**, uso da classe `container`, transições suaves, suporte a **tema claro/escuro (`dark:`)** com alternância persistida e compilação otimizada para produção via Vite (`npm run build`).

3. **Módulo 07 | Forms e Validação de Requisições**
   - Encapsulamento das regras de validação em classes **Form Request** dedicadas em [`app/Http/Requests/`](app/Http/Requests/): [`StoreProjectRequest`](app/Http/Requests/StoreProjectRequest.php), [`UpdateProjectRequest`](app/Http/Requests/UpdateProjectRequest.php), [`StoreActivityRequest`](app/Http/Requests/StoreActivityRequest.php), [`InviteMemberRequest`](app/Http/Requests/InviteMemberRequest.php) e [`StoreSubmissionRequest`](app/Http/Requests/StoreSubmissionRequest.php).
   - Uso de **validações customizadas por Closure** (ex.: validação em `StoreProjectRequest` que exige título com pelo menos duas palavras descritivas; validação em `StoreActivityRequest` que garante que o aluno atribuído pertence à equipe do projeto).
   - Traduções personalizadas de mensagens (`messages()`) e nomes de atributos (`attributes()`), redirecionamento automático com exibição de erros (`@error`) e preservação dos dados preenchidos com o helper `old()`.

4. **Módulo 08 & Módulo 11 | Autenticação de Usuários, Autorização com Policies e Testes de Feature**
   - Fluxo completo de autenticação implementado em [`AuthController.php`](app/Http/Controllers/AuthController.php) com rotas `GET /login`, `POST /login` e `POST /logout`, uso da facade `Auth`, regeneração de sessão, retorno de feedbacks com `with('success' / 'error')` e middleware customizado de perfil [`EnsureUserHasRole.php`](app/Http/Middleware/EnsureUserHasRole.php) (`role:professor`).
   - Autorização baseada em **Policies** ([`ProjectPolicy.php`](app/Policies/ProjectPolicy.php) e [`ActivityPolicy.php`](app/Policies/ActivityPolicy.php)), utilizando lógica booleana, múltiplos argumentos (`User` + `Project` / `Activity`), verificações `can` / `cannot`, diretiva `@can` nas views Blade, bloqueio com `abort(403)` (HTTP 403 Forbidden) tanto em rotas Web quanto em API JSON ([`ProjectSummaryApiController.php`](app/Http/Controllers/Api/ProjectSummaryApiController.php)).
   - Suíte de **Testes Automatizados de Feature** em [`tests/Feature/AcaliCoreTest.php`](tests/Feature/AcaliCoreTest.php) com `RefreshDatabase` cobrindo login, validação, permissões 403 e submissão de arquivos.

5. **Módulo 09 & Módulo 10 | Migrações, Relacionamentos com Eloquent, Integridade e Integração**
   - Versionamento completo do esquema em [`database/migrations/`](database/migrations/) com métodos `up()` e `down()` reversíveis.
   - Relacionamentos Eloquent mapeados nos Models [`User`](app/Models/User.php), [`Project`](app/Models/Project.php), [`Activity`](app/Models/Activity.php) e [`Submission`](app/Models/Submission.php):
     - **One to Many (1:N):** Professor coordena vários projetos (`ownedProjects` / `professor`); Projeto possui várias atividades (`activities`); Atividade possui várias submissões (`submissions`).
     - **Many to Many (N:N) com tabela pivô:** Estudantes vinculados a projetos através da tabela pivô `project_user` (`members` / `memberProjects` com `withPivot('joined_at')` e restrição `unique(['project_id', 'user_id'])`).
   - Métodos de lógica de domínio nos Models (`progressPercentage()`, `hasParticipant()`, `isOverdue()`), **Route Model Binding** nos Controllers e geração de dados realistas com **Factories (`HasFactory`) e Seeders** ([`DatabaseSeeder.php`](database/seeders/DatabaseSeeder.php)).

6. **Módulo 12 | Upload de Arquivos**
   - Submissão de entregas via formulário HTML (`enctype="multipart/form-data"` e `input type="file"`) validando tipos MIME permitidos (`mimes:pdf,doc,docx,zip,png,jpg,jpeg`) e limite máximo de tamanho (`max:10240` — 10 MB) em [`StoreSubmissionRequest.php`](app/Http/Requests/StoreSubmissionRequest.php).
   - Armazenamento no disco público (`Storage::disk('public')`) utilizando geração de nomes únicos com **`$file->hashName()`** em [`SubmissionStorageService.php`](app/Services/SubmissionStorageService.php).
   - Implementação do Observer [`SubmissionObserver.php`](app/Observers/SubmissionObserver.php) registrado via atributo `#[ObservedBy([SubmissionObserver::class])]` no Model `Submission`, garantindo a **exclusão automática do arquivo físico** sempre que uma entrega é removida do banco de dados.

---

## 4. Instruções de Configuração e Execução Local

### Pré-requisitos
- **PHP** >= 8.2 (com extensões `pdo_pgsql` ou `pdo_mysql`, `mbstring`, `xml`, `fileinfo`, `curl`)
- **Composer** >= 2.x
- **PostgreSQL** (ou MySQL/SQLite ajustando o `.env`)
- **Node.js** >= 18.x e **NPM** (opcional caso deseje recompilar os assets do TailwindCSS, que já acompanham build em `public/build`)

### Passo a Passo para Testar Localmente

1. **Clone o repositório e acesse a pasta do projeto:**
   ```bash
   git clone https://github.com/deborannies/acali-backend-framework.git
   cd acali-backend-framework
   ```

2. **Instale as dependências PHP via Composer:**
   ```bash
   composer install
   ```

3. **Configure o arquivo de variáveis de ambiente (`.env`):**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   > Verifique no arquivo `.env` as credenciais do banco de dados (`DB_CONNECTION=pgsql`, `DB_HOST=127.0.0.1`, `DB_PORT=5432`, `DB_DATABASE=acali`, `DB_USERNAME=postgres`, `DB_PASSWORD=...`) e certifique-se de que o banco `acali` exista no seu SGBD.

4. **Execute as Migrations, popule o banco com o Seeder e crie o link simbólico de Storage:**
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

5. **(Opcional) Instale e compile os assets frontend com Vite + TailwindCSS:**
   ```bash
   npm install
   npm run build
   ```

6. **Inicie o servidor local de desenvolvimento:**
   ```bash
   php artisan serve
   ```
   Acesse no navegador: **[http://localhost:8000](http://localhost:8000)**

### Credenciais de Teste Criadas pelo `DatabaseSeeder`

| Perfil | Nome | E-mail | Senha |
|---|---|---|---|
| **Professora Orientadora** | Dra. Elena Machado | `elena.machado@acali.edu.br` | `password` |
| **Estudante Orientando** | Marcos da Silva | `marcos.silva@acali.edu.br` | `password` |
| **Estudante Orientanda** | Letícia da Rocha | `leticia.rocha@acali.edu.br` | `password` |
| **Estudante (Sem Projeto)** | Sarah de Oliveira | `sarah.oliveira@acali.edu.br` | `password` |

### Executando os Testes Automatizados (Feature & Unit)

Para validar todos os fluxos de autenticação, validação por Closure, autorização via Policies (HTTP 403) e upload de arquivos com `hashName()` + `SubmissionObserver`:

```bash
php artisan test
```

---

## 5. Documentação de Engenharia de Software (Checkpoint 1)

Os artefatos de especificação produzidos na primeira etapa permanecem disponíveis no diretório [`/docs`](docs/):
- [Levantamento de Requisitos e Matriz GUT](docs/requisitos.md)
- [Histórias de Usuário e Critérios de Aceitação (BDD)](docs/historias_de_usuario_bdd.md)
- [Modelagem do Banco de Dados (DER)](docs/modelagem.md)
- [Prototipação de Telas em Alta Fidelidade](docs/prototipos.md)
- [Planejamento de Sprints](docs/planejamento.md)
