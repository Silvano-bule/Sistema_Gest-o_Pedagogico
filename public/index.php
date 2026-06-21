<?php
/**
 * FRONT CONTROLLER — index.php
 *
 * Este é o ponto de entrada único do sistema.
 * Todas as requisições passam por aqui.
 *
 * Responsabilidades:
 * 1. Iniciar a sessão PHP
 * 2. Definir caminhos base
 * 3. Chamar o roteador
 */

// Inicia a sessão — necessário para login e mensagens
session_start();

// Define o caminho raiz do projeto
// dirname(__DIR__) sobe um nível a partir de /public/ para /
define('ROOT', dirname(__DIR__));

// Muda o diretório de trabalho para a raiz do projeto
// Isso garante que os require_once funcionem corretamente
chdir(ROOT);

// Inclui o roteador, que decide qual controller e método chamar
require_once ROOT . '/routes/routes.php';
