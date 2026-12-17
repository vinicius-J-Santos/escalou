<?php
include_once 'bd.php';
echo "escala";

$sql = "SELECT * FROM dias";
$stmt = $conn->prepare($sql);
$stmt->execute();

$resultado = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php
    while($dia = $resultado->fetch_assoc()):
    ?>
        <div class="dia">
            <h2><?php echo htmlspecialchars($dia["nome"]); ?></h2>
            <h3>Manhã</h3>
            <div>
                <?php
                $id = $dia["id"];
                $sql = "SELECT * FROM funcionarios INNER JOIN escala ON funcionarios.id = escala.id_funcionario WHERE escala.id_usuario = ? AND escala.id_dia = ? AND escala.periodo = 'Manha'";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ss", $_SESSION["id"], $id);
                $stmt->execute();
                $escala = $stmt->get_result();
                while($funcionario = $escala->fetch_assoc()):?>
                    <div>
                        <a href="actions/remover_funcionario.php?id=<?php echo htmlspecialchars($funcionario["id"]); ?>">X</a>
                        <h3><?php echo htmlspecialchars($funcionario["nome"]); ?></h3>
                    </div>
                <?php endwhile; ?>
                <form action="actions/adicionar_funcionario.php" method="post">
                    <select name="funcionario">
                        <option value="" selected disabled>Selecione um funcionário</option>
                        <?php 
                        $sql = "SELECT * FROM funcionarios WHERE id_usuario = ?";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("s", $_SESSION["id"]);
                        $stmt->execute();
                        $funcionarios = $stmt->get_result();
                        while($funcionario = $funcionarios->fetch_assoc()):?>
                            <option value="<?php echo htmlspecialchars($funcionario["id"]); ?>"><?php echo htmlspecialchars($funcionario["nome"]); ?></option>
                        <?php endwhile; ?>
                    </select>
                    <input type="hidden" name="id_dia" value="<?php echo htmlspecialchars($id); ?>"/>
                    <input type="hidden" name="periodo" value="Manha"/>
                    <button type="submit">+</button>
                </form>
            </div>
            <div>
                <h3>Tarde</h3>
                <?php
                $id = $dia["id"];
                $sql = "SELECT * FROM funcionarios INNER JOIN escala ON funcionarios.id = escala.id_funcionario WHERE escala.id_usuario = ? AND escala.id_dia = ? AND escala.periodo = 'Tarde'";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ss", $_SESSION["id"], $id);
                $stmt->execute();
                $escala = $stmt->get_result();
                while($funcionario = $escala->fetch_assoc()):?>
                    <div>
                        <a href="actions/remover_funcionario.php?id=<?php echo htmlspecialchars($funcionario["id"]); ?>">X</a>
                        <h3><?php echo htmlspecialchars($funcionario["nome"]); ?></h3>
                    </div>
                <?php endwhile; ?>
                <form action="actions/adicionar_funcionario.php" method="post">
                    <select name="funcionario">
                        <option value="" selected disabled>Selecione um funcionário</option>
                        <?php 
                        $sql = "SELECT * FROM funcionarios WHERE id_usuario = ?";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("s", $_SESSION["id"]);
                        $stmt->execute();
                        $funcionarios = $stmt->get_result();
                        while($funcionario = $funcionarios->fetch_assoc()):?>
                            <option value="<?php echo htmlspecialchars($funcionario["id"]); ?>"><?php echo htmlspecialchars($funcionario["nome"]); ?></option>
                        <?php endwhile; ?>
                    </select>
                    <input type="hidden" name="id_dia" value="<?php echo htmlspecialchars($id); ?>"/>
                    <input type="hidden" name="periodo" value="Tarde"/>
                    <button type="submit">+</button>
                </form>
            </div>
        </div>
    <?php endwhile; ?>

</body>
</html>
