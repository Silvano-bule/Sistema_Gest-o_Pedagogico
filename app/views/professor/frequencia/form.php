<?php
/*
 * VIEW: Registo de Frequência
 *
 * O professor marca quem esteve presente na aula.
 * Checkbox marcado = presente. Desmarcado = falta.
 */
$tituloPagina = 'Registar Frequência';
require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar_professor.php';
?>

<div class="flex-centro gap-2 mb-3">
    <a href="index.php?rota=professor/dashboard" class="btn btn-secundario btn-pequeno">&#8592; Voltar</a>
    <h6 style="margin: 0; color: var(--cor-primaria);">
        Frequência &mdash; <strong><?= htmlspecialchars($turma['nome'] ?? '') ?></strong>
    </h6>
</div>

<?php if (empty($alunos)): ?>
    <div class="alerta alerta-aviso"> Nenhum aluno nesta turma.</div>
<?php else: ?>

<form action="index.php?rota=professor/frequencia/salvar" method="POST">
    <input type="hidden" name="turma_id"      value="<?= $turmaId ?>">
    <input type="hidden" name="disciplina_id" value="<?= $disciplinaId ?>">

    <div class="cartao mb-4">
        <!-- Selecção da data e botões de atalho -->
        <div style="padding: 14px 20px; border-bottom: 1px solid var(--cor-borda); display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
            <div class="flex-centro gap-2">
                <label class="form-rotulo" style="margin: 0; white-space: nowrap;">Data da Aula:</label>
                <input type="date" class="form-controle" name="data"
                       value="<?= $dataHoje ?>" required style="width: 160px;">
            </div>
            <div class="flex gap-1">
                <!-- Botões para marcar todos de uma vez -->
                <button type="button" id="btn-todos-presentes" class="btn btn-sucesso btn-pequeno">
                   Todos Presentes
                </button>
                <button type="button" id="btn-todos-faltas" class="btn btn-perigo btn-pequeno">
                    Todos Faltaram
                </button>
            </div>
        </div>

        <!-- Lista de alunos com checkbox de presença -->
        <div class="tabela-responsiva">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Matrícula</th>
                        <th>Nome do Aluno</th>
                        <th class="centralizado">Presente</th>
                        <th class="centralizado">Justificada</th>
                        <th>Motivo (se falta justificada)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alunos as $aluno): ?>
                        <tr>
                            <td>
                                <code style="background:#f0f4f8;padding:2px 6px;border-radius:4px;">
                                    <?= htmlspecialchars($aluno['matricula']) ?>
                                </code>
                            </td>
                            <td class="semi-negrito"><?= htmlspecialchars($aluno['nome']) ?></td>
                            <td class="centralizado">
                                <input type="checkbox"
                                       class="check-presenca"
                                       name="presencas[<?= $aluno['id'] ?>]"
                                       value="1"
                                       checked
                                       style="width: 20px; height: 20px; cursor: pointer;">
                            </td>
                            <td class="centralizado">
                                <input type="checkbox"
                                       class="check-justificada"
                                       name="justificadas[<?= $aluno['id'] ?>]"
                                       value="1"
                                       style="width: 18px; height: 18px; cursor: pointer;"
                                       title="Marque se a falta for justificada">
                            </td>
                            <td>
                                <input type="text"
                                       class="form-controle form-controle-pequeno"
                                       name="justificacoes[<?= $aluno['id'] ?>]"
                                       placeholder="Motivo da justificação..."
                                       style="width:100%; font-size:0.82rem; padding:4px 8px;">
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Rodapé do formulário -->
        <div style="padding: 14px 20px; border-top: 1px solid var(--cor-borda); display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primario"> Salvar Frequência</button>
            <a href="index.php?rota=professor/dashboard" class="btn btn-secundario">Cancelar</a>
        </div>
    </div>
</form>

<?php endif; ?>

<!-- Histórico recente de frequência -->
<?php if (!empty($historico)): ?>
<div class="cartao">
    <div class="cartao-cabecalho">
        <h6 style="margin: 0; font-size: 0.9rem; font-weight: 600;"> Registos Recentes</h6>
    </div>
    <div class="tabela-responsiva">
        <table class="tabela">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Aluno</th>
                    <th class="centralizado">Situação</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (array_slice($historico, 0, 20) as $reg): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($reg['data'])) ?></td>
                        <td><?= htmlspecialchars($reg['aluno_nome']) ?></td>
                        <td class="centralizado">
                            <?php if ($reg['presente']): ?>
                                <span class="badge badge-ativo">Presente</span>
                            <?php else: ?>
                                <span class="badge badge-inativo">Falta</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
