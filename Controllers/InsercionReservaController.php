<?php
session_start();
date_default_timezone_set('Europe/Madrid');
header('Content-Type: application/json');

try {
    if (!isset($_SESSION['usuario_id'])) {
        throw new Exception("Debes iniciar sesión para realizar una reserva.");
    }

    $fecha = $_POST['fecha'] ?? null;
    $fechaHoy = date("Y-m-d");

    if ($fecha && $fecha < $fechaHoy) {
        throw new Exception("No puedes seleccionar una fecha pasada (Hoy es $fechaHoy)");
    }

    $usuario_id = $_SESSION['usuario_id'];
    $origen = $_POST['salida'] ?? null; 
    $fecha = $_POST['fecha'] ?? null;
    $continente = $_POST['continente'] ?? null;
    $pais = $_POST['pais'] ?? null;
    $cantidad = $_POST['cantidad'] ?? null;

    if (!$origen || !$fecha || !$pais) {
        throw new Exception("Faltan datos obligatorios.");
    }

    require_once(__DIR__ . '/../Models/InsercionModel1.php');
    $obj = new Datos();

    $sql = "INSERT INTO reservas (usuario_id, origen, fecha, continente, pais, cantidad) VALUES (?, ?, ?, ?, ?, ?)";
    $typeParameters = "issssi"; 

    $resultado = $obj->insertData($sql, $typeParameters, $usuario_id, $origen, $fecha, $continente, $pais, $cantidad);

    echo json_encode($resultado);

} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>