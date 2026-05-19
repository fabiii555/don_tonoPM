<?php
    $host     = "localhost";
    $user     = "root";
    $password = "";
    $dbname   = "db_dontono";
    $conn = new mysqli($host, $user, $password, $dbname);

    if ($conn->connect_error) {
        die("Error de Conexión: " . $conn->connect_error);
    }

    // Establecer codificación de caracteres
    $conn->set_charset("utf8mb4");
?>
