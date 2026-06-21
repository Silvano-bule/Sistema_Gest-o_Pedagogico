<?php
/*
 * VIEW: Lançamento de Notas por Trimestre
 *
 * Permite ao professor introduzir as notas dos alunos
 * onde cada trimestre é composto por MAC, PP e PT.
 * A média total é calculada automaticamente pelo JavaScript.
 */
$tituloPagina = 'Lançar Notas';
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_professor.php';
?>

<div class="mb-3 flex-centro gap-2">
    <a href="index.php?rota=professor/dashboard" class="btn btn-secundario btn-pequeno">&#8592; Voltar</a>
    <h6 style="margin: 0; color: var(--cor-primaria);">
        Lançamento de Notas &mdash;
        <strong><?= htmlspecialchars($turma['nome'] ?? '') ?></strong>
        &mdash; Ano <?= $anoLetivo ?>
    </h6>
</div>

<?php if (empty($alunos)): ?>
    <div class="alerta alerta-aviso">
        &#9888; Nenhum aluno encontrado nesta turma.
    </div>
<?php else: ?>

    <!--
        Formulário de notas por trimestre.
        Cada linha corresponde a um aluno.
        Os campos são: I Trimestre, II Trimestre, III Trimestre.
        A Média é calculada automaticamente pelo JavaScript.
    -->
    <form action="index.php?rota=professor/notas/salvar" method="POST">
        <input type="hidden" name="turma_id"      value="<?= $turmaId ?>">
        <input type="hidden" name="disciplina_id" value="<?= $disciplinaId ?>">
        <input type="hidden" name="ano_letivo"    value="<?= $anoLetivo ?>">

        <div class="cartao">
            <div class="tabela-responsiva">
                <table class="tabela">
                    <thead>
                        <tr>
                            <th>Matrícula</th>
                            <th>Nome do Aluno</th>
                            <!-- As três colunas de trimestre -->
                            <th class="centralizado" style="width: 160px;">
                                <span class="badge badge-trimestre">I Trimestre<br><small>MAC/PP/PT</small></span>
                            </th>
                            <th class="centralizado" style="width: 160px;">
                                <span class="badge badge-trimestre">II Trimestre<br><small>MAC/PP/PT</small></span>
                            </th>
                            <th class="centralizado" style="width: 160px;">
                                <span class="badge badge-trimestre">III Trimestre<br><small>MAC/PP/PT</small></span>
                            </th>
                            <th class="centralizado" style="width: 90px;">Média Final</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($alunos as $aluno):
                            /* Notas já lançadas para este aluno (se existirem) */
                            $notaAluno = $notasPorAluno[$aluno['id']] ?? null;
                        ?>
                            <tr data-linha-aluno="<?= $aluno['id'] ?>">
                                <td>
                                    <code style="background: #f0f4f8; padding: 2px 6px; border-radius: 4px;">
                                        <?= htmlspecialchars($aluno['matricula']) ?>
                                    </code>
                                </td>
                                <td class="semi-negrito"><?= htmlspecialchars($aluno['nome']) ?></td>

                                <!-- I Trimestre (MAC, PP, PT) -->
                                <td class="centralizado" style="min-width: 170px;">
                                    <div style="display: grid; gap: 6px;">
                                        <input type="number"
                                               class="form-controle campo-nota"
                                               style="width: 100%; text-align: center;"
                                               name="notas[<?= $aluno['id'] ?>][mac1]"
                                               value="<?= number_format((float)($notaAluno['mac1'] ?? 0), 1) ?>"
                                               min="0" max="20" step="0.5"
                                               placeholder="MAC"
                                               data-aluno="<?= $aluno['id'] ?>"
                                               data-campo="mac1">
                                        <input type="number"
                                               class="form-controle campo-nota"
                                               style="width: 100%; text-align: center;"
                                               name="notas[<?= $aluno['id'] ?>][pp1]"
                                               value="<?= number_format((float)($notaAluno['pp1'] ?? 0), 1) ?>"
                                               min="0" max="20" step="0.5"
                                               placeholder="PP"
                                               data-aluno="<?= $aluno['id'] ?>"
                                               data-campo="pp1">
                                        <input type="number"
                                               class="form-controle campo-nota"
                                               style="width: 100%; text-align: center;"
                                               name="notas[<?= $aluno['id'] ?>][pt1]"
                                               value="<?= number_format((float)($notaAluno['pt1'] ?? 0), 1) ?>"
                                               min="0" max="20" step="0.5"
                                               placeholder="PT"
                                               data-aluno="<?= $aluno['id'] ?>"
                                               data-campo="pt1">
                                    </div>
                                </td>

                                <!-- II Trimestre (MAC, PP, PT) -->
                                <td class="centralizado" style="min-width: 170px;">
                                    <div style="display: grid; gap: 6px;">
                                        <input type="number"
                                               class="form-controle campo-nota"
                                               style="width: 100%; text-align: center;"
                                               name="notas[<?= $aluno['id'] ?>][mac2]"
                                               value="<?= number_format((float)($notaAluno['mac2'] ?? 0), 1) ?>"
                                               min="0" max="20" step="0.5"
                                               placeholder="MAC"
                                               data-aluno="<?= $aluno['id'] ?>"
                                               data-campo="mac2">
                                        <input type="number"
                                               class="form-controle campo-nota"
                                               style="width: 100%; text-align: center;"
                                               name="notas[<?= $aluno['id'] ?>][pp2]"
                                               value="<?= number_format((float)($notaAluno['pp2'] ?? 0), 1) ?>"
                                               min="0" max="20" step="0.5"
                                               placeholder="PP"
                                               data-aluno="<?= $aluno['id'] ?>"
                                               data-campo="pp2">
                                        <input type="number"
                                               class="form-controle campo-nota"
                                               style="width: 100%; text-align: center;"
                                               name="notas[<?= $aluno['id'] ?>][pt2]"
                                               value="<?= number_format((float)($notaAluno['pt2'] ?? 0), 1) ?>"
                                               min="0" max="20" step="0.5"
                                               placeholder="PT"
                                               data-aluno="<?= $aluno['id'] ?>"
                                               data-campo="pt2">
                                    </div>
                                </td>

                                <!-- III Trimestre (MAC, PP, PT) -->
                                <td class="centralizado" style="min-width: 170px;">
                                    <div style="display: grid; gap: 6px;">
                                        <input type="number"
                                               class="form-controle campo-nota"
                                               style="width: 100%; text-align: center;"
                                               name="notas[<?= $aluno['id'] ?>][mac3]"
                                               value="<?= number_format((float)($notaAluno['mac3'] ?? 0), 1) ?>"
                                               min="0" max="20" step="0.5"
                                               placeholder="MAC"
                                               data-aluno="<?= $aluno['id'] ?>"
                                               data-campo="mac3">
                                        <input type="number"
                                               class="form-controle campo-nota"
                                               style="width: 100%; text-align: center;"
                                               name="notas[<?= $aluno['id'] ?>][pp3]"
                                               value="<?= number_format((float)($notaAluno['pp3'] ?? 0), 1) ?>"
                                               min="0" max="20" step="0.5"
                                               placeholder="PP"
                                               data-aluno="<?= $aluno['id'] ?>"
                                               data-campo="pp3">
                                        <input type="number"
                                               class="form-controle campo-nota"
                                               style="width: 100%; text-align: center;"
                                               name="notas[<?= $aluno['id'] ?>][pt3]"
                                               value="<?= number_format((float)($notaAluno['pt3'] ?? 0), 1) ?>"
                                               min="0" max="20" step="0.5"
                                               placeholder="PT"
                                               data-aluno="<?= $aluno['id'] ?>"
                                               data-campo="pt3">
                                    </div>
                                </td>

                                <!-- Média calculada pelo JS -->
                                <td class="centralizado">
                                    <?php
                                    $media   = $notaAluno['media'] ?? 0;
                                    $classe  = $media >= 10 ? 'nota-aprovado' : 'nota-reprovado';
                                    ?>
                                    <span class="campo-media negrito <?= $classe ?>">
                                        <?= number_format((float)$media, 1) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Rodapé do formulário -->
            <div style="padding: 14px 20px; border-top: 1px solid var(--cor-borda); display: flex; gap: 10px; align-items: center;">
                <button type="submit" class="btn btn-primario">&#128190; Salvar Notas</button>
                <a href="index.php?rota=professor/dashboard" class="btn btn-secundario">Cancelar</a>
                <span class="texto-fraco texto-pequeno" style="margin-left: auto;">
                    Escala 0&ndash;20 &bull; Aprovação: média &ge; 10 &bull;
                    Cada trimestre = média de MAC, PP e PT
                </span>
            </div>
        </div>
    </form>

<?php endif; ?>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
