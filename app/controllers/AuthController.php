<?php
/**
 * CONTROLLER: AuthController
 *
 * Responsável pelo processo de autenticação:
 * exibir o formulário de login, verificar credenciais,
 * redirecionar para a área certa e gerir o registo
 * do primeiro administrador.
 */

require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Database.php';

class AuthController
{
    private $usuarioModel;

    public function __construct()
    {
        $this->usuarioModel = new Usuario();
    }


    /* ================================================================
       LOGIN
       ================================================================ */

    /**
     * Exibe a tela de login.
     * Se o utilizador já está logado, redireciona para a sua área.
     */
    public function exibirLogin(): void
    {
        if (isset($_SESSION['usuario_id'])) {
            $this->redirecionarPorPerfil($_SESSION['perfil']);
        }

        require_once __DIR__ . '/../views/auth/login.php';
    }

    /**
     * Processa o formulário de login.
     *
     * Fluxo:
     * 1. Recebe e-mail e senha do formulário
     * 2. Busca o utilizador no banco pelo e-mail
     * 3. Verifica se a senha está correcta (bcrypt)
     * 4. Salva os dados na sessão
     * 5. Redireciona para a área correcta conforme o perfil
     */
    public function processarLogin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionarPara('login');
        }

        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        /* Validação básica */
        if (empty($email) || empty($senha)) {
            $_SESSION['erro'] = 'Por favor, preencha o e-mail e a senha.';
            $this->redirecionarPara('login');
        }

        /* Busca o utilizador no banco de dados */
        $usuario = $this->usuarioModel->buscarPorEmail($email);

        /*
         * Verifica se o utilizador existe e se a senha está correcta.
         * password_verify() compara a senha digitada com o hash bcrypt guardado.
         */
        if (!$usuario || !password_verify($senha, $usuario['senha'])) {
            $_SESSION['erro'] = 'E-mail ou senha incorrectos. Verifique e tente novamente.';
            $this->redirecionarPara('login');
        }

        /* Verifica se a conta está activa */
        if (isset($usuario['ativo']) && !$usuario['ativo']) {
            $_SESSION['erro'] = 'A sua conta está desactivada. Contacte o administrador.';
            $this->redirecionarPara('login');
        }

        /* Autenticação bem-sucedida — salva dados na sessão */
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['nome']       = $usuario['nome'];
        $_SESSION['email']      = $usuario['email'];
        $_SESSION['perfil']     = $usuario['perfil'];

        /* Redireciona para a área correcta conforme o perfil */
        $this->redirecionarPorPerfil($usuario['perfil']);
    }


    /* ================================================================
       REGISTO DO PRIMEIRO ADMINISTRADOR
       ================================================================ */

    /**
     * Exibe o formulário de registo do primeiro administrador.
     * Só está disponível quando não existe nenhum admin no sistema.
     */
    public function exibirRegistroAdmin(): void
    {
        /* Se já existe um admin, bloqueia o acesso a esta página */
        if (!$this->sistemaPreisaAdmin()) {
            $_SESSION['erro'] = 'O sistema já está configurado. Faça o login normalmente.';
            $this->redirecionarPara('login');
        }

        require_once __DIR__ . '/../views/auth/registro_admin.php';
    }

    /**
     * Processa o formulário de criação do primeiro administrador.
     * Validações: campos obrigatórios, senhas coincidem, e-mail único.
     */
    public function salvarRegistroAdmin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionarPara('auth/registro-admin');
        }

        /* Bloqueia se já existe um admin */
        if (!$this->sistemaPreisaAdmin()) {
            $_SESSION['erro'] = 'O sistema já está configurado. Faça o login normalmente.';
            $this->redirecionarPara('login');
        }

        /* Lê os campos do formulário */
        $nome           = trim($_POST['nome'] ?? '');
        $email          = trim($_POST['email'] ?? '');
        $senha          = $_POST['senha'] ?? '';
        $confirmarSenha = $_POST['confirmar_senha'] ?? '';

        /* ---- Validações ---- */
        if (empty($nome) || empty($email) || empty($senha)) {
            $_SESSION['erro'] = 'Todos os campos com * são obrigatórios.';
            $this->redirecionarPara('auth/registro-admin');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['erro'] = 'O e-mail introduzido não é válido.';
            $this->redirecionarPara('auth/registro-admin');
        }

        if (strlen($senha) < 6) {
            $_SESSION['erro'] = 'A senha deve ter pelo menos 6 caracteres.';
            $this->redirecionarPara('auth/registro-admin');
        }

        if ($senha !== $confirmarSenha) {
            $_SESSION['erro'] = 'As senhas não coincidem. Por favor, verifique.';
            $this->redirecionarPara('auth/registro-admin');
        }

        /* Verifica se o e-mail já está em uso */
        $existente = $this->usuarioModel->buscarPorEmail($email);
        if ($existente) {
            $_SESSION['erro'] = 'Este e-mail já está em uso. Escolha outro.';
            $this->redirecionarPara('auth/registro-admin');
        }

        /* ---- Cria o utilizador no banco ---- */
        /*
         * password_hash() gera um hash bcrypt seguro da senha.
         * Nunca guardamos a senha em texto simples!
         */
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        try {
            $db = Database::getInstancia();
            $stmt = $db->prepare(
                "INSERT INTO usuarios (nome, email, senha, perfil, ativo)
                 VALUES (:nome, :email, :senha, 'admin', 1)"
            );
            $stmt->execute([
                ':nome'  => $nome,
                ':email' => $email,
                ':senha' => $senhaHash,
            ]);

            $userId = (int) $db->lastInsertId();

            /* ---- Faz o login automático após registo ---- */
            $_SESSION['usuario_id'] = $userId;
            $_SESSION['nome']       = $nome;
            $_SESSION['email']      = $email;
            $_SESSION['perfil']     = 'admin';
            $_SESSION['sucesso']    = 'Conta de administrador criada com sucesso! Bem-vindo ao SGP Escolar.';

            $this->redirecionarPara('admin/dashboard');

        } catch (Exception $e) {
            $_SESSION['erro'] = 'Erro ao criar o administrador. Verifique a ligação ao banco de dados.';
            $this->redirecionarPara('auth/registro-admin');
        }
    }


    /* ================================================================
       LOGOUT
       ================================================================ */

    /**
     * Encerra a sessão do utilizador.
     */
    public function logout(): void
    {
        session_destroy();
        $this->redirecionarPara('login');
    }


    /* ================================================================
       MÉTODOS PRIVADOS AUXILIARES
       ================================================================ */

    /**
     * Verifica se o sistema ainda não tem nenhum administrador activo.
     * Usado para proteger a página de registo do primeiro admin.
     */
    private function sistemaPreisaAdmin(): bool
    {
        try {
            $db   = Database::getInstancia();
            $stmt = $db->query("SELECT COUNT(*) AS total FROM usuarios WHERE perfil = 'admin' AND ativo = 1");
            $res  = $stmt->fetch();
            return ((int) $res['total']) === 0;
        } catch (Exception $e) {
            return true; /* Se o banco falhar, permite o registo */
        }
    }

    /**
     * Redireciona o utilizador para a área correcta conforme o perfil.
     */
    private function redirecionarPorPerfil(string $perfil): void
    {
        $destinos = [
            'admin'       => 'admin/dashboard',
            'professor'   => 'professor/dashboard',
            'aluno'       => 'aluno/dashboard',
            'encarregado' => 'encarregado/dashboard',
        ];

        $rota = $destinos[$perfil] ?? 'login';
        $this->redirecionarPara($rota);
    }

    /**
     * Utilitário de redirecionamento HTTP.
     */
    private function redirecionarPara(string $rota): void
    {
        header('Location: index.php?rota=' . $rota);
        exit;
    }
}
