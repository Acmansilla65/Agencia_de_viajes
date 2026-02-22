<?php
    require_once(__DIR__ . '/../Db/Con1Db.php');
    class Datos
    {
        public function getData($sql, $typeParameters= "", ...$params)
        {
            $data = [];

            $mysqli = Conex1::con1();

            $statement = $mysqli -> prepare($sql);

            $paramCount = strlen((string) $typeParameters);
            if($paramCount > 0){
                if(count($params) === 1 && $paramCount > 1){
                    $params = array_fill (0, $paramCount, $params[0]);
                }

                $paramsRef = [];
                foreach($params as $key => $value){
                    $paramsRef[$key] = &$params[$key];
                }

                $statement -> bind_param($typeParameters, ...$paramsRef);
            }
            
            $statement -> execute();
            $result = $statement -> get_result();

            if($result && $result -> num_rows >= 1){
                while ($row = $result -> fetch_assoc()){
                    $data[] = $row;
                }
                $result -> free();
            }

            $statement -> close();
            $mysqli -> close();

            return $data;
        }
    }
?>