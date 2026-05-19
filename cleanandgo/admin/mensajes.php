<?php
include("../includes/conectar.php");
include("../includes/auth.php");
verificarAuth('admin');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mensajes de Contacto | Clean and Go</title>
  <link rel="stylesheet" href="../styles.css">
  <style>
    .dashboard-container {
      display: grid;
      grid-template-columns: 250px 1fr;
      min-height: 100vh;
    }
    
    .sidebar {
      background: #004b82;
      color: white;
      padding: 20px;
    }
    
    .sidebar h2 {
      margin-bottom: 30px;
      text-align: center;
    }
    
    .sidebar ul {
      list-style: none;
      padding: 0;
    }
    
    .sidebar li {
      margin-bottom: 10px;
    }
    
    .sidebar a {
      color: white;
      text-decoration: none;
      display: block;
      padding: 10px;
      border-radius: 5px;
    }
    
    .sidebar a:hover, .sidebar a.active {
      background: #0077cc;
    }
    
    .main-content {
      padding: 20px;
      background: #f8fbff;
    }
    
    .mensaje-item {
      background: white;
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 20px;
      margin-bottom: 15px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    .mensaje-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 10px;
      padding-bottom: 10px;
      border-bottom: 1px solid #eee;
    }
    
    .mensaje-info {
      color: #666;
      font-size: 0.9rem;
    }
    
    .btn-small {
      padding: 8px 12px;
      font-size: 0.8rem;
      text-decoration: none;
      border-radius: 4px;
      display: inline-block;
      cursor: pointer;
      border: none;
      margin: 2px;
      transition: all 0.3s ease;
    }
    
    .btn-small:hover {
      transform: translateY(-1px);
      box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }
    
    .user-info {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 20px;
      text-align: center;
      box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    }

    .acciones-mensaje {
      margin-top: 15px;
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }
    
    .sin-mensajes {
      text-align: center;
      padding: 40px;
      color: #666;
      background: white;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    .contador-mensajes {
      background: #0077cc;
      color: white;
      padding: 3px 8px;
      border-radius: 12px;
      font-size: 0.8rem;
      margin-left: 5px;
    }
    
    
    /* Modal para Gmail */
    .modal-gmail {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.5);
      z-index: 1000;
      align-items: center;
      justify-content: center;
    }
    
    .modal-content {
      background: white;
      padding: 25px;
      border-radius: 10px;
      width: 90%;
      max-width: 500px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.3);
    }
    
    .modal-buttons {
      display: flex;
      gap: 10px;
      margin-top: 20px;
      justify-content: flex-end;
    }
  </style>
