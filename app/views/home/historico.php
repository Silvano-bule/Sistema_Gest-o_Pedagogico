<?php
$tituloPagina = 'História';
$estilosExtras = ['assets/css/home.css'];
require_once __DIR__ . '/../layouts/header.php';
?>

<nav class="nav-topo">
    <a href="index.php?rota=home" class="nav-marca">
        <img src="assets/img/logo_cemu-removebg-preview.png" alt="Logo do SGP Escolar" style="width: 64px; height: 64px; object-fit: contain;">
        CEMU SGP
    </a>
    <div class="nav-acoes">
        <div class="acoes">
            <a href="index.php?rota=home">Início</a>
            <a href="index.php?rota=home/cursos">Cursos</a>
            <a href="index.php?rota=home/historico">História</a>
            <a href="index.php?rota=home/atividades">Atividades</a>
            <a href="index.php?rota=home/professores">Professores</a>
        </div>
        <?php if ($precisaCadastrarAdmin): ?>
            <a href="index.php?rota=auth/registro-admin" class="btn-nav-login">
                Primeiro Acesso
            </a>
        <?php endif; ?>
        <a href="index.php?rota=login" class="btn-nav-entrar">
            Entrar
        </a>
    </div>
</nav>

<section class="secao-historico" id="historico">
    <div class="secao-titulo">
        <h2>História da Instituição</h2>
        <p>Conheça a trajetória do Complexo Escolar Mártires do Uganda desde a fundação até a modernização.</p>
    </div>
    <div class="grade-historico">
        <div class="hist-item">
            <span class="hist-step">1998</span>
            <h4>Fundação</h4>
            <p>Criação do estabelecimento com foco em formação técnica e humanística para jovens da região.</p>
        </div>
        <div class="hist-item">
            <span class="hist-step">2008</span>
            <h4>Expansão</h4>
            <p>Abertura de novos cursos, construção de salas e ampliação da oferta pedagógica.</p>
        </div>
        <div class="hist-item">
            <span class="hist-step">2024</span>
            <h4>Digitalização</h4>
            <p>Implementação de um sistema de gestão pedagógica integrado para agilizar processos administrativos.</p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
</body>
</html>
