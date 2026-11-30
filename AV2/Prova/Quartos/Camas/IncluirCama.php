<?php
$servidor = "localhost";
$usuario = "root";
$banco = "albergue_camas";

$conn = new mysqli($servidor, $usuario, "", $banco);
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$id_quarto = $_GET["id_quarto"];
$beliche = $_GET["beliche"];
$exposicao_sol = $_GET["exposicao_sol"];
$retorno = false;

$sqlCount = "SELECT COUNT(*) AS qtd FROM camas WHERE id_quarto = $id_quarto";
$resCount = $conn->query($sqlCount);
$rowCount = $resCount->fetch_assoc();

if ($rowCount["qtd"] < 8) {
    $sqlCama = "INSERT INTO camas (id_quarto) VALUES ($id_quarto)";
    $resCama = $conn->query($sqlCama);

    if ($resCama === true) {
        $id_cama = $conn->insert_id;
        $sqlCarac = "INSERT INTO caracteristicas_cama (id_cama, beliche, exposicao_sol) VALUES ($id_cama, $beliche, $exposicao_sol)";
        $resCarac = $conn->query($sqlCarac);

        if ($resCarac === true) {
            $retorno = true;
        }
    }
}

$conn->close();
echo json_encode($retorno);
?>