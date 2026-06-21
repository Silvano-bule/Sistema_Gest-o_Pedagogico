<?php
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<div class="cartao" style="max-width: 520px;">
    <div class="cartao-cabecalho">
        <h5><?= $admin ? 'Editar Administrador' : 'Novo Administrador' ?></h5>
    </div>
    <div class="cartao-corpo">
        <form action="index.php?rota=admin/admins/salvar" method="POST">
            <input type="hidden" name="id" value="<?= $admin['id'] ?? 0 ?>">

            <div class="form-grupo">
                <label class="form-rotulo">Nome Completo *</label>
                <input type="text" class="form-controle" name="nome"
                       value="<?= htmlspecialchars($admin['nome'] ?? '') ?>"
                       placeholder="Ex: João Pedro" required>
            </div>

            <div class="form-grupo">
                <label class="form-rotulo">E-mail *</label>
                <input type="email" class="form-controle" name="email"
                       value="<?= htmlspecialchars($admin['email'] ?? '') ?>"
                       placeholder="admin@escola.com" required>
            </div>

            <div class="form-grupo">
                <label class="form-rotulo">
                    Senha <?= !$admin ? '*' : '(deixe em branco para não alterar)' ?>
                </label>
                <input type="password" class="form-controle" name="senha"
                       placeholder="Mínimo 6 caracteres"
                       <?= !$admin ? 'required' : '' ?>>
            </div>

            <div class="flex gap-2 mt-3">
                <button type="submit" class="btn btn-primario"> Salvar</button>
                <a href="index.php?rota=admin/admins" class="btn btn-secundario"> Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
