<?php
/**
 * ROTEADOR DO SISTEMA
 *
 * Mapeia cada URL (?rota=...) para o controller e método correcto.
 * A rota padrão (sem parâmetro) é a página inicial pública.
 */

/* Obtém a rota da URL. Padrão: 'home' (página inicial pública) */
$rota = $_GET['rota'] ?? 'home';

/* =====================================================================
   MAPA DE ROTAS: 'rota' => ['NomeController', 'metodo']
   ===================================================================== */
$rotas = [

    /* ---- Página inicial pública (sem login) ---- */
    'home' => ['HomeController', 'index'],
    'home/cursos' => ['HomeController', 'cursos'],
    'home/historico' => ['HomeController', 'historico'],
    'home/atividades' => ['HomeController', 'atividades'],
    'home/professores' => ['HomeController', 'professores'],

    /* ---- Autenticação ---- */
    'login'       => ['AuthController', 'exibirLogin'],
    'auth/login'  => ['AuthController', 'processarLogin'],
    'auth/logout' => ['AuthController', 'logout'],

    /* Registo do primeiro administrador (só disponível se não existir nenhum admin) */
    'auth/registro-admin'        => ['AuthController', 'exibirRegistroAdmin'],
    'auth/registro-admin/salvar' => ['AuthController', 'salvarRegistroAdmin'],

    /* ---- Administrador: painel ---- */
    'admin/dashboard' => ['AdminController', 'dashboard'],

    /* Administradores (múltiplos admins) */
    'admin/admins'         => ['AdminController', 'listarAdmins'],
    'admin/admins/form'    => ['AdminController', 'formAdmin'],
    'admin/admins/salvar'  => ['AdminController', 'salvarAdmin'],
    'admin/admins/remover' => ['AdminController', 'removerAdmin'],

    /* Alunos */
    'admin/alunos'         => ['AdminController', 'listarAlunos'],
    'admin/alunos/form'    => ['AdminController', 'formAluno'],
    'admin/alunos/salvar'  => ['AdminController', 'salvarAluno'],
    'admin/alunos/remover' => ['AdminController', 'removerAluno'],

    /* Professores */
    'admin/professores'                     => ['AdminController', 'listarProfessores'],
    'admin/professores/form'                => ['AdminController', 'formProfessor'],
    'admin/professores/salvar'              => ['AdminController', 'salvarProfessor'],
    'admin/professores/remover'             => ['AdminController', 'removerProfessor'],
    'admin/professores/associar-disciplina' => ['AdminController', 'associarDisciplina'],

    /* Encarregados */
    'admin/encarregados'         => ['AdminController', 'listarEncarregados'],
    'admin/encarregados/form'    => ['AdminController', 'formEncarregado'],
    'admin/encarregados/salvar'  => ['AdminController', 'salvarEncarregado'],
    'admin/encarregados/remover' => ['AdminController', 'removerEncarregado'],

    /* Cursos */
    'admin/cursos'         => ['AdminController', 'listarCursos'],
    'admin/cursos/form'    => ['AdminController', 'formCurso'],
    'admin/cursos/salvar'  => ['AdminController', 'salvarCurso'],
    'admin/cursos/remover' => ['AdminController', 'removerCurso'],

    /* Disciplinas */
    'admin/disciplinas'         => ['AdminController', 'listarDisciplinas'],
    'admin/disciplinas/form'    => ['AdminController', 'formDisciplina'],
    'admin/disciplinas/salvar'  => ['AdminController', 'salvarDisciplina'],
    'admin/disciplinas/remover' => ['AdminController', 'removerDisciplina'],

    /* Turmas */
    'admin/turmas'         => ['AdminController', 'listarTurmas'],
    'admin/turmas/form'    => ['AdminController', 'formTurma'],
    'admin/turmas/salvar'  => ['AdminController', 'salvarTurma'],
    'admin/turmas/remover' => ['AdminController', 'removerTurma'],

    /* Classes (sinónimo de Turmas) */
    'admin/classes'         => ['AdminController', 'listarClasses'],
    'admin/classes/form'    => ['AdminController', 'formClasse'],
    'admin/classes/salvar'  => ['AdminController', 'salvarClasse'],
    'admin/classes/remover' => ['AdminController', 'removerClasse'],

    /* Salas */
    'admin/salas'         => ['AdminController', 'listarSalas'],
    'admin/salas/form'    => ['AdminController', 'formSala'],
    'admin/salas/salvar'  => ['AdminController', 'salvarSala'],
    'admin/salas/remover' => ['AdminController', 'removerSala'],

    /* Relatórios */
    'admin/relatorios/notas'      => ['AdminController', 'relatorioNotas'],
    'admin/relatorios/frequencia' => ['AdminController', 'relatorioFrequencia'],
    'admin/relatorios/boletim'    => ['AdminController', 'relatorioBoletim'],
    'admin/relatorios/pauta'      => ['AdminController', 'relatorioPauta'],

    /* ---- Professor ---- */
    'professor/dashboard'         => ['ProfessorController', 'dashboard'],
    'professor/notas'             => ['ProfessorController', 'formNotas'],
    'professor/notas/salvar'      => ['ProfessorController', 'salvarNotas'],
    'professor/frequencia'        => ['ProfessorController', 'formFrequencia'],
    'professor/frequencia/salvar' => ['ProfessorController', 'salvarFrequencia'],

    /* ---- Aluno ---- */
    'aluno/dashboard' => ['AlunoController', 'dashboard'],

    /* ---- Encarregado ---- */
    'encarregado/dashboard' => ['EncarregadoController', 'dashboard'],

    /* ---- Configurações do sistema ---- */
    'admin/configuracoes'        => ['AdminController', 'configuracoes'],
    'admin/configuracoes/salvar' => ['AdminController', 'salvarConfiguracoes'],

    /* ---- Log de actividades ---- */
    'admin/log' => ['AdminController', 'listarLog'],

    /* ---- Exame de Recurso (Admin) ---- */
    'admin/recuperacao'        => ['AdminController', 'formRecuperacao'],
    'admin/recuperacao/salvar' => ['AdminController', 'salvarRecuperacao'],

    /* ---- Pauta Resumo Final ---- */
    'admin/relatorios/pauta-final' => ['AdminController', 'relatorioPautaFinal'],

    /* ---- Declarações ---- */
    'admin/relatorios/declaracao' => ['AdminController', 'relatorioDeclaracao'],

    /* ---- Reset de Senha ---- */
    'admin/reset-senha'        => ['AdminController', 'formResetSenha'],
    'admin/reset-senha/salvar' => ['AdminController', 'salvarResetSenha'],

    /* ---- Recurso / Recuperação (Professor) ---- */
    'professor/recuperacao'        => ['ProfessorController', 'formRecuperacao'],
    'professor/recuperacao/salvar' => ['ProfessorController', 'salvarRecuperacao'],
];

/* =====================================================================
   PROCESSAMENTO DA ROTA
   ===================================================================== */
if (array_key_exists($rota, $rotas)) {
    [$controllerNome, $metodo] = $rotas[$rota];

    $arquivo = __DIR__ . '/../app/controllers/' . $controllerNome . '.php';

    if (file_exists($arquivo)) {
        require_once $arquivo;
        $controller = new $controllerNome();

        if (method_exists($controller, $metodo)) {
            $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
            $controller->$metodo($id);
        } else {
            echo '<p style="font-family:sans-serif;padding:20px;color:#c0392b;">
                    Método não encontrado: <code>' . htmlspecialchars($metodo) . '</code>
                  </p>';
        }
    } else {
        echo '<p style="font-family:sans-serif;padding:20px;color:#c0392b;">
                Controller não encontrado: <code>' . htmlspecialchars($controllerNome) . '</code>
              </p>';
    }
} else {
    /* Rota desconhecida — vai para a página inicial */
    header('Location: index.php?rota=home');
    exit;
}
