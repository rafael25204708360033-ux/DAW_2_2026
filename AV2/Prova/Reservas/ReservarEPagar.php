<?php
$servidor = "localhost";
$usuario = "root";
$banco = "albergue_camas";

$conn = new mysqli($servidor, $usuario, "", $banco);
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$id_cliente = $_GET["id_cliente"];
$tipo_reserva = $_GET["tipo_reserva"];
$id_alvo = $_GET["id_alvo"];
$data_inicio = $_GET["data_inicio"];
$dias = $_GET["dias"];
$valor_total = $_GET["valor_total"];
$retorno = false;

$inicio_dt = $data_inicio . " 12:00:00";
$fim_dt = date("Y-m-d", strtotime($data_inicio . " + " . $dias . " days")) . " 12:00:00";

$array_camas = array();

if ($tipo_reserva == "quarto") {
    $sqlCamasQuarto = "SELECT id FROM camas WHERE id_quarto = $id_alvo";
    $resCQ = $conn->query($sqlCamasQuarto);
    while ($rowCQ = $resCQ->fetch_assoc()) {
        $array_camas[] = $rowCQ["id"];
    }
} else {
    $array_camas = explode(",", $id_alvo);
}

$ids_reservas_criadas = array();

for ($i = 0; $i < count($array_camas); $i++) {
    $id_cama = $array_camas[$i];
    $sqlRes = "INSERT INTO reservas (id_cliente, id_cama, data_inicio, data_fim) VALUES ($id_cliente, $id_cama, '$inicio_dt', '$fim_dt')";
    $res = $conn->query($sqlRes);

    if ($res === true) {
        $ids_reservas_criadas[] = $conn->insert_id;
    }
}

if (count($ids_reservas_criadas) > 0) {
    $texto_reservas = implode(",", $ids_reservas_criadas);
    $sqlPag = "INSERT INTO pagamentos (id_cliente, ids_reservas, valor_total, forma_pagamento) VALUES ($id_cliente, '$texto_reservas', $valor_total, 'Cartao de Credito')";
    $resPag = $conn->query($sqlPag);

    if ($resPag === true) {
        $retorno = true;
    }
}

$conn->close();
echo json_encode($retorno);
?>