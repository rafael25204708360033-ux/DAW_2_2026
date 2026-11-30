<?php
$servidor = "localhost";
$usuario = "root";
$banco = "albergue_camas";

$conn = new mysqli($servidor, $usuario, "", $banco);
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$sql = "SELECT c.id AS id_cama, c.id_quarto, q.banheiro, cc.beliche, cc.exposicao_sol FROM camas c INNER JOIN quartos q ON c.id_quarto = q.id INNER JOIN caracteristicas_cama cc ON c.id = cc.id_cama";
$result = $conn->query($sql);

$lista = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $lista[] = $row;
    }
}

$conn->close();
echo json_encode($lista);
?>