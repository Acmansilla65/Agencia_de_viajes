<?php
session_start();
header('Content-Type: application/json');

try {
    if (!isset($_SESSION['usuario_id'])) {
        throw new Exception("No autorizado");
    }

    require_once(__DIR__ . '/../Models/ConsultaModel1.php');
    $obj = new Datos();

    $id_usuario = $_SESSION['usuario_id'];
    $sql = "SELECT origen, fecha, continente, pais, cantidad FROM reservas WHERE usuario_id = ? ORDER BY fecha ASC";
    
    $vuelos = $obj->getData($sql, "i", $id_usuario);

    echo json_encode(["status" => "success", "data" => $vuelos]);

} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>