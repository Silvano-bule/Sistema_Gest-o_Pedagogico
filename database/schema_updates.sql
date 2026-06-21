-- =====================================================================
-- SGP Escolar — Actualizações do Esquema da Base de Dados
-- Execute este ficheiro UMA VEZ sobre a base de dados já existente
-- para adicionar as novas funcionalidades.
-- =====================================================================

-- ---------------------------------------------------------------------
-- 1. CONFIGURAÇÕES DO SISTEMA (ano lectivo activo, nome da escola, etc.)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS configuracoes (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    chave      VARCHAR(80)  NOT NULL UNIQUE,
    valor      TEXT         NOT NULL DEFAULT '',
    criado_em  DATETIME     DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_chave (chave)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Inserir configurações iniciais (ignorar se já existirem)
INSERT IGNORE INTO configuracoes (chave, valor) VALUES
    ('ano_letivo_ativo', YEAR(NOW())),
    ('nome_escola',      'Escola SGP'),
    ('diretor_escola',   ''),
    ('morada_escola',    ''),
    ('telefone_escola',  '');

-- ---------------------------------------------------------------------
-- 2. LOG DE ACTIVIDADES
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS atividade_log (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id  INT UNSIGNED,
    acao        VARCHAR(200) NOT NULL,
    detalhes    TEXT,
    modulo      VARCHAR(60)  DEFAULT '',
    ip          VARCHAR(45)  DEFAULT '',
    criado_em   DATETIME     DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_usuario  (usuario_id),
    INDEX idx_modulo   (modulo),
    INDEX idx_data     (criado_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- 3. NOTAS DE RECURSO / RECUPERAÇÃO
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS recuperacao (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    aluno_id      INT UNSIGNED NOT NULL,
    disciplina_id INT UNSIGNED NOT NULL,
    turma_id      INT UNSIGNED NOT NULL,
    ano_letivo    YEAR         NOT NULL,
    nota          DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    observacao    TEXT,
    criado_em     DATETIME     DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uk_rec (aluno_id, disciplina_id, ano_letivo),
    INDEX idx_turma (turma_id),
    INDEX idx_ano   (ano_letivo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- 4. JUSTIFICAÇÃO DE FALTAS — adicionar colunas à tabela frequencias
-- ---------------------------------------------------------------------
ALTER TABLE frequencias
    ADD COLUMN IF NOT EXISTS justificada   TINYINT(1) NOT NULL DEFAULT 0
        COMMENT '1 = falta justificada, 0 = injustificada',
    ADD COLUMN IF NOT EXISTS justificacao  TEXT
        COMMENT 'Motivo da justificação';

-- ---------------------------------------------------------------------
-- 5. DIRECTOR DE TURMA — adicionar coluna à tabela turmas
-- ---------------------------------------------------------------------
ALTER TABLE turmas
    ADD COLUMN IF NOT EXISTS diretor_id INT UNSIGNED NULL DEFAULT NULL
        COMMENT 'ID do professor director de turma',
    ADD COLUMN IF NOT EXISTS ativa      TINYINT(1)  NOT NULL DEFAULT 1
        COMMENT '1 = turma activa no ano corrente';
