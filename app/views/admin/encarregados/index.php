<?php
$tituloPagina = 'Encarregados';
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<div class="cartao">
    <div class="cartao-cabecalho">
        <h5> Encarregados de Educação</h5>
        <a href="index.php?rota=admin/encarregados/form" class="btn btn-primario btn-pequeno">+ Novo Encarregado</a>
    </div>
    <div class="tabela-responsiva">
        <table class="tabela">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Parentesco</th>
                    <th>Educando</th>
                    <th>Matrícula</th>
                    <th class="centralizado">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($encarregados)): ?>
                    <tr>
                        <td colspan="6" class="texto-centro texto-fraco" style="padding: 28px;">
                            Nenhum encarregado cadastrado.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($encarregados as $enc): ?>
                        <tr>
                            <td class="semi-negrito"><?= htmlspecialchars($enc['nome']) ?></td>
                            <td class="texto-fraco"><?= htmlspecialchars($enc['email']) ?></td>
                            <td><?= htmlspecialchars($enc['parentesco'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($enc['aluno_nome'] ?? '—') ?></td>
                            <td>
                                <?php if (!empty($enc['matricula'])): ?>
                                    <code style="background:#f0f4f8;padding:2px 7px;border-radius:4px;">
                                        <?= htmlspecialchars($enc['matricula']) ?>
                                    </code>
                                <?php else: ?>
                                    <span class="texto-fraco">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="centralizado">
                                <a href="index.php?rota=admin/encarregados/form&id=<?= $enc['id'] ?>"
                                   class="btn btn-secundario btn-pequeno">&#9998;</a>
                                <a href="index.php?rota=admin/encarregados/remover&id=<?= $enc['id'] ?>"
                                   class="btn btn-perigo btn-pequeno btn-remover"
                                   data-nome="<?= htmlspecialchars($enc['nome']) ?>">&#128465;</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
