<?php
$tituloPagina = 'Relatório de Notas';
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_admin.php';
?>

<!-- Filtros -->
<div class="cartao mb-4">
    <div class="cartao-cabecalho">
        <h5>Relatório de Notas por Turma</h5>
        <?php if (!empty($notas)): ?>
            <button onclick="window.print()" class="btn btn-primario btn-pequeno sem-impressao">
                Imprimir
            </button>
        <?php endif; ?>
    </div>
    <div class="cartao-corpo sem-impressao">
        <form method="GET" action="index.php" style="display: flex; gap: 12px; align-items: flex-end; flex-wrap: wrap;">
            <input type="hidden" name="rota" value="admin/relatorios/notas">
            <div class="form-grupo" style="margin: 0; flex: 1; min-width: 200px;">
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
            <div class="form-grupo" style="margin: 0;">
                <label class="form-rotulo">Ano Lectivo</label>
                <input type="number" class="form-controle" name="ano_letivo"
                    value="<?= $_GET['ano_letivo'] ?? date('Y') ?>"
                    min="2000" max="2099" style="width: 120px;">
            </div>
            <button type="submit" class="btn btn-primario">Filtrar</button>
        </form>
    </div>
</div>

<!-- Resultados agrupados por aluno -->
<?php if (!empty($notas)): ?>

    <?php
    /* Agrupa as notas por aluno para exibição individual */
    $porAluno = [];
    foreach ($notas as $nota) {
        $id = $nota['aluno_id'];
        if (!isset($porAluno[$id])) {
            $porAluno[$id] = [
                'nome'        => $nota['aluno_nome'],
                'matricula'   => $nota['matricula'],
                'disciplinas' => [],
            ];
        }
        $porAluno[$id]['disciplinas'][] = $nota;
    }
    ?>

    <?php foreach ($porAluno as $aluno): ?>
        <div class="cartao mb-3">
            <div class="cartao-cabecalho">
                <h6 style="margin: 0; font-weight: 600; color: var(--cor-primaria);">
                     <?= htmlspecialchars($aluno['nome']) ?>
                    <span class="texto-fraco texto-pequeno" style="font-weight: 400;">
                        &mdash; Matr: <?= htmlspecialchars($aluno['matricula']) ?>
                    </span>
                </h6>
            </div>
            <div class="tabela-responsiva">
                <table class="tabela">
                    <thead>
                        <tr>
                            <th>Disciplina</th>
                            <th class="centralizado">I Trimestre</th>
                            <th class="centralizado">II Trimestre</th>
                            <th class="centralizado">III Trimestre</th>
                            <th class="centralizado">Média</th>
                            <th class="centralizado">Situação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($aluno['disciplinas'] as $disc): ?>
                            <tr>
                                <td><?= htmlspecialchars($disc['disciplina_nome']) ?></td>
                                <td class="centralizado"><?= number_format($disc['trimestre1'], 1) ?></td>
                                <td class="centralizado"><?= number_format($disc['trimestre2'], 1) ?></td>
                                <td class="centralizado"><?= number_format($disc['trimestre3'], 1) ?></td>
                                <td class="centralizado negrito <?= $disc['media'] >= 10 ? 'nota-aprovado' : 'nota-reprovado' ?>">
                                    <?= number_format($disc['media'], 1) ?>
                                </td>
                                <td class="centralizado">
                                    <?php if ($disc['media'] >= 10): ?>
                                        <span class="badge badge-aprovado">Aprovado</span>
                                    <?php else: ?>
                                        <span class="badge badge-reprovado">Reprovado</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endforeach; ?>

<?php elseif (isset($_GET['turma_id']) && $_GET['turma_id']): ?>
    <div class="alerta alerta-info">
         Nenhuma nota encontrada para a turma e ano seleccionados.
    </div>
<?php else: ?>
    <div class="alerta alerta-aviso">
         Seleccione uma turma e clique em <strong>Filtrar</strong> para gerar o relatório.
    </div>
<?php endif; ?>