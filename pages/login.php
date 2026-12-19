<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conta</title>
    <script src="https://unpkg.com/lucide@0.575.0"></script>
</head>
<link rel="stylesheet" href="../style/style.css">
<body>
    <main>
        <header>
            <i id="calendario" data-lucide="calendar-clock"></i>
            <h1>Escalou</h1>
            <h2>Organize sua equipe sem complicação</h2>
        </header>

        <?php
        
        $func = isset($_GET["func"]) ? $_GET["func"] : "login";

        if($func == "login"):
        ?>
        <div class="container">
            <h1>Entrar na sua conta</h1>
            <form action="../actions/login.php" method="post">
                <div class="input-container">
                    <i data-lucide="user"></i>
                    <input type="text" name="nome" id="nome" placeholder="Usuario" autocomplete="username" required>
                </div>
                <div class="input-container">
                    <i data-lucide="lock"></i>
                    <input type="password" name="senha" id="senha" placeholder="Senha" autocomplete="current-password" required>
                </div>
                <button type="submit" class="login-button">
                    <i data-lucide="square-arrow-right-enter"></i>
                    <p>Entrar</p>
                </button>
            </form>
            <p>
            ainda não tem uma conta? <a href="login.php?func=signup">Clique aqui</a> para criar uma.
            </p>
        </div>
        <?php
        endif;
        if($func == "signup"):
        ?>
        <div class="container">
            <h1>criar conta</h1>
            <form action="../actions/signup.php" method="post">
                <div class="input-container">
                    <i data-lucide="user"></i>
                    <input type="text" name="nome" id="nome" placeholder="Nome de usuario" autocomplete="username" required>
                </div>
                <div class="input-container">
                    <i data-lucide="building"></i>
                    <input type="text" name="nomeESTAB" id="nomeESTAB" placeholder="Nome do estabelecimento" autocomplete="name" required>
                </div>
                <div class="input-container">
                    <i data-lucide="lock"></i>
                    <input type="password" name="senha" id="senha" placeholder="Senha" autocomplete="current-password" required>
                </div>
                <button type="submit" class="login-button">
                    <i data-lucide="user-round-plus"></i>
                    <p>Criar Conta</p>
                </button>
            </form>
            <p>
            Já tem uma conta? <a href="login.php?func=login">Clique aqui</a> para entrar.
            </p>
        </div>
        <?php
        endif;
        ?>
    </main>
</body>
<script>
    lucide.createIcons();
</script>
</html>