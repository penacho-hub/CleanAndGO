<?php
// cliente/pedido_cliente.php - VERSIÓN CORREGIDA
session_start();

// Verificar que el usuario esté logueado y sea cliente
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] != 'cliente') {
    header("Location: ../login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hacer Pedido | Clean and Go</title>
  <link rel="stylesheet" href="../styles.css">
  <style>
    .whatsapp-float {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background: #25D366;
      color: white;
      padding: 15px;
      border-radius: 50px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 8px;
      z-index: 1000;
      transition: transform 0.3s ease;
      font-weight: bold;
    }
    .whatsapp-float:hover {
      transform: scale(1.1);
      background: #128C7E;
    }
  </style>
</head>
<body>
  <!-- Botón flotante de WhatsApp -->
  <a href="https://wa.me/529372297386?text=Hola,%20quiero%20más%20información%20sobre%20sus%20servicios%20de%20lavandería" 
     target="_blank" 
     class="whatsapp-float">
    <span>💬 WhatsApp</span>
  </a>

  <header>
    <h1>Clean and Go</h1>
    <nav>
      <ul>
        <li><a href="dashboard.php">Mi Cuenta</a></li>
        <li><a href="pedido_cliente.php" class="active">Pedidos</a></li>
        <li><a href="recoleccion_cliente.php">Recolección</a></li>
        <li><a href="contacto_cliente.php">Contacto</a></li>
        <li><a href="../includes/logout.php">Cerrar Sesión</a></li>
      </ul>
    </nav>
  </header>

  <main class="form-section">
    <h2>Realiza tu Pedido</h2>
    
    <div style="background: #d4edda; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
      <strong>✅ Estás logueado como:</strong> <?php echo $_SESSION['usuario_nombre']; ?> (<?php echo $_SESSION['usuario_email']; ?>)
    </div>
    
    <p>Tu pedido se guardará en tu cuenta y podrás ver su estado en tu panel de control.</p>

    <form action="../includes/guardar_pedido.php" method="POST" id="pedidoForm">
      <input type="hidden" name="cliente_logueado" value="true">
      
      <div style="background: #f0f7ff; padding: 15px; border-radius: 5px; margin-bottom: 15px;">
        <strong>👤 Información del Cliente:</strong><br>
        <strong>Nombre:</strong> <?php echo $_SESSION['usuario_nombre']; ?><br>
        <strong>Email:</strong> <?php echo $_SESSION['usuario_email']; ?>
      </div>

      <label for="telefono">Teléfono de contacto:</label>
      <input type="tel" id="telefono" name="telefono" value="<?php echo isset($_SESSION['usuario_telefono']) ? $_SESSION['usuario_telefono'] : ''; ?>" required>

      <label for="direccion">Dirección para recolección:</label>
      <textarea id="direccion" name="direccion" rows="3" required placeholder="Ingresa tu dirección completa para la recolección"><?php echo isset($_SESSION['usuario_direccion']) ? $_SESSION['usuario_direccion'] : ''; ?></textarea>

      <label for="servicio">Tipo de servicio:</label>
      <select id="servicio" name="servicio" required>
        <option value="">Selecciona una opción</option>
        <option value="lavado">Lavado Normal - $80.00</option>
        <option value="lavado_planchado">Lavado y Planchado - $120.00</option>
        <option value="solo_planchado">Solo Planchado - $60.00</option>
      </select>

      <label for="fecha">Fecha preferida para recolección:</label>
      <input type="date" id="fecha" name="fecha" min="<?php echo date('Y-m-d'); ?>" required>

      <button type="submit" class="btn">Enviar Pedido</button>
    </form>
    
    <p style="text-align: center; margin-top: 20px;">
      <a href="dashboard.php">← Volver a mi panel de control</a>
    </p>
  </main>

  <footer>
    <p>© 2025 Clean and Go | Tomas Garrido, Comalcalco, Tabasco</p>
    <p>Horarios: Lun-Dom 8:00am - 8:00pm | Tel: 937 229 7386</p>
    <div class="social">
      <a href="#">Facebook</a> |
      <a href="#">Instagram</a> |
      <a href="https://wa.me/529372297386?text=Hola,%20quiero%20más%20información%20sobre%20sus%20servicios%20de%20lavandería" target="_blank">WhatsApp</a>
    </div>
  </footer>
</body>
</html>