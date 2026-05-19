<?php
include("../includes/conectar.php");
include("../includes/auth.php");
verificarAuth('empleado');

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
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pedidos Asignados | Clean and Go</title>
  <link rel="stylesheet" href="../styles.css">
  <style>
    .dashboard-container {
      display: grid;
      grid-template-columns: 250px 1fr;
      min-height: 100vh;
    }
    
    .sidebar {
      background: #0077cc;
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
      background: #005b99;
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

    .user-info {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 20px;
      text-align: center;
      box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    }
    
    .estado-pendiente { background-color: #fff3cd; color: #856404; padding: 5px 10px; border-radius: 20px; font-weight: bold; }
    .estado-recolectado { background-color: #d1ecf1; color: #0c5460; padding: 5px 10px; border-radius: 20px; font-weight: bold; }
    .estado-en_proceso { background-color: #cce5ff; color: #004085; padding: 5px 10px; border-radius: 20px; font-weight: bold; }
    .estado-listo { background-color: #d4edda; color: #155724; padding: 5px 10px; border-radius: 20px; font-weight: bold; }
    .estado-entregado { background-color: #e2e3e5; color: #383d41; padding: 5px 10px; border-radius: 20px; font-weight: bold; }
    
    
    .seccion {
      margin-bottom: 40px;
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .acciones-container {
      display: flex;
      flex-wrap: wrap;
      gap: 5px;
    }
    
    .leyenda-iconos {
      background: #f8f9fa;
      padding: 15px;
      border-radius: 8px;
      margin: 15px 0;
      border-left: 4px solid #0077cc;
    }
    
    .icono-item {
      display: inline-flex;
      align-items: center;
      margin-right: 20px;
      margin-bottom: 8px;
    }
    
    .icono {
      font-size: 1.2rem;
      margin-right: 8px;
    }
  </style>
</head>
<body>
  <div class="dashboard-container">
    <div class="sidebar">
      <h2>Panel Empleado</h2>
      <div class="user-info">
        <strong><?php echo $_SESSION['usuario_nombre']; ?></strong><br>
        <small><?php echo $_SESSION['usuario_email']; ?></small>
      </div>

      <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="pedidos.php" class="active">Pedidos Asignados</a></li>
        <li><a href="recolecciones.php">Recolecciones</a></li>
        <li><a href="../includes/logout.php">Cerrar Sesión</a></li>
      </ul>
    </div>
    
    <div class="main-content">
      <h1>🎯 Pedidos Asignados</h1>
      
      <?php if (isset($mensaje)): ?>
        <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #155724;">
          <?php echo $mensaje; ?>
        </div>
      <?php endif; ?>
      
      <!-- Leyenda de Iconos -->
      <div class="leyenda-iconos">
        <h3>📋 Leyenda de Estados:</h3>
        <div class="icono-item"><span class="icono">📦</span> Recolectado</div>
        <div class="icono-item"><span class="icono">⚙️</span> En Proceso</div>
        <div class="icono-item"><span class="icono">✅</span> Listo</div>
        <div class="icono-item"><span class="icono">🚚</span> Entregado</div>
        <div class="icono-item"><span class="icono">⏳</span> Pendiente</div>
      </div>
      
      <!-- Sección: Mis Pedidos Asignados -->
      <div class="seccion">
        <h2>👤 Mis Pedidos Asignados</h2>
        <p>Pedidos que te han sido asignados específicamente.</p>
        
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Cliente</th>
              <th>Teléfono</th>
              <th>Dirección</th>
              <th>Servicio</th>
              <th>Fecha Recolección</th>
              <th>Estado</th>
              <th>Fecha Pedido</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $empleado_id = $_SESSION['usuario_id'];
            
            // Verificar si la columna existe
            $check_column = $conexion->query("SHOW COLUMNS FROM pedidos LIKE 'id_empleado_asignado'");
            $tiene_columna_empleado = ($check_column->num_rows > 0);
            
            if ($tiene_columna_empleado) {
                $result = $conexion->query("SELECT * FROM pedidos WHERE id_empleado_asignado = $empleado_id ORDER BY fecha_pedido DESC");
            } else {
                // Si no existe la columna, mostrar todos los pedidos
                $result = $conexion->query("SELECT * FROM pedidos ORDER BY fecha_pedido DESC");
            }
            
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $clase_estado = "estado-" . $row['estado'];
                    echo "<tr>
                            <td><strong>#" . $row['id'] . "</strong></td>
                            <td>" . $row['nombre_cliente'] . "</td>
                            <td>" . $row['telefono_cliente'] . "</td>
                            <td>" . $row['direccion_cliente'] . "</td>
                            <td><strong>" . ucfirst(str_replace('_', ' ', $row['tipo_servicio'])) . "</strong></td>
                            <td>" . $row['fecha_recoleccion'] . "</td>
                            <td><span class='$clase_estado'>" . ucfirst(str_replace('_', ' ', $row['estado'])) . "</span></td>
                            <td>" . $row['fecha_pedido'] . "</td>
                            <td>
                              <div class='acciones-container'>
                                <a href='pedidos.php?cambiar_estado=1&id=" . $row['id'] . "&estado=recolectado' class='btn-small estado-recolectado' title='Marcar como Recolectado'>📦</a>
                                <a href='pedidos.php?cambiar_estado=1&id=" . $row['id'] . "&estado=en_proceso' class='btn-small estado-en_proceso' title='Marcar como En Proceso'>⚙️</a>
                                <a href='pedidos.php?cambiar_estado=1&id=" . $row['id'] . "&estado=listo' class='btn-small estado-listo' title='Marcar como Listo'>✅</a>
                                <a href='pedidos.php?cambiar_estado=1&id=" . $row['id'] . "&estado=entregado' class='btn-small estado-entregado' title='Marcar como Entregado'>🚚</a>
                              </div>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='9' style='text-align: center; padding: 20px; color: #666;'>No tienes pedidos asignados</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
      
      <!-- Sección: Todos los Pedidos del Sistema -->
      <div class="seccion">
        <h2>📋 Todos los Pedidos del Sistema</h2>
        <p>Vista general de todos los pedidos para seguimiento.</p>
        
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Cliente</th>
              <th>Teléfono</th>
              <th>Dirección</th>
              <th>Servicio</th>
              <th>Fecha Recolección</th>
              <th>Estado</th>
              <th>Fecha Pedido</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $result_todos = $conexion->query("SELECT * FROM pedidos ORDER BY fecha_pedido DESC");
            if ($result_todos && $result_todos->num_rows > 0) {
                while ($row = $result_todos->fetch_assoc()) {
                    $clase_estado = "estado-" . $row['estado'];
                    echo "<tr>
                            <td>#" . $row['id'] . "</td>
                            <td>" . $row['nombre_cliente'] . "</td>
                            <td>" . $row['telefono_cliente'] . "</td>
                            <td>" . $row['direccion_cliente'] . "</td>
                            <td>" . ucfirst(str_replace('_', ' ', $row['tipo_servicio'])) . "</td>
                            <td>" . $row['fecha_recoleccion'] . "</td>
                            <td><span class='$clase_estado'>" . ucfirst(str_replace('_', ' ', $row['estado'])) . "</span></td>
                            <td>" . $row['fecha_pedido'] . "</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='8' style='text-align: center; padding: 20px; color: #666;'>No hay pedidos registrados</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
<?php $conexion->close(); ?>