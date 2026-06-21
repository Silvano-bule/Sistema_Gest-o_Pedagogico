<?php
$tituloPagina = 'Redefinir Senha';
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<div class="cartao" style="max-width: 480px;">
    <div class="cartao-cabecalho">
        <h5> Redefinir Senha do Utilizador</h5>
    </div>
    <div class="cartao-corpo">

        <div class="alerta alerta-aviso" style="margin-bottom:18px;">
            Vai redefinir a senha do utilizador: <strong><?= htmlspecialchars($usuario['nome']) ?></strong>
            <br><small>Perfil: <?= htmlspecialchars(ucfirst($usuario['perfil'])) ?></small>
        </div>

        <form action="index.php?rota=admin/reset-senha/salvar" method="POST">
            <input type="hidden" name="usuario_id" value="<?= $usuario['id'] ?>">
            <input type="hidden" name="redirect"   value="<?= htmlspecialchars($_GET['redirect'] ?? 'admin/alunos') ?>">

            <div class="form-grupo">
                <label class="form-rotulo">Nova Senha *</label>
                <input type="password" class="form-controle" name="nova_senha"
                       placeholder="Mínimo 6 caracteres" minlength="6" required>
            </div>

            <div class="form-grupo">
                <label class="form-rotulo">Confirmar Senha *</label>
                <input type="password" class="form-controle" name="confirmar_senha"
                       placeholder="Repita a senha" minlength="6" required>
            </div>

            <div class="flex gap-2 mt-3">
                <button type="submit" class="btn btn-primario">Redefinir Senha</button>
                <a href="index.php?rota=<?= htmlspecialchars($_GET['redirect'] ?? 'admin/alunos') ?>"
                   class="btn btn-secundario">Cancelar</a>
            </div>
        </form>
    </div>
</div>
