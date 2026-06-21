# Fluxo do Projeto SGP Escolar

Este documento explica como o projeto começa, como a requisição é processada e como as partes principais se conectam.

## 1. Visão geral do projeto

O sistema é construído com uma arquitetura simples parecida com MVC:

- `public/index.php` é o **front controller**. Todas as requisições passam por ele.
- `routes/routes.php` é o **roteador**. Ele mapeia cada valor de `?rota=...` para um controller e método.
- `app/controllers/` contém os **controllers**. Cada controller recebe a requisição, usa modelos e carrega views.
- `app/models/` contém os **models**. Eles falam com o banco de dados.
- `app/views/` contém as **views** de HTML/PHP.
- `public/assets/` contém arquivos estáticos como CSS e JavaScript.

## 2. Início do fluxo: `public/index.php`

Quando você abre o sistema no navegador, o Apache ou o servidor local aponta para `public/index.php`.

O que acontece neste arquivo:

1. `session_start()` é chamado para permitir login e mensagens de sessão.
2. Define a constante `ROOT` como a raiz do projeto (pasta acima de `public`).
3. Muda o diretório de trabalho para `ROOT` com `chdir(ROOT)`. Isso garante que `require_once` use caminhos corretos.
4. Inclui `routes/routes.php` para processar a rota.

Portanto, tudo começa ali: a requisição sempre entra pelo `public/index.php`.

## 3. Roteador: `routes/routes.php`

Este arquivo lê o parâmetro `rota` da URL:

- `index.php?rota=home`
- `index.php?rota=login`
- `index.php?rota=admin/dashboard`

Se não houver `rota`, a rota padrão é `home`.

Em seguida, existe um array `$rotas` que associa cada rota a um controller e método:

- `'home' => ['HomeController', 'index']`
- `'login' => ['AuthController', 'exibirLogin']`
- `'auth/login' => ['AuthController', 'processarLogin']`
- `'admin/dashboard' => ['AdminController', 'dashboard']`
- ...

Fluxo interno do roteador:

1. Verifica se a rota existe em `$rotas`.
2. Carrega o arquivo do controller correspondente em `app/controllers/`.
3. Instancia o controller.
4. Chama o método do controller, passando `id` se existir.
5. Se a rota não existir, redireciona para `home`.

## 4. Controle da sessão e autenticação

O sistema usa `$_SESSION` para guardar as informações do utilizador:

- `$_SESSION['usuario_id']`
- `$_SESSION['nome']`
- `$_SESSION['email']`
- `$_SESSION['perfil']`

O perfil pode ser:

- `admin`
- `professor`
- `aluno`
- `encarregado`

### AuthController

O `AuthController` trata:

- exibir o formulário de login (`exibirLogin`)
- processar o login (`processarLogin`)
- exibir o registro do primeiro administrador (`exibirRegistroAdmin`)
- salvar o registro do primeiro admin (`salvarRegistroAdmin`)
- logout (`logout`)

#### Login

No `processarLogin()`:

1. Valida se os campos foram enviados.
2. Usa `Usuario::buscarPorEmail()` para buscar o usuário no banco.
3. Verifica a senha com `password_verify()`.
4. Armazena dados na sessão se estiver correto.
5. Redireciona para a área certa de acordo com o perfil.

#### Primeiro administrador

O projeto verifica se já existe um administrador no banco.
Se não existir, a página inicial pública mostra um aviso para configurar o sistema.

O `salvarRegistroAdmin()`:

1. Valida o formulário.
2. Checa se já não existe admin.
3. Cria o usuário admin no banco.
4. Faz login automático e redireciona para `admin/dashboard`.

## 5. Controllers principais

### HomeController

Exibe a página inicial pública em `views/home/index.php`.
Se o usuário já estiver logado, ele redireciona para o dashboard adequado:

- admin -> `admin/dashboard`
- professor -> `professor/dashboard`
- aluno -> `aluno/dashboard`
- encarregado -> `encarregado/dashboard`

Também verifica se o sistema precisa de um primeiro admin.

### AdminController

Responsável por todas as páginas de administração:

