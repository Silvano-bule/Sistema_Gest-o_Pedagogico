<?php
/**
 * CONTROLLER: ProfessorController
 *
 * Gerencia as operações exclusivas do professor:
 * visualizar disciplinas, lançar notas e registrar frequência.
 */

require_once __DIR__ . '/../models/Professor.php';
require_once __DIR__ . '/../models/Aluno.php';
require_once __DIR__ . '/../models/Disciplina.php';
require_once __DIR__ . '/../models/Turma.php';
require_once __DIR__ . '/../models/Nota.php';
require_once __DIR__ . '/../models/Frequencia.php';
require_once __DIR__ . '/../models/Recuperacao.php';
require_once __DIR__ . '/../models/Configuracao.php';
require_once __DIR__ . '/../models/Log.php';

class ProfessorController
{
    private $professorModel;
    private $alunoModel;
    private $notaModel;
    private $frequenciaModel;
    private $turmaModel;
    private $recuperacaoModel;
    private $configuracaoModel;
    private $logModel;

    private $professor;

    public function __construct()
    {
        $this->verificarAcesso('professor');

        $this->professorModel    = new Professor();
        $this->alunoModel        = new Aluno();
        $this->notaModel         = new Nota();
        $this->frequenciaModel   = new Frequencia();
        $this->turmaModel        = new Turma();
        $this->recuperacaoModel  = new Recuperacao();
        $this->configuracaoModel = new Configuracao();
        $this->logModel          = new Log();

        $this->professor = $this->professorModel->buscarPorUsuarioId($_SESSION['usuario_id']);

        // Se o perfil existe na tabela usuarios mas ainda não tem registro
        // em 'professores', cria o registro automaticamente
        if (!$this->professor) {
            $this->professorModel->criar($_SESSION['usuario_id'], '', '');
            $this->professor = $this->professorModel->buscarPorUsuarioId($_SESSION['usuario_id']);
        }
    }

    /**
     * Painel do professor — exibe suas disciplinas e turmas
     */
    public function dashboard(): void
    {
        $disciplinas = $this->professorModel->listarDisciplinas($this->professor['id']);
        $professor   = $this->professor;
        require_once __DIR__ . '/../views/professor/dashboard.php';
    }

    /**
     * Exibe o formulário para lançar notas de uma turma/disciplina
     */
    public function formNotas(): void
    {
        $turmaId      = (int) ($_GET['turma_id'] ?? 0);
        $disciplinaId = (int) ($_GET['disciplina_id'] ?? 0);
        $anoLetivo    = (int) ($_GET['ano_letivo'] ?? date('Y'));

        if (!$turmaId || !$disciplinaId) {
            $this->redirecionar('professor/dashboard');
        }

        $alunos = $this->alunoModel->listarPorTurma($turmaId);
        $notas  = $this->notaModel->listarPorTurmaEDisciplina($turmaId, $disciplinaId, $anoLetivo);

        // Cria um mapa de notas por aluno para facilitar o acesso na view
        $notasPorAluno = [];
        foreach ($notas as $nota) {
            $notasPorAluno[$nota['aluno_id']] = $nota;
        }

        $turma = $this->turmaModel->buscarPorId($turmaId);
        require_once __DIR__ . '/../views/professor/notas/form.php';
    }

    /**
     * Processa e salva o lançamento de notas
     */
    public function salvarNotas(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('professor/dashboard');
        }

        $turmaId      = (int) ($_POST['turma_id'] ?? 0);
        $disciplinaId = (int) ($_POST['disciplina_id'] ?? 0);
        $anoLetivo    = (int) ($_POST['ano_letivo'] ?? date('Y'));
        $notasPost    = $_POST['notas'] ?? [];

        foreach ($notasPost as $alunoId => $valores) {
            $componentes = [
                'mac1' => (float) ($valores['mac1'] ?? 0),
                'pp1'  => (float) ($valores['pp1'] ?? 0),
                'pt1'  => (float) ($valores['pt1'] ?? 0),
                'mac2' => (float) ($valores['mac2'] ?? 0),
                'pp2'  => (float) ($valores['pp2'] ?? 0),
                'pt2'  => (float) ($valores['pt2'] ?? 0),
                'mac3' => (float) ($valores['mac3'] ?? 0),
                'pp3'  => (float) ($valores['pp3'] ?? 0),
                'pt3'  => (float) ($valores['pt3'] ?? 0),
            ];
            $this->notaModel->salvar((int)$alunoId, $disciplinaId, $turmaId, $componentes, $anoLetivo);
        }

