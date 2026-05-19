<?php 
session_start(); 
include("conexion.php"); 

if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    // Datos del formulario
    $correo   = $_POST['correo']; 
    $password = $_POST['password']; 

    // Consultar usuario por correo
    $sql  = "SELECT * FROM usuarios WHERE correo = ?"; 
    $stmt = $conn->prepare($sql); 
    $stmt->bind_param("s", $correo); 
    $stmt->execute(); 
    $resultado = $stmt->get_result(); 

    if ($usuario = $resultado->fetch_assoc()) { 
        // Verificar contraseña
        if (password_verify($password, $usuario['password'])) { 
            // Crear sesión
            $_SESSION['usuario_id'] = $usuario['usuarioID']; 
            $_SESSION['nombre']     = $usuario['nombre']; 
            $_SESSION['rol']        = $usuario['rol']; 

            // Redirecciones según rol
            if ($usuario['rol'] == 'admin') { 
                header("Location: ../admin/dashboard.php"); 
            } else { 
                header("Location: ../index.php"); 
            } 
            exit(); 
        } else { 
            echo "Contraseña incorrecta"; 
        } 
    } else { 
        echo "Usuario no encontrado"; 
    } 
} 
?>