- dashboard do administrador
- gestão de administradores
- gestão de alunos
- gestão de professores
- gestão de encarregados
- gestão de cursos
- gestão de disciplinas
- gestão de turmas
- gestão de salas
- relatórios de notas, frequência, boletim e pauta

Cada método do `AdminController` carrega views dentro de `app/views/admin/...`.

### ProfessorController

Responsável pelas páginas do professor:

- `professor/dashboard`
- `professor/notas`
- `professor/frequencia`

### AlunoController

Responsável pela página do aluno:

- `aluno/dashboard`

### EncarregadoController

Responsável pela página do encarregado:

- `encarregado/dashboard`

## 6. Models e banco de dados

### Database.php

A classe `Database` cria a conexão com MySQL usando PDO.
Ela usa o padrão Singleton para garantir apenas uma conexão por requisição.

As configurações de banco estão em `config/database.php`:

- `DB_HOST`
- `DB_NAME`
- `DB_USER`
- `DB_PASS`
- `DB_CHARSET`

### Usuario.php

O model `Usuario` contém operações como:

- buscar usuário por e-mail (`buscarPorEmail`)
- buscar usuário por ID (`buscarPorId`)
- listar por perfil (`listarPorPerfil`)
- criar usuário (`criar`)
- atualizar usuário (`atualizar`)
- remover usuário (`remover`)
- verificar senha (`verificarSenha`)

Esse model é usado principalmente no `AuthController` e em funcionalidades administrativas.

## 7. Views e templates

As páginas HTML/PHP estão em `app/views/`.

Há também um conjunto de layouts em `app/views/layouts/`:

- `header.php` — inclui `<head>` e o link para CSS.
- `footer.php` — inclui `<script>` e fecha o HTML.
- `sidebar_admin.php` — menu lateral para admin.
- `sidebar_professor.php` — menu lateral para professor.

A maioria das views dos dashboards inclui esses layouts para ter o template comum.

## 8. Assets estáticos

O CSS principal está em:

- `public/assets/css/style.css`

O JavaScript do projeto está em:

- `public/assets/js/script.js`

As views carregam estes arquivos usando caminhos relativos ao front controller.

## 9. Exemplo de fluxo completo

### 9.1 Acessar a página inicial

1. O navegador abre `public/index.php?rota=home`.
2. `index.php` inclui `routes/routes.php`.
3. O roteador chama `HomeController::index()`.
4. O controller carrega `views/home/index.php`.

### 9.2 Fazer login

1. O usuário abre `public/index.php?rota=login`.
2. O roteador chama `AuthController::exibirLogin()`.
3. O formulário é exibido em `views/auth/login.php`.
4. Após enviar, o formulário envia para `public/index.php?rota=auth/login`.
5. O roteador chama `AuthController::processarLogin()`.
6. Se correto, salva dados em `$_SESSION` e redireciona para o dashboard correto.

### 9.3 Acesso ao dashboard do admin

1. O admin acessa `public/index.php?rota=admin/dashboard`.
2. O roteador chama `AdminController::dashboard()`.
3. O controller carrega `views/admin/dashboard.php`.

## 10. Como entender o código para a defesa

- Comece pelo `public/index.php`: este é o ponto de partida.
- Veja o roteador em `routes/routes.php`: ele mostra todas as rotas do sistema.
- Abra um controller pequeno, como `HomeController` ou `AuthController`, para ver como as requisições são tratadas.
- Identifique onde cada controller carrega a view.
- Veja o modelo `Database.php` para entender a conexão com o banco.
- Veja `Usuario.php` para entender como o login funciona.

### Dica
Para explicar bem, diga que o projeto funciona assim:

1. Requisição chega em `public/index.php`.
2. O roteador lê `?rota` e escolhe controller/metodo.
3. O controller faz lógica, consulta o banco se necessário e carrega uma view.
4. A view monta o HTML e mostra o resultado ao usuário.

---

Se você quiser, posso também criar um segundo arquivo com exemplos de fluxos específicos: `login`, `registro do primeiro admin`, `admin cadastra aluno`, e `professor lança notas`.