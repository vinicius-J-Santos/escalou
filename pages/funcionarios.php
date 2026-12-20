<?php
include_once 'bd.php';

$sql = "SELECT * FROM funcionarios WHERE id_usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $_SESSION["id"]);
$stmt->execute();
$resultado = $stmt->get_result();
?>

<section class="page">
    <div class="page-heading">
        <h1>Funcionários</h1>
        <p>Gerencie as pessoas da sua equipe.</p>
    </div>

    <form class="employee-add" action="actions/cadastrarFuncionario.php" method="post">
        <div class="field">
            <label for="nome-funcionario">Adicionar funcionário</label>
            <input type="text" name="nome" id="nome-funcionario"
                   placeholder="Nome do funcionário" required>
        </div>
        <button type="submit" class="primary-button">
            <i data-lucide="user-plus"></i>
            <span>Adicionar</span>
        </button>
    </form>

    <div class="employee-list">
        <?php if ($resultado->num_rows === 0): ?>
            <div class="day-card">
                <p>Ainda não há funcionários cadastrados. Adicione o primeiro acima.</p>
            </div>
        <?php endif; ?>

        <?php while ($funcionario = $resultado->fetch_assoc()): ?>
            <article class="employee-row">
                <div class="employee-name">
                    <span class="employee-avatar"><i data-lucide="user-round"></i></span>
                    <span><?php echo htmlspecialchars($funcionario["nome"]); ?></span>
                </div>

                <a class="delete-link"
                   href="actions/deletar_funcionario.php?id=<?php echo urlencode($funcionario["id"]); ?>"
                   aria-label="Excluir <?php echo htmlspecialchars($funcionario["nome"]); ?>"
                   title="Excluir funcionário">
                    <i data-lucide="trash-2"></i>
                </a>
            </article>
        <?php endwhile; ?>
    </div>
</section>