<?php
$tituloPagina = 'Professores';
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

<section class="secao-professores" id="professores">
    <div class="secao-titulo">
        <h2>Professores em Destaque</h2>
        <p>Conheça alguns dos docentes que fortalecem a formação académica e o apoio aos nossos alunos.</p>
    </div>
    <div class="grade-professores">
        <div class="cartao-professor">
            <span class="prof-foto"></span>
            <h4>Prof.ª Maria Silva</h4>
            <p>Coordenadora pedagógica e professora de Matemática Aplicada.</p>
        </div>
        <div class="cartao-professor">
            <span class="prof-foto"></span>
            <h4>Prof. António Costa</h4>
            <p>Especialista em Ciências Naturais e líder do programa de investigação.</p>
        </div>
        <div class="cartao-professor">
            <span class="prof-foto"></span>
            <h4>Prof.ª Joana Pereira</h4>
            <p>Docente de Línguas e responsável por projetos culturais e de formação.</p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
</body>
</html>
