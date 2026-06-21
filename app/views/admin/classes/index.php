<?php
$tituloPagina = 'Classes';
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<div class="cartao">
    <div class="cartao-cabecalho">
        <h5> Classes</h5>
        <a href="index.php?rota=admin/classes/form" class="btn btn-primario btn-pequeno">+ Nova Classe</a>
    </div>
    <div class="tabela-responsiva">
        <table class="tabela">
            <thead>
                <tr>
                    <th>Classe</th>
                    <th>Curso</th>
                    <th>Sala</th>
                    <th class="centralizado">Alunos</th>
                    <th>Ano Lectivo</th>
                    <th>Turno</th>
                    <th class="centralizado">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($classes)): ?>
                    <tr>
                        <td colspan="7" class="texto-centro texto-fraco" style="padding: 28px;">
                            Nenhuma classe cadastrada.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($classes as $classe): ?>
                        <tr>
                            <td class="semi-negrito"><?= htmlspecialchars($classe['nome']) ?></td>
                            <td><?= htmlspecialchars($classe['curso_nome']) ?></td>
                            <td><?= htmlspecialchars($classe['sala_nome'] ?? '—') ?></td>
                            <td class="centralizado negrito" style="color: var(--cor-primaria);">
                                <?= $classe['total_alunos'] ?>
                            </td>
                            <td><?= $classe['ano_letivo'] ?></td>
                            <td style="text-transform: capitalize;"><?= $classe['turno'] ?></td>
                            <td class="centralizado">
                                <a href="index.php?rota=admin/classes/form&id=<?= $classe['id'] ?>"
                                   class="btn btn-secundario btn-pequeno" title="Editar">&#9998;</a>
                                <a href="index.php?rota=admin/classes/remover&id=<?= $classe['id'] ?>"
                                   class="btn btn-perigo btn-pequeno btn-remover"
                                   data-nome="<?= htmlspecialchars($classe['nome']) ?>" title="Remover">&#128465;</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
