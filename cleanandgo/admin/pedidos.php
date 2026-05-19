<?php
include("../includes/conectar.php");
include("../includes/auth.php");
verificarAuth('admin');

// Asignar empleado a pedido
if (isset($_POST['asignar_empleado_pedido'])) {
    $pedido_id = $_POST['pedido_id'];
    $empleado_id = $_POST['empleado_id'];
    
    // Verificar y crear columna si no existe
    $check_column = $conexion->query("SHOW COLUMNS FROM pedidos LIKE 'id_empleado_asignado'");
    if ($check_column->num_rows == 0) {
        $conexion->query("ALTER TABLE pedidos ADD COLUMN id_empleado_asignado INT NULL");
    }
    
    $sql = "UPDATE pedidos SET id_empleado_asignado = $empleado_id WHERE id = $pedido_id";
    if ($conexion->query($sql) === TRUE) {
        $mensaje = "✅ Empleado asignado correctamente al pedido";
    } else {
        $mensaje = "❌ Error al asignar empleado: " . $conexion->error;
    }
}

// Cambiar estado de pedido
if (isset($_GET['cambiar_estado'])) {
    $pedido_id = $_GET['id'];
    $nuevo_estado = $_GET['estado'];
    
    $sql = "UPDATE pedidos SET estado = '$nuevo_estado' WHERE id = $pedido_id";
    if ($conexion->query($sql) === TRUE) {
        $mensaje = "✅ Estado del pedido actualizado correctamente";
    } else {
        $mensaje = "❌ Error al actualizar el estado: " . $conexion->error;
    }
}

