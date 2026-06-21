<?php
$tituloPagina = 'Cursos';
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

<section class="secao-cursos" id="cursos">
    <div class="secao-titulo">
        <h2>Cursos Disponíveis</h2>
        <p>Conheça a oferta formativa que o Complexo Escolar Mártires do Uganda oferece.</p>
    </div>
    <div class="grade-cursos">
        <div class="cartao-curso tecnico">
            <span class="curso-tipo tipo-tecnico">Técnico</span>
            <h3>Gestão de Sistemas Informáticos</h3>
            <p>Formação técnica em informática, redes, sistemas operativos, programação e gestão de bases de dados.</p>
            <div class="curso-duracao">2 anos de duração</div>
        </div>
        <div class="cartao-curso puniv">
            <span class="curso-tipo tipo-puniv">PUNIV</span>
            <h3>Ciências Físicas e Biológicas</h3>
            <p>Pré-universitário nas ciências exactas e naturais: Física, Biologia, Química e Matemática.</p>
            <div class="curso-duracao">3 anos de duração</div>
        </div>
        <div class="cartao-curso tecnico">
            <span class="curso-tipo tipo-tecnico">Técnico</span>
            <h3>Química Industrial</h3>
            <p>Formação técnica em processos industriais químicos, laboratório, controlo de qualidade e segurança.</p>
            <div class="curso-duracao">2 anos de duração</div>
        </div>
        <div class="cartao-curso puniv">
            <span class="curso-tipo tipo-puniv">PUNIV</span>
            <h3>Ciências Económicas e Jurídicas</h3>
            <p>Pré-universitário em Economia, Direito, Gestão Empresarial, Contabilidade e Empreendedorismo.</p>
            <div class="curso-duracao">3 anos de duração</div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
</body>
</html>
