<?php
/**
 * CONTROLLER: HomeController
 *
 * Exibe a página inicial pública do sistema.
 * Verifica se já existe algum administrador registado.
 * Caso não exista, mostra aviso de instalação e botão para criar o primeiro admin.
 */

require_once __DIR__ . '/../models/Database.php';

class HomeController
{
    /**
     * Exibe a página de boas-vindas (pública, sem login necessário)
     */
    public function index(): void
    {
        /* Se o utilizador já está logado, redireciona para a sua área */
        if (isset($_SESSION['usuario_id'])) {
            $perfil = $_SESSION['perfil'] ?? '';
            $destinos = [
                'admin'       => 'admin/dashboard',
                'professor'   => 'professor/dashboard',
                'aluno'       => 'aluno/dashboard',
                'encarregado' => 'encarregado/dashboard',
            ];
            $rota = $destinos[$perfil] ?? 'login';
            header('Location: index.php?rota=' . $rota);
            exit;
        }

        /*
         * Verifica se o sistema já tem pelo menos um administrador.
         * Se não tiver, o botão "Configurar Sistema" aparece na página inicial.
         */
        $precisaCadastrarAdmin = true;

        try {
            $db   = Database::getInstancia();
            $stmt = $db->query("SELECT COUNT(*) AS total FROM usuarios WHERE perfil = 'admin' AND ativo = 1");
            $res  = $stmt->fetch();
            $precisaCadastrarAdmin = ((int) $res['total']) === 0;
        } catch (Exception $e) {
            /* Banco não configurado ainda — mostra a página sem dados */
            $precisaCadastrarAdmin = true;
        }

        require_once __DIR__ . '/../views/home/index.php';
    }

    public function cursos(): void
    {
        $this->exibirPagina('cursos');
    }

    public function historico(): void
    {
        $this->exibirPagina('historico');
    }

    public function atividades(): void
    {
        $this->exibirPagina('atividades');
    }

    public function professores(): void
    {
        $this->exibirPagina('professores');
    }

    private function exibirPagina(string $view): void
    {
        if (isset($_SESSION['usuario_id'])) {
            $perfil = $_SESSION['perfil'] ?? '';
            $destinos = [
                'admin'       => 'admin/dashboard',
                'professor'   => 'professor/dashboard',
                'aluno'       => 'aluno/dashboard',
                'encarregado' => 'encarregado/dashboard',
            ];
            $rota = $destinos[$perfil] ?? 'login';
            header('Location: index.php?rota=' . $rota);
            exit;
        }

        $precisaCadastrarAdmin = true;

        try {
            $db   = Database::getInstancia();
            $stmt = $db->query("SELECT COUNT(*) AS total FROM usuarios WHERE perfil = 'admin' AND ativo = 1");
            $res  = $stmt->fetch();
            $precisaCadastrarAdmin = ((int) $res['total']) === 0;
        } catch (Exception $e) {
            $precisaCadastrarAdmin = true;
        }

        require_once __DIR__ . '/../views/home/' . $view . '.php';
    }
}
