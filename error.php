<?php
$mensagem = $msg ?? "Ocorreu um erro inesperado.";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#073f32">
    <title>Ops! | Escalou</title>
    <link rel="stylesheet" href="../style/style.css">
    <script src="https://unpkg.com/lucide@0.575.0"></script>
</head>
<body class="error-page">
    <main class="error-card">
        <div class="error-icon">
            <i data-lucide="alert-circle"></i>
        </div>

        <h1><?php echo htmlspecialchars($mensagem, ENT_QUOTES, "UTF-8"); ?></h1>
        <p>Não foi possível concluir essa ação.</p>

        <a class="primary-button" href="../index.php">
            <i data-lucide="arrow-left"></i>
            <span>Voltar ao Escalou</span>
        </a>
    </main>

    <script>lucide.createIcons();</script>
</body>
</html>