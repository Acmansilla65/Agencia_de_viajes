<?php
session_start();
header('Content-Type: application/json');
try{
    if (empty($_POST)) {
        throw new Exception("No se han recibido datos por POST.");
    }

    $nombre = $_POST['nombreUsuario'] ?? null;
    $email = $_POST['emailUsuario'] ?? null;
    $contraseña = $_POST['contraseñaUsuario'] ?? null;


    if (!$nombre || !$email || !$contraseña){
        throw new Exception ("Debes introducir todos los campos.");
    }

    require_once(__DIR__ . '/../Models/InsercionModel1.php');
    $obj1 = new Datos();

    $passwordHash = password_hash($contraseña, PASSWORD_DEFAULT);

    $sql1 = "INSERT INTO usuarios (nombre, email, contraseña) VALUES (?, ?, ?)";
    $typeParameters = "sss";

    $data1 = $obj1 -> insertData($sql1, $typeParameters, $nombre, $email, $passwordHash);

    if ($data1['status'] === "success") {
        $_SESSION['usuario_nombre'] = $nombre;
        $_SESSION['usuario_id'] = $data1['insert_id'];
    }

    echo json_encode($data1);

}catch (Exception $e){
    echo json_encode(["status" => "error", "message" => "Nombre de Usuario ya disponible"]);
}
?>