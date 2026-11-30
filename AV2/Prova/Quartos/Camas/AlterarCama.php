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
$tipo_cama = $_GET["tipo_cama"];
$localizacao = $_GET["localizacao"];
$sol = $_GET["sol"];
$observacoes = $_GET["observacoes"];
$retorno = false;

$sqlCama = "UPDATE camas SET id_quarto = $id_quarto WHERE id = $id_cama";
$resCama = $conn->query($sqlCama);

$sqlCarac = "UPDATE caracteristicas_cama SET tipo_cama = '$tipo_cama', localizacao = '$localizacao', sol = '$sol', observacoes = '$observacoes' WHERE id_cama = $id_cama";
$resCarac = $conn->query($sqlCarac);

if ($resCama === true && $resCarac === true) {
    $retorno = true;
}

$conn->close();
echo json_encode($retorno);
?>  