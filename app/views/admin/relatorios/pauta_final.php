<?php
$tituloPagina = 'Pauta Resumo Final de Turma';
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<!-- Filtro -->
<div class="cartao mb-4 nao-imprimir">
    <div class="cartao-corpo">
        <form method="GET" action="index.php" style="display:flex; flex-wrap:wrap; gap:14px; align-items:flex-end;">
            <input type="hidden" name="rota" value="admin/relatorios/pauta-final">

            <div class="form-grupo" style="min-width:200px; margin:0;">
                <label class="form-rotulo">Turma</label>
                <select class="form-controle" name="turma_id">
                    <option value="">— Selecione —</option>
                    <?php foreach ($turmas as $t): ?>
                        <option value="<?= $t['id'] ?>"
                            <?= ($turmaSel == $t['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($t['nome']) ?> (<?= $t['ano_letivo'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-grupo" style="margin:0;">
                <label class="form-rotulo">Ano Lectivo</label>
                <input type="number" class="form-controle" name="ano"
                       value="<?= $anoLetivo ?>" min="2000" max="2099" style="width:110px;">
            </div>

            <button type="submit" class="btn btn-primario btn-pequeno">Gerar</button>
            <?php if ($turmaSel): ?>
                <button type="button" onclick="window.print()" class="btn btn-secundario btn-pequeno">Imprimir</button>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php if (!empty($resumo) && $turmaSel): ?>

<!-- Cabeçalho de impressão -->
<div class="cabecalho-impressao">
    <p class="escola-nome"><?= htmlspecialchars($nomeEscola) ?></p>
    <h2>PAUTA RESUMO FINAL — <?= htmlspecialchars($turmaNome) ?></h2>
    <p>Ano Lectivo: <strong><?= $anoLetivo ?></strong></p>
</div>

<!-- Estatísticas rápidas -->
<div class="grade grade-4 mb-4 nao-imprimir">
    <div class="cartao-stat">
        <span class="stat-num"><?= $totalAlunos ?></span>
        <span class="stat-rot">Total de Alunos</span>
    </div>
    <div class="cartao-stat">
        <span class="stat-num nota-aprovado"><?= $totalAprovados ?></span>
        <span class="stat-rot">Aprovados</span>
    </div>
    <div class="cartao-stat">
        <span class="stat-num nota-reprovado"><?= $totalReprovados ?></span>
        <span class="stat-rot">Reprovados</span>
    </div>
    <div class="cartao-stat">
        <span class="stat-num"><?= $totalReprovadosFaltas ?></span>
        <span class="stat-rot">Rep. por Faltas</span>
    </div>
</div>

<!-- Tabela principal -->
<div class="cartao">
    <div class="cartao-cabecalho">
        <h5>Resultados Finais — <?= htmlspecialchars($turmaNome) ?> &mdash; <?= $anoLetivo ?></h5>
    </div>
    <div class="tabela-responsiva">
        <table class="tabela tabela-impressao">
            <thead>
                <tr>
                    <th>N.º</th>
                    <th>Matrícula</th>
                    <th>Nome do Aluno</th>
                    <?php foreach ($disciplinas as $d): ?>
                        <th class="centralizado" style="white-space:nowrap; font-size:0.78rem;">
                            <?= htmlspecialchars($d['nome']) ?>
                        </th>
                    <?php endforeach; ?>
                    <th class="centralizado">Média Geral</th>
                    <th class="centralizado">Freq. %</th>
                    <th class="centralizado">Resultado</th>
                </tr>
            </thead>
            <tbody>
                <?php $n = 1; foreach ($resumo as $linha): ?>
                    <tr>
                        <td class="centralizado" style="color:var(--cor-texto-fraco);"><?= $n++ ?></td>
                        <td><code style="font-size:0.8rem;"><?= htmlspecialchars($linha['matricula']) ?></code></td>
                        <td class="semi-negrito"><?= htmlspecialchars($linha['aluno_nome']) ?></td>

                        <?php foreach ($disciplinas as $d):
                            $med = $linha['medias'][$d['id']] ?? null;
                        ?>
                            <td class="centralizado <?= $med !== null ? ($med >= 10 ? 'nota-aprovado' : 'nota-reprovado') : '' ?>">
                                <?= $med !== null ? number_format($med, 1) : '—' ?>
                            </td>
                        <?php endforeach; ?>

                        <td class="centralizado negrito <?= $linha['media_geral'] >= 10 ? 'nota-aprovado' : 'nota-reprovado' ?>">
                            <?= number_format($linha['media_geral'], 1) ?>
                        </td>

                        <td class="centralizado <?= $linha['freq_pct'] >= 75 ? '' : 'nota-reprovado' ?>">
                            <?= number_format($linha['freq_pct'], 0) ?>%
                        </td>

                        <td class="centralizado">
                            <?php if ($linha['resultado'] === 'Aprovado'): ?>
                                <span class="badge badge-aprovado">Aprovado</span>
                            <?php elseif ($linha['resultado'] === 'Rep. Faltas'): ?>
                                <span class="badge badge-reprovado">Rep. Faltas</span>
                            <?php else: ?>
                                <span class="badge badge-reprovado">Reprovado</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Assinaturas para impressão -->
    <div class="rodape-impressao" style="display:none;">
        <div class="assinatura-bloco">
            <div class="assinatura-linha"></div>
            <p>Director(a) de Turma</p>
        </div>
        <div class="assinatura-bloco">
            <div class="assinatura-linha"></div>
            <p>Director(a) da Escola</p>
        </div>
        <div class="assinatura-bloco">
            <div class="assinatura-linha"></div>
            <p>Data: ___/___/______</p>
        </div>
    </div>
</div>

<?php elseif ($turmaSel): ?>
    <div class="alerta alerta-aviso">Nenhuma nota lançada para esta turma neste ano lectivo.</div>
<?php endif; ?>