<?php
// includes/registro.php - QUITAR session_start de aquí  
// session_start(); // ← ELIMINAR ESTA LÍNEA
include("conectar.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $email = $conexion->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $telefono = $conexion->real_escape_string($_POST['telefono']);
    $direccion = $conexion->real_escape_string($_POST['direccion']);
    
    // Verificar si el email ya existe
    $check_email = $conexion->query("SELECT id FROM usuarios WHERE email = '$email'");
    
    if ($check_email->num_rows > 0) {
        echo "<script>alert('Este correo electrónico ya está registrado.'); window.history.back();</script>";
    } else {
        $sql = "INSERT INTO usuarios (nombre, email, password, telefono, direccion, rol) 
                VALUES ('$nombre', '$email', '$password', '$telefono', '$direccion', 'cliente')";
        
        if ($conexion->query($sql) === TRUE) {
            // Iniciar sesión automáticamente después del registro
            $usuario_id = $conexion->insert_id;
            $_SESSION['usuario_id'] = $usuario_id;
            $_SESSION['usuario_nombre'] = $nombre;
            $_SESSION['usuario_email'] = $email;
            $_SESSION['usuario_rol'] = 'cliente';
            
            echo "<script>alert('Registro exitoso. ¡Bienvenido a Clean and Go!'); window.location.href='../cliente/dashboard.php';</script>";
        } else {
            echo "Error: " . $sql . "<br>" . $conexion->error;
        }
    }
    
    $conexion->close();
}
?>