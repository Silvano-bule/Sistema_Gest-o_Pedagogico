CREATE DATABASE IF NOT EXISTS gestao_pedagogica
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE gestao_pedagogica;

-- =====================================================================
-- TABELA: usuarios
-- Armazena todos os utilizadores do sistema.
-- O campo 'perfil' define o nível de acesso.
-- =====================================================================
CREATE TABLE IF NOT EXISTS usuarios (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(100) NOT NULL,
    email      VARCHAR(100) NOT NULL UNIQUE,
    senha      VARCHAR(255) NOT NULL,        -- hash bcrypt gerado por password_hash()
    perfil     ENUM('admin', 'professor', 'aluno', 'encarregado') NOT NULL,
    ativo      TINYINT(1) DEFAULT 1,
    criado_em  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================================
-- TABELA: cursos
-- Cursos da escola.
-- Tipos: tecnico (2 anos) e puniv — Pré-Universitário (3 anos).
-- =====================================================================
CREATE TABLE IF NOT EXISTS cursos (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    nome         VARCHAR(120) NOT NULL,
    descricao    TEXT,
    tipo         ENUM('tecnico', 'puniv') NOT NULL DEFAULT 'tecnico',
    duracao_anos TINYINT DEFAULT 2,
    criado_em    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================================
-- TABELA: salas
-- Salas de aula físicas da escola.
-- Permite saber quantos alunos cabem e quais turmas usam cada sala.
-- =====================================================================
CREATE TABLE IF NOT EXISTS salas (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(60) NOT NULL,
    capacidade INT DEFAULT 30,
    descricao  VARCHAR(255),
    criado_em  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================================
-- TABELA: disciplinas
-- Unidades curriculares vinculadas a um curso.
-- =====================================================================
CREATE TABLE IF NOT EXISTS disciplinas (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nome          VARCHAR(100) NOT NULL,
    descricao     TEXT,
    carga_horaria INT DEFAULT 0,
    curso_id      INT,
    criado_em     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================================
-- TABELA: turmas
-- Uma turma pertence a um curso, tem um turno, um ano lectivo e uma sala.
-- =====================================================================
CREATE TABLE IF NOT EXISTS turmas (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(60) NOT NULL,
    ano_letivo YEAR NOT NULL,
    curso_id   INT NOT NULL,
    sala_id    INT,
    turno      ENUM('manha', 'tarde', 'noite') DEFAULT 'manha',
    criado_em  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE,
    FOREIGN KEY (sala_id)  REFERENCES salas(id)  ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================================
-- TABELA: professores
-- Dados complementares do professor (além do registo em 'usuarios').
-- =====================================================================
CREATE TABLE IF NOT EXISTS professores (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id      INT NOT NULL UNIQUE,
    telefone        VARCHAR(20),
    especializacao  VARCHAR(100),
    criado_em       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================================
-- TABELA: alunos
-- Dados complementares do aluno (além do registo em 'usuarios').
-- =====================================================================
CREATE TABLE IF NOT EXISTS alunos (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id       INT NOT NULL UNIQUE,
    matricula        VARCHAR(20) NOT NULL UNIQUE,
    data_nascimento  DATE,
    telefone         VARCHAR(20),
    endereco         TEXT,
    turma_id         INT,
    criado_em        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (turma_id)   REFERENCES turmas(id)   ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================================
-- TABELA: encarregados
-- Responsáveis pelos alunos (pai, mãe, tutor, etc.).
-- =====================================================================
CREATE TABLE IF NOT EXISTS encarregados (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id  INT NOT NULL UNIQUE,
    telefone    VARCHAR(20),
    parentesco  VARCHAR(50),
    aluno_id    INT,
    criado_em   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (aluno_id)   REFERENCES alunos(id)   ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================================
-- TABELA: professor_disciplina
-- Relaciona um professor com uma disciplina numa turma específica.
-- =====================================================================
CREATE TABLE IF NOT EXISTS professor_disciplina (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    professor_id   INT NOT NULL,
    disciplina_id  INT NOT NULL,
    turma_id       INT NOT NULL,
    FOREIGN KEY (professor_id)  REFERENCES professores(id)  ON DELETE CASCADE,
    FOREIGN KEY (disciplina_id) REFERENCES disciplinas(id)  ON DELETE CASCADE,
    FOREIGN KEY (turma_id)      REFERENCES turmas(id)       ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================================
-- TABELA: notas
-- Notas divididas em 3 trimestres.
-- Média final = (trimestre1 + trimestre2 + trimestre3) / 3
-- Escala: 0 a 20. Aprovação: média >= 10.
-- =====================================================================
CREATE TABLE IF NOT EXISTS notas (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    aluno_id       INT NOT NULL,
    disciplina_id  INT NOT NULL,
    turma_id       INT NOT NULL,
    ano_letivo     YEAR NOT NULL,
    mac1           DECIMAL(5,2) DEFAULT 0,
    pp1            DECIMAL(5,2) DEFAULT 0,
    pt1            DECIMAL(5,2) DEFAULT 0,
    mac2           DECIMAL(5,2) DEFAULT 0,
    pp2            DECIMAL(5,2) DEFAULT 0,
    pt2            DECIMAL(5,2) DEFAULT 0,
    mac3           DECIMAL(5,2) DEFAULT 0,
    pp3            DECIMAL(5,2) DEFAULT 0,
    pt3            DECIMAL(5,2) DEFAULT 0,
    trimestre1     DECIMAL(5,2) DEFAULT 0,   -- I Trimestre (média dos componentes)
    trimestre2     DECIMAL(5,2) DEFAULT 0,   -- II Trimestre (média dos componentes)
    trimestre3     DECIMAL(5,2) DEFAULT 0,   -- III Trimestre (média dos componentes)
    media          DECIMAL(5,2) DEFAULT 0,   -- (T1+T2+T3)/3 calculado pelo servidor
    criado_em      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uk_nota (aluno_id, disciplina_id, turma_id, ano_letivo),
    FOREIGN KEY (aluno_id)      REFERENCES alunos(id)      ON DELETE CASCADE,
    FOREIGN KEY (disciplina_id) REFERENCES disciplinas(id) ON DELETE CASCADE,
    FOREIGN KEY (turma_id)      REFERENCES turmas(id)      ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================================
-- TABELA: frequencias
-- Registo de presença / falta por aula.
-- =====================================================================
CREATE TABLE IF NOT EXISTS frequencias (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    aluno_id       INT NOT NULL,
    disciplina_id  INT NOT NULL,
    turma_id       INT NOT NULL,
    data           DATE NOT NULL,
    presente       TINYINT(1) DEFAULT 1,   -- 1 = presente, 0 = falta
    observacao     VARCHAR(255),
    criado_em      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uk_freq (aluno_id, disciplina_id, turma_id, data),
    FOREIGN KEY (aluno_id)      REFERENCES alunos(id)      ON DELETE CASCADE,
    FOREIGN KEY (disciplina_id) REFERENCES disciplinas(id) ON DELETE CASCADE,
    FOREIGN KEY (turma_id)      REFERENCES turmas(id)      ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =====================================================================
-- DADOS INICIAIS DE EXEMPLO
-- O primeiro administrador deve ser criado pela página "Configurar Sistema".
-- Os dados abaixo criam os cursos, salas, disciplinas e turmas de exemplo.
-- =====================================================================

-- Salas de aula
INSERT INTO salas (nome, capacidade, descricao) VALUES
('Sala 101', 35, 'Sala de aula standard, piso 1'),
('Sala 102', 30, 'Sala de aula standard, piso 1'),
('Sala 201', 40, 'Sala ampla, piso 2'),
('Laboratório de Informática', 25, 'Equipada com computadores e internet'),
('Laboratório de Química',     20, 'Equipado com bancadas e material de laboratório');

-- =====================================================================
-- CURSOS — Os 4 cursos definidos pela escola
-- =====================================================================
INSERT INTO cursos (nome, descricao, tipo, duracao_anos) VALUES
(
    'Gestão de Sistemas Informáticos',
    'Formação técnica em sistemas informáticos, redes, programação e bases de dados. Prepara técnicos qualificados para o mercado de trabalho em tecnologias de informação.',
    'tecnico',
    2
),
(
    'Ciências Físicas e Biológicas',
    'Pré-universitário nas áreas de Física, Biologia, Química e Matemática. Prepara o aluno para o ingresso no ensino superior nas ciências exactas e naturais.',
    'puniv',
    3
),
(
    'Química Industrial',
    'Formação técnica em processos industriais químicos, controlo de qualidade, segurança laboratorial e ambiental. Prepara técnicos para o sector industrial.',
    'tecnico',
    2
),
(
    'Ciências Económicas e Jurídicas',
    'Pré-universitário nas áreas de Economia, Direito, Gestão Empresarial e Contabilidade. Prepara o aluno para o ensino superior nas ciências sociais e económicas.',
    'puniv',
    3
);

-- =====================================================================
-- DISCIPLINAS POR CURSO
-- =====================================================================

-- Disciplinas do Curso 1: Gestão de Sistemas Informáticos (curso_id = 1)
INSERT INTO disciplinas (nome, carga_horaria, curso_id) VALUES
('Algoritmos e Programação',    4, 1),
('Redes de Computadores',       3, 1),
('Sistemas Operativos',         3, 1),
('Bases de Dados',              4, 1),
('Desenvolvimento Web',         3, 1),
('Matemática Aplicada',         4, 1);

-- Disciplinas do Curso 2: Ciências Físicas e Biológicas (curso_id = 2)
INSERT INTO disciplinas (nome, carga_horaria, curso_id) VALUES
('Física',                      4, 2),
('Biologia',                    4, 2),
('Química',                     3, 2),
('Matemática',                  5, 2),
('Português',                   4, 2),
('Inglês',                      3, 2);

-- Disciplinas do Curso 3: Química Industrial (curso_id = 3)
INSERT INTO disciplinas (nome, carga_horaria, curso_id) VALUES
('Química Geral',               4, 3),
('Química Orgânica',            4, 3),
('Processos Industriais',       3, 3),
('Controlo de Qualidade',       3, 3),
('Segurança Laboratorial',      2, 3),
('Matemática Aplicada',         3, 3);

-- Disciplinas do Curso 4: Ciências Económicas e Jurídicas (curso_id = 4)
INSERT INTO disciplinas (nome, carga_horaria, curso_id) VALUES
('Economia',                    4, 4),
('Direito',                     3, 4),
('Gestão Empresarial',          4, 4),
('Contabilidade',               4, 4),
('Português',                   4, 4),
('Matemática',                  3, 4);

-- =====================================================================
-- TURMAS DE EXEMPLO (ano lectivo 2025)
-- =====================================================================
INSERT INTO turmas (nome, ano_letivo, curso_id, sala_id, turno) VALUES
('12ª GSI — A',  2025, 1, 4, 'manha'),   -- Gestão de Sistemas Informáticos
('11ª GSI — B',  2025, 1, 4, 'tarde'),
('12ª CFB — A',  2025, 2, 1, 'manha'),   -- Ciências Físicas e Biológicas
('11ª CFB — B',  2025, 2, 2, 'tarde'),
('12ª QI  — A',  2025, 3, 5, 'manha'),   -- Química Industrial
('11ª CEJ — A',  2025, 4, 3, 'manha'),   -- Ciências Económicas e Jurídicas
('12ª CEJ — B',  2025, 4, 3, 'tarde');
