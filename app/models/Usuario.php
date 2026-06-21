<?php
/**
 * MODEL: Usuario
 *
 * Responsável por todas as operações relacionadas aos usuários:
 * login, cadastro, edição, remoção e busca.
 */

require_once __DIR__ . '/Database.php';

class Usuario
{
    // Conexão com o banco de dados
    private $db;

    public function __construct()
    {
        // Obtém a conexão via Singleton
        $this->db = Database::getInstancia();
    }

    /**
     * Busca um usuário pelo e-mail (usado no login)
     */
    public function buscarPorEmail(string $email): array|false
    {
        $sql  = "SELECT * FROM usuarios WHERE email = :email AND ativo = 1 LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }

    /**
     * Busca um usuário pelo ID
     */
    public function buscarPorId(int $id): array|false
    {
        $sql  = "SELECT * FROM usuarios WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Lista todos os usuários de um determinado perfil
     */
    public function listarPorPerfil(string $perfil): array
    {
        $sql  = "SELECT * FROM usuarios WHERE perfil = :perfil ORDER BY nome ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':perfil' => $perfil]);
        return $stmt->fetchAll();
    }

    /**
     * Cria um novo usuário no banco de dados.
     * A senha é sempre armazenada de forma criptografada (hash).
     */
    public function criar(string $nome, string $email, string $senha, string $perfil): int
    {
        // Criptografa a senha antes de salvar — nunca salve senha em texto puro
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios (nome, email, senha, perfil)
                VALUES (:nome, :email, :senha, :perfil)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':nome'  => $nome,
            ':email' => $email,
            ':senha' => $senhaHash,
            ':perfil' => $perfil,
        ]);

        // Retorna o ID do registro recém-criado
        return (int) $this->db->lastInsertId();
    }

    /**
     * Atualiza os dados de um usuário existente.
     * Se uma nova senha for informada, ela é recriptografada.
     */
    public function atualizar(int $id, string $nome, string $email, string $novaSenha = ''): bool
    {
        if ($novaSenha !== '') {
            // Atualiza também a senha
            $senhaHash = password_hash($novaSenha, PASSWORD_DEFAULT);
            $sql  = "UPDATE usuarios SET nome = :nome, email = :email, senha = :senha WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':nome' => $nome, ':email' => $email, ':senha' => $senhaHash, ':id' => $id]);
        }

        // Atualiza somente nome e e-mail
        $sql  = "UPDATE usuarios SET nome = :nome, email = :email WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':nome' => $nome, ':email' => $email, ':id' => $id]);
    }

    /**
     * Remove (desativa) um usuário pelo ID.
     * Usamos soft delete — apenas marca como inativo.
     */
    public function remover(int $id): bool
    {
        $sql  = "UPDATE usuarios SET ativo = 0 WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Verifica se a senha digitada corresponde ao hash salvo no banco.
     */
    public function verificarSenha(string $senha, string $hash): bool
    {
        return password_verify($senha, $hash);
    }
}
