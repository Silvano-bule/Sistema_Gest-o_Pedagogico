<?php
$tituloPagina = 'Disciplinas';
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<div class="cartao">
    <div class="cartao-cabecalho">
        <h5> Disciplinas</h5>
        <a href="index.php?rota=admin/disciplinas/form" class="btn btn-primario btn-pequeno">+ Nova Disciplina</a>
    </div>
    <div class="cartao-corpo mb-3">
        <form method="GET" action="index.php" style="display: grid; gap: 12px;">
            <input type="hidden" name="rota" value="admin/disciplinas">
            <div class="grade grade-2">
                <div class="form-grupo">
                    <label class="form-rotulo">Filtrar por Curso</label>
                    <select class="form-controle" name="curso_id">
                        <option value="">— Todos os cursos —</option>
                        <?php foreach ($cursos as $curso): ?>
                            <option value="<?= $curso['id'] ?>"
                                <?= ($cursoSelecionado === $curso['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($curso['nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-grupo">
                    <label class="form-rotulo">Filtrar por Turma / Classe</label>
                    <select class="form-controle" name="turma_id">
                        <option value="">— Todas as turmas —</option>
                        <?php foreach ($turmas as $turma): ?>
                            <option value="<?= $turma['id'] ?>"
                                <?= ($turmaSelecionada === $turma['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($turma['nome'] . ' — ' . $turma['curso_nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div style="display: flex; gap: 10px; align-items: flex-end;">
                <button type="submit" class="btn btn-primario btn-pequeno">Filtrar</button>
                <a href="index.php?rota=admin/disciplinas" class="btn btn-secundario btn-pequeno">Limpar</a>
                <?php if ($cursoSelecionado || $turmaSelecionada): ?>
                    <span class="texto-fraco">Mostrando disciplinas do curso ou turma selecionada.</span>
                <?php endif; ?>
            </div>
        </form>
    </div>
    <?php if (!empty($disciplinas)): ?>
        <div class="cartao-corpo" style="padding: 16px 24px; border-bottom: 1px solid var(--cor-borda);">
            <strong>Total de disciplinas:</strong> <?= count($disciplinas) ?>
            <?php if ($turmaSelecionada): ?>
                &mdash; Cada aluno desta turma cursa essas disciplinas.
            <?php endif; ?>
        </div>
    <?php endif; ?>
    <div class="tabela-responsiva">
        <table class="tabela">
            <thead>
                <tr>
                    <th>Disciplina</th>
                    <th>Curso</th>
                    <th>Professor(es)</th>
                    <th class="centralizado">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($disciplinas)): ?>
                    <tr>
                        <td colspan="4" class="texto-centro texto-fraco" style="padding: 28px;">
                            Nenhuma disciplina cadastrada.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($disciplinas as $disc): ?>
                        <tr>
                            <td class="semi-negrito"><?= htmlspecialchars($disc['nome']) ?></td>
                            <td><?= htmlspecialchars($disc['curso_nome'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($disc['professores'] ?? '—') ?></td>
                            <td class="centralizado">
                                <a href="index.php?rota=admin/disciplinas/form&id=<?= $disc['id'] ?>"
                                   class="btn btn-secundario btn-pequeno">&#9998;</a>
                                <a href="index.php?rota=admin/disciplinas/remover&id=<?= $disc['id'] ?>"
                                   class="btn btn-perigo btn-pequeno btn-remover"
                                   data-nome="<?= htmlspecialchars($disc['nome']) ?>">&#128465;</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
