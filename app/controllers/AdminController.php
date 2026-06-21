<?php

/**
 * CONTROLLER: AdminController
 *
 * Controla todas as operações administrativas:
 * alunos, professores, encarregados, cursos, disciplinas,
 * turmas, salas, múltiplos admins, boletim, pauta e relatórios.
 */

require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Aluno.php';
require_once __DIR__ . '/../models/Professor.php';
require_once __DIR__ . '/../models/Encarregado.php';
require_once __DIR__ . '/../models/Curso.php';
require_once __DIR__ . '/../models/Disciplina.php';
require_once __DIR__ . '/../models/Turma.php';
require_once __DIR__ . '/../models/Classe.php';
require_once __DIR__ . '/../models/Sala.php';
require_once __DIR__ . '/../models/Nota.php';
require_once __DIR__ . '/../models/Frequencia.php';
require_once __DIR__ . '/../models/Configuracao.php';
require_once __DIR__ . '/../models/Log.php';
require_once __DIR__ . '/../models/Recuperacao.php';

class AdminController
{
    private $usuarioModel;
    private $alunoModel;
    private $professorModel;
    private $encarregadoModel;
    private $cursoModel;
    private $disciplinaModel;
    private $turmaModel;
    private $classeModel;
    private $salaModel;
    private $notaModel;
    private $frequenciaModel;
    private $configuracaoModel;
    private $logModel;
    private $recuperacaoModel;

    public function __construct()
    {
        $this->verificarAcesso('admin');

        $this->usuarioModel      = new Usuario();
        $this->alunoModel        = new Aluno();
        $this->professorModel    = new Professor();
        $this->encarregadoModel  = new Encarregado();
        $this->cursoModel        = new Curso();
        $this->disciplinaModel   = new Disciplina();
        $this->turmaModel        = new Turma();
        $this->classeModel       = new Classe();
        $this->salaModel         = new Sala();
        $this->notaModel         = new Nota();
        $this->frequenciaModel   = new Frequencia();
        $this->configuracaoModel = new Configuracao();
        $this->logModel          = new Log();
        $this->recuperacaoModel  = new Recuperacao();
    }

    // =================================================================
    // DASHBOARD
    // =================================================================

    public function dashboard(): void
    {
        // Contagens gerais para os cartões de resumo
        $dados = [
            'total_alunos'      => count($this->alunoModel->listarTodos()),
            'total_professores' => count($this->professorModel->listarTodos()),
            'total_turmas'      => count($this->turmaModel->listarTodas()),
            'total_salas'       => count($this->salaModel->listarTodas()),
        ];

        // Turmas com contagem de alunos (para os cartões de turma)
        $turmas = $this->turmaModel->listarTodas();

        // Alunos em atenção: média geral abaixo de 10
        // Busca em todas as turmas do ano corrente
        $anoLetivo   = (int) date('Y');
        $alunosAtencao = [];
        foreach ($turmas as $t) {
            $criticos = $this->notaModel->alunosAbaixoDaMedia($t['id'], $anoLetivo);
            foreach ($criticos as $a) {
                $a['turma_nome'] = $t['nome'];
                $alunosAtencao[] = $a;
            }
        }

        // Ordena por média mais baixa primeiro
        usort($alunosAtencao, fn($a, $b) => $a['media_geral'] <=> $b['media_geral']);

        $tituloPagina = 'Dashboard';
        require_once __DIR__ . '/../views/admin/dashboard.php';
    }

    // =================================================================
    // MÚLTIPLOS ADMINISTRADORES
    // =================================================================

    public function listarAdmins(): void
    {
        $admins = $this->usuarioModel->listarPorPerfil('admin');
        $tituloPagina = 'Administradores';
        require_once __DIR__ . '/../views/admin/admins/index.php';
    }

    public function formAdmin(int $id = 0): void
    {
        $admin = $id ? $this->usuarioModel->buscarPorId($id) : null;
        $tituloPagina = $admin ? 'Editar Administrador' : 'Novo Administrador';
        require_once __DIR__ . '/../views/admin/admins/form.php';
    }

