<?php
/**
 * MODEL: Log
 *
 * Regista todas as acções importantes no sistema:
 * quem fez o quê e quando.
 */

require_once __DIR__ . '/Database.php';

class Log
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstancia();
    }

    /**
     * Regista uma actividade no log
     *
     * @param int    $usuarioId  ID do utilizador que fez a acção
     * @param string $acao       Descrição curta da acção (ex: "Criou aluno")
     * @param string $detalhes   Detalhes adicionais (opcional)
     * @param string $modulo     Módulo do sistema (ex: "Notas", "Frequência")
     */
    public function registar(int $usuarioId, string $acao, string $detalhes = '', string $modulo = ''): void
    {
        $ip   = $_SERVER['REMOTE_ADDR'] ?? '';
        $sql  = "INSERT INTO atividade_log (usuario_id, acao, detalhes, modulo, ip, criado_em)
                 VALUES (:uid, :acao, :detalhes, :modulo, :ip, NOW())";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':uid'      => $usuarioId,
            ':acao'     => $acao,
            ':detalhes' => $detalhes,
            ':modulo'   => $modulo,
            ':ip'       => $ip,
        ]);
    }

    /**
     * Lista os registos do log com paginação e filtros
     *
     * @param int    $limite    Número de registos por página
     * @param int    $offset    A partir de qual registo
     * @param string $modulo    Filtrar por módulo ('' = todos)
     * @param string $busca     Texto a pesquisar na acção/detalhes
     */
    public function listar(int $limite = 50, int $offset = 0, string $modulo = '', string $busca = ''): array
    {
        $where  = [];
        $params = [];

        if ($modulo !== '') {
            $where[]         = "l.modulo = :modulo";
            $params[':modulo'] = $modulo;
        }

        if ($busca !== '') {
            $where[]        = "(l.acao LIKE :busca OR l.detalhes LIKE :busca2 OR u.nome LIKE :busca3)";
            $params[':busca']  = "%{$busca}%";
            $params[':busca2'] = "%{$busca}%";
            $params[':busca3'] = "%{$busca}%";
        }

        $clausula = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $sql  = "SELECT l.*, u.nome AS usuario_nome, u.perfil AS usuario_perfil
                 FROM atividade_log l
                 LEFT JOIN usuarios u ON u.id = l.usuario_id
                 {$clausula}
                 ORDER BY l.criado_em DESC
                 LIMIT :lim OFFSET :off";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':lim', $limite, PDO::PARAM_INT);
        $stmt->bindValue(':off', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Total de registos (para paginação) */
    public function total(string $modulo = '', string $busca = ''): int
    {
        $where  = [];
        $params = [];

        if ($modulo !== '') {
            $where[]           = "l.modulo = :modulo";
            $params[':modulo'] = $modulo;
        }
        if ($busca !== '') {
            $where[]           = "(l.acao LIKE :busca OR l.detalhes LIKE :busca2)";
            $params[':busca']  = "%{$busca}%";
            $params[':busca2'] = "%{$busca}%";
        }

        $clausula = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $sql  = "SELECT COUNT(*) FROM atividade_log l {$clausula}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    /** Lista os módulos distintos (para o filtro) */
    public function modulos(): array
    {
        $sql  = "SELECT DISTINCT modulo FROM atividade_log WHERE modulo != '' ORDER BY modulo ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
