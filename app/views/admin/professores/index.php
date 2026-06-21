<?php
$tituloPagina = 'Professores';
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<div class="cartao mb-4">
    <div class="cartao-cabecalho">
        <h5>Filtrar Professores</h5>
    </div>
    <div class="cartao-corpo">
        <form method="GET" action="index.php" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;">
            <input type="hidden" name="rota" value="admin/professores">
            <div class="form-grupo" style="min-width: 200px; margin-bottom: 0;">
                <label class="form-rotulo">Por Turma</label>
                <select class="form-controle" name="turma_id">
                    <option value="">— Todas as turmas —</option>
                    <?php foreach ($turmas as $t): ?>
                        <option value="<?= $t['id'] ?>"
                            <?= (int)($_GET['turma_id'] ?? 0) === $t['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($t['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-grupo" style="min-width: 200px; margin-bottom: 0;">
                <label class="form-rotulo">Por Disciplina</label>
                <select class="form-controle" name="disciplina_id">
                    <option value="">— Todas as disciplinas —</option>
                    <?php foreach ($disciplinas as $d): ?>
                        <option value="<?= $d['id'] ?>"
                            <?= (int)($_GET['disciplina_id'] ?? 0) === $d['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($d['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primario btn-pequeno">Filtrar</button>
            <a href="index.php?rota=admin/professores" class="btn btn-secundario btn-pequeno">Limpar</a>
        </form>
    </div>
</div>

<div class="cartao">
    <div class="cartao-cabecalho">
        <h5>Professores <span class="texto-fraco texto-pequeno">(<?= count($professores) ?>)</span></h5>
        <a href="index.php?rota=admin/professores/form" class="btn btn-primario btn-pequeno">+ Novo Professor</a>
    </div>
    <div class="tabela-responsiva">
        <table class="tabela">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Especialização</th>
                    <th>Disciplina(s) que Lecciona</th>
                    <th>Turma(s)</th>
                    <th>Telefone</th>
                    <th class="centralizado">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($professores)): ?>
                    <tr>
                        <td colspan="7" class="texto-centro texto-fraco" style="padding: 28px;">
                            Nenhum professor encontrado.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($professores as $prof): ?>
                        <tr>
                            <td class="semi-negrito"><?= htmlspecialchars($prof['nome']) ?></td>
                            <td><?= htmlspecialchars($prof['email']) ?></td>
                            <td class="texto-fraco"><?= htmlspecialchars($prof['especializacao'] ?? '—') ?></td>
                            <td>
                                <?php if (!empty($prof['disciplinas_nomes'])): ?>
                                    <?php foreach (explode(', ', $prof['disciplinas_nomes']) as $disc): ?>
                                        <span class="badge badge-ativo" style="margin: 1px 2px; display: inline-block;">
                                            <?= htmlspecialchars(trim($disc)) ?>
                                        </span>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <span class="texto-fraco">Nenhuma atribuída</span>
                                <?php endif; ?>
                            </td>
                            <td class="texto-fraco" style="font-size: 0.85rem;">
                                <?= htmlspecialchars($prof['turmas_nomes'] ?? '—') ?>
                            </td>
                            <td><?= htmlspecialchars($prof['telefone'] ?? '—') ?></td>
                            <td class="centralizado">
                                <a href="index.php?rota=admin/professores/form&id=<?= $prof['id'] ?>"
                                   class="btn btn-secundario btn-pequeno" title="Editar / Associar Disciplinas">
                                    Editar
                                </a>
                                <a href="index.php?rota=admin/professores/remover&id=<?= $prof['id'] ?>"
                                   class="btn btn-perigo btn-pequeno btn-remover"
                                   data-nome="<?= htmlspecialchars($prof['nome']) ?>">&#128465;</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