// Eliminar pedido
if (isset($_GET['eliminar_pedido'])) {
    $pedido_id = $_GET['id'];
    
    $sql = "DELETE FROM pedidos WHERE id = $pedido_id";
    if ($conexion->query($sql) === TRUE) {
        $mensaje = "🗑️ Pedido eliminado correctamente";
    } else {
        $mensaje = "❌ Error al eliminar pedido: " . $conexion->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión de Pedidos | Clean and Go</title>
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
    .estado-recolectado { background-color: #d1ecf1; color: #0c5460; padding: 5px 10px; border-radius: 20px; font-weight: bold; }
    .estado-en_proceso { background-color: #cce5ff; color: #004085; padding: 5px 10px; border-radius: 20px; font-weight: bold; }
    .estado-listo { background-color: #d4edda; color: #155724; padding: 5px 10px; border-radius: 20px; font-weight: bold; }
    .estado-entregado { background-color: #e2e3e5; color: #383d41; padding: 5px 10px; border-radius: 20px; font-weight: bold; }
    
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
        <li><a href="pedidos.php" class="active">Gestión de Pedidos</a></li>
        <li><a href="recolecciones.php">Recolecciones</a></li>
        <li><a href="usuarios.php">Gestión de Usuarios</a></li>
        <li><a href="mensajes.php">Mensajes de Contacto</a></li>
        <li><a href="../includes/logout.php">Cerrar Sesión</a></li>
      </ul>
    </div>
    
    <div class="main-content">
      <h1>🎯 Gestión de Pedidos</h1>
      
      <?php if (isset($mensaje)): ?>
        <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #155724;">
          <?php echo $mensaje; ?>
        </div>
      <?php endif; ?>
      
      <div class="filtros">
        <h3>🔍 Filtrar por estado:</h3>
        <a href="pedidos.php" class="btn btn-small">Todos</a>
        <a href="pedidos.php?estado=pendiente" class="btn btn-small estado-pendiente">⏳ Pendientes</a>
        <a href="pedidos.php?estado=recolectado" class="btn btn-small estado-recolectado">📦 Recolectados</a>
        <a href="pedidos.php?estado=en_proceso" class="btn btn-small estado-en_proceso">⚙️ En Proceso</a>
        <a href="pedidos.php?estado=listo" class="btn btn-small estado-listo">✅ Listos</a>
        <a href="pedidos.php?estado=entregado" class="btn btn-small estado-entregado">🚚 Entregados</a>
      </div>
      
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Teléfono</th>
            <th>Servicio</th>
            <th>Fecha Recolección</th>
            <th>Empleado Asignado</th>
            <th>Estado</th>
            <th>Fecha Pedido</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $where = "";
          if (isset($_GET['estado'])) {
              $estado = $conexion->real_escape_string($_GET['estado']);
              $where = "WHERE estado = '$estado'";
          }
          
          // Verificar si la columna existe
          $check_column = $conexion->query("SHOW COLUMNS FROM pedidos LIKE 'id_empleado_asignado'");
          $tiene_columna_empleado = ($check_column->num_rows > 0);
          
          if ($tiene_columna_empleado) {
              $result = $conexion->query("SELECT p.*, u.nombre as nombre_empleado 
                                        FROM pedidos p 
                                        LEFT JOIN usuarios u ON p.id_empleado_asignado = u.id 
                                        $where ORDER BY p.fecha_pedido DESC");
          } else {
              $result = $conexion->query("SELECT * FROM pedidos $where ORDER BY fecha_pedido DESC");
          }
          
          if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                  $clase_estado = "estado-" . $row['estado'];
                  
                  // Mostrar empleado asignado
                  if ($tiene_columna_empleado && isset($row['nombre_empleado']) && $row['nombre_empleado']) {
                      $empleado_asignado = '<span class="empleado-asignado">👤 ' . $row['nombre_empleado'] . '</span>';
                  } else {
                      $empleado_asignado = '<span class="sin-asignar">❌ Sin asignar</span>';
                  }
                  
                  echo "<tr>
                          <td><strong>#" . $row['id'] . "</strong></td>
                          <td>" . $row['nombre_cliente'] . "</td>
                          <td>" . $row['telefono_cliente'] . "</td>
                          <td><strong>" . ucfirst(str_replace('_', ' ', $row['tipo_servicio'])) . "</strong></td>
                          <td>" . $row['fecha_recoleccion'] . "</td>
                          <td>" . $empleado_asignado . "</td>
                          <td><span class='$clase_estado'>" . ucfirst(str_replace('_', ' ', $row['estado'])) . "</span></td>
                          <td>" . $row['fecha_pedido'] . "</td>
                          <td>
                            <div class='acciones-container'>
                              <button onclick='abrirModalPedido(" . $row['id'] . ")' class='btn-small btn-asignar'>👤 Asignar</button>
                              <a href='pedidos.php?cambiar_estado=1&id=" . $row['id'] . "&estado=recolectado' class='btn-small estado-recolectado'>📦</a>
                              <a href='pedidos.php?cambiar_estado=1&id=" . $row['id'] . "&estado=en_proceso' class='btn-small estado-en_proceso'>⚙️</a>
                              <a href='pedidos.php?cambiar_estado=1&id=" . $row['id'] . "&estado=listo' class='btn-small estado-listo'>✅</a>
                              <a href='pedidos.php?cambiar_estado=1&id=" . $row['id'] . "&estado=entregado' class='btn-small estado-entregado'>🚚</a>
                              <button onclick='eliminarPedido(" . $row['id'] . ")' class='btn-small btn-eliminar'>🗑️</button>
                            </div>
                          </td>
                        </tr>";
              }
          } else {
              echo "<tr><td colspan='9' style='text-align: center; padding: 20px; color: #666;'>No hay pedidos registrados</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Modal para asignar empleado a pedido -->
  <div id="modalAsignarPedido" class="modal">
    <div class="modal-content">
      <h3>👤 Asignar Empleado a Pedido</h3>
      <form method="POST">
        <input type="hidden" name="pedido_id" id="pedido_id">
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
          <button type="button" onclick="cerrarModalPedido()" class="btn" style="background: #6c757d;">Cancelar</button>
          <button type="submit" name="asignar_empleado_pedido" class="btn btn-asignar">Asignar</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function abrirModalPedido(pedidoId) {
      document.getElementById('pedido_id').value = pedidoId;
      document.getElementById('modalAsignarPedido').style.display = 'block';
    }
    
    function cerrarModalPedido() {
      document.getElementById('modalAsignarPedido').style.display = 'none';
    }
    
    function eliminarPedido(pedidoId) {
        if (confirm('⚠️ ¿Estás seguro de que quieres ELIMINAR este pedido?\n\nEsta acción no se puede deshacer.')) {
            window.location.href = 'pedidos.php?eliminar_pedido=1&id=' + pedidoId;
        }
    }
    
    // Cerrar modal al hacer clic fuera
    window.onclick = function(event) {
      var modal = document.getElementById('modalAsignarPedido');
      if (event.target == modal) {
        cerrarModalPedido();
      }
    }
  </script>
</body>
</html>
<?php $conexion->close(); ?>