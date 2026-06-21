<?php
/**
 * MODEL: Disciplina
 *
 * Gerencia as disciplinas/matérias da escola.
 */

require_once __DIR__ . '/Database.php';

class Disciplina
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstancia();
    }

    public function listarTodas(): array
    {
        $sql = "SELECT d.*, c.nome AS curso_nome
                FROM disciplinas d
                LEFT JOIN cursos c ON c.id = d.curso_id
                ORDER BY d.nome ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function listarPorCurso(int $cursoId): array
    {
        $sql  = "SELECT d.*, c.nome AS curso_nome
                 FROM disciplinas d
                 INNER JOIN cursos c ON c.id = d.curso_id
                 WHERE d.curso_id = :cid
                 ORDER BY d.nome ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':cid' => $cursoId]);
        return $stmt->fetchAll();
    }

    public function listarPorTurma(int $turmaId): array
    {
        $sql  = "SELECT d.*, c.nome AS curso_nome,
                        GROUP_CONCAT(DISTINCT u.nome ORDER BY u.nome SEPARATOR ', ') AS professores
                 FROM disciplinas d
                 INNER JOIN turmas t ON t.curso_id = d.curso_id
                 INNER JOIN cursos c ON c.id = d.curso_id
                 LEFT JOIN professor_disciplina pd ON pd.disciplina_id = d.id AND pd.turma_id = t.id
                 LEFT JOIN professores p ON p.id = pd.professor_id
                 LEFT JOIN usuarios u ON u.id = p.usuario_id
                 WHERE t.id = :tid
                 GROUP BY d.id, d.nome, d.descricao, d.carga_horaria, d.curso_id, c.nome
                 ORDER BY d.nome ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':tid' => $turmaId]);
        return $stmt->fetchAll();
    }

    public function buscarPorId(int $id): array|false
    {
        $sql  = "SELECT d.*, c.nome AS curso_nome FROM disciplinas d
                 LEFT JOIN cursos c ON c.id = d.curso_id WHERE d.id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function criar(string $nome, string $descricao, int $cargaHoraria, ?int $cursoId = null): bool
    {
        $sql  = "INSERT INTO disciplinas (nome, descricao, carga_horaria, curso_id) VALUES (:nome, :desc, :ch, :cid)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':nome' => $nome, ':desc' => $descricao, ':ch' => $cargaHoraria, ':cid' => $cursoId]);
    }

    public function atualizar(int $id, string $nome, string $descricao, int $cargaHoraria, ?int $cursoId = null): bool
    {
        $sql  = "UPDATE disciplinas SET nome = :nome, descricao = :desc, carga_horaria = :ch, curso_id = :cid WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':nome' => $nome, ':desc' => $descricao, ':ch' => $cargaHoraria, ':cid' => $cursoId, ':id' => $id]);
    }

    public function remover(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM disciplinas WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
