<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registar Administrador — SGP Escolar</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Estilo partilhado com a página de login */
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--cor-primaria) 0%, var(--cor-secundaria) 100%);
            padding: 30px 20px;
        }

        .registo-cartao {
            background: #fff;
            border-radius: 12px;
            padding: 36px 36px 30px;
            width: 100%;
            max-width: 460px;
            box-shadow: 0 12px 40px rgba(0,0,0,0.22);
        }

        .registo-logo {
            text-align: center;
            margin-bottom: 24px;
        }

        .registo-logo .icone { font-size: 2.6rem; display: block; margin-bottom: 6px; }
        .registo-logo h2 { color: var(--cor-primaria); font-size: 1.3rem; font-weight: 700; margin-bottom: 3px; }
        .registo-logo p  { color: var(--cor-texto-fraco); font-size: 0.85rem; }

        .aviso-primeiro {
            background: #fff3cd;
            border-left: 4px solid #d68910;
            border-radius: 6px;
            padding: 10px 14px;
            font-size: 0.83rem;
            color: #856404;
            margin-bottom: 20px;
            line-height: 1.5;
        }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="registo-cartao">

        <div class="registo-logo">
            <span class="icone">&#128737;</span>
            <h2>Primeiro Acesso</h2>
            <p>Criar conta de administrador do sistema</p>
        </div>

        <!-- Aviso de instalação -->
        <div class="aviso-primeiro">
            &#9888; <strong>Configuração inicial.</strong>
            Este formulário só está disponível enquanto não existir nenhum administrador.
            Após criar a conta, esta página será desactivada.
        </div>

        <!-- Mensagem de erro -->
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
            Formulário de registo do primeiro administrador.
            Após o envio, o AuthController valida e cria o utilizador
            com perfil 'admin' e senha encriptada com bcrypt.
        -->
        <form action="index.php?rota=auth/registro-admin/salvar" method="POST">

            <div class="form-grupo">
                <label class="form-rotulo" for="nome">Nome Completo *</label>
                <input type="text" class="form-controle" id="nome" name="nome"
                       value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>"
                       placeholder="Ex: Director da Escola"
                       required autofocus>
            </div>

            <div class="form-grupo">
                <label class="form-rotulo" for="email">E-mail *</label>
                <input type="email" class="form-controle" id="email" name="email"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                       placeholder="admin@escola.com"
                       required>
            </div>

            <div class="form-grupo">
                <label class="form-rotulo" for="senha">Senha *</label>
                <input type="password" class="form-controle" id="senha" name="senha"
                       placeholder="Mínimo 6 caracteres"
                       required minlength="6">
            </div>

            <div class="form-grupo">
                <label class="form-rotulo" for="confirmar_senha">Confirmar Senha *</label>
                <input type="password" class="form-controle" id="confirmar_senha" name="confirmar_senha"
                       placeholder="Repita a senha"
                       required minlength="6">
            </div>

            <button type="submit" class="btn btn-primario btn-bloco" style="margin-top: 6px; padding: 11px;">
                &#128737; Criar Administrador e Entrar
            </button>

        </form>

        <div style="text-align: center; margin-top: 18px; font-size: 0.83rem;">
            <a href="index.php?rota=login" style="color: var(--cor-texto-fraco);">
                &#8592; Já tenho conta — Entrar
            </a>
        </div>

    </div>
</div>
</body>
</html>
