<?php
/**
 * MODEL: Recuperacao
 *
 * Gere as notas de recurso / exame de recuperação.
 * Um aluno que reprova numa disciplina pode fazer exame de recurso.
 * A nota de recurso substitui a média final se for >= 10.
 */

require_once __DIR__ . '/Database.php';

class Recuperacao
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstancia();
    }

    /**
     * Grava (insere ou actualiza) a nota de recurso de um aluno
     */
    public function salvar(int $alunoId, int $disciplinaId, int $turmaId, int $anoLetivo, float $nota, string $obs = ''): bool
    {
        $sql  = "INSERT INTO recuperacao (aluno_id, disciplina_id, turma_id, ano_letivo, nota, observacao, criado_em)
                 VALUES (:aluno, :disc, :turma, :ano, :nota, :obs, NOW())
                 ON DUPLICATE KEY UPDATE nota = :nota2, observacao = :obs2, criado_em = NOW()";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':aluno'  => $alunoId,
            ':disc'   => $disciplinaId,
            ':turma'  => $turmaId,
            ':ano'    => $anoLetivo,
            ':nota'   => $nota,
            ':obs'    => $obs,
            ':nota2'  => $nota,
            ':obs2'   => $obs,
        ]);
    }

    /**
     * Busca a nota de recurso de um aluno numa disciplina
     */
    public function buscar(int $alunoId, int $disciplinaId, int $anoLetivo): ?array
    {
        $sql  = "SELECT * FROM recuperacao
                 WHERE aluno_id = :aluno AND disciplina_id = :disc AND ano_letivo = :ano
                 LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':aluno' => $alunoId, ':disc' => $disciplinaId, ':ano' => $anoLetivo]);
        $r = $stmt->fetch();
        return $r ?: null;
    }

    /**
     * Lista todos os alunos de uma turma/disciplina com nota de recurso
     */
    public function listarPorTurmaEDisciplina(int $turmaId, int $disciplinaId, int $anoLetivo): array
    {
        $sql  = "SELECT r.*, u.nome AS aluno_nome, a.matricula, d.nome AS disciplina_nome,
                        n.media AS media_original
                 FROM recuperacao r
                 INNER JOIN alunos a      ON a.id = r.aluno_id
                 INNER JOIN usuarios u    ON u.id = a.usuario_id
                 INNER JOIN disciplinas d ON d.id = r.disciplina_id
                 LEFT  JOIN notas n       ON n.aluno_id = r.aluno_id
                                         AND n.disciplina_id = r.disciplina_id
                                         AND n.turma_id = r.turma_id
                                         AND n.ano_letivo = r.ano_letivo
                 WHERE r.turma_id = :turma AND r.disciplina_id = :disc AND r.ano_letivo = :ano
                 ORDER BY u.nome ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':turma' => $turmaId, ':disc' => $disciplinaId, ':ano' => $anoLetivo]);
        return $stmt->fetchAll();
    }

    /**
     * Lista todos os alunos reprovados de uma turma num ano lectivo (candidatos a recurso)
     */
    public function candidatosRecurso(int $turmaId, int $anoLetivo): array
    {
        $sql  = "SELECT n.aluno_id, n.disciplina_id, u.nome AS aluno_nome, a.matricula,
                        d.nome AS disciplina_nome, n.media,
                        r.nota AS nota_recurso
                 FROM notas n
                 INNER JOIN alunos a      ON a.id = n.aluno_id
                 INNER JOIN usuarios u    ON u.id = a.usuario_id
                 INNER JOIN disciplinas d ON d.id = n.disciplina_id
                 LEFT  JOIN recuperacao r ON r.aluno_id = n.aluno_id
                                         AND r.disciplina_id = n.disciplina_id
                                         AND r.ano_letivo = n.ano_letivo
                 WHERE n.turma_id = :turma AND n.ano_letivo = :ano AND n.media < 10
                 ORDER BY u.nome ASC, d.nome ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':turma' => $turmaId, ':ano' => $anoLetivo]);
        return $stmt->fetchAll();
    }

    /**
     * Busca notas de recurso de um aluno por ano
     */
    public function buscarPorAluno(int $alunoId, int $anoLetivo): array
    {
        $sql  = "SELECT r.*, d.nome AS disciplina_nome
                 FROM recuperacao r
                 INNER JOIN disciplinas d ON d.id = r.disciplina_id
                 WHERE r.aluno_id = :aluno AND r.ano_letivo = :ano
                 ORDER BY d.nome ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':aluno' => $alunoId, ':ano' => $anoLetivo]);
        return $stmt->fetchAll();
    }
}
