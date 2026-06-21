<?php
/**
 * MODEL: Curso
 *
 * Gerencia os cursos da escola.
 */

require_once __DIR__ . '/Database.php';

class Curso
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstancia();
    }

    public function listarTodos(): array
    {
        return $this->db->query("SELECT * FROM cursos ORDER BY nome ASC")->fetchAll();
    }

    public function buscarPorId(int $id): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM cursos WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function criar(string $nome, string $descricao, string $tipo, int $duracaoAnos): bool
    {
        $sql  = "INSERT INTO cursos (nome, descricao, tipo, duracao_anos) VALUES (:nome, :desc, :tipo, :dur)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':nome' => $nome, ':desc' => $descricao, ':tipo' => $tipo, ':dur' => $duracaoAnos]);
    }

    public function atualizar(int $id, string $nome, string $descricao, string $tipo, int $duracaoAnos): bool
    {
        $sql  = "UPDATE cursos SET nome = :nome, descricao = :desc, tipo = :tipo, duracao_anos = :dur WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':nome' => $nome, ':desc' => $descricao, ':tipo' => $tipo, ':dur' => $duracaoAnos, ':id' => $id]);
    }

    public function remover(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM cursos WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
