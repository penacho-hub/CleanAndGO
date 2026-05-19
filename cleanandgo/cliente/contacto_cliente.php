<?php
// cliente/contacto_cliente.php - PARA CLIENTES LOGUEADOS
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
  <title>Contacto | Clean and Go</title>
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
    .whatsapp-btn {
      background: #25D366;
      border: none;
    }
    .whatsapp-btn:hover {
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
        <li><a href="pedido_cliente.php">Pedidos</a></li>
        <li><a href="recoleccion_cliente.php">Recolección</a></li>
        <li><a href="contacto_cliente.php" class="active">Contacto</a></li>
        <li><a href="../includes/logout.php">Cerrar Sesión</a></li>
      </ul>
    </nav>
  </header>

  <main class="container">
    <section class="contacto-info">
      <h2>Contáctanos</h2>
      
      <div style="background: #d4edda; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
        <strong>✅ Estás logueado como:</strong> <?php echo $_SESSION['usuario_nombre']; ?> (<?php echo $_SESSION['usuario_email']; ?>)
      </div>
      
      <p>Estamos aquí para ayudarte. Puedes visitarnos, llamarnos o enviarnos un mensaje.</p>

      <div class="contacto-grid">
        <div class="info-box">
          <h3>📍 Dirección</h3>
          <p><strong>Tomas Garrido</strong><br>86320 Comalcalco, Tabasco</p>
          <p style="margin-top: 10px; font-size: 0.9em; color: #666;">
            Estamos ubicados en el centro de Comalcalco, fácil acceso y estacionamiento disponible.
          </p>
        </div>
        <div class="info-box">
          <h3>📞 Teléfonos</h3>
          <p><strong>Oficina:</strong> 937 229 7386<br>
             <strong>WhatsApp:</strong> +52 937 229 7386</p>
          <a href="https://wa.me/529372297386?text=Hola,%20quiero%20más%20información%20sobre%20sus%20servicios%20de%20lavandería" 
             target="_blank" 
             class="btn whatsapp-btn" 
             style="margin-top: 15px; display: inline-block;">
            💬 Enviar WhatsApp
          </a>
          <a href="tel:9372297386" 
             class="btn" 
             style="margin-top: 10px; display: inline-block; background: #0077cc;">
            📞 Llamar Ahora
          </a>
        </div>
        <div class="info-box">
          <h3>🕒 Horarios</h3>
          <p><strong>Lunes a Domingo</strong><br>
             8:00 AM - 8:00 PM</p>
          <p style="margin-top: 10px; font-size: 0.9em; color: #666;">
            Servicio ininterrumpido<br>
            Recolecciones a domicilio
          </p>
        </div>
      </div>

      <div class="mapa">
        <h3 style="margin-bottom: 15px; color: #004b82;">📍 Nuestra Ubicación en Comalcalco</h3>
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3804.123456789012!2d-93.21500000000001!3d18.260000000000005!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85edd7b123456789%3A0xabcdef1234567890!2sTomas%20Garrido%2C%2086320%20Comalcalco%2C%20Tab.!5e0!3m2!1ses!2smx!4v1698967890123"
          width="100%" 
          height="400" 
          style="border:0; border-radius: 10px;" 
          allowfullscreen="" 
          loading="lazy"
          title="Clean and Go - Tomas Garrido, Comalcalco, Tabasco">
        </iframe>
        <p style="text-align: center; margin-top: 10px; color: #666;">
          <a href="https://maps.google.com/maps?q=Tomas+Garrido+Comalcalco+Tabasco" 
             target="_blank" 
             style="color: #0077cc;">
            📍 Abrir en Google Maps
          </a>
        </p>
      </div>
    </section>

    <section class="contacto-form">
      <h2>Envíanos un Mensaje</h2>
      <p>¿Tienes alguna pregunta o comentario? Escríbenos y te responderemos pronto.</p>
      
      <form action="../includes/guardar_contacto.php" method="POST" id="contactoForm">
        <input type="hidden" name="cliente_logueado" value="true">
        
        <div style="background: #f0f7ff; padding: 15px; border-radius: 5px; margin-bottom: 15px;">
          <strong>👤 Información del Cliente:</strong><br>
          <strong>Nombre:</strong> <?php echo $_SESSION['usuario_nombre']; ?><br>
          <strong>Email:</strong> <?php echo $_SESSION['usuario_email']; ?>
        </div>

        <label for="telefono">Teléfono (opcional):</label>
        <input type="tel" id="telefono" name="telefono" value="<?php echo isset($_SESSION['usuario_telefono']) ? $_SESSION['usuario_telefono'] : ''; ?>">

        <label for="mensaje">Mensaje:</label>
        <textarea id="mensaje" name="mensaje" rows="5" placeholder="Escribe tu mensaje, pregunta o comentario aquí..." required></textarea>

        <button type="submit" class="btn">Enviar Mensaje</button>
      </form>
      
      <div style="margin-top: 20px; padding: 15px; background: #f0f7ff; border-radius: 8px;">
        <h4 style="color: #004b82; margin-bottom: 10px;">💡 ¿Prefieres contacto directo?</h4>
        <p>También puedes contactarnos directamente:</p>
        <div style="display: flex; gap: 10px; margin-top: 10px;">
          <a href="https://wa.me/529372297386?text=Hola,%20quiero%20más%20información%20sobre%20sus%20servicios%20de%20lavandería" 
             target="_blank" 
             class="btn whatsapp-btn" 
             style="flex: 1; text-align: center;">
            💬 WhatsApp
          </a>
          <a href="tel:9372297386" 
             class="btn" 
             style="flex: 1; text-align: center; background: #0077cc;">
            📞 Llamar
          </a>
        </div>
      </div>
    </section>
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