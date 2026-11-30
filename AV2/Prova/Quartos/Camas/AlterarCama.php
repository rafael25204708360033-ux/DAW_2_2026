<?php
$servidor = "localhost";
$usuario = "root";
$banco = "albergue_camas";

$conn = new mysqli($servidor, $usuario, "", $banco);
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$id_cama = $_GET["id_cama"];
$id_quarto = $_GET["id_quarto"];
$beliche = $_GET["beliche"];
$exposicao_sol = $_GET["exposicao_sol"];
$retorno = false;

$sqlCama = "UPDATE camas SET id_quarto = $id_quarto WHERE id = $id_cama";
$resCama = $conn->query($sqlCama);

$sqlCarac = "UPDATE caracteristicas_cama SET beliche = $beliche, exposicao_sol = $exposicao_sol WHERE id_cama = $id_cama";
$resCarac = $conn->query($sqlCarac);

if ($resCama === true && $resCarac === true) {
    $retorno = true;
}

$conn->close();
echo json_encode($retorno);
?>