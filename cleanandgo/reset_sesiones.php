<?php
// reset_sesiones.php - Colocar en la carpeta raíz
session_start();
session_destroy();
echo "✅ Sesiones limpiadas. <a href='login.html'>Ir al login</a>";
?>