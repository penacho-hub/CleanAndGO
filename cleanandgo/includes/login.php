<?php
// includes/login.php - VERSIÓN SIMPLIFICADA
session_start();
include("conectar.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conexion->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    
    // Buscar usuario por email (sin importar el rol)
    $sql = "SELECT * FROM usuarios WHERE email = '$email'";
    $result = $conexion->query($sql);
    
    if ($result && $result->num_rows == 1) {
        $usuario = $result->fetch_assoc();
        
        if (password_verify($password, $usuario['password'])) {
            // SESIÓN INICIADA CORRECTAMENTE
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_email'] = $usuario['email'];
            $_SESSION['usuario_rol'] = $usuario['rol'];
            
            // REDIRIGIR SEGÚN EL ROL DETECTADO AUTOMÁTICAMENTE
            switch ($usuario['rol']) {
                case 'admin':
                    header("Location: ../admin/dashboard.php");
                    exit();
                    
                case 'empleado':
                    header("Location: ../empleado/dashboard.php");
                    exit();
                    
                case 'cliente':
                    header("Location: ../cliente/dashboard.php");
                    exit();
                    
                default:
                    header("Location: ../index.html");
                    exit();
            }
            
        } else {
            echo "<script>
                    alert('Contraseña incorrecta.');
                    window.location.href = '../login.html';
                  </script>";
        }
    } else {
        echo "<script>
                alert('Usuario no encontrado. Verifica tu email.');
                window.location.href = '../login.html';
              </script>";
    }
    
    $conexion->close();
} else {
    header("Location: ../login.html");
    exit();
}
?>