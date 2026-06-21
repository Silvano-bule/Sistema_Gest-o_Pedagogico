<?php
/**
 * MODEL: Frequencia
 *
 * Gerencia o controle de presença e faltas dos alunos.
 */

require_once __DIR__ . '/Database.php';

class Frequencia
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstancia();
    }

    /**
     * Registra a frequência de um aluno em uma data específica
     *
     * @param int    $justificada  1 = falta justificada (não conta para reprovação)
     * @param string $justificacao Motivo da justificação
     */
    public function registrar(
        int    $alunoId,
        int    $disciplinaId,
        int    $turmaId,
        string $data,
        int    $presente,
        string $observacao   = '',
        int    $justificada  = 0,
        string $justificacao = ''
    ): bool {
        $sql  = "SELECT id FROM frequencias WHERE aluno_id = :aluno AND disciplina_id = :disc AND data = :data LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':aluno' => $alunoId, ':disc' => $disciplinaId, ':data' => $data]);
        $existente = $stmt->fetch();

        if ($existente) {
            $sql  = "UPDATE frequencias
                     SET presente = :presente, observacao = :obs,
                         justificada = :just, justificacao = :justmot
                     WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':presente' => $presente,
                ':obs'      => $observacao,
                ':just'     => $justificada,
                ':justmot'  => $justificacao,
                ':id'       => $existente['id'],
            ]);
        }

        $sql  = "INSERT INTO frequencias (aluno_id, disciplina_id, turma_id, data, presente, observacao, justificada, justificacao)
                 VALUES (:aluno, :disc, :turma, :data, :presente, :obs, :just, :justmot)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':aluno'    => $alunoId,
            ':disc'     => $disciplinaId,
            ':turma'    => $turmaId,
            ':data'     => $data,
            ':presente' => $presente,
            ':obs'      => $observacao,
            ':just'     => $justificada,
            ':justmot'  => $justificacao,
        ]);
    }

    /**
     * Busca o resumo de frequência de um aluno por disciplina
     * Inclui separação entre faltas justificadas e injustificadas
     */
    public function resumoPorAluno(int $alunoId): array
    {
        $sql  = "SELECT d.nome AS disciplina_nome,
                        COUNT(*) AS total_aulas,
                        SUM(f.presente) AS total_presencas,
                        COUNT(*) - SUM(f.presente) AS total_faltas,
                        SUM(CASE WHEN f.presente = 0 AND f.justificada = 1 THEN 1 ELSE 0 END) AS faltas_justificadas,
                        SUM(CASE WHEN f.presente = 0 AND f.justificada = 0 THEN 1 ELSE 0 END) AS faltas_injustificadas
                 FROM frequencias f
                 INNER JOIN disciplinas d ON d.id = f.disciplina_id
                 WHERE f.aluno_id = :aluno
                 GROUP BY f.disciplina_id, d.nome
                 ORDER BY d.nome ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':aluno' => $alunoId]);
        return $stmt->fetchAll();
    }

    /**
     * Percentual de frequência (considerando apenas faltas injustificadas como ausências reais)
     */
    public function percentualPorAlunoDisciplina(int $alunoId, int $disciplinaId): float
    {
        $sql  = "SELECT COUNT(*) AS total,
                        SUM(CASE WHEN f.presente = 1 OR f.justificada = 1 THEN 1 ELSE 0 END) AS validas
                 FROM frequencias f
                 WHERE f.aluno_id = :aluno AND f.disciplina_id = :disc";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':aluno' => $alunoId, ':disc' => $disciplinaId]);
        $r = $stmt->fetch();
        if (!$r || (int)$r['total'] === 0) return 100.0;
        return round((float)$r['validas'] * 100 / (float)$r['total'], 1);
    }

    /**
     * Lista frequência de uma turma em uma disciplina por data
     */
    public function listarPorTurmaEDisciplina(int $turmaId, int $disciplinaId): array
    {
        $sql  = "SELECT f.*, u.nome AS aluno_nome, a.matricula
                 FROM frequencias f
                 INNER JOIN alunos a ON a.id = f.aluno_id
                 INNER JOIN usuarios u ON u.id = a.usuario_id
                 WHERE f.turma_id = :turma AND f.disciplina_id = :disc
                 ORDER BY f.data DESC, u.nome ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':turma' => $turmaId, ':disc' => $disciplinaId]);
        return $stmt->fetchAll();
    }

    /**
     * Relatório de frequência por turma
     */
    public function relatorioTurma(int $turmaId): array
    {
        $sql  = "SELECT u.nome AS aluno_nome, a.matricula, d.nome AS disciplina_nome,
                        COUNT(*) AS total_aulas,
                        SUM(f.presente) AS presencas,
                        COUNT(*) - SUM(f.presente) AS faltas,
                        ROUND(SUM(f.presente) * 100 / COUNT(*), 1) AS percentual
                 FROM frequencias f
                 INNER JOIN alunos a ON a.id = f.aluno_id
                 INNER JOIN usuarios u ON u.id = a.usuario_id
                 INNER JOIN disciplinas d ON d.id = f.disciplina_id
                 WHERE f.turma_id = :turma
                 GROUP BY f.aluno_id, f.disciplina_id
                 ORDER BY u.nome ASC, d.nome ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':turma' => $turmaId]);
        return $stmt->fetchAll();
    }
}
