<?php
/**
 * CONTROLLER: AlunoController
 *
 * Gerencia a área do aluno:
 * visualizar notas, frequência e dados pessoais.
 * O aluno não pode editar nenhum dado.
 */

require_once __DIR__ . '/../models/Aluno.php';
require_once __DIR__ . '/../models/Nota.php';
require_once __DIR__ . '/../models/Frequencia.php';

class AlunoController
{
    private $alunoModel;
    private $notaModel;
    private $frequenciaModel;
    private $aluno;

    public function __construct()
    {
        $this->verificarAcesso('aluno');

        $this->alunoModel      = new Aluno();
        $this->notaModel       = new Nota();
        $this->frequenciaModel = new Frequencia();

        // Carrega os dados do aluno logado
        $this->aluno = $this->alunoModel->buscarPorUsuarioId($_SESSION['usuario_id']);

        // Se não tem registro em 'alunos', cria automaticamente com matrícula gerada
        if (!$this->aluno) {
            $matricula = $this->alunoModel->gerarMatricula();
            $this->alunoModel->criar($_SESSION['usuario_id'], $matricula, '', '', '', null);
            $this->aluno = $this->alunoModel->buscarPorUsuarioId($_SESSION['usuario_id']);
        }
    }

    /**
     * Painel do aluno — exibe notas e frequência
     */
    public function dashboard(): void
    {
        $aluno       = $this->aluno;
        $anoLetivo   = (int) ($_GET['ano'] ?? date('Y'));
        $notas       = $this->notaModel->buscarPorAluno($aluno['id'], $anoLetivo);
        $frequencias = $this->frequenciaModel->resumoPorAluno($aluno['id']);
        require_once __DIR__ . '/../views/aluno/dashboard.php';
    }

    private function verificarAcesso(string $perfil): void
    {
        if (!isset($_SESSION['usuario_id']) || $_SESSION['perfil'] !== $perfil) {
            header('Location: index.php?rota=login');
            exit;
        }
    }
}
