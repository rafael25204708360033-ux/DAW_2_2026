<?php
$servidor = "localhost";
$usuario = "root";
$banco = "albergue_camas";

$conn = new mysqli($servidor, $usuario, "", $banco);
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$id = $_GET["id"];
$retorno = false;

$sql = "DELETE FROM quartos WHERE id = $id";
$result = $conn->query($sql);

if ($result === true && $conn->affected_rows > 0) {
    $retorno = true;
}

$conn->close();
echo json_encode($retorno);
?>