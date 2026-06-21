<?php
/**
 * MODEL: Nota
 *
 * Gerencia o lançamento e consulta de notas.
 * Cada trimestre é composto pela média de:
 *   - MAC (avaliações contínuas)
 *   - PP (provas do professor)
 *   - PT (prova trimestral)
 *
 * Média final = (Trimestre1 + Trimestre2 + Trimestre3) / 3 — Escala de 0 a 20.
 * Aprovação: média >= 10.
 */

require_once __DIR__ . '/Database.php';

class Nota
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstancia();
    }

    /**
     * Busca todas as notas de um aluno num determinado ano letivo
     */
    public function buscarPorAluno(int $alunoId, int $anoLetivo): array
    {
        $sql  = "SELECT n.*, d.nome AS disciplina_nome
                 FROM notas n
                 INNER JOIN disciplinas d ON d.id = n.disciplina_id
                 WHERE n.aluno_id = :aluno AND n.ano_letivo = :ano
                 ORDER BY d.nome ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':aluno' => $alunoId, ':ano' => $anoLetivo]);
        return $stmt->fetchAll();
    }

    /**
     * Lista notas de uma turma numa disciplina (para o professor)
     */
    public function listarPorTurmaEDisciplina(int $turmaId, int $disciplinaId, int $anoLetivo): array
    {
        $sql  = "SELECT n.*, u.nome AS aluno_nome, a.matricula
                 FROM notas n
                 INNER JOIN alunos a  ON a.id = n.aluno_id
                 INNER JOIN usuarios u ON u.id = a.usuario_id
                 WHERE n.turma_id = :turma
                   AND n.disciplina_id = :disc
                   AND n.ano_letivo = :ano
                 ORDER BY u.nome ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':turma' => $turmaId, ':disc' => $disciplinaId, ':ano' => $anoLetivo]);
        return $stmt->fetchAll();
    }

    /**
     * Salva ou atualiza as notas de um aluno (INSERT ou UPDATE).
     * Cada trimestre é composto pela média de MAC, PP e PT.
     */
    public function salvar(
        int $alunoId,
        int $disciplinaId,
        int $turmaId,
        array $componentes,
        int $anoLetivo
    ): bool {
        $mac1 = round((float) ($componentes['mac1'] ?? 0), 2);
        $pp1  = round((float) ($componentes['pp1'] ?? 0), 2);
        $pt1  = round((float) ($componentes['pt1'] ?? 0), 2);
        $mac2 = round((float) ($componentes['mac2'] ?? 0), 2);
        $pp2  = round((float) ($componentes['pp2'] ?? 0), 2);
        $pt2  = round((float) ($componentes['pt2'] ?? 0), 2);
        $mac3 = round((float) ($componentes['mac3'] ?? 0), 2);
        $pp3  = round((float) ($componentes['pp3'] ?? 0), 2);
        $pt3  = round((float) ($componentes['pt3'] ?? 0), 2);

        $t1 = round(($mac1 + $pp1 + $pt1) / 3, 2);
        $t2 = round(($mac2 + $pp2 + $pt2) / 3, 2);
        $t3 = round(($mac3 + $pp3 + $pt3) / 3, 2);

        // Apenas conta trimestres que tenham pelo menos um componente lançado (> 0).
        // Evita que trimestres futuros a zero puxem a média para baixo.
        $somaTrimestres  = 0;
        $totalTrimestres = 0;
        if ($mac1 > 0 || $pp1 > 0 || $pt1 > 0) { $somaTrimestres += $t1; $totalTrimestres++; }
        if ($mac2 > 0 || $pp2 > 0 || $pt2 > 0) { $somaTrimestres += $t2; $totalTrimestres++; }
        if ($mac3 > 0 || $pp3 > 0 || $pt3 > 0) { $somaTrimestres += $t3; $totalTrimestres++; }
        $media = $totalTrimestres > 0 ? round($somaTrimestres / $totalTrimestres, 2) : 0;

        $sql  = "SELECT id FROM notas
                 WHERE aluno_id = :aluno
                   AND disciplina_id = :disc
                   AND turma_id = :turma
                   AND ano_letivo = :ano
                 LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':aluno' => $alunoId, ':disc' => $disciplinaId, ':turma' => $turmaId, ':ano' => $anoLetivo]);
        $existente = $stmt->fetch();

        if ($existente) {
            $sql  = "UPDATE notas
                     SET mac1 = :mac1, pp1 = :pp1, pt1 = :pt1,
                         mac2 = :mac2, pp2 = :pp2, pt2 = :pt2,
                         mac3 = :mac3, pp3 = :pp3, pt3 = :pt3,
                         trimestre1 = :t1, trimestre2 = :t2, trimestre3 = :t3,
                         media = :media
                     WHERE aluno_id = :aluno AND disciplina_id = :disc AND turma_id = :turma AND ano_letivo = :ano";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':mac1' => $mac1, ':pp1' => $pp1, ':pt1' => $pt1,
                ':mac2' => $mac2, ':pp2' => $pp2, ':pt2' => $pt2,
                ':mac3' => $mac3, ':pp3' => $pp3, ':pt3' => $pt3,
                ':t1' => $t1, ':t2' => $t2, ':t3' => $t3,
                ':media' => $media,
                ':aluno' => $alunoId, ':disc' => $disciplinaId, ':turma' => $turmaId, ':ano' => $anoLetivo,
            ]);
        }

        $sql  = "INSERT INTO notas (
                    aluno_id, disciplina_id, turma_id, ano_letivo,
                    mac1, pp1, pt1,
                    mac2, pp2, pt2,
                    mac3, pp3, pt3,
                    trimestre1, trimestre2, trimestre3, media)
                 VALUES (
                    :aluno, :disc, :turma, :ano,
                    :mac1, :pp1, :pt1,
                    :mac2, :pp2, :pt2,
                    :mac3, :pp3, :pt3,
                    :t1, :t2, :t3, :media)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':aluno' => $alunoId, ':disc' => $disciplinaId,
            ':turma' => $turmaId, ':ano' => $anoLetivo,
            ':mac1' => $mac1, ':pp1' => $pp1, ':pt1' => $pt1,
            ':mac2' => $mac2, ':pp2' => $pp2, ':pt2' => $pt2,
            ':mac3' => $mac3, ':pp3' => $pp3, ':pt3' => $pt3,
            ':t1' => $t1, ':t2' => $t2, ':t3' => $t3, ':media' => $media,
        ]);
    }

    /**
     * Relatório de notas de uma turma inteira (para admin/pauta)
     */
    public function relatorioTurma(int $turmaId, int $anoLetivo): array
    {
        $sql  = "SELECT n.*, u.nome AS aluno_nome, a.matricula, d.nome AS disciplina_nome
                 FROM notas n
                 INNER JOIN alunos a    ON a.id = n.aluno_id
                 INNER JOIN usuarios u  ON u.id = a.usuario_id
                 INNER JOIN disciplinas d ON d.id = n.disciplina_id
                 WHERE n.turma_id = :turma AND n.ano_letivo = :ano
                 ORDER BY u.nome ASC, d.nome ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':turma' => $turmaId, ':ano' => $anoLetivo]);
        return $stmt->fetchAll();
    }

    /**
     * Busca o boletim completo de um aluno (todas disciplinas, todos trimestres)
     */
    public function boletimAluno(int $alunoId, int $anoLetivo): array
    {
        $sql  = "SELECT n.*, d.nome AS disciplina_nome
                 FROM notas n
                 INNER JOIN disciplinas d ON d.id = n.disciplina_id
                 WHERE n.aluno_id = :aluno AND n.ano_letivo = :ano
                 ORDER BY d.nome ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':aluno' => $alunoId, ':ano' => $anoLetivo]);
        return $stmt->fetchAll();
    }

    /**
     * Retorna alunos com média abaixo de 10 numa turma
     * Usado no dashboard para identificar quem precisa de apoio
     */
    public function alunosAbaixoDaMedia(int $turmaId, int $anoLetivo, float $mediaMinima = 10): array
    {
        $sql  = "SELECT u.nome AS aluno_nome, a.matricula,
                        AVG(n.media) AS media_geral,
                        COUNT(DISTINCT n.disciplina_id) AS disciplinas_com_nota
                 FROM notas n
                 INNER JOIN alunos a   ON a.id = n.aluno_id
                 INNER JOIN usuarios u ON u.id = a.usuario_id
                 WHERE n.turma_id = :turma AND n.ano_letivo = :ano
                 GROUP BY n.aluno_id
                 HAVING media_geral < :min
                 ORDER BY media_geral ASC
                 LIMIT 10";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':turma' => $turmaId, ':ano' => $anoLetivo, ':min' => $mediaMinima]);
        return $stmt->fetchAll();
    }
}
