<?php
$servidor = "localhost";
$usuario = "root";
$banco = "albergue_camas";

$conn = new mysqli($servidor, $usuario, "", $banco);
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$id_cama = $_GET["id_cama"];
$retorno = false;

$sqlCarac = "DELETE FROM caracteristicas_cama WHERE id_cama = $id_cama";
$conn->query($sqlCarac);

$sqlCama = "DELETE FROM camas WHERE id = $id_cama";
$result = $conn->query($sqlCama);

if ($result === true && $conn->affected_rows > 0) {
    $retorno = true;
}

$conn->close();
echo json_encode($retorno);
?>