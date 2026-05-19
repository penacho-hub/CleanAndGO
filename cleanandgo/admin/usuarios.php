<?php
include("../includes/conectar.php");
include("../includes/auth.php");
verificarAuth('admin');

// Crear nuevo usuario
if (isset($_POST['crear_usuario'])) {
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $email = $conexion->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $telefono = $conexion->real_escape_string($_POST['telefono']);
    $direccion = $conexion->real_escape_string($_POST['direccion']);
    $rol = $conexion->real_escape_string($_POST['rol']);
    
    // Verificar si el email ya existe
    $check_email = $conexion->query("SELECT id FROM usuarios WHERE email = '$email'");
    
    if ($check_email->num_rows > 0) {
        $mensaje = "Este correo electrónico ya está registrado.";
    } else {
        $sql = "INSERT INTO usuarios (nombre, email, password, telefono, direccion, rol) 
                VALUES ('$nombre', '$email', '$password', '$telefono', '$direccion', '$rol')";
        
        if ($conexion->query($sql) === TRUE) {
            $mensaje = "Usuario creado correctamente";
        } else {
            $mensaje = "Error al crear usuario: " . $conexion->error;
        }
    }
}

// Eliminar usuario
if (isset($_GET['eliminar'])) {
    $usuario_id = $_GET['id'];
    
    // No permitir eliminar al propio usuario administrador
    if ($usuario_id != $_SESSION['usuario_id']) {
        $sql = "DELETE FROM usuarios WHERE id = $usuario_id";
        if ($conexion->query($sql) === TRUE) {
            $mensaje = "Usuario eliminado correctamente";
        } else {
            $mensaje = "Error al eliminar usuario: " . $conexion->error;
        }
    } else {
        $mensaje = "No puedes eliminar tu propia cuenta";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión de Usuarios | Clean and Go</title>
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
    }
    
    table, th, td {
      border: 1px solid #ddd;
    }
    
    th, td {
      padding: 12px;
      text-align: left;
    }
    
    th {
      background-color: #f2f2f2;
    }
    
    .btn-small {
      padding: 5px 10px;
      font-size: 0.8rem;
      margin-right: 5px;
      text-decoration: none;
      border-radius: 3px;
      display: inline-block;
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
    
    .btn-danger {
      background: #dc3545;
      color: white;
    }
    
    .form-crear-usuario {
      background: #f8f9fa;
      padding: 20px;
      border-radius: 8px;
      margin-bottom: 30px;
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
        <li><a href="usuarios.php" class="active">Gestión de Usuarios</a></li>
        <li><a href="mensajes.php">Mensajes de Contacto</a></li>
        <li><a href="../includes/logout.php">Cerrar Sesión</a></li>
      </ul>
    </div>
    
    <div class="main-content">
      <h1>Gestión de Usuarios</h1>
      
      <?php if (isset($mensaje)): ?>
        <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px;"><?php echo $mensaje; ?></div>
      <?php endif; ?>
      
      <div class="form-crear-usuario">
        <h2>Crear Nuevo Usuario</h2>
        <form method="POST">
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div>
              <label for="nombre">Nombre completo:</label>
              <input type="text" id="nombre" name="nombre" required style="width: 100%;">
            </div>
            
            <div>
              <label for="email">Correo electrónico:</label>
              <input type="email" id="email" name="email" required style="width: 100%;">
            </div>
            
            <div>
              <label for="password">Contraseña:</label>
              <input type="password" id="password" name="password" required style="width: 100%;">
            </div>
            
            <div>
              <label for="rol">Rol:</label>
              <select id="rol" name="rol" required style="width: 100%; padding: 8px;">
                <option value="cliente">Cliente</option>
                <option value="empleado">Empleado</option>
                <option value="admin">Administrador</option>
              </select>
            </div>
            
            <div>
              <label for="telefono">Teléfono:</label>
              <input type="tel" id="telefono" name="telefono" style="width: 100%;">
            </div>
            
            <div>
              <label for="direccion">Dirección:</label>
              <input type="text" id="direccion" name="direccion" style="width: 100%;">
            </div>
          </div>
          
          <button type="submit" name="crear_usuario" class="btn" style="margin-top: 15px;">Crear Usuario</button>
        </form>
      </div>
      
      <h2>Lista de Usuarios</h2>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Rol</th>
            <th>Fecha Registro</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $result = $conexion->query("SELECT id, nombre, email, telefono, rol, fecha_registro FROM usuarios ORDER BY fecha_registro DESC");
          while ($row = $result->fetch_assoc()) {
              $es_usuario_actual = ($row['id'] == $_SESSION['usuario_id']);
              
              echo "<tr>
                      <td>" . $row['id'] . "</td>
                      <td>" . $row['nombre'] . "</td>
                      <td>" . $row['email'] . "</td>
                      <td>" . ($row['telefono'] ? $row['telefono'] : 'No especificado') . "</td>
                      <td>" . ucfirst($row['rol']) . "</td>
                      <td>" . $row['fecha_registro'] . "</td>
                      <td>";
              
              if (!$es_usuario_actual) {
                  echo "<a href='usuarios.php?eliminar=1&id=" . $row['id'] . "' class='btn-small btn-danger' onclick='return confirm(\"¿Estás seguro de eliminar este usuario?\")'>Eliminar</a>";
              } else {
                  echo "<span style='color: #6c757d;'>Usuario actual</span>";
              }
              
              echo "</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
<?php $conexion->close(); ?>