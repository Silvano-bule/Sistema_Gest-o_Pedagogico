<?php
/**
 * MODEL: Encarregado
 *
 * Gerencia os dados dos encarregados (responsáveis)
 * e seu vínculo com o aluno.
 */

require_once __DIR__ . '/Database.php';

class Encarregado
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstancia();
    }

    /**
     * Lista todos os encarregados com nome do usuário e aluno vinculado
     */
    public function listarTodos(): array
    {
        $sql = "SELECT e.*, u.nome, u.email, u.ativo,
                       ua.nome AS aluno_nome, a.matricula
                FROM encarregados e
                INNER JOIN usuarios u ON u.id = e.usuario_id
                LEFT JOIN alunos a ON a.id = e.aluno_id
                LEFT JOIN usuarios ua ON ua.id = a.usuario_id
                WHERE u.ativo = 1
                ORDER BY u.nome ASC";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Busca encarregado pelo ID do usuário
     */
    public function buscarPorUsuarioId(int $usuarioId): array|false
    {
        $sql  = "SELECT e.*, u.nome, u.email,
                        ua.nome AS aluno_nome, a.matricula, a.id AS aluno_id
                 FROM encarregados e
                 INNER JOIN usuarios u ON u.id = e.usuario_id
                 LEFT JOIN alunos a ON a.id = e.aluno_id
                 LEFT JOIN usuarios ua ON ua.id = a.usuario_id
                 WHERE e.usuario_id = :uid LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':uid' => $usuarioId]);
        return $stmt->fetch();
    }

    /**
     * Busca encarregado pelo ID
     */
    public function buscarPorId(int $id): array|false
    {
        $sql  = "SELECT e.*, u.nome, u.email
                 FROM encarregados e
                 INNER JOIN usuarios u ON u.id = e.usuario_id
                 WHERE e.id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Cria o registro do encarregado
     */
    public function criar(int $usuarioId, string $telefone, string $parentesco, int $alunoId = null): bool
    {
        $sql  = "INSERT INTO encarregados (usuario_id, telefone, parentesco, aluno_id)
                 VALUES (:uid, :tel, :par, :aluno)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':uid'   => $usuarioId,
            ':tel'   => $telefone,
            ':par'   => $parentesco,
            ':aluno' => $alunoId,
        ]);
    }

    /**
     * Atualiza os dados do encarregado
     */
    public function atualizar(int $id, string $telefone, string $parentesco, int $alunoId = null): bool
    {
        $sql  = "UPDATE encarregados SET telefone = :tel, parentesco = :par, aluno_id = :aluno WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':tel' => $telefone, ':par' => $parentesco, ':aluno' => $alunoId, ':id' => $id]);
    }

    /**
     * Remove o registro de encarregado
     */
    public function remover(int $id): bool
    {
        $sql  = "DELETE FROM encarregados WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
