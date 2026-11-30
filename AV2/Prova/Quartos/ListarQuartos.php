<?php
$servidor = "localhost";
$usuario = "root";
$banco = "albergue_camas";

$conn = new mysqli($servidor, $usuario, "", $banco);
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$sql = "SELECT q.id, q.capacidade, q.banheiro, COUNT(c.id) AS total_camas FROM quartos q LEFT JOIN camas c ON q.id = c.id_quarto GROUP BY q.id, q.capacidade, q.banheiro";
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