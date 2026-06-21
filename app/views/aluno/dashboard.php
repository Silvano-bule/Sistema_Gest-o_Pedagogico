<?php
/*
 * VIEW: Painel do Aluno
 *
 * O aluno vê aqui o seu boletim (notas dos 3 trimestres)
 * e o resumo da frequência por disciplina.
 */
$tituloPagina = 'Meu Boletim';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Sidebar do aluno -->
<nav class="sidebar">
    <a href="index.php?rota=aluno/dashboard" class="sidebar-marca">
         SGP Escolar
        <span>Área do Aluno</span>
    </a>
    <ul class="sidebar-nav">
        <li>
            <a href="index.php?rota=aluno/dashboard" class="ativo">
                Meu Boletim
            </a>
        </li>
    </ul>
</nav>

<main class="conteudo-principal">
    <div class="topbar">
        <span class="topbar-titulo">Área do Aluno</span>
        <div class="topbar-usuario">
            <span class="nome"><?= htmlspecialchars($_SESSION['nome'] ?? '') ?></span>
            <span class="perfil-badge">Aluno</span>
            <a href="index.php?rota=auth/logout" class="btn btn-perigo btn-pequeno">Sair</a>
        </div>
    </div>
    <div class="pagina">

    <!-- Cartão de perfil do aluno -->
    <div class="cartao-perfil mb-3">
        <h4><?= htmlspecialchars($_SESSION['nome'] ?? '') ?></h4>
        <?php if ($aluno): ?>
            <p class="sub">
                Matrícula: <strong><?= htmlspecialchars($aluno['matricula']) ?></strong>
                <?php if (!empty($aluno['turma_nome'])): ?>
                   Turma: <strong><?= htmlspecialchars($aluno['turma_nome']) ?></strong>
                <?php endif; ?>
                <?php if (!empty($aluno['curso_nome'])): ?>
                    Curso: <strong><?= htmlspecialchars($aluno['curso_nome']) ?></strong>
                <?php endif; ?>
            </p>
        <?php endif; ?>
    </div>

    <!-- Filtro por ano lectivo -->
    <form method="GET" action="index.php" style="margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
        <input type="hidden" name="rota" value="aluno/dashboard">
        <label class="form-rotulo" style="margin: 0;">Ano Lectivo:</label>
        <input type="number" class="form-controle" name="ano"
               value="<?= $anoLetivo ?>" min="2000" max="2099"
               style="width: 110px;">
        <button type="submit" class="btn btn-primario btn-pequeno"> Ver</button>
    </form>

    <!-- Tabela de notas por trimestre -->
    <div class="cartao mb-4">
        <div class="cartao-cabecalho">
            <h5> Minhas Notas <?= $anoLetivo ?></h5>
        </div>

        <?php if (empty($notas)): ?>
            <div style="padding: 28px; text-align: center; color: var(--cor-texto-fraco);">
                 Nenhuma nota lançada para este ano lectivo.
            </div>
        <?php else: ?>
            <div class="tabela-responsiva">
                <table class="tabela">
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
                        <?php foreach ($notas as $nota): ?>
                            <tr>
                                <td class="semi-negrito"><?= htmlspecialchars($nota['disciplina_nome']) ?></td>
                                <td class="centralizado"><?= number_format($nota['trimestre1'], 1) ?></td>
                                <td class="centralizado"><?= number_format($nota['trimestre2'], 1) ?></td>
                                <td class="centralizado"><?= number_format($nota['trimestre3'], 1) ?></td>
                                <td class="centralizado negrito <?= $nota['media'] >= 10 ? 'nota-aprovado' : 'nota-reprovado' ?>">
                                    <?= number_format($nota['media'], 1) ?>
                                </td>
                                <td class="centralizado">
                                    <?php if ($nota['media'] >= 10): ?>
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
        <?php endif; ?>
    </div>

    <!-- Frequência -->
    <div class="cartao">
        <div class="cartao-cabecalho">
            <h5> Minha Frequência</h5>
        </div>

        <?php if (empty($frequencias)): ?>
            <div style="padding: 28px; text-align: center; color: var(--cor-texto-fraco);">
                 Nenhum registo de frequência encontrado.
            </div>
        <?php else: ?>
            <div class="tabela-responsiva">
                <table class="tabela">
                    <thead>
                        <tr>
                            <th>Disciplina</th>
                            <th class="centralizado">Total Aulas</th>
                            <th class="centralizado">Presenças</th>
                            <th class="centralizado">Faltas</th>
                            <th>% Frequência</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($frequencias as $freq):
                            $total = $freq['total_aulas'] ?? $freq['total'] ?? 0;
                            $presencas = $freq['total_presencas'] ?? $freq['presencas'] ?? 0;
                            $faltas = $freq['total_faltas'] ?? $freq['faltas'] ?? 0;
                            $pct = $total > 0 ? round($presencas * 100 / $total, 1) : 0;
                        ?>
                            <tr>
                                <td><?= htmlspecialchars($freq['disciplina_nome']) ?></td>
                                <td class="centralizado"><?= $total ?></td>
                                <td class="centralizado nota-aprovado"><?= $presencas ?></td>
                                <td class="centralizado nota-reprovado"><?= $faltas ?></td>
                                <td style="min-width: 150px;">
                                    <div class="barra-progresso" title="<?= $pct ?>%">
                                        <div class="barra-progresso-fill <?= $pct >= 75 ? 'barra-verde' : 'barra-vermelha' ?>"
                                             style="width: <?= $pct ?>%;">
                                            <?= $pct ?>%
                                        </div>
                                    </div>
                                    <?php if ($pct < 75): ?>
                                        <span class="texto-pequeno nota-reprovado">Abaixo de 75%</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    </div><!-- .pagina -->
</main>
<script src="assets/js/script.js"></script>
</body>
</html>

