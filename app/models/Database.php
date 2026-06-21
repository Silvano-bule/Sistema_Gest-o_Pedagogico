<?php
/**
 * CLASSE Database — Conexão com o Banco de Dados
 *
 * Esta classe usa o padrão Singleton para garantir que apenas UMA
 * conexão com o banco de dados seja criada durante a execução.
 *
 * Padrão usado: Singleton + PDO (PHP Data Objects)
 * O PDO é mais seguro que mysql_connect antigo pois evita SQL Injection.
 */

// Carrega as configurações do banco de dados
require_once __DIR__ . '/../../config/database.php';

class Database
{
    // Guarda a instância única da conexão
    private static $instancia = null;

    // Objeto PDO que faz a conexão real
    private $conexao;

    /**
     * Construtor privado — impede que a classe seja instanciada diretamente.
     * A conexão só pode ser obtida pelo método getInstancia().
     */
    private function __construct()
    {
        if (!class_exists('PDO')) {
            die('Erro: a extensão PDO não está habilitada. Ative PDO no php.ini do XAMPP.');
        }

        if (!extension_loaded('pdo_mysql')) {
            die('Erro: a extensão pdo_mysql não está habilitada. Ative pdo_mysql no php.ini do XAMPP.');
        }

        // String DSN (Data Source Name) que o PDO usa para conectar
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

        // Opções de configuração do PDO
        $opcoes = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Lança exceções em erros
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Retorna arrays associativos
            PDO::ATTR_EMULATE_PREPARES   => false,                   // Usa prepared statements reais
        ];

        try {
            // Cria a conexão com o banco de dados
            $this->conexao = new PDO($dsn, DB_USER, DB_PASS, $opcoes);
        } catch (PDOException $e) {
            die('Erro de conexão com o banco de dados: ' . $e->getMessage());
        }
    }

    /**
     * Retorna a instância única do banco de dados (padrão Singleton).
     * Se ainda não existe uma conexão, ela é criada aqui.
     */
    public static function getInstancia(): PDO
    {
        if (self::$instancia === null) {
            $db = new self();
            self::$instancia = $db->conexao;
        }
        return self::$instancia;
    }
}
