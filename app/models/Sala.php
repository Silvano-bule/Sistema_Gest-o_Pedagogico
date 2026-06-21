<?php
/**
 * MODEL: Sala
 *
 * Gerencia as salas de aula físicas da escola.
 * Permite saber quantos alunos estão em cada sala
 * através da relação com as turmas.
 */

require_once __DIR__ . '/Database.php';

class Sala
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstancia();
    }

    /**
     * Lista todas as salas com o número de turmas e alunos
     */
    public function listarTodas(): array
    {
        $sql = "SELECT s.*,
                       COUNT(DISTINCT t.id) AS total_turmas,
                       COUNT(DISTINCT a.id) AS total_alunos
                FROM salas s
                LEFT JOIN turmas t ON t.sala_id = s.id
                LEFT JOIN alunos a ON a.turma_id = t.id
                GROUP BY s.id
                ORDER BY s.nome ASC";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Busca uma sala pelo ID
     */
    public function buscarPorId(int $id): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM salas WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Lista as turmas e alunos de uma sala específica
     */
    public function listarTurmasDaSala(int $salaId): array
    {
        $sql  = "SELECT t.*, c.nome AS curso_nome,
                        COUNT(a.id) AS total_alunos
                 FROM turmas t
                 INNER JOIN cursos c ON c.id = t.curso_id
                 LEFT JOIN alunos a ON a.turma_id = t.id
                 WHERE t.sala_id = :sid
                 GROUP BY t.id
                 ORDER BY t.nome ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':sid' => $salaId]);
        return $stmt->fetchAll();
    }

    /**
     * Cria uma nova sala
     */
    public function criar(string $nome, int $capacidade, string $descricao): bool
    {
        $sql  = "INSERT INTO salas (nome, capacidade, descricao) VALUES (:nome, :cap, :desc)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':nome' => $nome, ':cap' => $capacidade, ':desc' => $descricao]);
    }

    /**
     * Atualiza os dados de uma sala
     */
    public function atualizar(int $id, string $nome, int $capacidade, string $descricao): bool
    {
        $sql  = "UPDATE salas SET nome = :nome, capacidade = :cap, descricao = :desc WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':nome' => $nome, ':cap' => $capacidade, ':desc' => $descricao, ':id' => $id]);
    }

    /**
     * Remove uma sala (só funciona se não houver turmas associadas)
     */
    public function remover(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM salas WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