    public function salvarAdmin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('admin/admins');
        }

        $id    = (int) ($_POST['id'] ?? 0);
        $nome  = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if (empty($nome) || empty($email)) {
            $_SESSION['erro'] = 'Nome e e-mail são obrigatórios.';
            $this->redirecionar('admin/admins/form' . ($id ? '&id=' . $id : ''));
        }

        if ($id === 0) {
            if (empty($senha)) {
                $_SESSION['erro'] = 'A senha é obrigatória.';
                $this->redirecionar('admin/admins/form');
            }
            $this->usuarioModel->criar($nome, $email, $senha, 'admin');
            $_SESSION['sucesso'] = 'Administrador criado com sucesso!';
        } else {
            $this->usuarioModel->atualizar($id, $nome, $email, $senha);
            $_SESSION['sucesso'] = 'Administrador atualizado com sucesso!';
        }
        $this->redirecionar('admin/admins');
    }

    public function removerAdmin(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        // Impede que o admin remova a si próprio
        if ($id === (int) $_SESSION['usuario_id']) {
            $_SESSION['erro'] = 'Não pode remover a sua própria conta.';
            $this->redirecionar('admin/admins');
        }
        $this->usuarioModel->remover($id);
        $_SESSION['sucesso'] = 'Administrador removido.';
        $this->redirecionar('admin/admins');
    }

    // =================================================================
    // ALUNOS
    // =================================================================

    public function listarAlunos(): void
    {
        $turmaFiltro = (int) ($_GET['turma_id'] ?? 0);
        $turmas      = $this->turmaModel->listarTodas();
        if ($turmaFiltro) {
            $alunos = $this->alunoModel->listarPorTurma($turmaFiltro);
        } else {
            $alunos = $this->alunoModel->listarTodos();
        }
        $tituloPagina = 'Alunos';
        require_once __DIR__ . '/../views/admin/alunos/index.php';
    }

    public function formAluno(int $id = 0): void
    {
        $aluno  = $id ? $this->alunoModel->buscarPorId($id) : null;
        $turmas = $this->turmaModel->listarTodas();
        $tituloPagina = $aluno ? 'Editar Aluno' : 'Novo Aluno';
        require_once __DIR__ . '/../views/admin/alunos/form.php';
    }

    public function salvarAluno(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('admin/alunos');
        }
        $id       = (int) ($_POST['id'] ?? 0);
        $nome     = trim($_POST['nome'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $senha    = $_POST['senha'] ?? '';
        $dataNasc = $_POST['data_nascimento'] ?? '';
        $telefone = trim($_POST['telefone'] ?? '');
        $endereco = trim($_POST['endereco'] ?? '');
        $turmaId  = (int) ($_POST['turma_id'] ?? 0) ?: null;

        if ($id === 0) {
            if (empty($senha)) {
                $_SESSION['erro'] = 'A senha é obrigatória.';
                $this->redirecionar('admin/alunos/form');
            }
            $usuarioId = $this->usuarioModel->criar($nome, $email, $senha, 'aluno');
            $matricula = $this->alunoModel->gerarMatricula();
            $this->alunoModel->criar($usuarioId, $matricula, $dataNasc, $telefone, $endereco, $turmaId);
            $_SESSION['sucesso'] = 'Aluno cadastrado! Matrícula: ' . $matricula;
        } else {
            $aluno = $this->alunoModel->buscarPorId($id);
            $this->usuarioModel->atualizar($aluno['usuario_id'], $nome, $email, $senha);
            $this->alunoModel->atualizar($id, $aluno['matricula'], $dataNasc, $telefone, $endereco, $turmaId);
            $_SESSION['sucesso'] = 'Aluno atualizado com sucesso!';
        }
        $this->redirecionar('admin/alunos');
    }

    public function removerAluno(int $id): void
    {
        $aluno = $this->alunoModel->buscarPorId($id);
        if ($aluno) {
            $this->alunoModel->remover($id);
            $this->usuarioModel->remover($aluno['usuario_id']);
        }
        $_SESSION['sucesso'] = 'Aluno removido.';
        $this->redirecionar('admin/alunos');
    }

    // =================================================================
    // PROFESSORES
    // =================================================================

    public function listarProfessores(): void
    {
        $turmaFiltro      = (int) ($_GET['turma_id'] ?? 0);
        $disciplinaFiltro = (int) ($_GET['disciplina_id'] ?? 0);
        $professores      = $this->professorModel->listarTodos($turmaFiltro, $disciplinaFiltro);
        $turmas           = $this->turmaModel->listarTodas();
        $disciplinas      = $this->disciplinaModel->listarTodas();
        $tituloPagina     = 'Professores';
        require_once __DIR__ . '/../views/admin/professores/index.php';
    }

    public function formProfessor(int $id = 0): void
    {
        $professor   = $id ? $this->professorModel->buscarPorId($id) : null;
        $disciplinas = $this->disciplinaModel->listarTodas();
        $turmas      = $this->turmaModel->listarTodas();
        $tituloPagina = $professor ? 'Editar Professor' : 'Novo Professor';
        require_once __DIR__ . '/../views/admin/professores/form.php';
    }

    public function salvarProfessor(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('admin/professores');
        }
        $id             = (int) ($_POST['id'] ?? 0);
        $nome           = trim($_POST['nome'] ?? '');
        $email          = trim($_POST['email'] ?? '');
        $senha          = $_POST['senha'] ?? '';
        $telefone       = trim($_POST['telefone'] ?? '');
        $especializacao = trim($_POST['especializacao'] ?? '');

        if ($id === 0) {
            $usuarioId = $this->usuarioModel->criar($nome, $email, $senha, 'professor');
            $this->professorModel->criar($usuarioId, $telefone, $especializacao);
            $_SESSION['sucesso'] = 'Professor cadastrado com sucesso!';
        } else {
            $prof = $this->professorModel->buscarPorId($id);
            $this->usuarioModel->atualizar($prof['usuario_id'], $nome, $email, $senha);
            $this->professorModel->atualizar($id, $telefone, $especializacao);
            $_SESSION['sucesso'] = 'Professor atualizado!';
        }
        $this->redirecionar('admin/professores');
    }

    public function removerProfessor(int $id): void
    {
        $prof = $this->professorModel->buscarPorId($id);
        if ($prof) {
            $this->professorModel->remover($id);
            $this->usuarioModel->remover($prof['usuario_id']);
        }
        $_SESSION['sucesso'] = 'Professor removido.';
        $this->redirecionar('admin/professores');
    }

    public function associarDisciplina(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('admin/professores');
        }
        $professorId  = (int) ($_POST['professor_id'] ?? 0);
        $disciplinaId = (int) ($_POST['disciplina_id'] ?? 0);
        $turmaId      = (int) ($_POST['turma_id'] ?? 0);
        $resultado = $this->professorModel->associarDisciplina($professorId, $disciplinaId, $turmaId);
        $_SESSION[$resultado ? 'sucesso' : 'erro'] = $resultado ? 'Disciplina associada!' : 'Associação já existe.';
        $this->redirecionar('admin/professores/form&id=' . $professorId);
    }

    // =================================================================
    // ENCARREGADOS
    // =================================================================

    public function listarEncarregados(): void
    {
        $encarregados = $this->encarregadoModel->listarTodos();
        $tituloPagina = 'Encarregados';
        require_once __DIR__ . '/../views/admin/encarregados/index.php';
    }

    public function formEncarregado(int $id = 0): void
    {
        $encarregado = $id ? $this->encarregadoModel->buscarPorId($id) : null;
        $alunos      = $this->alunoModel->listarTodos();
        $tituloPagina = $encarregado ? 'Editar Encarregado' : 'Novo Encarregado';
        require_once __DIR__ . '/../views/admin/encarregados/form.php';
    }

    public function salvarEncarregado(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('admin/encarregados');
        }
        $id         = (int) ($_POST['id'] ?? 0);
        $nome       = trim($_POST['nome'] ?? '');
        $email      = trim($_POST['email'] ?? '');
        $senha      = $_POST['senha'] ?? '';
        $telefone   = trim($_POST['telefone'] ?? '');
        $parentesco = trim($_POST['parentesco'] ?? '');
        $alunoId    = (int) ($_POST['aluno_id'] ?? 0) ?: null;

        if ($id === 0) {
            $usuarioId = $this->usuarioModel->criar($nome, $email, $senha, 'encarregado');
            $this->encarregadoModel->criar($usuarioId, $telefone, $parentesco, $alunoId);
            $_SESSION['sucesso'] = 'Encarregado cadastrado!';
        } else {
            $enc = $this->encarregadoModel->buscarPorId($id);
            $this->usuarioModel->atualizar($enc['usuario_id'], $nome, $email, $senha);
            $this->encarregadoModel->atualizar($id, $telefone, $parentesco, $alunoId);
            $_SESSION['sucesso'] = 'Encarregado atualizado!';
        }
        $this->redirecionar('admin/encarregados');
    }

    public function removerEncarregado(int $id): void
    {
        $enc = $this->encarregadoModel->buscarPorId($id);
        if ($enc) {
            $this->encarregadoModel->remover($id);
            $this->usuarioModel->remover($enc['usuario_id']);
        }
        $_SESSION['sucesso'] = 'Encarregado removido.';
        $this->redirecionar('admin/encarregados');
    }

    // =================================================================
    // CURSOS
    // =================================================================

    public function listarCursos(): void
    {
        $cursos = $this->cursoModel->listarTodos();
        $tituloPagina = 'Cursos';
        require_once __DIR__ . '/../views/admin/cursos/index.php';
    }

    public function formCurso(int $id = 0): void
    {
        $curso = $id ? $this->cursoModel->buscarPorId($id) : null;
        $tituloPagina = $curso ? 'Editar Curso' : 'Novo Curso';
        require_once __DIR__ . '/../views/admin/cursos/form.php';
    }

    public function salvarCurso(): void
    {
        $id          = (int) ($_POST['id'] ?? 0);
        $nome        = trim($_POST['nome'] ?? '');
        $descricao   = trim($_POST['descricao'] ?? '');
        $tipo        = in_array($_POST['tipo'] ?? '', ['tecnico', 'puniv']) ? $_POST['tipo'] : 'tecnico';
        $duracaoAnos = (int) ($_POST['duracao_anos'] ?? 2);

        if ($id === 0) {
            $this->cursoModel->criar($nome, $descricao, $tipo, $duracaoAnos);
            $_SESSION['sucesso'] = 'Curso criado!';
        } else {
            $this->cursoModel->atualizar($id, $nome, $descricao, $tipo, $duracaoAnos);
            $_SESSION['sucesso'] = 'Curso atualizado!';
        }
        $this->redirecionar('admin/cursos');
    }

    public function removerCurso(int $id): void
    {
        $this->cursoModel->remover($id);
        $_SESSION['sucesso'] = 'Curso removido.';
        $this->redirecionar('admin/cursos');
    }

    // =================================================================
    // DISCIPLINAS
    // =================================================================

    public function listarDisciplinas(): void
    {
        $cursoSelecionado = (int) ($_GET['curso_id'] ?? 0);
        $turmaSelecionada = (int) ($_GET['turma_id'] ?? 0);

        if ($turmaSelecionada) {
            $turma = $this->turmaModel->buscarPorId($turmaSelecionada);
            if ($turma) {
                $cursoSelecionado = $turma['curso_id'];
            }
        }

        $cursos = $this->cursoModel->listarTodos();
        $turmas = $this->turmaModel->listarTodas();

        if ($turmaSelecionada) {
            $disciplinas = $this->disciplinaModel->listarPorTurma($turmaSelecionada);
        } elseif ($cursoSelecionado) {
            $disciplinas = $this->disciplinaModel->listarPorCurso($cursoSelecionado);
        } else {
            $disciplinas = $this->disciplinaModel->listarTodas();
        }

        $tituloPagina = 'Disciplinas';
        require_once __DIR__ . '/../views/admin/disciplinas/index.php';
    }

    public function formDisciplina(int $id = 0): void
    {
        $disciplina = $id ? $this->disciplinaModel->buscarPorId($id) : null;
        $cursos     = $this->cursoModel->listarTodos();
        $tituloPagina = $disciplina ? 'Editar Disciplina' : 'Nova Disciplina';
        require_once __DIR__ . '/../views/admin/disciplinas/form.php';
    }

    public function salvarDisciplina(): void
    {
        $id           = (int) ($_POST['id'] ?? 0);
        $nome         = trim($_POST['nome'] ?? '');
        $descricao    = trim($_POST['descricao'] ?? '');
        $cargaHoraria = (int) ($_POST['carga_horaria'] ?? 0);
        $cursoId      = (int) ($_POST['curso_id'] ?? 0) ?: null;

        if ($id === 0) {
            $this->disciplinaModel->criar($nome, $descricao, $cargaHoraria, $cursoId);
            $_SESSION['sucesso'] = 'Disciplina criada!';
        } else {
            $this->disciplinaModel->atualizar($id, $nome, $descricao, $cargaHoraria, $cursoId);
            $_SESSION['sucesso'] = 'Disciplina atualizada!';
        }
        $this->redirecionar('admin/disciplinas');
    }

    public function removerDisciplina(int $id): void
    {
        $this->disciplinaModel->remover($id);
        $_SESSION['sucesso'] = 'Disciplina removida.';
        $this->redirecionar('admin/disciplinas');
    }

    // =================================================================
    // TURMAS
    // =================================================================

    public function listarTurmas(): void
    {
        $turmas = $this->turmaModel->listarTodas();
        $tituloPagina = 'Turmas';
        require_once __DIR__ . '/../views/admin/turmas/index.php';
    }

    public function listarClasses(): void
    {
        $classes = $this->classeModel->listarTodas();
        $tituloPagina = 'Classes';
        require_once __DIR__ . '/../views/admin/classes/index.php';
    }

    public function formTurma(int $id = 0): void
    {
        $turma      = $id ? $this->turmaModel->buscarPorId($id) : null;
        $cursos     = $this->cursoModel->listarTodos();
        $salas      = $this->salaModel->listarTodas();
        $professores = $this->professorModel->listarTodos();
        $tituloPagina = $turma ? 'Editar Turma' : 'Nova Turma';
        require_once __DIR__ . '/../views/admin/turmas/form.php';
    }

    public function formClasse(int $id = 0): void
    {
        $classe = $id ? $this->classeModel->buscarPorId($id) : null;
        $cursos = $this->cursoModel->listarTodos();
        $salas  = $this->salaModel->listarTodas();
        $tituloPagina = $classe ? 'Editar Classe' : 'Nova Classe';
        require_once __DIR__ . '/../views/admin/classes/form.php';
    }

    public function salvarTurma(): void
    {
        $id        = (int) ($_POST['id'] ?? 0);
        $nome      = trim($_POST['nome'] ?? '');
        $anoLetivo = (int) ($_POST['ano_letivo'] ?? date('Y'));
        $cursoId   = (int) ($_POST['curso_id'] ?? 0);
        $salaId    = (int) ($_POST['sala_id'] ?? 0) ?: null;
        $turno     = $_POST['turno'] ?? 'manha';
        $diretorId = (int) ($_POST['diretor_id'] ?? 0) ?: null;

        if ($id === 0) {
            $this->turmaModel->criar($nome, $anoLetivo, $cursoId, $salaId, $turno);
            $novoId = (int) $this->turmaModel->ultimoId();
            if ($diretorId && $novoId) {
                $this->turmaModel->definirDiretor($novoId, $diretorId);
            }
            $_SESSION['sucesso'] = 'Turma criada!';
        } else {
            $this->turmaModel->atualizar($id, $nome, $anoLetivo, $cursoId, $salaId, $turno);
            $this->turmaModel->definirDiretor($id, $diretorId);
            $_SESSION['sucesso'] = 'Turma atualizada!';
        }
        $this->redirecionar('admin/turmas');
    }

    public function salvarClasse(): void
    {
        $id        = (int) ($_POST['id'] ?? 0);
        $nome      = trim($_POST['nome'] ?? '');
        $anoLetivo = (int) ($_POST['ano_letivo'] ?? date('Y'));
        $cursoId   = (int) ($_POST['curso_id'] ?? 0);
        $salaId    = (int) ($_POST['sala_id'] ?? 0) ?: null;
        $turno     = $_POST['turno'] ?? 'manha';

        if ($id === 0) {
            $this->classeModel->criar($nome, $anoLetivo, $cursoId, $salaId, $turno);
            $_SESSION['sucesso'] = 'Classe criada!';
        } else {
            $this->classeModel->atualizar($id, $nome, $anoLetivo, $cursoId, $salaId, $turno);
            $_SESSION['sucesso'] = 'Classe atualizada!';
        }
        $this->redirecionar('admin/classes');
    }

    public function removerClasse(int $id): void
    {
        $this->classeModel->remover($id);
        $_SESSION['sucesso'] = 'Classe removida.';
        $this->redirecionar('admin/classes');
    }

    // =================================================================
    // SALAS
    // =================================================================

    public function listarSalas(): void
    {
        $salas = $this->salaModel->listarTodas();
        $tituloPagina = 'Salas';
        require_once __DIR__ . '/../views/admin/salas/index.php';
    }

    public function formSala(int $id = 0): void
    {
        $sala = $id ? $this->salaModel->buscarPorId($id) : null;
        $tituloPagina = $sala ? 'Editar Sala' : 'Nova Sala';
        require_once __DIR__ . '/../views/admin/salas/form.php';
    }

    public function salvarSala(): void
    {
        $id         = (int) ($_POST['id'] ?? 0);
        $nome       = trim($_POST['nome'] ?? '');
        $capacidade = (int) ($_POST['capacidade'] ?? 30);
        $descricao  = trim($_POST['descricao'] ?? '');

        if ($id === 0) {
            $this->salaModel->criar($nome, $capacidade, $descricao);
            $_SESSION['sucesso'] = 'Sala criada!';
        } else {
            $this->salaModel->atualizar($id, $nome, $capacidade, $descricao);
            $_SESSION['sucesso'] = 'Sala atualizada!';
        }
        $this->redirecionar('admin/salas');
    }

    public function removerSala(int $id): void
    {
        $this->salaModel->remover($id);
        $_SESSION['sucesso'] = 'Sala removida.';
        $this->redirecionar('admin/salas');
    }

    // =================================================================
    // RELATÓRIOS
    // =================================================================

    public function relatorioNotas(): void
    {
        $turmas           = $this->turmaModel->listarTodas();
        $notas            = [];
        $turmaSelecionada = (int) ($_GET['turma_id'] ?? 0);
        $anoLetivo        = (int) ($_GET['ano_letivo'] ?? date('Y'));
        if ($turmaSelecionada) {
            $notas = $this->notaModel->relatorioTurma($turmaSelecionada, $anoLetivo);
        }
        $tituloPagina = 'Relatório de Notas';
        require_once __DIR__ . '/../views/admin/relatorios/notas.php';
    }

    public function relatorioFrequencia(): void
    {
        $turmas           = $this->turmaModel->listarTodas();
        $frequencias      = [];
        $turmaSelecionada = (int) ($_GET['turma_id'] ?? 0);
        if ($turmaSelecionada) {
            $frequencias = $this->frequenciaModel->relatorioTurma($turmaSelecionada);
        }
        $tituloPagina = 'Relatório de Frequência';
        require_once __DIR__ . '/../views/admin/relatorios/frequencia.php';
    }

    /**
     * Boletim individual do aluno — todos os trimestres
     */
    public function relatorioBoletim(): void
    {
        $turmas    = $this->turmaModel->listarTodas();
        $alunos    = [];
        $notas     = [];
        $aluno     = null;
        $frequencias = [];
        $turmaSelecionada = (int) ($_GET['turma_id'] ?? 0);
        $alunoId          = (int) ($_GET['aluno_id'] ?? 0);
        $anoLetivo        = (int) ($_GET['ano_letivo'] ?? date('Y'));

        if ($turmaSelecionada) {
            $alunos = $this->alunoModel->listarPorTurma($turmaSelecionada);
        }
        if ($alunoId) {
            $aluno       = $this->alunoModel->buscarPorId($alunoId);
            $notas       = $this->notaModel->boletimAluno($alunoId, $anoLetivo);
            $frequencias = $this->frequenciaModel->resumoPorAluno($alunoId);
        }
        $tituloPagina = 'Boletim do Aluno';
        require_once __DIR__ . '/../views/admin/relatorios/boletim.php';
    }

    /**
     * Pauta de notas — todos os alunos de uma turma numa disciplina
     */
    public function relatorioPauta(): void
    {
        $turmas           = $this->turmaModel->listarTodas();
        $disciplinas      = $this->disciplinaModel->listarTodas();
        $notas            = [];
        $turmaSelecionada = (int) ($_GET['turma_id'] ?? 0);
        $disciplinaSel    = (int) ($_GET['disciplina_id'] ?? 0);
        $anoLetivo        = (int) ($_GET['ano_letivo'] ?? date('Y'));
        $turma            = null;
        $disciplina       = null;

        if ($turmaSelecionada && $disciplinaSel) {
            $notas      = $this->notaModel->listarPorTurmaEDisciplina($turmaSelecionada, $disciplinaSel, $anoLetivo);
            $turma      = $this->turmaModel->buscarPorId($turmaSelecionada);
            $disciplina = $this->disciplinaModel->buscarPorId($disciplinaSel);
        }
        $tituloPagina = 'Pauta de Notas';
        require_once __DIR__ . '/../views/admin/relatorios/pauta.php';
    }

    // =================================================================
    // CONFIGURAÇÕES DO SISTEMA
    // =================================================================

    public function configuracoes(): void
    {
        $config       = $this->configuracaoModel->todas();
        $tituloPagina = 'Configurações do Sistema';
        require_once __DIR__ . '/../views/admin/configuracoes/index.php';
    }

    public function salvarConfiguracoes(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('admin/configuracoes');
        }

        $campos = [
            'nome_escola', 'diretor_escola', 'telefone_escola',
            'morada_escola', 'ano_letivo_ativo', 'nota_aprovacao',
            'percentual_frequencia',
        ];

        foreach ($campos as $campo) {
            if (isset($_POST[$campo])) {
                $this->configuracaoModel->definir($campo, trim($_POST[$campo]));
            }
        }

        $this->logModel->registar(
            $_SESSION['usuario_id'],
            'Actualizou configurações do sistema',
            '',
            'Configurações'
        );

        $_SESSION['sucesso'] = 'Configurações guardadas com sucesso!';
        $this->redirecionar('admin/configuracoes');
    }

    // =================================================================
    // LOG DE ACTIVIDADES
    // =================================================================

    public function listarLog(): void
    {
        $limite       = 40;
        $paginaAtual  = max(1, (int) ($_GET['pagina'] ?? 1));
        $filtroModulo = $_GET['modulo'] ?? '';
        $filtroBusca  = $_GET['busca'] ?? '';
        $offset       = ($paginaAtual - 1) * $limite;

        $registos      = $this->logModel->listar($limite, $offset, $filtroModulo, $filtroBusca);
        $total         = $this->logModel->total($filtroModulo, $filtroBusca);
        $totalPaginas  = (int) ceil($total / $limite);
        $modulos       = $this->logModel->modulos();

        $tituloPagina = 'Log de Actividades';
        require_once __DIR__ . '/../views/admin/log/index.php';
    }

    // =================================================================
    // EXAME DE RECURSO
    // =================================================================

    public function formRecuperacao(): void
    {
        $turmas       = $this->turmaModel->listarTodas();
        $disciplinas  = $this->disciplinaModel->listarTodas();
        $turmaSel     = (int) ($_GET['turma_id'] ?? 0);
        $discSel      = (int) ($_GET['disciplina_id'] ?? 0);
        $anoLetivo    = $this->configuracaoModel->anoLetivoAtivo();
        $candidatos   = [];

        if ($turmaSel && $discSel) {
            $candidatos = $this->recuperacaoModel->candidatosRecurso($turmaSel, $anoLetivo);
            // Filtrar só desta disciplina
            $candidatos = array_filter($candidatos, fn($c) => $c['disciplina_id'] == $discSel);
            $candidatos = array_values($candidatos);
        }

        $tituloPagina = 'Exame de Recurso';
        require_once __DIR__ . '/../views/admin/recuperacao/form.php';
    }

    public function salvarRecuperacao(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('admin/recuperacao');
        }

        $turmaId      = (int) ($_POST['turma_id'] ?? 0);
        $disciplinaId = (int) ($_POST['disciplina_id'] ?? 0);
        $anoLetivo    = (int) ($_POST['ano_letivo'] ?? date('Y'));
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
        $this->redirecionar("admin/recuperacao&turma_id={$turmaId}&disciplina_id={$disciplinaId}");
    }

    // =================================================================
    // PAUTA RESUMO FINAL
    // =================================================================

    public function relatorioPautaFinal(): void
    {
        $turmas    = $this->turmaModel->listarTodas();
        $turmaSel  = (int) ($_GET['turma_id'] ?? 0);
        $anoLetivo = (int) ($_GET['ano'] ?? $this->configuracaoModel->anoLetivoAtivo());
        $nomeEscola  = $this->configuracaoModel->nomeEscola();
        $minFreq     = (float) ($this->configuracaoModel->obter('percentual_frequencia', '75'));
        $notaMinima  = (float) ($this->configuracaoModel->obter('nota_aprovacao', '10'));

        $resumo          = [];
        $disciplinas     = [];
        $turmaNome       = '';
        $totalAlunos     = 0;
        $totalAprovados  = 0;
        $totalReprovados = 0;
        $totalReprovadosFaltas = 0;

        if ($turmaSel) {
            $turmaObj    = $this->turmaModel->buscarPorId($turmaSel);
            $turmaNome   = $turmaObj['nome'] ?? '';
            $disciplinas = $this->disciplinaModel->listarPorTurma($turmaSel);
            $alunos      = $this->alunoModel->listarPorTurma($turmaSel);
            $totalAlunos = count($alunos);

            foreach ($alunos as $aluno) {
                $notas     = $this->notaModel->buscarPorAluno($aluno['id'], $anoLetivo);
                $freqResumo = $this->frequenciaModel->resumoPorAluno($aluno['id']);

                // Calcular frequência mínima entre disciplinas
                $freqPct = 100.0;
                if (!empty($freqResumo)) {
                    $pcts = array_map(function($f) {
                        $t = (int)($f['total_aulas'] ?? 0);
                        if ($t === 0) return 100.0;
                        $p = (int)($f['total_presencas'] ?? 0);
                        $j = (int)($f['faltas_justificadas'] ?? 0);
                        return round(($p + $j) * 100 / $t, 1);
                    }, $freqResumo);
                    $freqPct = !empty($pcts) ? min($pcts) : 100.0;
                }

                // Calcular média geral e medias por disciplina
                $mediasPorDisc = [];
                $somaMedias    = 0.0;
                $contMedias    = 0;

                foreach ($notas as $nota) {
                    $mediasPorDisc[$nota['disciplina_id']] = (float) $nota['media'];
                    if ($nota['media'] > 0) {
                        $somaMedias += $nota['media'];
                        $contMedias++;
                    }
                }

                $mediaGeral = $contMedias > 0 ? round($somaMedias / $contMedias, 1) : 0.0;

                // Verificar reprovação
                $reprovadoNota   = false;
                $reprovadoFaltas = $freqPct < $minFreq;
                foreach ($mediasPorDisc as $med) {
                    if ($med > 0 && $med < $notaMinima) {
                        $reprovadoNota = true;
                    }
                }

                if ($reprovadoFaltas) {
                    $resultado = 'Rep. Faltas';
                    $totalReprovadosFaltas++;
                    $totalReprovados++;
                } elseif ($reprovadoNota || ($mediaGeral > 0 && $mediaGeral < $notaMinima)) {
                    $resultado = 'Reprovado';
                    $totalReprovados++;
                } elseif ($mediaGeral >= $notaMinima) {
                    $resultado = 'Aprovado';
                    $totalAprovados++;
                } else {
                    $resultado = '—';
                }

                $resumo[] = [
                    'aluno_nome'  => $aluno['nome'],
                    'matricula'   => $aluno['matricula'],
                    'medias'      => $mediasPorDisc,
                    'media_geral' => $mediaGeral,
                    'freq_pct'    => $freqPct,
                    'resultado'   => $resultado,
                ];
            }

            // Ordenar por nome
            usort($resumo, fn($a, $b) => strcmp($a['aluno_nome'], $b['aluno_nome']));
        }

        $tituloPagina = 'Pauta Resumo Final';
        require_once __DIR__ . '/../views/admin/relatorios/pauta_final.php';
    }

    // =================================================================
    // DECLARAÇÕES E CERTIFICADOS
    // =================================================================

    public function relatorioDeclaracao(): void
    {
        $alunos    = $this->alunoModel->listarTodos();
        $alunoSel  = (int) ($_GET['aluno_id'] ?? 0);
        $tipo      = $_GET['tipo'] ?? 'matricula';
        $anoLetivo = (int) ($_GET['ano'] ?? $this->configuracaoModel->anoLetivoAtivo());
        $config    = $this->configuracaoModel->todas();
        $nomeEscola = $this->configuracaoModel->nomeEscola();

        $alunoDados = null;
        $notas      = [];

        if ($alunoSel) {
            $alunoDados = $this->alunoModel->buscarPorId($alunoSel);
            if ($tipo === 'notas') {
                $notas = $this->notaModel->buscarPorAluno($alunoSel, $anoLetivo);
            }
            $this->logModel->registar(
                $_SESSION['usuario_id'],
                'Gerou declaração',
                "Aluno #{$alunoSel}, Tipo: {$tipo}, Ano: {$anoLetivo}",
                'Declarações'
            );
        }

        $tituloPagina = 'Declarações e Certificados';
        require_once __DIR__ . '/../views/admin/relatorios/declaracao.php';
    }

    // =================================================================
    // RESET DE SENHA
    // =================================================================

    public function formResetSenha(int $id = 0): void
    {
        $usuarioId = $id ?: (int) ($_GET['id'] ?? 0);
        $usuario   = $this->usuarioModel->buscarPorId($usuarioId);

        if (!$usuario) {
            $_SESSION['erro'] = 'Utilizador não encontrado.';
            $this->redirecionar('admin/alunos');
        }

        $tituloPagina = 'Redefinir Senha';
        require_once __DIR__ . '/../views/admin/alunos/reset_senha.php';
    }

    public function salvarResetSenha(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('admin/alunos');
        }

        $usuarioId    = (int) ($_POST['usuario_id'] ?? 0);
        $novaSenha    = $_POST['nova_senha'] ?? '';
        $confirmar    = $_POST['confirmar_senha'] ?? '';
        $redirect     = $_POST['redirect'] ?? 'admin/alunos';

        if (strlen($novaSenha) < 6) {
            $_SESSION['erro'] = 'A senha deve ter pelo menos 6 caracteres.';
            $this->redirecionar("admin/reset-senha&id={$usuarioId}");
        }

        if ($novaSenha !== $confirmar) {
            $_SESSION['erro'] = 'As senhas não coincidem.';
            $this->redirecionar("admin/reset-senha&id={$usuarioId}");
        }

        $hash = password_hash($novaSenha, PASSWORD_DEFAULT);
        $db   = \Database::getInstancia();
        $stmt = $db->prepare("UPDATE usuarios SET senha = :senha WHERE id = :id");
        $stmt->execute([':senha' => $hash, ':id' => $usuarioId]);

        $this->logModel->registar(
            $_SESSION['usuario_id'],
            'Redefiniu senha de utilizador',
            "Utilizador #{$usuarioId}",
            'Segurança'
        );

        $_SESSION['sucesso'] = 'Senha redefinida com sucesso!';
        $this->redirecionar($redirect);
    }

    // =================================================================
    // UTILITÁRIOS PRIVADOS
    // =================================================================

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