</head>
<body>
  <div class="dashboard-container">
    <div class="sidebar">
      <h2>Panel Admin</h2>
            <div class="user-info">
        <strong><?php echo $_SESSION['usuario_nombre']; ?></strong><br>
        <small><?php echo $_SESSION['usuario_email']; ?></small>
      </div>

      <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="pedidos.php">Gestión de Pedidos</a></li>
        <li><a href="recolecciones.php">Recolecciones</a></li>
        <li><a href="usuarios.php">Gestión de Usuarios</a></li>
        <li><a href="mensajes.php" class="active">
         Mensajes de Contacto 
          <?php
            $total_mensajes = $conexion->query("SELECT COUNT(*) as total FROM contactos");
            if ($total_mensajes && $total_mensajes->num_rows > 0) {
                $total = $total_mensajes->fetch_assoc()['total'];
                if ($total > 0) {
                    echo '<span class="contador-mensajes">' . $total . '</span>';
                }
            }
          ?>
        </a></li>
        <li><a href="../includes/logout.php">Cerrar Sesión</a></li>
      </ul>
    </div>
    
    <div class="main-content">
      <h1>📨 Mensajes de Contacto</h1>
      <p>Gestiona los mensajes enviados por los clientes desde el formulario de contacto.</p>
      
      <?php
      // Verificar qué columnas existen en la tabla
      $column_check = $conexion->query("SHOW COLUMNS FROM contactos");
      $columnas = [];
      while ($columna = $column_check->fetch_assoc()) {
          $columnas[] = $columna['Field'];
      }
      
      // Construir la consulta según las columnas disponibles
      $orden = in_array('fecha_creacion', $columnas) ? 'fecha_creacion' : 'id';
      $campos = in_array('telefono', $columnas) ? '*' : 'id, nombre, correo, mensaje';
      
      $result = $conexion->query("SELECT $campos FROM contactos ORDER BY $orden DESC");
      
      if ($result && $result->num_rows > 0) {
          while ($mensaje = $result->fetch_assoc()) {
              $fecha = isset($mensaje['fecha_creacion']) ? $mensaje['fecha_creacion'] : 'Fecha no disponible';
              $telefono = isset($mensaje['telefono']) ? $mensaje['telefono'] : '';
              
              echo "<div class='mensaje-item'>
                      <div class='mensaje-header'>
                        <div>
                          <strong style='font-size: 1.1rem;'>" . htmlspecialchars($mensaje['nombre']) . "</strong>
                          <div class='mensaje-info'>
                            📧 " . htmlspecialchars($mensaje['correo']) . "
                            " . ($telefono ? " | 📞 " . htmlspecialchars($telefono) : "") . "
                          </div>
                        </div>
                        <div class='mensaje-info'>
                          📅 " . $fecha . "
                        </div>
                      </div>
                      
                      <div style='margin: 15px 0; padding: 15px; background: #f8f9fa; border-radius: 5px;'>
                        <strong>💬 Mensaje:</strong>
                        <p style='margin: 10px 0 0 0; line-height: 1.5;'>" . nl2br(htmlspecialchars($mensaje['mensaje'])) . "</p>
                      </div>
                      
                      <div class='acciones-mensaje'>
                        <button onclick='abrirModalGmail(\"" . htmlspecialchars($mensaje['correo']) . "\", \"" . htmlspecialchars($mensaje['nombre']) . "\")' 
                                class='btn-small' style='background: #0077cc; color: white;'>
                          📧 Responder (Gmail)
                        </button>
                        <a href='mailto:" . htmlspecialchars($mensaje['correo']) . "?subject=Respuesta%20Clean%20and%20Go&body=Hola%20" . urlencode($mensaje['nombre']) . "%2C%0A%0AGracias%20por%20contactarnos.%20' 
                           class='btn-small' style='background: #28a745; color: white;'>
                          📧 Email Básico
                        </a>
                        " . ($telefono ? "
                        <a href='https://wa.me/52" . preg_replace('/[^0-9]/', '', $telefono) . "?text=Hola%20" . urlencode($mensaje['nombre']) . "%2C%20gracias%20por%20contactar%20a%20Clean%20and%20Go.' 
                           target='_blank' class='btn-small' style='background: #25D366; color: white;'>
                          💬 WhatsApp
                        </a>
                        <a href='tel:" . htmlspecialchars($telefono) . "' class='btn-small' style='background: #fd7e14; color: white;'>
                          📞 Llamar
                        </a>
                        " : "") . "
                        <button onclick='eliminarMensaje(" . $mensaje['id'] . ")' class='btn-small' style='background: #dc3545; color: white;'>
                          🗑️ Eliminar
                        </button>
                      </div>
                    </div>";
          }
      } else {
          echo "<div class='sin-mensajes'>
                  <h3>📭 No hay mensajes de contacto</h3>
                  <p>Los mensajes enviados desde el formulario de contacto aparecerán aquí.</p>
                  <p>Puedes probar enviando un mensaje desde la página de contacto pública.</p>
                </div>";
      }
      
      $conexion->close();
      ?>
    </div>
  </div>

  <!-- Modal para Gmail -->
  <div id="modalGmail" class="modal-gmail">
    <div class="modal-content">
      <h3>📧 Abrir en Gmail</h3>
      <p id="modalText">¿Quieres abrir Gmail para responder a este mensaje?</p>
      <div class="modal-buttons">
        <button onclick="cerrarModal()" class="btn-small" style="background: #6c757d; color: white;">
          Cancelar
        </button>
        <button onclick="abrirGmail()" class="btn-small" style="background: #0077cc; color: white;">
          Abrir Gmail
        </button>
        <button onclick="copiarEmail()" class="btn-small" style="background: #28a745; color: white;">
          Copiar Email
        </button>
      </div>
    </div>
  </div>

  <script>
    let emailActual = '';
    let nombreActual = '';
    
    function abrirModalGmail(email, nombre) {
      emailActual = email;
      nombreActual = nombre;
      document.getElementById('modalText').innerHTML = 
        `¿Quieres abrir Gmail para responder a <strong>${nombre}</strong> (${email})?`;
      document.getElementById('modalGmail').style.display = 'flex';
    }
    
    function cerrarModal() {
      document.getElementById('modalGmail').style.display = 'none';
    }
    
    function abrirGmail() {
      const asunto = 'Respuesta - Clean and Go';
      const cuerpo = `Hola ${nombreActual},\n\nGracias por contactarnos. En relación a tu mensaje:\n\n[Escribe tu respuesta aquí]\n\nSaludos cordiales,\nClean and Go Team`;
      
      const gmailUrl = `https://mail.google.com/mail/?view=cm&fs=1&to=${encodeURIComponent(emailActual)}&su=${encodeURIComponent(asunto)}&body=${encodeURIComponent(cuerpo)}`;
      window.open(gmailUrl, '_blank');
      cerrarModal();
    }
    
    function copiarEmail() {
      navigator.clipboard.writeText(emailActual).then(() => {
        alert('✅ Email copiado al portapapeles: ' + emailActual);
        cerrarModal();
      }).catch(() => {
        alert('❌ Error al copiar el email');
      });
    }
    
    function eliminarMensaje(idMensaje) {
      if (confirm('¿Estás seguro de que quieres eliminar este mensaje?')) {
        window.location.href = 'eliminar_mensaje.php?id=' + idMensaje;
      }
    }
    
    // Cerrar modal al hacer clic fuera
    window.onclick = function(event) {
      const modal = document.getElementById('modalGmail');
      if (event.target === modal) {
        cerrarModal();
      }
    }
  </script>

  <script>
