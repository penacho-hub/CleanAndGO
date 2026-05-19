<?php
include("../includes/conectar.php");
include("../includes/auth.php");
verificarAuth('admin');

// Asignar empleado a recolección
if (isset($_POST['asignar_empleado'])) {
    $recoleccion_id = $_POST['recoleccion_id'];
    $empleado_id = $_POST['empleado_id'];
    
    $sql = "UPDATE recolecciones SET id_empleado_asignado = $empleado_id, estado = 'asignado' WHERE id = $recoleccion_id";
    if ($conexion->query($sql) === TRUE) {
        $mensaje = "✅ Empleado asignado correctamente";
    } else {
        $mensaje = "❌ Error al asignar empleado: " . $conexion->error;
    }
}

// Cambiar estado de recolección
if (isset($_GET['cambiar_estado'])) {
    $recoleccion_id = $_GET['id'];
    $nuevo_estado = $_GET['estado'];
    
    $sql = "UPDATE recolecciones SET estado = '$nuevo_estado' WHERE id = $recoleccion_id";
    if ($conexion->query($sql) === TRUE) {
        $mensaje = "✅ Estado de recolección actualizado";
    } else {
        $mensaje = "❌ Error al actualizar estado: " . $conexion->error;
    }
}

// Eliminar recolección
if (isset($_GET['eliminar_recoleccion'])) {
    $recoleccion_id = $_GET['id'];
    
    $sql = "DELETE FROM recolecciones WHERE id = $recoleccion_id";
    if ($conexion->query($sql) === TRUE) {
        $mensaje = "🗑️ Recolección eliminada correctamente";
    } else {
        $mensaje = "❌ Error al eliminar recolección: " . $conexion->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión de Recolecciones | Clean and Go</title>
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
    }
    
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      background: white;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    table, th, td {
      border: 1px solid #ddd;
    }
    
    th, td {
      padding: 12px;
      text-align: left;
    }
    
    th {
      background-color: #f8f9fa;
      font-weight: bold;
    }
    
    .btn-small {
      padding: 8px 12px;
      font-size: 0.8rem;
      margin: 2px;
      text-decoration: none;
      border-radius: 5px;
      display: inline-block;
      cursor: pointer;
      border: none;
      transition: all 0.3s ease;
      font-weight: bold;
    }
    
    .btn-asignar {
      background: #28a745;
      color: white;
    }
    
    .btn-asignar:hover {
      background: #218838;
      transform: translateY(-2px);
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
    
    .btn-eliminar {
      background: #dc3545;
      color: white;
    }
    
    .btn-eliminar:hover {
      background: #c82333;
      transform: translateY(-2px);
    }
    
    .estado-pendiente { background-color: #fff3cd; color: #856404; padding: 5px 10px; border-radius: 20px; font-weight: bold; }
    .estado-asignado { background-color: #cce5ff; color: #004085; padding: 5px 10px; border-radius: 20px; font-weight: bold; }
    .estado-completado { background-color: #d4edda; color: #155724; padding: 5px 10px; border-radius: 20px; font-weight: bold; }
    
    .filtros {
      margin-bottom: 20px;
      padding: 20px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    
    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.5);
    }
    
    .modal-content {
      background-color: white;
      margin: 15% auto;
      padding: 25px;
      border-radius: 10px;
      width: 350px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.2);
    }
    
    .acciones-container {
      display: flex;
      flex-wrap: wrap;
      gap: 5px;
    }
    
    .empleado-asignado {
      background: #d4edda;
      color: #155724;
      padding: 5px 10px;
      border-radius: 15px;
      font-weight: bold;
      font-size: 0.8rem;
    }
    
    .sin-asignar {
      background: #f8d7da;
      color: #721c24;
      padding: 5px 10px;
      border-radius: 15px;
      font-weight: bold;
      font-size: 0.8rem;
    }
    
    .instrucciones {
      max-width: 200px;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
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
        <li><a href="recolecciones.php" class="active">Recolecciones</a></li>
        <li><a href="usuarios.php">Gestión de Usuarios</a></li>
        <li><a href="mensajes.php">Mensajes de Contacto</a></li>
        <li><a href="../includes/logout.php">Cerrar Sesión</a></li>
      </ul>
    </div>
    
    <div class="main-content">
      <h1>🚚 Gestión de Recolecciones</h1>
      
      <?php if (isset($mensaje)): ?>
        <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #155724;">
          <?php echo $mensaje; ?>
        </div>
      <?php endif; ?>
      
      <div class="filtros">
        <h3>🔍 Filtrar por estado:</h3>
        <a href="recolecciones.php" class="btn btn-small">Todos</a>
        <a href="recolecciones.php?estado=pendiente" class="btn btn-small estado-pendiente">⏳ Pendientes</a>
        <a href="recolecciones.php?estado=asignado" class="btn btn-small estado-asignado">👤 Asignados</a>
        <a href="recolecciones.php?estado=completado" class="btn btn-small estado-completado">✅ Completados</a>
      </div>
      
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Teléfono</th>
            <th>Dirección</th>
            <th>Hora Preferida</th>
            <th>Instrucciones</th>
            <th>Empleado Asignado</th>
            <th>Estado</th>
            <th>Fecha Solicitud</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $where = "";
          if (isset($_GET['estado'])) {
              $estado = $conexion->real_escape_string($_GET['estado']);
              $where = "WHERE r.estado = '$estado'";
          }
          
          $result = $conexion->query("SELECT r.*, u.nombre as nombre_empleado 
                                    FROM recolecciones r 
                                    LEFT JOIN usuarios u ON r.id_empleado_asignado = u.id 
                                    $where ORDER BY r.fecha_solicitud DESC");
          
          if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                  $clase_estado = "estado-" . $row['estado'];
                  $empleado_asignado = $row['nombre_empleado'] ? 
                      '<span class="empleado-asignado">👤 ' . $row['nombre_empleado'] . '</span>' : 
                      '<span class="sin-asignar">❌ Sin asignar</span>';
                  
                  echo "<tr>
                          <td><strong>#" . $row['id'] . "</strong></td>
                          <td>" . $row['nombre_cliente'] . "</td>
                          <td>" . $row['telefono_cliente'] . "</td>
                          <td>" . $row['direccion_cliente'] . "</td>
                          <td>" . $row['hora_preferida'] . "</td>
                          <td class='instrucciones' title='" . htmlspecialchars($row['instrucciones']) . "'>" . 
                              ($row['instrucciones'] ? $row['instrucciones'] : 'Ninguna') . "</td>
                          <td>" . $empleado_asignado . "</td>
                          <td><span class='$clase_estado'>" . ucfirst($row['estado']) . "</span></td>
                          <td>" . $row['fecha_solicitud'] . "</td>
                          <td>
                            <div class='acciones-container'>
                              <button onclick='abrirModal(" . $row['id'] . ")' class='btn-small btn-asignar'>👤 Asignar</button>
                              <a href='recolecciones.php?cambiar_estado=1&id=" . $row['id'] . "&estado=completado' class='btn-small estado-completado'>✅</a>
                              <button onclick='eliminarRecoleccion(" . $row['id'] . ")' class='btn-small btn-eliminar'>🗑️</button>
                            </div>
                          </td>
                        </tr>";
              }
          } else {
              echo "<tr><td colspan='10' style='text-align: center; padding: 20px; color: #666;'>No hay recolecciones registradas</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Modal para asignar empleado -->
  <div id="modalAsignar" class="modal">
    <div class="modal-content">
      <h3>👤 Asignar Empleado</h3>
      <form method="POST">
        <input type="hidden" name="recoleccion_id" id="recoleccion_id">
        <label for="empleado_id">Seleccionar Empleado:</label>
        <select name="empleado_id" id="empleado_id" required style="width: 100%; padding: 10px; margin: 10px 0; border: 2px solid #ddd; border-radius: 5px;">
          <option value="">Seleccionar empleado</option>
          <?php
          $empleados = $conexion->query("SELECT id, nombre FROM usuarios WHERE rol = 'empleado'");
          if ($empleados && $empleados->num_rows > 0) {
              while ($empleado = $empleados->fetch_assoc()) {
                  echo "<option value='" . $empleado['id'] . "'>" . $empleado['nombre'] . "</option>";
              }
          } else {
              echo "<option value=''>No hay empleados registrados</option>";
          }
          ?>
        </select>
        <div style="margin-top: 20px; display: flex; gap: 10px; justify-content: flex-end;">
          <button type="button" onclick="cerrarModal()" class="btn" style="background: #6c757d;">Cancelar</button>
          <button type="submit" name="asignar_empleado" class="btn btn-asignar">Asignar</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function abrirModal(recoleccionId) {
      document.getElementById('recoleccion_id').value = recoleccionId;
      document.getElementById('modalAsignar').style.display = 'block';
    }
    
    function cerrarModal() {
      document.getElementById('modalAsignar').style.display = 'none';
    }
    
    function eliminarRecoleccion(recoleccionId) {
        if (confirm('⚠️ ¿Estás seguro de que quieres ELIMINAR esta recolección?\n\nEsta acción no se puede deshacer.')) {
            window.location.href = 'recolecciones.php?eliminar_recoleccion=1&id=' + recoleccionId;
        }
    }
    
    // Cerrar modal al hacer clic fuera
    window.onclick = function(event) {
      var modal = document.getElementById('modalAsignar');
      if (event.target == modal) {
        cerrarModal();
      }
    }
  </script>
</body>
</html>
<?php 
if ($conexion) {
    $conexion->close();
}