        $_SESSION['sucesso'] = 'Notas salvas com sucesso!';
        $this->redirecionar('professor/notas&turma_id=' . $turmaId . '&disciplina_id=' . $disciplinaId . '&ano_letivo=' . $anoLetivo);
    }

    /**
     * Exibe o formulário para registrar frequência
     */
    public function formFrequencia(): void
    {
        $turmaId      = (int) ($_GET['turma_id'] ?? 0);
        $disciplinaId = (int) ($_GET['disciplina_id'] ?? 0);

        if (!$turmaId || !$disciplinaId) {
            $this->redirecionar('professor/dashboard');
        }

        $alunos      = $this->alunoModel->listarPorTurma($turmaId);
        $turma       = $this->turmaModel->buscarPorId($turmaId);
        $historico   = $this->frequenciaModel->listarPorTurmaEDisciplina($turmaId, $disciplinaId);
        $dataHoje    = date('Y-m-d');
        require_once __DIR__ . '/../views/professor/frequencia/form.php';
    }

    /**
     * Processa e salva o registro de frequência (com suporte a justificação)
     */
    public function salvarFrequencia(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('professor/dashboard');
        }

        $turmaId      = (int) ($_POST['turma_id'] ?? 0);
        $disciplinaId = (int) ($_POST['disciplina_id'] ?? 0);
        $data         = $_POST['data'] ?? date('Y-m-d');
        $presencas    = $_POST['presencas'] ?? [];
        $justificadas = $_POST['justificadas'] ?? [];
        $justificacoes = $_POST['justificacoes'] ?? [];
        $alunos       = $this->alunoModel->listarPorTurma($turmaId);

        foreach ($alunos as $aluno) {
            $alunoId     = $aluno['id'];
            $presente    = isset($presencas[$alunoId]) ? 1 : 0;
            $justificada = isset($justificadas[$alunoId]) ? 1 : 0;
            $justificacao = trim($justificacoes[$alunoId] ?? '');

            // Falta só pode ser justificada se o aluno esteve ausente
            if ($presente === 1) {
                $justificada  = 0;
                $justificacao = '';
            }

            $this->frequenciaModel->registrar(
                $alunoId,
                $disciplinaId,
                $turmaId,
                $data,
                $presente,
                '',
                $justificada,
                $justificacao
            );
        }

        $this->logModel->registar(
            $_SESSION['usuario_id'],
            'Registou frequência',
            "Turma #{$turmaId}, Disciplina #{$disciplinaId}, Data: {$data}",
            'Frequência'
        );

        $_SESSION['sucesso'] = 'Frequência registada com sucesso!';
        $this->redirecionar('professor/frequencia&turma_id=' . $turmaId . '&disciplina_id=' . $disciplinaId);
    }

    /**
     * Formulário de lançamento de notas de recurso
     */
    public function formRecuperacao(): void
    {
        $minhasDisciplinas = $this->professorModel->listarDisciplinas($this->professor['id']);
        $pdSel             = (int) ($_GET['pd_id'] ?? 0);
        $anoLetivo         = $this->configuracaoModel->anoLetivoAtivo();
        $candidatos        = [];
        $turmaId           = 0;
        $disciplinaId      = 0;

        if ($pdSel) {
            // Encontrar turma_id e disciplina_id a partir do pd_id
            foreach ($minhasDisciplinas as $pd) {
                if ($pd['id'] == $pdSel) {
                    $turmaId      = (int) $pd['turma_id'];
                    $disciplinaId = (int) $pd['disciplina_id'];
                    break;
                }
            }

            if ($turmaId && $disciplinaId) {
                $todos = $this->recuperacaoModel->candidatosRecurso($turmaId, $anoLetivo);
                $candidatos = array_values(array_filter($todos, fn($c) => $c['disciplina_id'] == $disciplinaId));
            }
        }

        $tituloPagina = 'Recurso / Recuperação';
        require_once __DIR__ . '/../views/professor/recuperacao/form.php';
    }

    /**
     * Salva as notas de recurso lançadas pelo professor
     */
    public function salvarRecuperacao(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('professor/dashboard');
        }

        $turmaId      = (int) ($_POST['turma_id'] ?? 0);
        $disciplinaId = (int) ($_POST['disciplina_id'] ?? 0);
        $anoLetivo    = (int) ($_POST['ano_letivo'] ?? date('Y'));
        $pdId         = (int) ($_POST['pd_id'] ?? 0);
        $notas        = $_POST['notas'] ?? [];

        foreach ($notas as $alunoId => $nota) {
            if ($nota !== '') {
                $this->recuperacaoModel->salvar(
                    (int) $alunoId,
                    $disciplinaId,
                    $turmaId,
                    $anoLetivo,
                    (float) $nota
                );
            }
        }

        $this->logModel->registar(
            $_SESSION['usuario_id'],
            'Lançou notas de recurso',
            "Turma #{$turmaId}, Disciplina #{$disciplinaId}, Ano {$anoLetivo}",
            'Recurso'
        );

        $_SESSION['sucesso'] = 'Notas de recurso guardadas!';
        $this->redirecionar("professor/recuperacao&pd_id={$pdId}");
    }

    private function verificarAcesso(string $perfil): void
    {
        if (!isset($_SESSION['usuario_id']) || $_SESSION['perfil'] !== $perfil) {
            header('Location: index.php?rota=login');
            exit;
        }
    }

    private function redirecionar(string $rota): void
    {
        header('Location: index.php?rota=' . $rota);
        exit;
    }
}
