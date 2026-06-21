<?php
$tituloPagina = 'Alunos';
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<!-- Filtro por turma -->
<div class="cartao mb-4">
    <div class="cartao-cabecalho">
        <h5>Filtrar Alunos</h5>
    </div>
    <div class="cartao-corpo">
        <form method="GET" action="index.php" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;">
            <input type="hidden" name="rota" value="admin/alunos">
            <div class="form-grupo" style="min-width: 220px; margin-bottom: 0;">
                <label class="form-rotulo">Filtrar por Turma</label>
                <select class="form-controle" name="turma_id">
                    <option value="">— Todos os alunos —</option>
                    <?php foreach ($turmas as $t): ?>
                        <option value="<?= $t['id'] ?>"
                            <?= (int)($_GET['turma_id'] ?? 0) === $t['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($t['nome']) ?> (<?= $t['ano_letivo'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primario btn-pequeno">Filtrar</button>
            <a href="index.php?rota=admin/alunos" class="btn btn-secundario btn-pequeno">Limpar</a>
            <?php if (!empty($_GET['turma_id'])): ?>
                <span class="texto-fraco texto-pequeno" style="align-self: center;">
                    <?= count($alunos) ?> aluno(s) nesta turma
                </span>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="cartao">
    <div class="cartao-cabecalho">
        <h5>Lista de Alunos <span class="texto-fraco texto-pequeno">(<?= count($alunos) ?>)</span></h5>
        <a href="index.php?rota=admin/alunos/form" class="btn btn-primario btn-pequeno">+ Novo Aluno</a>
    </div>
    <div class="tabela-responsiva">
        <table class="tabela">
            <thead>
                <tr>
                    <th>Matrícula</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Turma</th>
                    <th>Situação</th>
                    <th class="centralizado">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($alunos)): ?>
                    <tr>
                        <td colspan="6" class="texto-centro texto-fraco" style="padding: 28px;">
                            Nenhum aluno cadastrado ainda.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($alunos as $aluno): ?>
                        <tr>
                            <td>
                                <code style="background: #f0f4f8; padding: 2px 7px; border-radius: 4px;">
                                    <?= htmlspecialchars($aluno['matricula']) ?>
                                </code>
                            </td>
                            <td class="semi-negrito"><?= htmlspecialchars($aluno['nome']) ?></td>
                            <td class="texto-fraco"><?= htmlspecialchars($aluno['email']) ?></td>
                            <td><?= htmlspecialchars($aluno['turma_nome'] ?? '—') ?></td>
                            <td>
                                <?php if ($aluno['ativo'] ?? 0): ?>
                                    <span class="badge badge-ativo">Ativo</span>
                                <?php else: ?>
                                    <span class="badge badge-inativo">Inativo</span>
                                <?php endif; ?>
                            </td>
                            <td class="centralizado">
                                <a href="index.php?rota=admin/relatorios/boletim&turma_id=<?= $aluno['turma_id'] ?? 0 ?>&aluno_id=<?= $aluno['id'] ?>"
                                   class="btn btn-secundario btn-pequeno" title="Ver Boletim"> Boletim</a>
                                <a href="index.php?rota=admin/alunos/form&id=<?= $aluno['id'] ?>"
                                   class="btn btn-secundario btn-pequeno" title="Editar">&#9998; Editar</a>
                                <a href="index.php?rota=admin/alunos/remover&id=<?= $aluno['id'] ?>"
                                   class="btn btn-perigo btn-pequeno btn-remover"
                                   data-nome="<?= htmlspecialchars($aluno['nome']) ?>" title="Remover">&#128465; Remover</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

