<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0b5140">
    <title>Entrar | Escalou</title>
    <link rel="stylesheet" href="../style/style.css">
    <script src="https://unpkg.com/lucide@0.575.0"></script>
</head>
<body class="auth-page">
    <main class="auth-page">
        <header class="brand">
            <i class="brand-icon" data-lucide="calendar-clock"></i>
            <h1>Escalou</h1>
            <h2>Organize sua equipe sem complicação</h2>
        </header>

        <?php
        $func = $_GET["func"] ?? "login";
        ?>

        <?php if ($func === "login"): ?>
            <section class="auth-card">
                <h1>Entrar na sua conta</h1>

                <form class="auth-form" action="../actions/login.php" method="post">
                    <label class="input-container">
                        <i data-lucide="user"></i>
                        <input type="text" name="nome" placeholder="Nome de usuário"
                               autocomplete="username" required>
                    </label>

                    <label class="input-container">
                        <i data-lucide="lock"></i>
                        <input type="password" name="senha" placeholder="Senha"
                               autocomplete="current-password" required>
                    </label>

                    <button type="submit" class="login-button">
                        <i data-lucide="log-in"></i>
                        <span>Entrar</span>
                    </button>
                </form>

                <p class="auth-switch">
                    Ainda não tem uma conta?
                    <a href="login.php?func=signup">Cadastre-se</a>
                </p>
            </section>
        <?php elseif ($func === "signup"): ?>
            <section class="auth-card">
                <h1>Criar sua conta</h1>

                <form class="auth-form" action="../actions/signup.php" method="post">
                    <label class="input-container">
                        <i data-lucide="user"></i>
                        <input type="text" name="nome" placeholder="Nome de usuário"
                               autocomplete="username" required>
                    </label>

                    <label class="input-container">
                        <i data-lucide="building-2"></i>
                        <input type="text" name="nomeESTAB" placeholder="Nome do estabelecimento"
                               autocomplete="organization" required>
                    </label>

                    <label class="input-container">
                        <i data-lucide="lock"></i>
                        <input type="password" name="senha" placeholder="Senha"
                               autocomplete="new-password" required>
                    </label>

                    <button type="submit" class="login-button">
                        <i data-lucide="user-round-plus"></i>
                        <span>Criar conta</span>
                    </button>
                </form>

                <p class="auth-switch">
                    Já tem uma conta?
                    <a href="login.php?func=login">Entrar</a>
                </p>
            </section>
        <?php else: ?>
            <?php header("Location: login.php?func=login"); exit; ?>
        <?php endif; ?>
    </main>

    <script>lucide.createIcons();</script>
</body>
</html>