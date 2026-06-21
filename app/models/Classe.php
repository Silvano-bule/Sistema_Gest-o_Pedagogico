<?php
/**
 * MODEL: Classe
 *
 * Alias semântico para Turma.
 * Utiliza a mesma tabela `turmas` e mantém compatibilidade
 * com o restante do sistema.
 */

require_once __DIR__ . '/Turma.php';

class Classe extends Turma
{
    // Herda todos os métodos de Turma.
}
