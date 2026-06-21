<?php
/*
 * VIEW: Painel do Professor
 *
 * Mostra as disciplinas e turmas atribuídas ao professor.
 * Cada linha dá acesso ao lançamento de notas (3 trimestres)
 * e ao registo de frequência.
 */
$tituloPagina = 'Painel do Professor';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar_professor.php';
?>

<!-- Cartão de boas-vindas com dados do professor -->
<div class="cartao-perfil mb-4">
    <h4>Bem-vindo, <?= htmlspecialchars($_SESSION['nome'] ?? '') ?>!</h4>
    <?php if (!empty($professor['especializacao'])): ?>
        <p class="sub"><?= htmlspecialchars($professor['especializacao']) ?></p>
    <?php endif; ?>
</div>

<!-- Tabela de disciplinas e turmas atribuídas -->
<div class="cartao">
    <div class="cartao-cabecalho">
        <h5> Minhas Disciplinas e Turmas</h5>
        <span class="badge badge-trimestre">Ano <?= date('Y') ?></span>
    </div>

    <?php if (empty($disciplinas)): ?>
        <div style="padding: 28px; text-align: center; color: var(--cor-texto-fraco);">
         Não possui disciplinas associadas ainda.<br>
            <small>Aguarde o administrador associar as suas disciplinas.</small>
        </div>
    <?php else: ?>
        <div class="tabela-responsiva">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Disciplina</th>
                        <th>Turma</th>
                        <th>Curso</th>
                        <th class="centralizado">Lançar Notas</th>
                        <th class="centralizado">Frequência</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($disciplinas as $disc): ?>
                        <tr>
                            <td class="semi-negrito"><?= htmlspecialchars($disc['disciplina_nome']) ?></td>
                            <td><?= htmlspecialchars($disc['turma_nome']) ?></td>
                            <td class="texto-fraco"><?= htmlspecialchars($disc['curso_nome']) ?></td>

                            <!-- Botão para abrir o formulário de notas (3 trimestres) -->
                            <td class="centralizado">
                                <a href="index.php?rota=professor/notas&turma_id=<?= $disc['turma_id'] ?>&disciplina_id=<?= $disc['disciplina_id'] ?>&ano_letivo=<?= date('Y') ?>"
                                   class="btn btn-primario btn-pequeno">
                                    Notas
                                </a>
                            </td>

                            <!-- Botão para registar frequência -->
                            <td class="centralizado">
                                <a href="index.php?rota=professor/frequencia&turma_id=<?= $disc['turma_id'] ?>&disciplina_id=<?= $disc['disciplina_id'] ?>"
                                   class="btn btn-sucesso btn-pequeno">
                                     Frequência
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Nota explicativa sobre os trimestres -->
        <div style="padding: 12px 20px; border-top: 1px solid var(--cor-borda); font-size: 0.82rem; color: var(--cor-texto-fraco);">
            As notas são divididas em <strong>I, II e III Trimestre</strong>.
            Média Final = (T1 + T2 + T3)  3. Aprovação: média 10 (escala 0&ndash;20).
        </div>
    <?php endif; ?>
</div>