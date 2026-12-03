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

$sqlBusca = "SELECT data_inicio FROM reservas WHERE id = $id";
$resBusca = $conn->query($sqlBusca);

if ($resBusca->num_rows > 0) {
    $row = $resBusca->fetch_assoc();
    $hoje = strtotime(date("Y-m-d"));
    $inicio = strtotime(date("Y-m-d", strtotime($row["data_inicio"])));
    $dias_antecedencia = ($inicio - $hoje) / 86400;

    if ($dias_antecedencia >= 3) {
        $sql = "DELETE FROM reservas WHERE id = $id";
        $result = $conn->query($sql);

        if ($result === true && $conn->affected_rows > 0) {
            $retorno = true;
        }
    }
}

$conn->close();
echo json_encode($retorno);
?>