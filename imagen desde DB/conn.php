<?php
//configuración de la conexión de la base de datos
    $host = "localhost"; //hostname (nombre de servidr)
    $user = "Daniel"; //Database username (nombre de usuario de la base de datos)
    $password = "JoshuaNicolas24$"; //Datsbase password (Contrasena de la base de datos)
    $database = "sistema_bancario"; //Datsbase name (Nombre de la base de datos)

//Crear conexión
    $conn = new mysqli($host, $user, $password, $database);

//verificar conexión
    if ($conn->connect_error){
        die("Connection failed: " . $conn->connect_error);
    }

//Establecer conexión a la base de datos
    $conn->set_charset("utf8mb4"); //Establecer conjunto de caracteres

//echo "Connected successfully to the database. La conexión se ha establecido correctamente.";
?>