// --- ANIMACIÓN SUAVE AL CARGAR LAS SECCIONES ---
document.addEventListener("DOMContentLoaded", () => {
    document.body.style.opacity = "0";
    requestAnimationFrame(() => {
        document.body.style.transition = "opacity 0.6s ease";
        document.body.style.opacity = "1";
    });
});

// --- ANIMACIÓN SUAVE PARA LAS TARJETAS (fade + up) ---
document.querySelectorAll('.mensaje-item, .card, .table-container, .dashboard-box')
    .forEach((el, i) => {
        el.style.opacity = "0";
        el.style.transform = "translateY(10px)";
        el.style.transition = "0.4s ease";
        setTimeout(() => {
            el.style.opacity = "1";
            el.style.transform = "translateY(0)";
        }, 100 + i * 80);
    });

// --- EFECTO HOVER SUAVE A LOS BOTONES ---
document.querySelectorAll("button, .btn-small, a.button").forEach(btn => {
    btn.style.transition = "0.25s";
    btn.addEventListener("mouseover", () => {
        btn.style.transform = "scale(1.06)";
    });
    btn.addEventListener("mouseout", () => {
        btn.style.transform = "scale(1)";
    });
});

// --- SOMBRA ANIMADA EN EL SIDEBAR ---
const sidebar = document.querySelector(".sidebar");
if (sidebar) {
    sidebar.style.transition = "box-shadow 0.4s ease";
    sidebar.addEventListener("mouseover", () => {
        sidebar.style.boxShadow = "0 0 20px rgba(0, 0, 0, 0.25)";
    });
    sidebar.addEventListener("mouseout", () => {
        sidebar.style.boxShadow = "0 0 10px rgba(0, 0, 0, 0.15)";
    });
}

// --- RESALTAR LINK ACTIVO AUTOMÁTICAMENTE ---
document.querySelectorAll(".sidebar a").forEach(link => {
    if (link.href === window.location.href) {
        link.classList.add("active");
    }
});
</script>

</body>
</html>