<?php
$servidor = "localhost";
$usuario = "root";
$banco = "albergue_camas";

$conn = new mysqli($servidor, $usuario, "", $banco);
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$data_inicio = isset($_GET["data_inicio"]) ? $_GET["data_inicio"] : "";
$dias = isset($_GET["dias"]) ? $_GET["dias"] : "";

$sql = "SELECT c.id AS id_cama, c.id_quarto, q.capacidade, q.banheiro, cc.tipo_cama, cc.localizacao, cc.sol, cc.observacoes 
        FROM camas c 
        INNER JOIN quartos q ON c.id_quarto = q.id 
        INNER JOIN caracteristicas_cama cc ON c.id = cc.id_cama";

if ($data_inicio != "" && $dias != "") {
    $inicio_dt = $data_inicio . " 12:00:00";
    $fim_dt = date("Y-m-d", strtotime($data_inicio . " + " . $dias . " days")) . " 12:00:00";

    $sql .= " WHERE c.id NOT IN (
                SELECT id_cama FROM reservas 
                WHERE data_inicio < '$fim_dt' AND data_fim > '$inicio_dt'
              )";
}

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