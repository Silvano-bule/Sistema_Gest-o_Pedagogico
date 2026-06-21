<?php $rotaAtual = $_GET['rota'] ?? ''; ?>

<nav class="sidebar">
    <a href="index.php?rota=professor/dashboard" class="sidebar-marca">
         SGP Escolar
        <span>Área do Professor</span>
    </a>
    <ul class="sidebar-nav">
        <li>
            <a href="index.php?rota=professor/dashboard"
               class="<?= $rotaAtual === 'professor/dashboard' ? 'ativo' : '' ?>">
                Meu Painel
            </a>
        </li>
        <li class="sidebar-secao">Lançamentos</li>
        <li>
            <a href="index.php?rota=professor/dashboard"
               class="<?= str_starts_with($rotaAtual, 'professor/notas') ? 'ativo' : '' ?>">
                Lançar Notas
            </a>
        </li>
        <li>
            <a href="index.php?rota=professor/dashboard"
               class="<?= str_starts_with($rotaAtual, 'professor/frequencia') ? 'ativo' : '' ?>">
                Registar Frequência
            </a>
        </li>
        <li>
            <a href="index.php?rota=professor/recuperacao"
               class="<?= str_starts_with($rotaAtual, 'professor/recuperacao') ? 'ativo' : '' ?>">
                Recurso / Recuperação
            </a>
        </li>
    </ul>
</nav>

<main class="conteudo-principal">
    <div class="topbar">
        <span class="topbar-titulo"><?= htmlspecialchars($tituloPagina ?? 'Área do Professor') ?></span>
        <div class="topbar-usuario">
            <span class="nome"><?= htmlspecialchars($_SESSION['nome'] ?? '') ?></span>
            <span class="perfil-badge">Professor</span>
            <a href="index.php?rota=auth/logout" class="btn btn-perigo btn-pequeno">Sair</a>
        </div>
    </div>
    <div class="pagina">
    <?php if (!empty($_SESSION['sucesso'])): ?>
        <div class="alerta alerta-sucesso"> <?= htmlspecialchars($_SESSION['sucesso']) ?></div>
        <?php unset($_SESSION['sucesso']); ?>
    <?php endif; ?>
    <?php if (!empty($_SESSION['erro'])): ?>
        <div class="alerta alerta-perigo"> <?= htmlspecialchars($_SESSION['erro']) ?></div>
        <?php unset($_SESSION['erro']); ?>
    <?php endif; ?>

