<?php
$servidor = "localhost";
$usuario = "root";
$banco = "albergue_camas";

$conn = new mysqli($servidor, $usuario, "", $banco);
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$id = $_GET["id"];
$capacidade = $_GET["capacidade"];
$retorno = false;

if ($capacidade == 4 || $capacidade == 12) {
    $banheiro = 1;
} else {
    $banheiro = 0;
}

$sql = "UPDATE quartos SET capacidade = $capacidade, banheiro = $banheiro WHERE id = $id";
$result = $conn->query($sql);

if ($result === true && $conn->affected_rows > 0) {
    $retorno = true;
}

$conn->close();
echo json_encode($retorno);
?>