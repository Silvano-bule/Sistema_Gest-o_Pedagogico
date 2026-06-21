<?php
/**
 * SIDEBAR DO ADMINISTRADOR
 * Navegação lateral com todos os módulos disponíveis.
 */
$rotaAtual = $_GET['rota'] ?? '';

// Função auxiliar para marcar o link activo
function linkActivo(string $rotaAtual, string $prefixo): string {
    return str_starts_with($rotaAtual, $prefixo) ? 'ativo' : '';
}
?>

<nav class="sidebar">

    <!-- Nome do sistema -->
    <a href="index.php?rota=admin/dashboard" class="sidebar-marca">
        <img src="assets/img/logo_cemu-removebg-preview.png" alt="Logo do SGP Escolar" style="width: 50px; height: 50px; object-fit: contain;">
        SGP Escolar
        <span>Painel Administrativo</span>
    </a>

    <ul class="sidebar-nav">

        <!-- Dashboard -->
        <li>
            <a href="index.php?rota=admin/dashboard" class="<?= linkActivo($rotaAtual, 'admin/dashboard') ?>">
                Dashboard
            </a>
        </li>

        <!-- Secção: Utilizadores -->
        <li class="sidebar-secao">Utilizadores</li>

        <li>
            <a href="index.php?rota=admin/admins" class="<?= linkActivo($rotaAtual, 'admin/admins') ?>">
                Administradores
            </a>
        </li>
        <li>
            <a href="index.php?rota=admin/alunos" class="<?= linkActivo($rotaAtual, 'admin/alunos') ?>">
                Alunos
            </a>
        </li>
        <li>
            <a href="index.php?rota=admin/professores" class="<?= linkActivo($rotaAtual, 'admin/professores') ?>">
                Professores
            </a>
        </li>
        <li>
            <a href="index.php?rota=admin/encarregados" class="<?= linkActivo($rotaAtual, 'admin/encarregados') ?>">
                Encarregados
            </a>
        </li>

        <!-- Secção: Académico -->
        <li class="sidebar-secao">Académico</li>

        <li>
            <a href="index.php?rota=admin/cursos" class="<?= linkActivo($rotaAtual, 'admin/cursos') ?>">
                Cursos
            </a>
        </li>
        <li>
            <a href="index.php?rota=admin/disciplinas" class="<?= linkActivo($rotaAtual, 'admin/disciplinas') ?>">
                Disciplinas
            </a>
        </li>
        <li>
            <a href="index.php?rota=admin/classes" class="<?= linkActivo($rotaAtual, 'admin/classes') ?>">
                Classes
            </a>
        </li>
        <li>
            <a href="index.php?rota=admin/salas" class="<?= linkActivo($rotaAtual, 'admin/salas') ?>">
                Salas
            </a>
        </li>

        <!-- Secção: Relatórios -->
        <li class="sidebar-secao">Relatórios</li>

        <li>
            <a href="index.php?rota=admin/relatorios/boletim" class="<?= linkActivo($rotaAtual, 'admin/relatorios/boletim') ?>">
                Boletim
            </a>
        </li>
        <li>
            <a href="index.php?rota=admin/relatorios/pauta" class="<?= linkActivo($rotaAtual, 'admin/relatorios/pauta') ?>">
                Pauta de Notas
            </a>
        </li>
        <li>
            <a href="index.php?rota=admin/relatorios/pauta-final" class="<?= linkActivo($rotaAtual, 'admin/relatorios/pauta-final') ?>">
                Pauta Resumo Final
            </a>
        </li>
        <li>
            <a href="index.php?rota=admin/relatorios/frequencia" class="<?= linkActivo($rotaAtual, 'admin/relatorios/frequencia') ?>">
                Frequência
            </a>
        </li>
        <li>
            <a href="index.php?rota=admin/relatorios/declaracao" class="<?= linkActivo($rotaAtual, 'admin/relatorios/declaracao') ?>">
                Declarações
            </a>
        </li>

        <!-- Secção: Gestão -->
        <li class="sidebar-secao">Gestão</li>

        <li>
            <a href="index.php?rota=admin/recuperacao" class="<?= linkActivo($rotaAtual, 'admin/recuperacao') ?>">
                Exame de Recurso
            </a>
        </li>
        <li>
            <a href="index.php?rota=admin/log" class="<?= linkActivo($rotaAtual, 'admin/log') ?>">
                Log de Actividades
            </a>
        </li>
        <li>
            <a href="index.php?rota=admin/configuracoes" class="<?= linkActivo($rotaAtual, 'admin/configuracoes') ?>">
                Configurações
            </a>
        </li>

    </ul>
</nav>

<!-- Área de conteúdo principal -->
<main class="conteudo-principal">

    <!-- Barra superior -->
    <div class="topbar">
        <span class="topbar-titulo"><?= htmlspecialchars($tituloPagina ?? 'Dashboard') ?></span>
        <div class="topbar-usuario">
            <span></span>
            <span class="nome"><?= htmlspecialchars($_SESSION['nome'] ?? '') ?></span>
            <span class="perfil-badge"><?= htmlspecialchars($_SESSION['perfil'] ?? '') ?></span>
            <a href="index.php?rota=auth/logout" class="btn btn-perigo btn-pequeno">Sair</a>
        </div>
    </div>

    <!-- Conteúdo da página -->
    <div class="pagina">

    <!-- Mensagens de feedback -->
    <?php if (!empty($_SESSION['sucesso'])): ?>
        <div class="alerta alerta-sucesso">
            &#10003; <?= htmlspecialchars($_SESSION['sucesso']) ?>
        </div>
        <?php unset($_SESSION['sucesso']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['erro'])): ?>
        <div class="alerta alerta-perigo">
            &#9888; <?= htmlspecialchars($_SESSION['erro']) ?>
        </div>
        <?php unset($_SESSION['erro']); ?>
    <?php endif; ?>

