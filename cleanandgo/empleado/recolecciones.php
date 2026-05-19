<?php
include("../includes/conectar.php");
include("../includes/auth.php");
verificarAuth('empleado');

// Cambiar estado de recolección
if (isset($_GET['cambiar_estado'])) {
    $recoleccion_id = $_GET['id'];
    $nuevo_estado = $_GET['estado'];
    
    $sql = "UPDATE recolecciones SET estado = '$nuevo_estado' WHERE id = $recoleccion_id";
    if ($conexion->query($sql) === TRUE) {
        $mensaje = "✅ Estado actualizado correctamente";
    } else {
        $mensaje = "❌ Error al actualizar estado: " . $conexion->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recolecciones Asignadas | Clean and Go</title>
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
    
    .estado-pendiente { background-color: #fff3cd; color: #856404; padding: 5px 10px; border-radius: 20px; font-weight: bold; }
    .estado-asignado { background-color: #cce5ff; color: #004085; padding: 5px 10px; border-radius: 20px; font-weight: bold; }
    .estado-completado { background-color: #d4edda; color: #155724; padding: 5px 10px; border-radius: 20px; font-weight: bold; }
    
    
    .seccion {
      margin-bottom: 40px;
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
    
    .acciones-container {
      display: flex;
      flex-wrap: wrap;
      gap: 5px;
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
      <h2>Panel Empleado</h2>
      <div class="user-info">
        <strong><?php echo $_SESSION['usuario_nombre']; ?></strong><br>
        <small><?php echo $_SESSION['usuario_email']; ?></small>
      </div>

      <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="pedidos.php">Pedidos Asignados</a></li>
        <li><a href="recolecciones.php" class="active">Recolecciones</a></li>
        <li><a href="../includes/logout.php">Cerrar Sesión</a></li>
      </ul>
    </div>
    
    <div class="main-content">
      <h1>🚚 Recolecciones Asignadas</h1>
      
      <?php if (isset($mensaje)): ?>
        <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #155724;">
          <?php echo $mensaje; ?>
        </div>
      <?php endif; ?>
      
      <!-- Leyenda de Iconos -->
      <div class="leyenda-iconos">
        <h3>📋 Leyenda de Estados:</h3>
        <div class="icono-item"><span class="icono">⏳</span> Pendiente</div>
        <div class="icono-item"><span class="icono">👤</span> Asignado</div>
        <div class="icono-item"><span class="icono">✅</span> Completado</div>
        <div class="icono-item"><span class="icono">➕</span> Asignarme</div>
      </div>
      
      <!-- Sección: Mis Recolecciones Asignadas -->
      <div class="seccion">
        <h2>👤 Mis Recolecciones Asignadas</h2>
        <p>Recolecciones que te han sido asignadas específicamente.</p>
        
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Cliente</th>
              <th>Teléfono</th>
              <th>Dirección</th>
              <th>Hora Preferida</th>
              <th>Instrucciones</th>
              <th>Estado</th>
              <th>Fecha Solicitud</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $empleado_id = $_SESSION['usuario_id'];
            $result = $conexion->query("SELECT * FROM recolecciones WHERE id_empleado_asignado = $empleado_id ORDER BY fecha_solicitud DESC");
            
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $clase_estado = "estado-" . $row['estado'];
                    
                    echo "<tr>
                            <td><strong>#" . $row['id'] . "</strong></td>
                            <td>" . $row['nombre_cliente'] . "</td>
                            <td>" . $row['telefono_cliente'] . "</td>
                            <td>" . $row['direccion_cliente'] . "</td>
                            <td>" . $row['hora_preferida'] . "</td>
                            <td class='instrucciones' title='" . htmlspecialchars($row['instrucciones']) . "'>" . 
                                ($row['instrucciones'] ? $row['instrucciones'] : 'Ninguna') . "</td>
                            <td><span class='$clase_estado'>" . ucfirst($row['estado']) . "</span></td>
                            <td>" . $row['fecha_solicitud'] . "</td>
                            <td>
                              <div class='acciones-container'>
                                <a href='recolecciones.php?cambiar_estado=1&id=" . $row['id'] . "&estado=completado' class='btn-small estado-completado' title='Marcar como Completado'>✅ Completado</a>
                              </div>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='9' style='text-align: center; padding: 20px; color: #666;'>No tienes recolecciones asignadas</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
      
      <!-- Sección: Recolecciones Disponibles -->
      <div class="seccion">
        <h2>📦 Recolecciones Disponibles</h2>
        <p>Recolecciones pendientes que puedes asignarte.</p>
        
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Cliente</th>
              <th>Teléfono</th>
              <th>Dirección</th>
              <th>Hora Preferida</th>
              <th>Instrucciones</th>
              <th>Estado</th>
              <th>Fecha Solicitud</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $result = $conexion->query("SELECT * FROM recolecciones WHERE estado = 'pendiente' ORDER BY fecha_solicitud DESC");
            
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $clase_estado = "estado-" . $row['estado'];
                    
                    echo "<tr>
                            <td>#" . $row['id'] . "</td>
                            <td>" . $row['nombre_cliente'] . "</td>
                            <td>" . $row['telefono_cliente'] . "</td>
                            <td>" . $row['direccion_cliente'] . "</td>
                            <td>" . $row['hora_preferida'] . "</td>
                            <td class='instrucciones' title='" . htmlspecialchars($row['instrucciones']) . "'>" . 
                                ($row['instrucciones'] ? $row['instrucciones'] : 'Ninguna') . "</td>
                            <td><span class='$clase_estado'>" . ucfirst($row['estado']) . "</span></td>
                            <td>" . $row['fecha_solicitud'] . "</td>
                            <td>
                              <div class='acciones-container'>
                                <a href='asignar_recoleccion.php?id=" . $row['id'] . "' class='btn-small btn-asignar' title='Asignarme esta recolección'>➕ Asignarme</a>
                              </div>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='9' style='text-align: center; padding: 20px; color: #666;'>No hay recolecciones disponibles</td></tr>";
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