<?php
/**
 * SETUP INICIAL DO SISTEMA SGP ESCOLAR
 *
 * Execute este ficheiro UMA VEZ pelo navegador para criar
 * utilizadores de exemplo (professor, aluno, encarregado).
 * O ADMINISTRADOR deve ser criado pela página inicial do sistema
 * (botão "Configurar Sistema") que usa encriptação bcrypt segura.
 *
 * Acesso: http://localhost/sistema-gestao-pedagogica/public/setup.php
 *
 * ATENÇÃO: Após executar com sucesso, APAGUE este ficheiro por segurança.
 */

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/app/models/Database.php';

/* Conecta ao banco de dados */
try {
    $db = Database::getInstancia();
} catch (Exception $e) {
    die('
    <div style="font-family:sans-serif;padding:30px;color:#721c24;background:#f8d7da;border-radius:8px;max-width:540px;margin:40px auto;">
        <strong>&#10060; Erro ao conectar ao banco de dados.</strong><br><br>
        Verifique as configurações em <code>config/database.php</code>
        e confirme que o banco <code>gestao_pedagogica</code> foi criado
        executando o ficheiro <code>database/schema.sql</code> no MySQL.
    </div>');
}

/* =====================================================================
   UTILIZADORES DE EXEMPLO
   O admin é criado pela página "Configurar Sistema" do próprio sistema.
   Aqui criamos apenas: professor, aluno e encarregado de exemplo.
   ===================================================================== */
$usuarios = [
    [
        'nome'           => 'Prof. Carlos Mendes',
        'email'          => 'professor@escola.com',
        'senha'          => 'prof123',
        'perfil'         => 'professor',
        'telefone'       => '923 456 789',
        'especializacao' => 'Licenciatura em Engenharia Informática',
    ],
    [
        'nome'            => 'Ana Beatriz Silva',
        'email'           => 'aluno@escola.com',
        'senha'           => 'aluno123',
        'perfil'          => 'aluno',
        'data_nascimento' => '2007-03-15',
        'telefone'        => '912 345 678',
        'endereco'        => 'Bairro Miramar, Rua 5, nº 100',
    ],
    [
        'nome'       => 'Maria da Silva',
        'email'      => 'encarregado@escola.com',
        'senha'      => 'enc123',
        'perfil'     => 'encarregado',
        'telefone'   => '934 567 890',
        'parentesco' => 'Mãe',
    ],
];

$resultados = [];

foreach ($usuarios as $u) {
    /* Gera o hash bcrypt da senha (NUNCA guardamos senha em texto simples) */
    $senhaHash = password_hash($u['senha'], PASSWORD_DEFAULT);

    /* Verifica se o utilizador já existe */
    $stmt = $db->prepare("SELECT id FROM usuarios WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => $u['email']]);
    $existente = $stmt->fetch();

    if ($existente) {
        /* Actualiza nome e senha */
        $db->prepare("UPDATE usuarios SET nome = :nome, senha = :senha WHERE email = :email")
           ->execute([':nome' => $u['nome'], ':senha' => $senhaHash, ':email' => $u['email']]);
        $usuarioId = $existente['id'];
        $acao = 'atualizado';
    } else {
        /* Cria o novo utilizador */
        $db->prepare("INSERT INTO usuarios (nome, email, senha, perfil) VALUES (:nome, :email, :senha, :perfil)")
           ->execute([
               ':nome'   => $u['nome'],
               ':email'  => $u['email'],
               ':senha'  => $senhaHash,
               ':perfil' => $u['perfil'],
           ]);
        $usuarioId = (int) $db->lastInsertId();
        $acao = 'criado';
    }

    /* Cria o registo específico de cada perfil (se não existir) */
    if ($u['perfil'] === 'professor') {
        $stmt = $db->prepare("SELECT id FROM professores WHERE usuario_id = :uid LIMIT 1");
        $stmt->execute([':uid' => $usuarioId]);
        if (!$stmt->fetch()) {
            $db->prepare("INSERT INTO professores (usuario_id, telefone, especializacao) VALUES (:uid, :tel, :esp)")
               ->execute([':uid' => $usuarioId, ':tel' => $u['telefone'], ':esp' => $u['especializacao']]);
        }
    }

    if ($u['perfil'] === 'aluno') {
        $stmt = $db->prepare("SELECT id FROM alunos WHERE usuario_id = :uid LIMIT 1");
        $stmt->execute([':uid' => $usuarioId]);
        if (!$stmt->fetch()) {
            $total     = $db->query("SELECT COUNT(*) AS total FROM alunos")->fetch()['total'];
            $matricula = date('Y') . str_pad($total + 1, 4, '0', STR_PAD_LEFT);
            /* Associa à primeira turma disponível */
            $turma = $db->query("SELECT id FROM turmas LIMIT 1")->fetch();
            $db->prepare(
                "INSERT INTO alunos (usuario_id, matricula, data_nascimento, telefone, endereco, turma_id)
                 VALUES (:uid, :mat, :dn, :tel, :end, :turma)"
            )->execute([
                ':uid'   => $usuarioId,
                ':mat'   => $matricula,
                ':dn'    => $u['data_nascimento'],
                ':tel'   => $u['telefone'],
                ':end'   => $u['endereco'],
                ':turma' => $turma ? $turma['id'] : null,
            ]);
        }
    }

    if ($u['perfil'] === 'encarregado') {
        $stmt = $db->prepare("SELECT id FROM encarregados WHERE usuario_id = :uid LIMIT 1");
        $stmt->execute([':uid' => $usuarioId]);
        if (!$stmt->fetch()) {
            $aluno = $db->query("SELECT id FROM alunos LIMIT 1")->fetch();
            $db->prepare(
                "INSERT INTO encarregados (usuario_id, telefone, parentesco, aluno_id)
                 VALUES (:uid, :tel, :par, :aluno)"
            )->execute([
                ':uid'   => $usuarioId,
                ':tel'   => $u['telefone'],
                ':par'   => $u['parentesco'],
                ':aluno' => $aluno ? $aluno['id'] : null,
            ]);
        }
    }

    $resultados[] = array_merge($u, ['id' => $usuarioId, 'acao' => $acao]);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Setup — SGP Escolar</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; padding: 30px; margin: 0; }
        .caixa { background: #fff; border-radius: 10px; padding: 30px; max-width: 680px; margin: 0 auto; box-shadow: 0 4px 16px rgba(0,0,0,0.10); }
        h2 { color: #27ae60; text-align: center; margin-bottom: 6px; }
        p  { text-align: center; color: #6c7a89; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; font-size: 0.9rem; margin-bottom: 20px; }
        th { background: #1a3a5c; color: #fff; padding: 9px 12px; text-align: left; }
        td { padding: 9px 12px; border-bottom: 1px solid #f0f2f5; }
        tr:hover td { background: #f8f9fa; }
        code { background: #e9ecef; padding: 2px 6px; border-radius: 4px; font-family: monospace; font-size: 0.88em; }
        .criado    { background: #d4edda; color: #155724; padding: 2px 9px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
        .atualizado{ background: #fff3cd; color: #856404; padding: 2px 9px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
        .aviso { background: #f8d7da; color: #721c24; border-radius: 6px; padding: 14px 16px; font-size: 0.88rem; line-height: 1.6; }
        .info  { background: #d1ecf1; color: #0c5460; border-radius: 6px; padding: 14px 16px; font-size: 0.88rem; line-height: 1.6; margin-bottom: 16px; }
        .btn { display: block; text-align: center; background: #1a3a5c; color: #fff; padding: 12px; border-radius: 6px; margin-top: 20px; text-decoration: none; font-weight: 600; }
        .btn:hover { background: #2d6a9f; }
        .topo { text-align: center; font-size: 3rem; margin-bottom: 10px; }
    </style>
</head>
<body>
<div class="caixa">
    <div class="topo">&#9989;</div>
    <h2>Setup Concluído!</h2>
    <p>Utilizadores de exemplo criados no sistema:</p>

    <div class="info">
        &#8505; <strong>Nota:</strong> O administrador deve ser criado pela
        <a href="index.php">página inicial do sistema</a> (botão "Configurar Sistema"),
        que garante encriptação segura da senha.
    </div>

    <table>
        <thead>
            <tr>
                <th>Perfil</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Senha</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($resultados as $r): ?>
                <tr>
                    <td style="text-transform: capitalize; font-weight: 600;"><?= htmlspecialchars($r['perfil']) ?></td>
                    <td><?= htmlspecialchars($r['nome']) ?></td>
                    <td><code><?= htmlspecialchars($r['email']) ?></code></td>
                    <td><code><?= htmlspecialchars($r['senha']) ?></code></td>
                    <td>
                        <span class="<?= $r['acao'] ?>"><?= $r['acao'] === 'criado' ? 'Criado' : 'Atualizado' ?></span>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="aviso">
        <strong>&#9888; Segurança:</strong>
        Após confirmar que o sistema funciona correctamente,
        <strong>apague o ficheiro <code>public/setup.php</code></strong>
        do servidor para evitar acesso não autorizado.
    </div>

    <a href="index.php" class="btn">&#127968; Ir para a Página Inicial</a>
</div>
</body>
</html>
