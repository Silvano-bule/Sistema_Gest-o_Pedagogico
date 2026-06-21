<?php
/**
 * MODEL: Professor
 *
 * Gerencia os dados específicos dos professores
 * e seus vínculos com disciplinas e turmas.
 */

require_once __DIR__ . '/Database.php';

class Professor
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstancia();
    }

    /**
     * Lista todos os professores com dados do usuário e disciplinas/turmas associadas.
     * Aceita filtros opcionais por turma e/ou disciplina.
     */
    public function listarTodos(int $turmaId = 0, int $disciplinaId = 0): array
    {
        $where = ['u.ativo = 1'];
        $params = [];
        if ($turmaId) {
            $where[] = 'EXISTS (SELECT 1 FROM professor_disciplina pd2 WHERE pd2.professor_id = p.id AND pd2.turma_id = :turma_id)';
            $params[':turma_id'] = $turmaId;
        }
        if ($disciplinaId) {
            $where[] = 'EXISTS (SELECT 1 FROM professor_disciplina pd3 WHERE pd3.professor_id = p.id AND pd3.disciplina_id = :disciplina_id)';
            $params[':disciplina_id'] = $disciplinaId;
        }
        $whereClause = implode(' AND ', $where);

        $sql = "SELECT p.*, u.nome, u.email, u.ativo,
                       GROUP_CONCAT(DISTINCT d.nome ORDER BY d.nome SEPARATOR ', ') AS disciplinas_nomes,
                       GROUP_CONCAT(DISTINCT t.nome ORDER BY t.nome SEPARATOR ', ') AS turmas_nomes
                FROM professores p
                INNER JOIN usuarios u ON u.id = p.usuario_id
                LEFT JOIN professor_disciplina pd ON pd.professor_id = p.id
                LEFT JOIN disciplinas d ON d.id = pd.disciplina_id
                LEFT JOIN turmas t ON t.id = pd.turma_id
                WHERE $whereClause
                GROUP BY p.id
                ORDER BY u.nome ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Busca um professor pelo ID do usuário
     */
    public function buscarPorUsuarioId(int $usuarioId): array|false
    {
        $sql  = "SELECT p.*, u.nome, u.email
                 FROM professores p
                 INNER JOIN usuarios u ON u.id = p.usuario_id
                 WHERE p.usuario_id = :uid LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':uid' => $usuarioId]);
        return $stmt->fetch();
    }

    /**
     * Busca professor pelo ID do registro de professor
     */
    public function buscarPorId(int $id): array|false
    {
        $sql  = "SELECT p.*, u.nome, u.email
                 FROM professores p
                 INNER JOIN usuarios u ON u.id = p.usuario_id
                 WHERE p.id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Lista as disciplinas e turmas de um professor específico
     */
    public function listarDisciplinas(int $professorId): array
    {
        $sql  = "SELECT pd.*, d.nome AS disciplina_nome, t.nome AS turma_nome, c.nome AS curso_nome
                 FROM professor_disciplina pd
                 INNER JOIN disciplinas d ON d.id = pd.disciplina_id
                 INNER JOIN turmas t ON t.id = pd.turma_id
                 INNER JOIN cursos c ON c.id = t.curso_id
                 WHERE pd.professor_id = :pid
                 ORDER BY d.nome ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':pid' => $professorId]);
        return $stmt->fetchAll();
    }

    /**
     * Cria o registro de professor vinculado a um usuario_id
     */
    public function criar(int $usuarioId, string $telefone, string $especializacao): bool
    {
        $sql  = "INSERT INTO professores (usuario_id, telefone, especializacao)
                 VALUES (:uid, :tel, :esp)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':uid' => $usuarioId,
            ':tel' => $telefone,
            ':esp' => $especializacao,
        ]);
    }

    /**
     * Atualiza os dados do professor
     */
    public function atualizar(int $id, string $telefone, string $especializacao): bool
    {
        $sql  = "UPDATE professores SET telefone = :tel, especializacao = :esp WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':tel' => $telefone, ':esp' => $especializacao, ':id' => $id]);
    }

    /**
     * Associa um professor a uma disciplina em uma turma
     */
    public function associarDisciplina(int $professorId, int $disciplinaId, int $turmaId): bool
    {
        // Verifica se já existe essa associação
        $sql  = "SELECT id FROM professor_disciplina WHERE professor_id = :pid AND disciplina_id = :did AND turma_id = :tid LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':pid' => $professorId, ':did' => $disciplinaId, ':tid' => $turmaId]);
        if ($stmt->fetch()) {
            return false; // Associação já existe
        }

        $sql  = "INSERT INTO professor_disciplina (professor_id, disciplina_id, turma_id) VALUES (:pid, :did, :tid)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':pid' => $professorId, ':did' => $disciplinaId, ':tid' => $turmaId]);
    }

    /**
     * Remove um professor (o usuário é desativado em seguida)
     */
    public function remover(int $id): bool
    {
        $sql  = "DELETE FROM professores WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
