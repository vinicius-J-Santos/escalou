<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: login.php?func=login");
    exit;
}

include_once __DIR__ . "/../includes/obter_escala.php";

$periodos = [
    "manha" => [
        "nome" => "Manhã",
        "classe" => "period-morning"
    ],
    "tarde" => [
        "nome" => "Tarde",
        "classe" => "period-afternoon"
    ]
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exportar escala — Escalou</title>
    <link rel="stylesheet" href="../style/exportacao.css">
</head>
<body>
    <main class="export-page">
        <div class="export-status" id="export-status">Preparando sua escala...</div>

        <section class="export-sheet" id="escala-exportacao">
            <header class="export-header">
                <div>
                    <p class="eyebrow">ORGANIZAÇÃO SEMANAL</p>
                    <h1>Escala da equipe</h1>
                    <p class="export-subtitle">Distribuição de funcionários por dia e período</p>
                </div>
                <div class="export-brand">Escalou</div>
            </header>

            <div class="export-grid">
                <?php foreach ($dias as $dia): ?>
                    <?php $id = $dia["id"]; ?>

                    <article class="export-day">
                        <h2><?php echo htmlspecialchars($dia["nome"], ENT_QUOTES, "UTF-8"); ?></h2>

                        <?php foreach ($periodos as $chave => $periodo): ?>
                            <section class="export-period <?php echo $periodo["classe"]; ?>">
                                <h3><?php echo $periodo["nome"]; ?></h3>

                                <ul>
                                    <?php $escalados = $escala_por_dia[$id][$chave] ?? []; ?>

                                    <?php if (count($escalados) > 0): ?>
                                        <?php foreach ($escalados as $funcionario): ?>
                                            <li><?php echo htmlspecialchars($funcionario["nome"], ENT_QUOTES, "UTF-8"); ?></li>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <li class="empty">Sem funcionários</li>
                                    <?php endif; ?>
                                </ul>
                            </section>
                        <?php endforeach; ?>
                    </article>
                <?php endforeach; ?>
            </div>

            <footer class="export-footer">
                <span>Escalou · Escala semanal</span>
                <span>Gerado em <?php echo date("d/m/Y"); ?></span>
            </footer>
        </section>
    </main>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        const folha = document.querySelector("#escala-exportacao");
        const status = document.querySelector("#export-status");

        async function exportarEscala() {
            try {
                await document.fonts.ready;

                const imagem = await html2canvas(folha, {
                    scale: 2,
                    backgroundColor: "#f3f6f4",
                    useCORS: true
                });

                const link = document.createElement("a");
                link.download = "escala-semanal.png";
                link.href = imagem.toDataURL("image/png");
                link.click();

                status.textContent = "Imagem gerada. Voltando para a escala...";
                setTimeout(() => {
                    window.location.href = "../index.php?tela=escala";
                }, 900);
            } catch (erro) {
                console.error("Não foi possível exportar a escala:", erro);
                status.textContent = "Não foi possível gerar a imagem. Voltando...";
                setTimeout(() => {
                    window.location.href = "../index.php?tela=escala";
                }, 2500);
            }
        }

        window.addEventListener("load", exportarEscala);
    </script>
</body>
</html>
