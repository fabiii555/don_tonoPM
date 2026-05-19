<?php 
session_start(); 
include("conexion.php"); 

// SOLO ADMIN 
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') { 
    header("Location: ../index.php"); 
    exit(); 
} 

if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    // Datos del formulario
    $nombre      = $_POST['nombre']; 
    $descripcion = $_POST['descripcion']; 
    $precio      = $_POST['precio']; 
    $categoria   = $_POST['categoria']; 
    $stock       = $_POST['stock']; 
    $imagen      = $_FILES['imagen']['name']; 

    // Ruta temporal y carpeta destino
    $ruta_temporal   = $_FILES['imagen']['tmp_name']; 
    $carpeta_destino = "../img/productos/"; 

    // Mover imagen al destino
    move_uploaded_file($ruta_temporal, $carpeta_destino . $imagen); 

    // INSERTAR PRODUCTO
    $sql = "INSERT INTO productos (nombre, descripcion, precio, categoria, stock, imagen) 
            VALUES (?, ?, ?, ?, ?, ?)"; 

    $stmt = $conn->prepare($sql); 
    $stmt->bind_param("ssdsis", $nombre, $descripcion, $precio, $categoria, $stock, $imagen); 

    if ($stmt->execute()) { 
        header("Location: ../admin/ver-productos.php"); 
        exit(); 
    } else { 
        echo "Error al crear producto"; 
    } 
} 
?>