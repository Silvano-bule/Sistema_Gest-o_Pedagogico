<?php
$tituloPagina = 'Exame de Recurso / Recuperação';
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<!-- Filtro de turma e disciplina -->
<div class="cartao mb-4">
    <div class="cartao-cabecalho">
        <h5>&#128221; Exame de Recurso &mdash; Seleccionar Turma e Disciplina</h5>
    </div>
    <div class="cartao-corpo">
        <form method="GET" action="index.php" style="display:flex; flex-wrap:wrap; gap:14px; align-items:flex-end;">
            <input type="hidden" name="rota" value="admin/recuperacao">

            <div class="form-grupo" style="min-width:200px; margin:0;">
                <label class="form-rotulo">Turma</label>
                <select class="form-controle" name="turma_id" required>
                    <option value="">— Selecione —</option>
                    <?php foreach ($turmas as $t): ?>
                        <option value="<?= $t['id'] ?>"
                            <?= ($turmaSel == $t['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($t['nome']) ?> (<?= $t['ano_letivo'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-grupo" style="min-width:200px; margin:0;">
                <label class="form-rotulo">Disciplina</label>
                <select class="form-controle" name="disciplina_id" required>
                    <option value="">— Selecione —</option>
                    <?php foreach ($disciplinas as $d): ?>
                        <option value="<?= $d['id'] ?>"
                            <?= ($discSel == $d['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($d['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primario btn-pequeno">&#128269; Ver Candidatos</button>
        </form>
    </div>
</div>

<!-- Lista de candidatos a recurso -->
<?php if (!empty($candidatos)): ?>
<div class="cartao">
    <div class="cartao-cabecalho">
        <h5>Candidatos a Recurso — <span style="color:var(--cor-aviso);"><?= count($candidatos) ?> aluno(s)</span></h5>
    </div>
    <form action="index.php?rota=admin/recuperacao/salvar" method="POST">
        <input type="hidden" name="turma_id"      value="<?= $turmaSel ?>">
        <input type="hidden" name="disciplina_id" value="<?= $discSel ?>">
        <input type="hidden" name="ano_letivo"    value="<?= $anoLetivo ?>">

        <div class="tabela-responsiva">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Matrícula</th>
                        <th>Nome do Aluno</th>
                        <th class="centralizado">Média Original</th>
                        <th class="centralizado">Nota de Recurso</th>
                        <th>Resultado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($candidatos as $c):
                        $notaRec = $c['nota_recurso'] ?? '';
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
                                       value="<?= $notaRec !== '' ? number_format((float)$notaRec, 1, '.', '') : '' ?>"
                                       min="0" max="20" step="0.5"
                                       class="form-controle"
                                       style="width:80px; text-align:center;">
                            </td>
                            <td>
                                <?php if ($notaRec !== ''): ?>
                                    <?php if ($notaRec >= 10): ?>
                                        <span class="badge badge-aprovado">Aprovado no Recurso</span>
                                    <?php else: ?>
                                        <span class="badge badge-reprovado">Reprovado</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge badge-aviso">Por realizar</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div style="padding:14px 20px; border-top:1px solid var(--cor-borda); display:flex; gap:10px;">
            <button type="submit" class="btn btn-primario">&#10003; Guardar Notas de Recurso</button>
            <a href="index.php?rota=admin/recuperacao" class="btn btn-secundario">Cancelar</a>
        </div>
    </form>
</div>

<?php elseif ($turmaSel && $discSel): ?>
    <div class="alerta alerta-sucesso">
        &#10003; Nenhum aluno reprovado nesta disciplina. Nenhum candidato a recurso.
    </div>
<?php endif; ?>
