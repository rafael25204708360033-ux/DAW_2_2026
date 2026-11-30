<?php
$servidor = "localhost";
$usuario = "root";
$banco = "albergue_camas";

$conn = new mysqli($servidor, $usuario, "", $banco);
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$capacidade = $_GET["capacidade"];
$retorno = false;

if ($capacidade == 4 || $capacidade == 12) {
    $banheiro = 1;
} else {
    $banheiro = 0;
}

$sql = "INSERT INTO quartos (capacidade, banheiro) VALUES ($capacidade, $banheiro)";
$result = $conn->query($sql);

if ($result === true) {
    $retorno = true;
}

$conn->close();
echo json_encode($retorno);
?>