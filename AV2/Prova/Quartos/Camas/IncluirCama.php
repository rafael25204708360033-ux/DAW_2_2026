<?php
$servidor = "localhost";
$usuario = "root";
$banco = "albergue_camas";

$conn = new mysqli($servidor, $usuario, "", $banco);
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$id_quarto = $_GET["id_quarto"];
$tipo_cama = $_GET["tipo_cama"];
$localizacao = $_GET["localizacao"];
$sol = $_GET["sol"];
$observacoes = $_GET["observacoes"];
$retorno = false;

$sqlQuarto = "SELECT capacidade FROM quartos WHERE id = $id_quarto";
$resQuarto = $conn->query($sqlQuarto);

if ($resQuarto->num_rows > 0) {
    $rowQuarto = $resQuarto->fetch_assoc();
    $capacidadeMax = $rowQuarto["capacidade"];

    $sqlCount = "SELECT COUNT(*) AS qtd FROM camas WHERE id_quarto = $id_quarto";
    $resCount = $conn->query($sqlCount);
    $rowCount = $resCount->fetch_assoc();

    if ($rowCount["qtd"] < $capacidadeMax) {
        $sqlCama = "INSERT INTO camas (id_quarto) VALUES ($id_quarto)";
        $resCama = $conn->query($sqlCama);

        if ($resCama === true) {
            $id_cama = $conn->insert_id;
            $sqlCarac = "INSERT INTO caracteristicas_cama (id_cama, tipo_cama, localizacao, sol, observacoes) VALUES ($id_cama, '$tipo_cama', '$localizacao', '$sol', '$observacoes')";
            $resCarac = $conn->query($sqlCarac);

            if ($resCarac === true) {
                $retorno = true;
            }
        }
    }
}

$conn->close();
echo json_encode($retorno);
?>