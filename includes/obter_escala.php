<?php
// Este arquivo apenas consulta os dados. As páginas de escala e exportação
// incluem este arquivo para reutilizar a mesma consulta.

include_once __DIR__ . "/../bd.php";

$id_usuario = $_SESSION["id"];

// Dias da semana
$sql = "SELECT id, nome FROM dias ORDER BY id";
$stmt = $conn->prepare($sql);
$stmt->execute();
$resultado = $stmt->get_result();

$dias = [];
while ($dia = $resultado->fetch_assoc()) {
    $dias[] = $dia;
}

// Funcionários cadastrados pelo usuário
$sql = "SELECT id, nome FROM funcionarios WHERE id_usuario = ? ORDER BY nome";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();

$funcionarios = [];
while ($funcionario = $resultado->fetch_assoc()) {
    $funcionarios[] = $funcionario;
}

// Funcionários escalados. Importante: trazemos escala.id,
// pois é esse ID que remover_funcionario.php usa para excluir o registro.
$sql = "SELECT
            escala.id AS id_escala,
            funcionarios.id AS id_funcionario,
            funcionarios.nome,
            escala.id_dia,
            escala.periodo
        FROM escala
        INNER JOIN funcionarios
            ON funcionarios.id = escala.id_funcionario
        WHERE escala.id_usuario = ?
        ORDER BY escala.id_dia, escala.periodo, funcionarios.nome";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();

$escala_por_dia = [];

while ($linha = $resultado->fetch_assoc()) {
    $id_dia = $linha["id_dia"];
    $periodo = strtolower($linha["periodo"]);

    $escala_por_dia[$id_dia][$periodo][] = $linha;
}
