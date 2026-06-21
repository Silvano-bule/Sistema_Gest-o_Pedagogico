<?php
$tituloPagina = 'Relatório de Frequência';
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<!-- Filtros -->
<div class="cartao mb-4">
    <div class="cartao-cabecalho">
        <h5>Relatório de Frequência por Turma</h5>
        <?php if (!empty($frequencias)): ?>
            <button onclick="window.print()" class="btn btn-primario btn-pequeno sem-impressao">
                Imprimir
            </button>
        <?php endif; ?>
    </div>
    <div class="cartao-corpo sem-impressao">
        <form method="GET" action="index.php" style="display: flex; gap: 12px; align-items: flex-end; flex-wrap: wrap;">
            <input type="hidden" name="rota" value="admin/relatorios/frequencia">
            <div class="form-grupo" style="margin: 0; flex: 1; min-width: 220px;">
                <label class="form-rotulo">Turma</label>
                <select class="form-controle" name="turma_id">
                    <option value="">— Selecione a turma —</option>
                    <?php foreach ($turmas as $turma): ?>
                        <option value="<?= $turma['id'] ?>"
                            <?= (int)($_GET['turma_id'] ?? 0) === $turma['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($turma['nome']) ?> (<?= $turma['ano_letivo'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primario"> Filtrar</button>
        </form>
    </div>
</div>

<!-- Tabela de resultados -->
<?php if (!empty($frequencias)): ?>
    <div class="cartao">
        <div class="tabela-responsiva">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Aluno</th>
                        <th>Matrícula</th>
                        <th>Disciplina</th>
                        <th class="centralizado">Total Aulas</th>
                        <th class="centralizado">Presenças</th>
                        <th class="centralizado">Faltas</th>
                        <th>% Frequência</th>
                        <th class="centralizado">Situação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($frequencias as $freq): ?>
                        <tr>
                            <td class="semi-negrito"><?= htmlspecialchars($freq['aluno_nome']) ?></td>
                            <td>
                                <code style="background:#f0f4f8;padding:2px 6px;border-radius:4px;">
                                    <?= htmlspecialchars($freq['matricula']) ?>
                                </code>
                            </td>
                            <td><?= htmlspecialchars($freq['disciplina_nome']) ?></td>
                            <td class="centralizado"><?= $freq['total_aulas'] ?></td>
                            <td class="centralizado nota-aprovado"><?= $freq['presencas'] ?></td>
                            <td class="centralizado nota-reprovado"><?= $freq['faltas'] ?></td>
                            <td style="min-width: 140px;">
                                <div class="barra-progresso" title="<?= $freq['percentual'] ?>%">
                                    <div class="barra-progresso-fill <?= $freq['percentual'] >= 75 ? 'barra-verde' : 'barra-vermelha' ?>"
                                        style="width: <?= $freq['percentual'] ?>%;">
                                        <?= $freq['percentual'] ?>%
                                    </div>
                                </div>
                            </td>
                            <td class="centralizado">
                                <?php if ($freq['percentual'] >= 75): ?>
                                    <span class="badge badge-ativo">Regular</span>
                                <?php else: ?>
                                    <span class="badge badge-inativo">Irregular</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div style="padding: 10px 20px; font-size: 0.8rem; color: var(--cor-texto-fraco); border-top: 1px solid var(--cor-borda);">
            * Frequência mínima exigida: 75%
        </div>
    </div>

<?php elseif (isset($_GET['turma_id']) && $_GET['turma_id']): ?>
    <div class="alerta alerta-info"> Nenhum registo de frequência encontrado para esta turma.</div>
<?php else: ?>
    <div class="alerta alerta-aviso"> Seleccione uma turma e clique em <strong>Filtrar</strong>.</div>
<?php endif; ?>