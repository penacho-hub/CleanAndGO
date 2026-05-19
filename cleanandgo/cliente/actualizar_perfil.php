<?php
include("../includes/conectar.php");
include("../includes/auth.php");
verificarAuth('cliente');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_id = $_SESSION['usuario_id'];
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $email = $conexion->real_escape_string($_POST['email']);
    $telefono = $conexion->real_escape_string($_POST['telefono']);
    $direccion = $conexion->real_escape_string($_POST['direccion']);
    
    // Verificar si el email ya existe en otro usuario
    $check_email = $conexion->query("SELECT id FROM usuarios WHERE email = '$email' AND id != $usuario_id");
    
    if ($check_email->num_rows > 0) {
        echo "<script>alert('Este correo electrónico ya está registrado por otro usuario.'); window.history.back();</script>";
    } else {
        $sql = "UPDATE usuarios SET nombre = '$nombre', email = '$email', telefono = '$telefono', direccion = '$direccion' WHERE id = $usuario_id";
        
        if ($conexion->query($sql) === TRUE) {
            // Actualizar datos de sesión
            $_SESSION['usuario_nombre'] = $nombre;
            $_SESSION['usuario_email'] = $email;
            
            echo "<script>alert('Perfil actualizado correctamente'); window.location.href='dashboard.php';</script>";
        } else {
            echo "Error: " . $sql . "<br>" . $conexion->error;
        }
    }
    
    $conexion->close();
}
?>