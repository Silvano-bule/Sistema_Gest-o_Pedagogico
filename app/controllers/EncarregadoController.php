<?php
/**
 * CONTROLLER: EncarregadoController
 *
 * Gerencia a área do encarregado:
 * acompanhar notas e frequência do aluno vinculado.
 */

require_once __DIR__ . '/../models/Encarregado.php';
require_once __DIR__ . '/../models/Nota.php';
require_once __DIR__ . '/../models/Frequencia.php';

class EncarregadoController
{
    private $encarregadoModel;
    private $notaModel;
    private $frequenciaModel;
    private $encarregado;

    public function __construct()
    {
        $this->verificarAcesso('encarregado');

        $this->encarregadoModel = new Encarregado();
        $this->notaModel        = new Nota();
        $this->frequenciaModel  = new Frequencia();

        // Carrega os dados do encarregado logado
        $this->encarregado = $this->encarregadoModel->buscarPorUsuarioId($_SESSION['usuario_id']);

        // Se não tem registro em 'encarregados', cria automaticamente
        if (!$this->encarregado) {
            $this->encarregadoModel->criar($_SESSION['usuario_id'], '', '', null);
            $this->encarregado = $this->encarregadoModel->buscarPorUsuarioId($_SESSION['usuario_id']);
        }
    }

    /**
     * Painel do encarregado — exibe dados do educando
     */
    public function dashboard(): void
    {
        $encarregado = $this->encarregado;
        $notas       = [];
        $frequencias = [];
        $anoLetivo   = (int) ($_GET['ano'] ?? date('Y'));

        // Só busca dados se houver um aluno vinculado
        if (!empty($encarregado['aluno_id'])) {
            $notas       = $this->notaModel->buscarPorAluno($encarregado['aluno_id'], $anoLetivo);
            $frequencias = $this->frequenciaModel->resumoPorAluno($encarregado['aluno_id']);
        }

        require_once __DIR__ . '/../views/encarregado/dashboard.php';
    }

    private function verificarAcesso(string $perfil): void
    {
        if (!isset($_SESSION['usuario_id']) || $_SESSION['perfil'] !== $perfil) {
            header('Location: index.php?rota=login');
            exit;
        }
    }
}
