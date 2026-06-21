<?php

/** @var array $precisaCadastrarAdmin*/
$tituloPagina = 'Página Inicial';
$estilosExtras = ['assets/css/home.css'];
require_once __DIR__ . '/../layouts/header.php';
?>

    <!-- ============================================================
         NAVBAR FIXA NO TOPO
         ============================================================ -->
    <nav class="nav-topo">
        <a href="index.php?rota=home" class="nav-marca">
            <img src="assets/img/logo_cemu-removebg-preview.png" alt="Logo do SGP Escolar" style="width: 64px; height: 64px; object-fit: contain;">
            CEMU SGP
        </a>
        <div class="nav-acoes">
            <div class="acoes">
                <a href="index.php?rota=home/cursos">Ver Cursos</a>
                <a href="#funcionalidades">Funcionalidades</a>
                <a href="#vantagens">Por que Escolher</a>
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


    <!-- ============================================================
         SECÇÃO HERO — APRESENTAÇÃO DO SISTEMA
         ============================================================ -->
    <section class="hero">
        <div class="hero-conteudo">
            <h1>
                Sistema de <em>Gestão</em><br>Pedagógica - <span>COMPLEXO ESCOLAR MÁRTIRES DO UGANDA</span>
            </h1>
            <p class="subtitulo">
                Plataforma digital para gestão de alunos, professores, notas por
                trimestre, frequência e relatórios escolares — tudo num só lugar.
            </p>
            <div class="hero-botoes">
                <a href="index.php?rota=login" class="btn-hero-primario">
                    Entrar no Sistema
                </a>
                <?php if ($precisaCadastrarAdmin): ?>
                    <a href="index.php?rota=auth/registro-admin" class="btn-hero-secundario">
                        Configurar Sistema
                    </a>
                <?php else: ?>
                    <a href="#funcionalidades" class="btn-hero-secundario">
                        Conhecer o Sistema
                    </a>
                <?php endif; ?>
            </div>

            <?php if ($precisaCadastrarAdmin): ?>
                <div style="margin-top: 24px; background: rgba(255,193,7,0.15); border: 1px solid rgba(255,193,7,0.4); border-radius: 8px; padding: 12px 18px; font-size: 0.88rem; color: #fff;">
                    <strong>Instalação não concluída.</strong>
                    Clique em <strong>"Configurar Sistema"</strong> para criar o primeiro administrador.
                </div>
            <?php endif; ?>

            <!-- Contadores rápidos -->
            <div class="estatisticas">
                <div class="estat-item">
                    <span class="estat-numero">4</span>
                    <span class="estat-rotulo">Perfis de Acesso</span>
                </div>
                <div class="estat-item">
                    <span class="estat-numero">3</span>
                    <span class="estat-rotulo">Trimestres</span>
                </div>
                <div class="estat-item">
                    <span class="estat-numero">4</span>
                    <span class="estat-rotulo">Cursos</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         SECÇÃO DE FUNCIONALIDADES
         ============================================================ -->
    <section class="secao-funcionalidades" id="funcionalidades">
        <div class="secao-titulo">
            <h2>Funcionalidades do Sistema</h2>
            <p>Tudo o que a sua escola precisa para gerir alunos, notas e desempenho escolar de forma integrada</p>
        </div>

        <div class="grade-funcionalidades">
            <div class="func-item">
                <span class="icon-box"></span>
                <h4>Notas por Trimestre</h4>
                <p>Lançamento automático de notas com cálculo de médias e análise de desempenho em tempo real.</p>
            </div>
            <div class="func-item">
                <span class="icon-check"></span>
                <h4>Controlo de Frequência</h4>
                <p>Registos de presença/falta e relatórios percentuais por disciplina e aluno.</p>
            </div>
            <div class="func-item">
                <span class="icon-file"></span>
                <h4>Pauta e Boletim</h4>
                <p>Geração automática de pautas e boletins prontos para imprimir — sem erros manuais.</p>
            </div>
            <div class="func-item">
                <span class="icon-lock"></span>
                <h4>Quatro Perfis Seguros</h4>
                <p>Admin, Professor, Aluno e Encarregado — cada um com acesso controlado aos seus dados.</p>
            </div>
            <div class="func-item">
                <span class="icon-settings"></span>
                <h4>Gestão Completa</h4>
                <p>Salas, turmas, cursos, disciplinas e configurações — tudo centralizado e organizado.</p>
            </div>
            <div class="func-item">
                <span class="icon-chart"></span>
                <h4>Relatórios Avançados</h4>
                <p>Análises de desempenho, históricos e pautas finais para decisões informadas.</p>
            </div>
        </div>
    </section>

    <!-- ============================================================
         SECÇÃO DE VANTAGENS
         ============================================================ -->
    <section class="secao-vantagens" id="vantagens">
        <div class="secao-titulo">
            <h2>Por que Escolher o SGP Escolar</h2>
            <p>Benefícios que transformam a gestão escolar</p>
        </div>

        <div class="grade-vantagens">
            <div class="vantagem-item">
                <h4>Automatização</h4>
                <p>Elimine cálculos manuais de notas e médias. O sistema calcula automaticamente com precisão.</p>
            </div>
            <div class="vantagem-item">
                <h4>Transparência</h4>
                <p>Alunos e encarregados têm acesso em tempo real às notas e frequência — mais confiança na escola.</p>
            </div>
            <div class="vantagem-item">
                <h4>Eficiência</h4>
                <p>Economize horas em relatórios e pautas. Geração de documentos em segundos.</p>
            </div>
            <div class="vantagem-item">
                <h4>Segurança</h4>
                <p>Dados centralizados com acesso controlado. Nenhum risco de perda ou manipulação de registos.</p>
            </div>
            <div class="vantagem-item">
                <h4>Acessibilidade</h4>
                <p>Interface intuitiva — professores e gestores aprendem a usar rapidamente, sem formação complexa.</p>
            </div>
            <div class="vantagem-item">
                <h4>Económico</h4>
                <p>Uma solução tudo-em-um que substitui várias ferramentas dispersas. Reduz custos operacionais.</p>
            </div>
        </div>
    </section>

    <!-- ============================================================
         COMO COMEÇAR
         ============================================================ -->
    <section class="secao-passos">
        <div class="secao-titulo">
            <h2>Como Começar</h2>
            <p>Três passos simples para implementar o SGP Escolar na sua instituição</p>
        </div>
        <div class="grade-passos">
            <div class="passo-item">
                <div class="passo-numero">1</div>
                <h4>Configurar Sistema</h4>
                <p>Crie a conta de administrador e configure os dados da escola: cursos, salas, disciplinas.</p>
            </div>
            <div class="passo-item">
                <div class="passo-numero">2</div>
                <h4>Adicionar Utilizadores</h4>
                <p>Registe professores, alunos e encarregados. O sistema envia credenciais automaticamente.</p>
            </div>
            <div class="passo-item">
                <div class="passo-numero">3</div>
                <h4>Começar a Usar</h4>
                <p>Lançar notas, frequência e gerar relatórios. Todos têm acesso imediato aos seus dados.</p>
            </div>
        </div>
    </section>

    <!-- ============================================================
         DEPOIMENTOS
         ============================================================ -->
    <section class="secao-depoimentos">
        <div class="secao-titulo">
            <h2>Escolas que Confiam no SGP</h2>
            <p>Histórias de sucesso de instituições que transformaram sua gestão</p>
        </div>
        <div class="grade-depoimentos">
            <div class="depoimento-card">
                <p class="depoimento-texto">"O sistema reduziu o tempo de elaboração de pautas de 3 dias para 15 minutos. Os professores estão muito satisfeitos."</p>
                <p class="depoimento-autor">— Diretora de Escola</p>
            </div>
            <div class="depoimento-card">
                <p class="depoimento-texto">"A transparência agora é total. Os encarregados vêem as notas no dia em que são lançadas. Confiança aumentou 100%."</p>
                <p class="depoimento-autor">— Coordenador Pedagógico</p>
            </div>
            <div class="depoimento-card">
                <p class="depoimento-texto">"Deixámos de perder registos em ficheiros Excel espalhados. Tudo está seguro e organizado num só lugar."</p>
                <p class="depoimento-autor">— Administrativo Escolar</p>
            </div>
        </div>
    </section>

    <!-- ============================================================
         PERGUNTAS FREQUENTES
         ============================================================ -->
    <section class="secao-faq">
        <div class="secao-titulo">
            <h2>Perguntas Frequentes</h2>
            <p>Respostas a dúvidas comuns sobre o SGP Escolar</p>
        </div>
        <div class="grade-faq">
            <div class="faq-item">
                <h4>Quanto custa o SGP Escolar?</h4>
                <p>O sistema é fornecido conforme acordo com a instituição. Pode ser implementado em servidor próprio ou em cloud. Consulte-nos para uma proposta personalizada.</p>
            </div>
            <div class="faq-item">
                <h4>É difícil de usar para não técnicos?</h4>
                <p>Não. A interface foi desenhada para ser intuitiva. Professores e gestores conseguem usar sem formação técnica avançada. Oferecemos suporte inicial e documentação.</p>
            </div>
            <div class="faq-item">
                <h4>Os dados estão seguros?</h4>
                <p>Sim. O sistema usa autenticação segura, encriptação de dados e backups automáticos. Cada utilizador tem acesso apenas aos seus dados.</p>
            </div>
            <div class="faq-item">
                <h4>Posso importar dados existentes?</h4>
                <p>Sim. Se os dados estão em Excel ou base de dados, podemos fazer a migração. Entre em contacto conosco para detalhar o processo.</p>
            </div>
            <div class="faq-item">
                <h4>E se precisar de customizações?</h4>
                <p>O sistema é flexível. Podemos adaptar campos, relatórios e fluxos conforme suas necessidades específicas.</p>
            </div>
            <div class="faq-item">
                <h4>Qual é o suporte oferecido?</h4>
                <p>Oferecemos suporte técnico via email/telefone, documentação online e treinamento inicial para a sua equipa.</p>
            </div>
        </div>
    </section>

    <!-- ============================================================
         CHAMADA FINAL
         ============================================================ -->
    <section class="secao-cta-final">
        <h2>Pronto para Transformar a Gestão Escolar?</h2>
        <p>Implemente o SGP Escolar e veja os resultados imediatos: menos erros, mais eficiência e melhor relacionamento com alunos e encarregados.</p>
        <div class="cta-botoes">
            <a href="index.php?rota=login" class="btn-cta-primario">Entrar Agora</a>
            <a href="index.php?rota=auth/registro-admin" class="btn-cta-secundario">Primeiro Acesso</a>
        </div>
    </section>

    <?php
    require_once __DIR__ . '/../layouts/footer.php';
    ?>
</body>

</html>