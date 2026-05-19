<?php
// includes/auth.php
function verificarAuth($rol_requerido = null) {
    if (!isset($_SESSION['usuario_id'])) {
        header("Location: ../login.html");
        exit();
    }
    
    if ($rol_requerido && $_SESSION['usuario_rol'] != $rol_requerido) {
        header("Location: ../login.html");
        exit();
    }
    
    return true;
}
?>