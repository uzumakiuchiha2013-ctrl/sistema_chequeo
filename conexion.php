<?php
    $host= "localhost";
    $user= "root";
    $pass= "";
    $bd= "db_ejemplo";

    $conexion = mysqli_connect($host, $user, $pass, $bd);
    

    if (!$conexion) {
        echo "Error: No se pudo conectar a MySQL.";
        
    }


?>