<?php
/**
 * MODEL: Configuracao
 *
 * Armazena configurações globais do sistema:
 * ano lectivo activo, nome da escola, etc.
 * Usa uma tabela chave-valor simples.
 */

require_once __DIR__ . '/Database.php';

class Configuracao
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstancia();
    }

    /** Obtém o valor de uma configuração pelo nome da chave */
    public function obter(string $chave, string $padrao = ''): string
    {
        $sql  = "SELECT valor FROM configuracoes WHERE chave = :chave LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':chave' => $chave]);
        $row  = $stmt->fetch();
        return $row ? $row['valor'] : $padrao;
    }

    /** Grava (cria ou actualiza) o valor de uma configuração */
    public function definir(string $chave, string $valor): bool
    {
        $sql  = "INSERT INTO configuracoes (chave, valor)
                 VALUES (:chave, :valor)
                 ON DUPLICATE KEY UPDATE valor = :valor2";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':chave'  => $chave,
            ':valor'  => $valor,
            ':valor2' => $valor,
        ]);
    }

    /** Retorna todas as configurações como array associativo chave => valor */
    public function todas(): array
    {
        $sql  = "SELECT chave, valor FROM configuracoes ORDER BY chave ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $rows   = $stmt->fetchAll();
        $config = [];
        foreach ($rows as $row) {
            $config[$row['chave']] = $row['valor'];
        }
        return $config;
    }

    /** Conveniência: ano lectivo activo (int) */
    public function anoLetivoAtivo(): int
    {
        return (int) $this->obter('ano_letivo_ativo', (string) date('Y'));
    }

    /** Conveniência: nome da escola */
    public function nomeEscola(): string
    {
        return $this->obter('nome_escola', 'Escola SGP');
    }
}
