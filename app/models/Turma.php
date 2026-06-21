<?php
/**
 * MODEL: Turma
 *
 * Gerencia as turmas da escola, agora com ligação a salas.
 */

require_once __DIR__ . '/Database.php';

class Turma
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstancia();
    }

    /**
     * Lista todas as turmas com curso e sala associados
     */
    public function listarTodas(): array
    {
        $sql = "SELECT t.*, c.nome AS curso_nome, s.nome AS sala_nome,
                       COUNT(a.id) AS total_alunos
                FROM turmas t
                INNER JOIN cursos c ON c.id = t.curso_id
                LEFT JOIN salas s   ON s.id = t.sala_id
                LEFT JOIN alunos a  ON a.turma_id = t.id
                GROUP BY t.id
                ORDER BY t.ano_letivo DESC, t.nome ASC";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Busca uma turma pelo ID com curso e sala
     */
    public function buscarPorId(int $id): array|false
    {
        $sql  = "SELECT t.*, c.nome AS curso_nome, s.nome AS sala_nome
                 FROM turmas t
                 INNER JOIN cursos c ON c.id = t.curso_id
                 LEFT JOIN salas s   ON s.id = t.sala_id
                 WHERE t.id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Cria uma nova turma
     */
    public function criar(string $nome, int $anoLetivo, int $cursoId, int $salaId = null, string $turno = 'manha'): bool
    {
        $sql  = "INSERT INTO turmas (nome, ano_letivo, curso_id, sala_id, turno)
                 VALUES (:nome, :ano, :cid, :sid, :turno)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':nome' => $nome, ':ano' => $anoLetivo, ':cid' => $cursoId, ':sid' => $salaId, ':turno' => $turno]);
    }

    /**
     * Atualiza os dados de uma turma
     */
    public function atualizar(int $id, string $nome, int $anoLetivo, int $cursoId, int $salaId = null, string $turno = 'manha'): bool
    {
        $sql  = "UPDATE turmas SET nome = :nome, ano_letivo = :ano, curso_id = :cid, sala_id = :sid, turno = :turno WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':nome' => $nome, ':ano' => $anoLetivo, ':cid' => $cursoId, ':sid' => $salaId, ':turno' => $turno, ':id' => $id]);
    }

    /**
     * Remove uma turma
     */
    public function remover(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM turmas WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Define (ou remove) o director de turma
     */
    public function definirDiretor(int $turmaId, ?int $professorId): bool
    {
        $sql  = "UPDATE turmas SET diretor_id = :did WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':did' => $professorId, ':id' => $turmaId]);
    }

    /**
     * Retorna o ID da última turma inserida
     */
    public function ultimoId(): int
    {
        return (int) $this->db->lastInsertId();
    }
}
