<?php
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<!-- Filtros (não aparecem na impressão) -->
<div class="cartao mb-4 sem-impressao">
    <div class="cartao-cabecalho">
        <h5>Gerar Pauta de Notas</h5>
    </div>
    <div class="cartao-corpo">
        <form method="GET" action="index.php">
            <input type="hidden" name="rota" value="admin/relatorios/pauta">
            <div class="grade grade-3">
                <div class="form-grupo">
                    <label class="form-rotulo">Turma *</label>
                    <select class="form-controle" name="turma_id">
                        <option value="">— Selecione —</option>
                        <?php foreach ($turmas as $t): ?>
                            <option value="<?= $t['id'] ?>"
                                <?= (int)($_GET['turma_id'] ?? 0) === $t['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($t['nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-grupo">
                    <label class="form-rotulo">Disciplina *</label>
                    <select class="form-controle" name="disciplina_id">
                        <option value="">— Selecione —</option>
                        <?php foreach ($disciplinas as $d): ?>
                            <option value="<?= $d['id'] ?>"
                                <?= (int)($_GET['disciplina_id'] ?? 0) === $d['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($d['nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-grupo">
                    <label class="form-rotulo">Ano Lectivo</label>
                    <select class="form-controle" name="ano_letivo">
                        <?php for ($a = date('Y'); $a >= date('Y') - 4; $a--): ?>
                            <option value="<?= $a ?>"
                                <?= (int)($_GET['ano_letivo'] ?? date('Y')) === $a ? 'selected' : '' ?>>
                                <?= $a ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primario"> Gerar Pauta</button>
        </form>
    </div>
</div>

<?php if ($turma && $disciplina && !empty($notas)): ?>
    <!-- Botão de impressão -->
    <div class="flex-fim mb-3 sem-impressao">
        <button onclick="window.print()" class="btn btn-primario">
            &#128438; Imprimir Pauta
        </button>
    </div>

    <!-- ============================================================
         PAUTA — Este bloco é impresso
         ============================================================ -->
    <div class="cartao">
        <div class="cartao-corpo">

            <div class="cabecalho-impresso">
                <h2>&#127979; ESCOLA SECUNDÁRIA — SGP ESCOLAR</h2>
                <p>PAUTA DE NOTAS — ANO LECTIVO <?= $_GET['ano_letivo'] ?? date('Y') ?></p>
            </div>

            <!-- Informações da pauta -->
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 8px; margin-bottom: 20px; font-size: 0.9rem;">
                <div><strong>Turma:</strong> <?= htmlspecialchars($turma['nome']) ?></div>
                <div><strong>Disciplina:</strong> <?= htmlspecialchars($disciplina['nome']) ?></div>
                <div><strong>Ano Lectivo:</strong> <?= $_GET['ano_letivo'] ?? date('Y') ?></div>
            </div>

            <!-- Tabela da pauta -->
            <table class="tabela tabela-pauta" style="margin-bottom: 24px;">
                <thead>
                    <tr>
                        <th style="width: 40px;">Nº</th>
                        <th>Nome do Aluno</th>
                        <th>Matrícula</th>
                        <th class="centralizado">I Trimestre</th>
                        <th class="centralizado">II Trimestre</th>
                        <th class="centralizado">III Trimestre</th>
                        <th class="centralizado">Média Final</th>
                        <th class="centralizado">Resultado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $totalAprovados  = 0;
                    $totalReprovados = 0;
                    foreach ($notas as $i => $nota):
                        $aprovado = $nota['media'] >= 10;
                        if ($aprovado) $totalAprovados++; else $totalReprovados++;
                    ?>
                        <tr>
                            <td class="centralizado"><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($nota['aluno_nome']) ?></td>
                            <td><?= htmlspecialchars($nota['matricula']) ?></td>
                            <td class="centralizado"><?= number_format($nota['trimestre1'], 1) ?></td>
                            <td class="centralizado"><?= number_format($nota['trimestre2'], 1) ?></td>
                            <td class="centralizado"><?= number_format($nota['trimestre3'], 1) ?></td>
                            <td class="centralizado negrito <?= $aprovado ? 'nota-aprovado' : 'nota-reprovado' ?>">
                                <?= number_format($nota['media'], 1) ?>
                            </td>
                            <td class="centralizado">
                                <?php if ($aprovado): ?>
                                    <span class="badge badge-aprovado">Aprovado</span>
                                <?php else: ?>
                                    <span class="badge badge-reprovado">Reprovado</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="background: #f5f7fa; font-weight: 600; font-size: 0.85rem;">
                        <td colspan="6" style="padding: 10px 14px; text-align: right;">
                            Total: <?= count($notas) ?> alunos
                        </td>
                        <td class="centralizado nota-aprovado"> <?= $totalAprovados ?></td>
                        <td class="centralizado nota-reprovado"> <?= $totalReprovados ?></td>
                    </tr>
                </tfoot>
            </table>

            <!-- Assinaturas -->
            <div class="assinaturas">
                <div><div class="linha-assinatura">Professor(a) da Disciplina</div></div>
                <div><div class="linha-assinatura">Director(a) de Turma</div></div>
                <div><div class="linha-assinatura">Director(a) da Escola</div></div>
            </div>

        </div>
    </div>

<?php elseif (isset($_GET['turma_id']) && isset($_GET['disciplina_id'])): ?>
    <div class="alerta alerta-aviso">
         Nenhum registo de notas encontrado para a combinação seleccionada.
    </div>
<?php endif; ?>
