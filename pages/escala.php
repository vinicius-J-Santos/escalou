<?php
include_once __DIR__ . "/../includes/obter_escala.php";

$periodos = [
    "manha" => [
        "nome" => "Manhã",
        "icone" => "sun",
        "classe" => "period-morning",
        "valor" => "Manha"
    ],
    "tarde" => [
        "nome" => "Tarde",
        "icone" => "moon",
        "classe" => "period-afternoon",
        "valor" => "Tarde"
    ]
];
?>

<section class="page">
    <div class="page-heading">
        <h1>Minha escala</h1>
        <p>Confira a organização da sua equipe durante a semana.</p>
    </div>

    <div class="schedule-grid">
        <?php foreach ($dias as $dia): ?>
            <?php $id = $dia["id"]; ?>

            <article class="day-card">
                <div class="day-title">
                    <h2><?php echo htmlspecialchars($dia["nome"], ENT_QUOTES, "UTF-8"); ?></h2>
                </div>

                <?php foreach ($periodos as $chave => $periodo): ?>
                    <section class="period <?php echo $periodo["classe"]; ?>">
                        <h3 class="period-heading">
                            <i data-lucide="<?php echo $periodo["icone"]; ?>"></i>
                            <?php echo $periodo["nome"]; ?>
                        </h3>

                        <div class="period-people">
                            <?php $escalados = $escala_por_dia[$id][$chave] ?? []; ?>

                            <?php foreach ($escalados as $funcionario): ?>
                                <span class="employee-chip">
                                    <?php echo htmlspecialchars($funcionario["nome"], ENT_QUOTES, "UTF-8"); ?>
                                    <a
                                        href="actions/remover_funcionario.php?id=<?php echo urlencode($funcionario["id_escala"]); ?>"
                                        aria-label="Remover <?php echo htmlspecialchars($funcionario["nome"], ENT_QUOTES, "UTF-8"); ?> da <?php echo strtolower($periodo["nome"]); ?>"
                                        title="Remover da escala"
                                    >
                                        <i data-lucide="x"></i>
                                    </a>
                                </span>
                            <?php endforeach; ?>
                        </div>

                        <form class="assignment-form" action="actions/adicionar_funcionario.php" method="post">
                            <select
                                name="funcionario"
                                aria-label="Selecionar funcionário para <?php echo strtolower($periodo["nome"]); ?>"
                                required
                            >
                                <option value="" selected disabled>Selecionar funcionário</option>
                                <?php foreach ($funcionarios as $funcionario): ?>
                                    <option value="<?php echo htmlspecialchars($funcionario["id"], ENT_QUOTES, "UTF-8"); ?>">
                                        <?php echo htmlspecialchars($funcionario["nome"], ENT_QUOTES, "UTF-8"); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <input type="hidden" name="id_dia" value="<?php echo htmlspecialchars($id, ENT_QUOTES, "UTF-8"); ?>">
                            <input type="hidden" name="periodo" value="<?php echo $periodo["valor"]; ?>">

                            <button type="submit" aria-label="Adicionar à <?php echo strtolower($periodo["nome"]); ?>">+</button>
                        </form>
                    </section>
                <?php endforeach; ?>
            </article>
        <?php endforeach; ?>
    </div>
    <div class="export-section">
        <a class="export-link" href="pages/exportar_escala.php">
            <i data-lucide="image-down"></i>
            Exportar escala como imagem
        </a>
    </div>
</section>
