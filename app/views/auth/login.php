<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SGP Escolar</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="login-wrapper">
    <div class="login-cartao">

        <!-- Logo e nome do sistema -->
        <div class="login-logo">
            <span class="icone-escola"></span>
            <h2>SGP Escolar</h2>
            <p>Sistema de Gestão Pedagógica</p>
        </div>

        <!-- Mensagem de erro (vem da sessão, apaga após mostrar) -->
        <?php if (!empty($_SESSION['erro'])): ?>
            <div class="alerta alerta-perigo">
                &#9888; <?= htmlspecialchars($_SESSION['erro']) ?>
            </div>
            <?php unset($_SESSION['erro']); ?>
        <?php endif; ?>

        <!-- Mensagem de sucesso -->
        <?php if (!empty($_SESSION['sucesso'])): ?>
            <div class="alerta alerta-sucesso">
                &#10003; <?= htmlspecialchars($_SESSION['sucesso']) ?>
            </div>
            <?php unset($_SESSION['sucesso']); ?>
        <?php endif; ?>

        <!--
            Formulário de login.
            Enviado para AuthController->processarLogin() via POST.
            As credenciais são verificadas com password_verify() (bcrypt).
        -->
        <form action="index.php?rota=auth/login" method="POST">

            <div class="form-grupo">
                <label class="form-rotulo" for="email">E-mail</label>
                <input
                    type="email"
                    class="form-controle"
                    id="email"
                    name="email"
                    placeholder="seu@email.com"
                    required
                    autofocus
                >
            </div>

            <div class="form-grupo">
                <label class="form-rotulo" for="senha">Senha</label>
                <div style="display: flex; gap: 0;">
                    <input
                        type="password"
                        class="form-controle"
                        id="senha"
                        name="senha"
                        placeholder="Digite a sua senha"
                        required
                        style="border-radius: 6px 0 0 6px; border-right: none;"
                    >
                </div>
            </div>

            <button type="submit" class="btn btn-primario btn-bloco" style="margin-top: 8px; padding: 11px;">
               Entrar no Sistema
            </button>

        </form>

        <!-- Ligação para a página inicial -->
        <div style="text-align: center; margin-top: 18px; font-size: 0.83rem; color: var(--cor-texto-fraco);">
            <a href="index.php?rota=home" style="color: var(--cor-texto-fraco);">
                 Voltar à Página Inicial
            </a>
        </div>

    </div>
</div>

<script>
    /* Alterna a visibilidade da senha */
   
</script>

</body>
</html>
