<?php
include_once 'bd.php';

$sql = "SELECT * FROM dias";
$stmt = $conn->prepare($sql);
$stmt->execute();
$resultado = $stmt->get_result();
?>

<section class="page">
    <div class="page-heading">
        <h1>Minha escala</h1>
        <p>Confira a organização da sua equipe durante a semana.</p>
    </div>

    <div class="schedule-grid">
        <?php while ($dia = $resultado->fetch_assoc()): ?>
            <article class="day-card">
                <div class="day-title">
                    <h2><?php echo htmlspecialchars($dia["nome"]); ?></h2>
                </div>

                <section class="period period-morning">
                    <h3 class="period-heading">
                        <i data-lucide="sun"></i>
                        Manhã
                    </h3>

                    <div class="period-people">
                        <?php
                        $id = $dia["id"];
                        $sql = "SELECT * FROM funcionarios
                                INNER JOIN escala ON funcionarios.id = escala.id_funcionario
                                WHERE escala.id_usuario = ? AND escala.id_dia = ? AND escala.periodo = 'Manha'";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("ss", $_SESSION["id"], $id);
                        $stmt->execute();
                        $escala = $stmt->get_result();

                        while ($funcionario = $escala->fetch_assoc()):
                        ?>
                            <span class="employee-chip">
                                <?php echo htmlspecialchars($funcionario["nome"]); ?>
                                <a href="actions/remover_funcionario.php?id=<?php echo urlencode($funcionario["id"]); ?>"
                                   aria-label="Remover <?php echo htmlspecialchars($funcionario["nome"]); ?> da manhã">
                                    <i data-lucide="x"></i>
                                </a>
                            </span>
                        <?php endwhile; ?>
                    </div>

                    <form class="assignment-form" action="actions/adicionar_funcionario.php" method="post">
                        <select name="funcionario" aria-label="Selecionar funcionário para manhã" required>
                            <option value="" selected disabled>Selecionar funcionário</option>
                            <?php
                            $sql = "SELECT * FROM funcionarios WHERE id_usuario = ?";
                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("s", $_SESSION["id"]);
                            $stmt->execute();
                            $funcionarios = $stmt->get_result();

                            while ($funcionario = $funcionarios->fetch_assoc()):
                            ?>
                                <option value="<?php echo htmlspecialchars($funcionario["id"]); ?>">
                                    <?php echo htmlspecialchars($funcionario["nome"]); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <input type="hidden" name="id_dia" value="<?php echo htmlspecialchars($id); ?>">
                        <input type="hidden" name="periodo" value="Manha">
                        <button type="submit" aria-label="Adicionar à manhã">+</button>
                    </form>
                </section>

                <section class="period period-afternoon">
                    <h3 class="period-heading">
                        <i data-lucide="moon"></i>
                        Tarde
                    </h3>

                    <div class="period-people">
                        <?php
                        $sql = "SELECT * FROM funcionarios
                                INNER JOIN escala ON funcionarios.id = escala.id_funcionario
                                WHERE escala.id_usuario = ? AND escala.id_dia = ? AND escala.periodo = 'Tarde'";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("ss", $_SESSION["id"], $id);
                        $stmt->execute();
                        $escala = $stmt->get_result();

                        while ($funcionario = $escala->fetch_assoc()):
                        ?>
                            <span class="employee-chip">
                                <?php echo htmlspecialchars($funcionario["nome"]); ?>
                                <a href="actions/remover_funcionario.php?id=<?php echo urlencode($funcionario["id"]); ?>"
                                   aria-label="Remover <?php echo htmlspecialchars($funcionario["nome"]); ?> da tarde">
                                    <i data-lucide="x"></i>
                                </a>
                            </span>
                        <?php endwhile; ?>
                    </div>

                    <form class="assignment-form" action="actions/adicionar_funcionario.php" method="post">
                        <select name="funcionario" aria-label="Selecionar funcionário para tarde" required>
                            <option value="" selected disabled>Selecionar funcionário</option>
                            <?php
                            $sql = "SELECT * FROM funcionarios WHERE id_usuario = ?";
                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("s", $_SESSION["id"]);
                            $stmt->execute();
                            $funcionarios = $stmt->get_result();

                            while ($funcionario = $funcionarios->fetch_assoc()):
                            ?>
                                <option value="<?php echo htmlspecialchars($funcionario["id"]); ?>">
                                    <?php echo htmlspecialchars($funcionario["nome"]); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <input type="hidden" name="id_dia" value="<?php echo htmlspecialchars($id); ?>">
                        <input type="hidden" name="periodo" value="Tarde">
                        <button type="submit" aria-label="Adicionar à tarde">+</button>
                    </form>
                </section>
            </article>
        <?php endwhile; ?>
    </div>
</section>