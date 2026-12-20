<?php
include_once 'actions/auth.php';

$tela = $_GET["tela"] ?? "escala";
$paginas = ["escala", "funcionarios"];

if (!in_array($tela, $paginas, true)) {
    $tela = "escala";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#073f32">
    <title>Escalou</title>
    <link rel="stylesheet" href="style/style.css">
    <script src="https://unpkg.com/lucide@0.575.0"></script>
</head>
<body>
    <div class="app-shell">
        <header class="app-header">
            <a class="app-brand" href="index.php">
                <i data-lucide="calendar-clock"></i>
                <span>Escalou</span>
            </a>

            <div class="account-area">
                <a class="logout-link" href="actions/logout.php" aria-label="Sair da conta de <?php echo htmlspecialchars($_SESSION["nome"], ENT_QUOTES, "UTF-8"); ?>">
                    <span><?php echo htmlspecialchars($_SESSION["nome"], ENT_QUOTES, "UTF-8"); ?></span>
                    <i data-lucide="log-out"></i>
                </a>
            </div>
        </header>

        <nav class="app-nav" aria-label="Navegação principal">
            <a href="index.php?tela=escala" <?php echo $tela === "escala" ? 'aria-current="page"' : ''; ?>>
                <i data-lucide="calendar-days"></i>
                <span>Escala</span>
            </a>
            <a href="index.php?tela=funcionarios" <?php echo $tela === "funcionarios" ? 'aria-current="page"' : ''; ?>>
                <i data-lucide="users"></i>
                <span>Funcionários</span>
            </a>
        </nav>

        <main class="app-content">
            <?php
            if ($tela === "escala") {
                include 'pages/escala.php';
            } else {
                include 'pages/funcionarios.php';
            }
            ?>
        </main>
    </div>

    <script>lucide.createIcons();</script>
</body>
</html>