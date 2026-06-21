<?php
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<!-- Filtros de selecção (não aparecem na impressão) -->
<div class="cartao mb-4 sem-impressao">
    <div class="cartao-cabecalho">
        <h5> Gerar Boletim Individual</h5>
    </div>
    <div class="cartao-corpo">
        <form method="GET" action="index.php">
            <input type="hidden" name="rota" value="admin/relatorios/boletim">
            <div class="grade grade-3">
                <!-- 1. Escolhe a turma -->
                <div class="form-grupo">
                    <label class="form-rotulo">Turma</label>
                    <select class="form-controle" name="turma_id" onchange="this.form.submit()">
                        <option value="">— Selecione a turma —</option>
                        <?php foreach ($turmas as $t): ?>
                            <option value="<?= $t['id'] ?>"
                                <?= (int)($_GET['turma_id'] ?? 0) === $t['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($t['nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- 2. Escolhe o aluno da turma -->
                <div class="form-grupo">
                    <label class="form-rotulo">Aluno</label>
                    <select class="form-controle" name="aluno_id" onchange="this.form.submit()">
                        <option value="">— Selecione o aluno —</option>
                        <?php foreach ($alunos as $al): ?>
                            <option value="<?= $al['id'] ?>"
                                <?= (int)($_GET['aluno_id'] ?? 0) === $al['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($al['nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- 3. Ano letivo -->
                <div class="form-grupo">
                    <label class="form-rotulo">Ano Lectivo</label>
                    <select class="form-controle" name="ano_letivo" onchange="this.form.submit()">
                        <?php for ($a = date('Y'); $a >= date('Y') - 4; $a--): ?>
                            <option value="<?= $a ?>"
                                <?= (int)($_GET['ano_letivo'] ?? date('Y')) === $a ? 'selected' : '' ?>>
                                <?= $a ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
        </form>
    </div>
</div>

<?php if ($aluno && !empty($notas)): ?>
    <!-- Botão de impressão -->
    <div class="flex-fim mb-3 sem-impressao">
        <button onclick="window.print()" class="btn btn-primario">
            &#128438; Imprimir Boletim
        </button>
    </div>

    <!-- ============================================================
         BOLETIM — Este bloco é o que será impresso
         ============================================================ -->
    <div class="cartao" id="area-impressao">
        <div class="cartao-corpo">

            <!-- Cabeçalho institucional -->
            <div class="cabecalho-impresso">
                <h2> ESCOLA SECUNDÁRIA — SGP ESCOLAR</h2>
                <p>BOLETIM ESCOLAR — ANO LECTIVO <?= $_GET['ano_letivo'] ?? date('Y') ?></p>
            </div>

            <!-- Dados do aluno -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 20px; font-size: 0.9rem;">
                <div><strong>Nome:</strong> <?= htmlspecialchars($aluno['nome']) ?></div>
                <div><strong>Matrícula:</strong> <?= htmlspecialchars($aluno['matricula']) ?></div>
                <div><strong>Turma:</strong> <?= htmlspecialchars($aluno['turma_nome'] ?? '—') ?></div>
                <div><strong>Curso:</strong> <?= htmlspecialchars($aluno['curso_nome'] ?? '—') ?></div>
            </div>

            <!-- Tabela de notas por trimestre -->
            <table class="tabela tabela-boletim" style="margin-bottom: 20px;">
                <thead>
                    <tr>
                        <th>Disciplina</th>
                        <th class="centralizado">I Trimestre</th>
                        <th class="centralizado">II Trimestre</th>
                        <th class="centralizado">III Trimestre</th>
                        <th class="centralizado">Média Final</th>
                        <th class="centralizado">Situação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $totalMedia = 0;
                    $countDisc  = count($notas);
                    foreach ($notas as $nota):
                        $aprovado = $nota['media'] >= 10;
                        $totalMedia += $nota['media'];
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($nota['disciplina_nome']) ?></td>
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
                    <tr style="background: #f5f7fa; font-weight: 700;">
                        <td colspan="4" style="text-align: right; padding: 10px 14px;">Média Geral:</td>
                        <td class="centralizado" style="font-size: 1.1rem; color: var(--cor-primaria);">
                            <?= $countDisc > 0 ? number_format($totalMedia / $countDisc, 1) : '—' ?>
                        </td>
                        <td class="centralizado">
                            <?php
                            $mediaGeral = $countDisc > 0 ? $totalMedia / $countDisc : 0;
                            if ($mediaGeral >= 10): ?>
                                <span class="badge badge-aprovado">Aprovado</span>
                            <?php else: ?>
                                <span class="badge badge-reprovado">Reprovado</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </tfoot>
            </table>

            <!-- Frequência resumida -->
            <?php if (!empty($frequencias)): ?>
                <h6 style="margin-bottom: 8px; font-weight: 600; color: var(--cor-primaria);">Frequência</h6>
                <table class="tabela tabela-boletim" style="margin-bottom: 24px;">
                    <thead>
                        <tr>
                            <th>Disciplina</th>
                            <th class="centralizado">Total de Aulas</th>
                            <th class="centralizado">Presenças</th>
                            <th class="centralizado">Faltas</th>
                            <th class="centralizado">% Frequência</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($frequencias as $freq): ?>
                            <?php
                            $total     = $freq['total_aulas'] ?? $freq['total'] ?? 0;
                            $presencas = $freq['total_presencas'] ?? $freq['presencas'] ?? 0;
                            $faltas    = $freq['total_faltas'] ?? $freq['faltas'] ?? 0;
                            $pct       = $total > 0 ? round($presencas * 100 / $total) : 0;
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($freq['disciplina_nome']) ?></td>
                                <td class="centralizado"><?= $total ?></td>
                                <td class="centralizado nota-aprovado"><?= $presencas ?></td>
                                <td class="centralizado nota-reprovado"><?= $faltas ?></td>
                                <td class="centralizado <?= $pct < 75 ? 'nota-reprovado' : 'nota-aprovado' ?>">
                                    <?= $pct ?>%
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <!-- Assinaturas -->
            <div class="assinaturas">
                <div>
                    <div class="linha-assinatura">Directora(a) da Escola</div>
                </div>
                <div>
                    <div class="linha-assinatura">Director(a) de Turma</div>
                </div>
                <div>
                    <div class="linha-assinatura">Encarregado de Educação</div>
                </div>
            </div>

        </div>
    </div>

<?php elseif ($aluno): ?>
    <div class="alerta alerta-aviso">
         Este aluno ainda não tem notas lançadas para o ano lectivo seleccionado.
    </div>
<?php endif; ?>
