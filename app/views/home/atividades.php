<?php
$tituloPagina = 'Atividades';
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

<section class="secao-atividades" id="atividades">
    <div class="secao-titulo">
        <h2>Atividades da Instituição</h2>
        <p>Veja os projetos, eventos e concursos que mobilizam os nossos alunos durante o ano letivo.</p>
    </div>
    <div class="atividades-cards">
        <article class="card-item">
            <img src="assets/img/img (1).jpg" alt="Feira de Ciência" class="card-img">
            <h3 class="card-titulo">Feira de Ciência</h3>
            <p class="card-descricao">Apresentação de trabalhos e experiências científicas desenvolvidos por alunos do ensino técnico e pré-universitário.</p>
            <a href="#" class="card-button">Ver Mais</a>
        </article>
        <article class="card-item">
            <img src="assets/img/img (1).jpg" alt="Torneio Desportivo" class="card-img">
            <h3 class="card-titulo">Torneio Desportivo</h3>
            <p class="card-descricao">Torneios internos de futebol e atletismo para promover a saúde, a disciplina e o trabalho em equipa.</p>
            <a href="#" class="card-button">Ver Mais</a>
        </article>
        <article class="card-item">
            <img src="assets/img/img (1).jpg" alt="Programa de Bolsa" class="card-img">
            <h3 class="card-titulo">Programa de Bolsa</h3>
            <p class="card-descricao">Suporte a estudantes com mérito académico para garantir continuidade nos estudos e acesso a recursos.</p>
            <a href="#" class="card-button">Ver Mais</a>
        </article>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
</body>
</html>
