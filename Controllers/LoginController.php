<?php
    session_start();
    header('Content-Type: application/json');

    try {
        $nombre = $_POST['nombreLogin'] ?? null;
        $pass = $_POST['passLogin'] ?? null;

        if (!$nombre || !$pass) {
            throw new Exception("Rellena todos los campos.");
        }

        require_once(__DIR__ . '/../Models/ConsultaModel1.php');
        $obj = new Datos();

        $sql = "SELECT id, nombre, contraseña FROM usuarios WHERE nombre = ?";
        $typeParameters = "s"; 

        $resultado = $obj->getData($sql, $typeParameters, $nombre);

        if (!empty($resultado)) {
            $user = $resultado[0]; 

            if (password_verify($pass, $user['contraseña'])) {
                $_SESSION['usuario_id'] = $user['id'];
                $_SESSION['usuario_nombre'] = $user['nombre'];
                
                echo json_encode(["status" => "success"]);
            } else {
                throw new Exception("Contraseña incorrecta.");
            }
        } else {
            throw new Exception("El usuario no existe.");
        }

    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
?>