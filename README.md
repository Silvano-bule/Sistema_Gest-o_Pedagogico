# Sistema de Gestão Pedagógica (SGP Escolar)

Sistema completo de gestão pedagógica escolar desenvolvido em **PHP puro**, seguindo a arquitetura **MVC** e os princípios da **Programação Orientada a Objetos (POO)**.

Desenvolvido como projeto de TCC, com código simples, organizado e bem comentado.

---

## Tecnologias Utilizadas

- PHP 8.x (puro, sem frameworks)
- MySQL 5.7+
- Bootstrap 5.3
- Bootstrap Icons
- JavaScript básico
- Arquitetura MVC

---

## Estrutura de Pastas

```
sistema-gestao-pedagogica/
├── app/
│   ├── controllers/       # Lógica de controle (recebe, processa, redireciona)
│   ├── models/            # Acesso ao banco de dados (PDO)
│   └── views/             # Templates HTML das páginas
│       ├── auth/          # Tela de login
│       ├── admin/         # Painel do administrador
│       ├── professor/     # Painel do professor
│       ├── aluno/         # Painel do aluno
│       ├── encarregado/   # Painel do encarregado
│       └── layouts/       # Cabeçalho, rodapé, sidebar
├── config/
│   └── database.php       # Configurações do banco de dados
├── public/
│   └── index.php          # Front Controller (ponto de entrada)
├── routes/
│   └── routes.php         # Roteador simples
├── assets/
│   ├── css/style.css      # Estilos personalizados
│   └── js/script.js       # JavaScript do sistema
└── database/
    └── schema.sql         # Script SQL completo
```

---

## Instalação

### Requisitos
- PHP 8.0 ou superior
- MySQL 5.7 ou superior
- Servidor Apache com `mod_rewrite` (XAMPP, Laragon, etc.)
- Extensão PDO_MySQL habilitada no PHP

### Passo a Passo

1. **Copie a pasta** `sistema-gestao-pedagogica` para dentro de `htdocs` (XAMPP) ou `www` (Laragon).

2. **Crie o banco de dados**: Abra o phpMyAdmin e importe o arquivo:
   ```
   database/schema.sql
   ```

3. **Configure a conexão**: Abra `config/database.php` e ajuste:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'gestao_pedagogica');
   define('DB_USER', 'root');
   define('DB_PASS', '');   // sua senha do MySQL
   ```

4. **Acesse o sistema** pelo navegador:
   ```
   http://localhost/sistema-gestao-pedagogica/public/
   ```

---

## Acesso Padrão

| Perfil        | E-mail               | Senha      |
|---------------|----------------------|------------|
| Administrador | admin@escola.com     | admin123   |

> Após logar como admin, cadastre professores, alunos e encarregados com seus respectivos e-mails e senhas.

---

## Funcionalidades

### Administrador
- Cadastro completo de alunos, professores, encarregados
- Gerenciamento de cursos, disciplinas e turmas
- Associação de professores a disciplinas/turmas
- Relatórios de notas e frequência por turma

### Professor
- Visualização das suas disciplinas e turmas
- Lançamento de notas (4 avaliações + média automática)
- Registro de frequência por data

### Aluno
- Consulta do boletim por ano letivo
- Acompanhamento da frequência por disciplina

### Encarregado
- Acompanhamento das notas do educando
- Acompanhamento da frequência do educando

---

## Como Funciona o MVC

- **Model** (`app/models/`): Cada model representa uma tabela. Usa PDO para executar queries SQL de forma segura.
- **Controller** (`app/controllers/`): Recebe as requisições, chama os models e inclui as views.
- **View** (`app/views/`): Arquivos PHP/HTML que exibem os dados ao usuário.
- **Roteador** (`routes/routes.php`): Mapeia a URL `?rota=admin/alunos` para o controller e método correto.
- **Front Controller** (`public/index.php`): Único ponto de entrada do sistema. Inicia a sessão e chama o roteador.

---

## Segurança Implementada

- Senhas criptografadas com `password_hash()` (bcrypt)
- Proteção contra SQL Injection via PDO Prepared Statements
- Controle de acesso por sessão em cada controller
- Saída segura com `htmlspecialchars()` nas views
- Soft delete de usuários (não remove fisicamente)
