<?php
$tituloPagina = 'Lançar Notas de Recurso';
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_professor.php';
?>

<!-- Filtro turma/disciplina -->
<div class="cartao mb-4">
    <div class="cartao-cabecalho">
        <h5> Recurso / Recuperação — Seleccionar Disciplina</h5>
    </div>
    <div class="cartao-corpo">
        <form method="GET" action="index.php" style="display:flex; flex-wrap:wrap; gap:14px; align-items:flex-end;">
            <input type="hidden" name="rota" value="professor/recuperacao">

            <div class="form-grupo" style="min-width:200px; margin:0;">
                <label class="form-rotulo">Turma / Disciplina</label>
                <select class="form-controle" name="pd_id" required>
                    <option value="">— Selecione —</option>
                    <?php foreach ($minhasDisciplinas as $pd): ?>
                        <option value="<?= $pd['id'] ?>"
                            <?= ($pdSel == $pd['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($pd['disciplina_nome']) ?>
                            — <?= htmlspecialchars($pd['turma_nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primario btn-pequeno"> Ver Candidatos</button>
        </form>
    </div>
</div>

<!-- Alunos reprovados -->
<?php if (!empty($candidatos)): ?>
<div class="cartao">
    <div class="cartao-cabecalho">
        <h5>Alunos Reprovados — Candidatos a Recurso (<?= count($candidatos) ?>)</h5>
    </div>
    <form action="index.php?rota=professor/recuperacao/salvar" method="POST">
        <input type="hidden" name="pd_id"         value="<?= $pdSel ?>">
        <input type="hidden" name="turma_id"       value="<?= $turmaId ?>">
        <input type="hidden" name="disciplina_id"  value="<?= $disciplinaId ?>">
        <input type="hidden" name="ano_letivo"     value="<?= $anoLetivo ?>">

        <div class="tabela-responsiva">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Matrícula</th>
                        <th>Nome</th>
                        <th class="centralizado">Média</th>
                        <th class="centralizado">Nota de Recurso</th>
                        <th class="centralizado">Situação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($candidatos as $c):
                        $nr = $c['nota_recurso'] ?? '';
                    ?>
                        <tr>
                            <td><code><?= htmlspecialchars($c['matricula']) ?></code></td>
                            <td class="semi-negrito"><?= htmlspecialchars($c['aluno_nome']) ?></td>
                            <td class="centralizado nota-reprovado negrito">
                                <?= number_format($c['media'], 1) ?>
                            </td>
                            <td class="centralizado">
                                <input type="number"
                                       name="notas[<?= $c['aluno_id'] ?>]"
                                       value="<?= $nr !== '' ? number_format((float)$nr, 1, '.', '') : '' ?>"
                                       min="0" max="20" step="0.5"
                                       class="form-controle" style="width:80px; text-align:center;">
                            </td>
                            <td class="centralizado">
                                <?php if ($nr !== ''): ?>
                                    <span class="badge <?= $nr >= 10 ? 'badge-aprovado' : 'badge-reprovado' ?>">
                                        <?= $nr >= 10 ? 'Aprovado' : 'Reprovado' ?>
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-aviso">Pendente</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div style="padding:14px 20px; border-top:1px solid var(--cor-borda); display:flex; gap:10px;">
            <button type="submit" class="btn btn-primario">Guardar</button>
            <a href="index.php?rota=professor/dashboard" class="btn btn-secundario">Cancelar</a>
        </div>
    </form>
</div>

<?php elseif ($pdSel): ?>
    <div class="alerta alerta-sucesso"> Nenhum aluno reprovado nesta disciplina.</div>
<?php endif; ?>
