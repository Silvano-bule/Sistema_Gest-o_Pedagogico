<?php
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<div class="cartao">
    <div class="cartao-cabecalho">
        <h5>Administradores do Sistema</h5>
        <a href="index.php?rota=admin/admins/form" class="btn btn-primario btn-pequeno">+ Novo Administrador</a>
    </div>

    <div class="alerta alerta-info" style="margin: 16px 20px 0;">
       Aqui pode criar múltiplos administradores. Cada um tem acesso total ao sistema.
    </div>

    <div class="tabela-responsiva">
        <table class="tabela" style="margin-top: 12px;">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Situação</th>
                    <th class="centralizado">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($admins)): ?>
                    <tr>
                        <td colspan="5" class="texto-centro texto-fraco" style="padding: 28px;">Nenhum administrador encontrado.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($admins as $admin): ?>
                        <tr>
                            <td><?= $admin['id'] ?></td>
                            <td class="semi-negrito"><?= htmlspecialchars($admin['nome']) ?></td>
                            <td><?= htmlspecialchars($admin['email']) ?></td>
                            <td>
                                <?php if ($admin['ativo']): ?>
                                    <span class="badge badge-ativo">Ativo</span>
                                <?php else: ?>
                                    <span class="badge badge-inativo">Inativo</span>
                                <?php endif; ?>
                            </td>
                            <td class="centralizado">
                                <a href="index.php?rota=admin/admins/form&id=<?= $admin['id'] ?>"
                                   class="btn btn-secundario btn-pequeno">Editar</a>
                                <?php if ($admin['id'] != $_SESSION['usuario_id']): ?>
                                    <a href="index.php?rota=admin/admins/remover&id=<?= $admin['id'] ?>"
                                       class="btn btn-perigo btn-pequeno btn-remover"
                                       data-nome="<?= htmlspecialchars($admin['nome']) ?>">Remover</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
