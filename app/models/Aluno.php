<?php
/**
 * MODEL: Aluno
 *
 * Gerencia os dados específicos dos alunos,
 * como matrícula, data de nascimento e turma.
 */

require_once __DIR__ . '/Database.php';

class Aluno
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstancia();
    }

    /**
     * Lista todos os alunos com dados do usuário e turma
     */
    public function listarTodos(): array
    {
        $sql = "SELECT a.*, u.nome, u.email, u.ativo, t.nome AS turma_nome
                FROM alunos a
                INNER JOIN usuarios u ON u.id = a.usuario_id
                LEFT JOIN turmas t ON t.id = a.turma_id
                WHERE u.ativo = 1
                ORDER BY u.nome ASC";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Busca um aluno pelo seu ID de usuário
     */
    public function buscarPorUsuarioId(int $usuarioId): array|false
    {
        $sql  = "SELECT a.*, u.nome, u.email, t.nome AS turma_nome
                 FROM alunos a
                 INNER JOIN usuarios u ON u.id = a.usuario_id
                 LEFT JOIN turmas t ON t.id = a.turma_id
                 WHERE a.usuario_id = :uid LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':uid' => $usuarioId]);
        return $stmt->fetch();
    }

    /**
     * Busca aluno pelo ID do registro de aluno
     */
    public function buscarPorId(int $id): array|false
    {
        $sql  = "SELECT a.*, u.nome, u.email, t.nome AS turma_nome
                 FROM alunos a
                 INNER JOIN usuarios u ON u.id = a.usuario_id
                 LEFT JOIN turmas t ON t.id = a.turma_id
                 WHERE a.id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Lista alunos de uma turma específica
     */
    public function listarPorTurma(int $turmaId): array
    {
        $sql  = "SELECT a.*, u.nome, u.email
                 FROM alunos a
                 INNER JOIN usuarios u ON u.id = a.usuario_id
                 WHERE a.turma_id = :turma AND u.ativo = 1
                 ORDER BY u.nome ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':turma' => $turmaId]);
        return $stmt->fetchAll();
    }

    /**
     * Cria o registro de aluno vinculado a um usuario_id
     */
    public function criar(int $usuarioId, string $matricula, string $dataNascimento, string $telefone, string $endereco, int $turmaId = null): bool
    {
        $sql  = "INSERT INTO alunos (usuario_id, matricula, data_nascimento, telefone, endereco, turma_id)
                 VALUES (:uid, :matricula, :dn, :tel, :end, :turma)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':uid'      => $usuarioId,
            ':matricula' => $matricula,
            ':dn'       => $dataNascimento ?: null,
            ':tel'      => $telefone,
            ':end'      => $endereco,
            ':turma'    => $turmaId,
        ]);
    }

    /**
     * Atualiza dados do aluno
     */
    public function atualizar(int $id, string $matricula, string $dataNascimento, string $telefone, string $endereco, int $turmaId = null): bool
    {
        $sql  = "UPDATE alunos SET matricula = :mat, data_nascimento = :dn, telefone = :tel, endereco = :end, turma_id = :turma WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':mat'   => $matricula,
            ':dn'    => $dataNascimento ?: null,
            ':tel'   => $telefone,
            ':end'   => $endereco,
            ':turma' => $turmaId,
            ':id'    => $id,
        ]);
    }

    /**
     * Remove o aluno (o usuário é desativado em seguida pelo controller)
     */
    public function remover(int $id): bool
    {
        $sql  = "DELETE FROM alunos WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Gera uma matrícula única com base no ano + sequência
     */
    public function gerarMatricula(): string
    {
        $ano  = date('Y');
        $sql  = "SELECT COUNT(*) AS total FROM alunos";
        $total = $this->db->query($sql)->fetch()['total'];
        return $ano . str_pad($total + 1, 4, '0', STR_PAD_LEFT);
    }
}
