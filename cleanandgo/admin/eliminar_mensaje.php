<?php
include("../includes/conectar.php");
include("../includes/auth.php");
verificarAuth('admin');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM contactos WHERE id = $id";
    
    if ($conexion->query($sql) === TRUE) {
        header("Location: mensajes.php?eliminado=1");
    } else {
        header("Location: mensajes.php?error=1");
    }
} else {
    header("Location: mensajes.php");
}
?>