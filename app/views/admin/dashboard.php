<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar_admin.php';
?>

<!-- Boas-vindas -->
<div class="mb-3">
    <h4 style="color: var(--cor-primaria); font-weight: 700;">
        Olá, <?= htmlspecialchars($_SESSION['nome'] ?? '') ?>!
    </h4>
    <p class="texto-fraco">Visão geral do sistema — Ano lectivo <?= date('Y') ?></p>
</div>

<!-- Cartões de resumo -->
<div class="grade grade-resumos mb-4">

    <div class="cartao-resumo">
        <div class="numero"><?= $dados['total_alunos'] ?></div>
        <div class="rotulo"> Alunos</div>
    </div>

    <div class="cartao-resumo verde">
        <div class="numero"><?= $dados['total_professores'] ?></div>
        <div class="rotulo"> Professores</div>
    </div>

    <div class="cartao-resumo laranja">
        <div class="numero"><?= $dados['total_turmas'] ?></div>
        <div class="rotulo"> Classes</div>
    </div>

    <div class="cartao-resumo roxo">
        <div class="numero"><?= $dados['total_salas'] ?></div>
        <div class="rotulo"> Salas</div>
    </div>

</div>

<!-- Classes com ocupação -->
<div class="cartao mb-4">
    <div class="cartao-cabecalho">
        <h5> Classes — Alunos por Classe</h5>
        <a href="index.php?rota=admin/classes/form" class="btn btn-primario btn-pequeno">+ Nova Classe</a>
    </div>
    <div class="cartao-corpo">
        <?php if (empty($turmas)): ?>
            <p class="texto-fraco texto-centro">Nenhuma turma cadastrada ainda.</p>
        <?php else: ?>
            <div class="grade grade-turmas">
                <?php foreach ($turmas as $turma): ?>
                    <div class="cartao-turma">
                        <h6><?= htmlspecialchars($turma['nome']) ?></h6>
                        <div class="info-linha">
                            <span>Curso</span>
                            <span class="valor"><?= htmlspecialchars($turma['curso_nome']) ?></span>
                        </div>
                        <div class="info-linha">
                            <span>Turno</span>
                            <span class="valor" style="text-transform: capitalize;"><?= $turma['turno'] ?></span>
                        </div>
                        <div class="info-linha">
                            <span>Sala</span>
                            <span class="valor"><?= htmlspecialchars($turma['sala_nome'] ?? '—') ?></span>
                        </div>
                        <div class="info-linha">
                            <span>Alunos</span>
                            <span class="valor negrito" style="color: var(--cor-primaria);"><?= $turma['total_alunos'] ?></span>
                        </div>
                        <div style="margin-top: 10px;">
                            <a href="index.php?rota=admin/relatorios/boletim&turma_id=<?= $turma['id'] ?>"
                               class="btn btn-secundario btn-pequeno">Ver Boletins</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Alunos que precisam de atenção (média < 10) -->
<div class="grade grade-2">

    <div class="cartao">
        <div class="cartao-cabecalho">
            <h5>Alunos que Precisam de Estudar Mais</h5>
            <span class="badge badge-reprovado">Média &lt; 10</span>
        </div>
        <div class="cartao-corpo">
            <?php if (empty($alunosAtencao)): ?>
                <p class="texto-fraco texto-centro" style="padding: 20px 0;">
                    Todos os alunos com notas estão acima da média!
                </p>
            <?php else: ?>
                <?php foreach ($alunosAtencao as $a): ?>
                    <div class="aluno-atencao">
                        <div>
                            <div class="semi-negrito"><?= htmlspecialchars($a['aluno_nome']) ?></div>
                            <div class="texto-pequeno texto-fraco"><?= htmlspecialchars($a['turma_nome']) ?></div>
                        </div>
                        <div class="media-critica"><?= number_format($a['media_geral'], 1) ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Atalhos rápidos -->
    <div class="cartao">
        <div class="cartao-cabecalho">
            <h5> Acesso Rápido</h5>
        </div>
        <div class="cartao-corpo">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                <a href="index.php?rota=admin/alunos/form"      class="btn btn-secundario" style="justify-content: center;">+ Aluno</a>
                <a href="index.php?rota=admin/professores/form" class="btn btn-secundario" style="justify-content: center;">+ Professor</a>
                <a href="index.php?rota=admin/classes/form"      class="btn btn-secundario" style="justify-content: center;">+ Classe</a>
                <a href="index.php?rota=admin/salas/form"       class="btn btn-secundario" style="justify-content: center;">+ Sala</a>
                <a href="index.php?rota=admin/relatorios/boletim" class="btn btn-primario" style="justify-content: center;">Boletim</a>
                <a href="index.php?rota=admin/relatorios/pauta"   class="btn btn-primario" style="justify-content: center;">Pauta</a>
            </div>
        </div>
    </div>

</div>
