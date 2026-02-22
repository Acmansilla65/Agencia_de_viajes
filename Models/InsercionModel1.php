<?php
    require_once(__DIR__ . '/../Db/Con1Db.php');

    class Datos{
    public function insertData($sql, $typeParameters, ...$params){
        try {
            $mysqli = Conex1::con1();
            $statement = $mysqli->prepare($sql);
            $statement->bind_param($typeParameters, ...$params);
            $statement->execute();

            if ($statement->errno) {
                throw new Exception($statement->error);
            }

            $result = [
                "status" => "success",
                "insert_id" => $mysqli->insert_id
            ];
        } catch (Exception $e) {
            $result = [
                "status" => "error",
                "message" => "Nombre de Usuario o Correo no disponible"
            ];
        } finally {
            $statement?->close();
            $mysqli?->close();
        }
        return $result;
    }
    }
?>