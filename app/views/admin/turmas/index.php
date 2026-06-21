<?php
$tituloPagina = 'Turmas';
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<div class="cartao">
    <div class="cartao-cabecalho">
        <h5> Turmas</h5>
        <a href="index.php?rota=admin/turmas/form" class="btn btn-primario btn-pequeno">+ Nova Turma</a>
    </div>
    <div class="tabela-responsiva">
        <table class="tabela">
            <thead>
                <tr>
                    <th>Turma</th>
                    <th>Curso</th>
                    <th>Sala</th>
                    <th class="centralizado">Alunos</th>
                    <th>Ano Lectivo</th>
                    <th>Turno</th>
                    <th class="centralizado">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($turmas)): ?>
                    <tr>
                        <td colspan="7" class="texto-centro texto-fraco" style="padding: 28px;">
                            Nenhuma turma cadastrada.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($turmas as $turma): ?>
                        <tr>
                            <td class="semi-negrito"><?= htmlspecialchars($turma['nome']) ?></td>
                            <td><?= htmlspecialchars($turma['curso_nome']) ?></td>
                            <td><?= htmlspecialchars($turma['sala_nome'] ?? '—') ?></td>
                            <td class="centralizado negrito" style="color: var(--cor-primaria);">
                                <?= $turma['total_alunos'] ?>
                            </td>
                            <td><?= $turma['ano_letivo'] ?></td>
                            <td style="text-transform: capitalize;"><?= $turma['turno'] ?></td>
                            <td class="centralizado">
                                <a href="index.php?rota=admin/turmas/form&id=<?= $turma['id'] ?>"
                                   class="btn btn-secundario btn-pequeno" title="Editar">&#9998;</a>
                                <a href="index.php?rota=admin/turmas/remover&id=<?= $turma['id'] ?>"
                                   class="btn btn-perigo btn-pequeno btn-remover"
                                   data-nome="<?= htmlspecialchars($turma['nome']) ?>" title="Remover">&#128465;</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>