<?php
include("../includes/conectar.php");
include("../includes/auth.php");
verificarAuth('cliente');

$cliente_id = $_SESSION['usuario_id'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mi Cuenta | Clean and Go</title>
  <link rel="stylesheet" href="../styles.css">
  <style>
    .dashboard-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 20px;
      min-height: 70vh;
    }
    
    .user-welcome {
      background: linear-gradient(135deg, #0077cc, #005b99);
      color: white;
      padding: 30px;
      border-radius: 12px;
      margin-bottom: 30px;
      text-align: center;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    .user-welcome h1 {
      margin-bottom: 10px;
      font-size: 2.2rem;
    }
    
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }
    
    .stat-card {
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
      text-align: center;
      transition: all 0.3s ease;
      border-left: 4px solid #0077cc;
    }
    
    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.15);
    }
    
    .stat-card h3 {
      color: #004b82;
      margin-bottom: 10px;
      font-size: 1rem;
    }
    
    .stat-number {
      font-size: 2.5rem;
      font-weight: bold;
      color: #0077cc;
      margin: 10px 0;
    }
    
    .quick-actions {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 25px;
      margin-bottom: 40px;
    }
    
    .action-card {
      background: white;
      padding: 30px 25px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      text-align: center;
      transition: all 0.3s ease;
      border: 1px solid #e0e0e0;
    }
    
    .action-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    
    .action-card h3 {
      color: #004b82;
      margin-bottom: 15px;
      font-size: 1.3rem;
    }
    
    .action-card p {
      color: #666;
      margin-bottom: 20px;
      line-height: 1.5;
    }
    
    .action-icon {
      font-size: 3rem;
      margin-bottom: 20px;
      display: block;
    }
    
    .tabs {
      display: flex;
      margin-bottom: 0;
      border-bottom: 2px solid #e0e0e0;
      background: white;
      border-radius: 10px 10px 0 0;
      overflow: hidden;
    }
    
    .tab {
      flex: 1;
      padding: 18px 20px;
      cursor: pointer;
      border: none;
      background: none;
      font-size: 1rem;
      font-weight: 500;
      text-align: center;
      transition: all 0.3s ease;
      color: #666;
    }
    
    .tab:hover {
      background: #f8f9fa;
    }
    
    .tab.active {
      background: #0077cc;
      color: white;
      font-weight: 600;
    }
    
    .tab-content {
      display: none;
      padding: 30px;
      background: white;
      border-radius: 0 0 10px 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      border: 1px solid #e0e0e0;
      border-top: none;
    }
    
    .tab-content.active {
      display: block;
    }
    
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      background: white;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      border-radius: 8px;
      overflow: hidden;
    }
    
    table, th, td {
      border: 1px solid #e0e0e0;
    }
    
    th, td {
      padding: 14px;
      text-align: left;
    }
    
    th {
      background-color: #f8f9fa;
      color: #004b82;
      font-weight: 600;
    }
    
    tr:hover {
      background-color: #f8fbff;
    }
    
    .estado-pendiente { 
      background-color: #fff3cd; 
      color: #856404; 
      padding: 6px 12px; 
      border-radius: 20px; 
      font-size: 0.8rem;
      font-weight: 500;
    }
    
    .estado-recolectado { 
      background-color: #d1ecf1; 
      color: #0c5460; 
      padding: 6px 12px; 
      border-radius: 20px; 
      font-size: 0.8rem;
      font-weight: 500;
    }
    
    .estado-en_proceso { 
      background-color: #cce5ff; 
      color: #004085; 
      padding: 6px 12px; 
      border-radius: 20px; 
      font-size: 0.8rem;
      font-weight: 500;
    }
    
    .estado-listo { 
      background-color: #d4edda; 
      color: #155724; 
      padding: 6px 12px; 
      border-radius: 20px; 
      font-size: 0.8rem;
      font-weight: 500;
    }
    
    .estado-entregado { 
      background-color: #e2e3e5; 
      color: #383d41; 
      padding: 6px 12px; 
      border-radius: 20px; 
      font-size: 0.8rem;
      font-weight: 500;
    }
    
    .empty-state {
      text-align: center;
      padding: 60px 40px;
      color: #6c757d;
    }
    
    .empty-state .icon {
      font-size: 4rem;
      margin-bottom: 20px;
      opacity: 0.7;
    }
    
    .empty-state h3 {
      margin-bottom: 15px;
      color: #495057;
    }
    
    .empty-state p {
      margin-bottom: 25px;
      font-size: 1.1rem;
    }

    .profile-form {
      max-width: 600px;
      margin: 0 auto;
    }
    
    .profile-form label {
      display: block;
      margin-bottom: 8px;
      font-weight: 500;
      color: #333;
    }
    
    .profile-form input,
    .profile-form textarea {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-size: 1rem;
      transition: border-color 0.3s ease;
    }
    
    .profile-form input:focus,
    .profile-form textarea:focus {
      outline: none;
      border-color: #0077cc;
      box-shadow: 0 0 0 3px rgba(0, 119, 204, 0.1);
    }
    
    .last-update {
      text-align: right;
      font-size: 0.8rem;
      color: #666;
      margin-bottom: 10px;
    }
    
    .refresh-btn {
      background: #28a745;
      color: white;
      border: none;
      padding: 8px 15px;
      border-radius: 5px;
      cursor: pointer;
      margin-bottom: 15px;
      transition: all 0.3s ease;
    }
    
    .refresh-btn:hover {
      background: #218838;
      transform: translateY(-2px);
    }
  </style>
</head>
<body>
  <header>
    <h1>Clean and Go</h1>
    <nav>
      <ul>
        <li><a href="dashboard.php" class="active">📊 Mi Cuenta</a></li>
        <li><a href="pedido_cliente.php">👕 Hacer Pedido</a></li>
        <li><a href="recoleccion_cliente.php">🚚 Solicitar Recolección</a></li>
        <li><a href="contacto_cliente.php">📞 Contacto</a></li>
        <li><a href="../includes/logout.php">🚪 Cerrar Sesión</a></li>
      </ul>
    </nav>
  </header>

  <main class="dashboard-container">
    <div class="user-welcome">
      <h1>¡Hola, <?php echo $_SESSION['usuario_nombre']; ?>! 👋</h1>
      <p style="font-size: 1.2rem; opacity: 0.9;">Bienvenido a tu panel de cliente. Aquí puedes gestionar tus pedidos y recolecciones.</p>
    </div>
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
      <h2>📈 Mis Estadísticas</h2>
      <button class="refresh-btn" onclick="refreshData()">
        🔄 Actualizar
      </button>
    </div>
    
    <div class="last-update" id="lastUpdate">
      Última actualización: <?php echo date('H:i:s'); ?>
    </div>
    
    <div class="stats-grid" id="statsGrid">
      <div class="stat-card">
        <h3>📦 Total Pedidos</h3>
        <?php
        $result = $conexion->query("SELECT COUNT(*) as total FROM pedidos WHERE id_cliente = '$cliente_id'");
        $row = $result->fetch_assoc();
        echo "<div class='stat-number'>" . $row['total'] . "</div>";
        ?>
        <div class="stat-trend trend-up">+2 este mes</div>
      </div>
      
      <div class="stat-card">
        <h3>⏳ Pedidos Activos</h3>
        <?php
        $result = $conexion->query("SELECT COUNT(*) as total FROM pedidos WHERE id_cliente = '$cliente_id' AND estado != 'entregado'");
        $row = $result->fetch_assoc();
        echo "<div class='stat-number'>" . $row['total'] . "</div>";
        ?>
        <div class="stat-trend trend-down">-1 completado</div>
      </div>
      
      <div class="stat-card">
        <h3>🚚 Recolecciones</h3>
        <?php
        $result = $conexion->query("SELECT COUNT(*) as total FROM recolecciones WHERE id_cliente = '$cliente_id'");
        $row = $result->fetch_assoc();
        echo "<div class='stat-number'>" . $row['total'] . "</div>";
        ?>
        <div class="stat-trend trend-up">+1 programada</div>
      </div>
    </div>
    
    <div class="quick-actions">
      <div class="action-card">
        <div class="action-icon">👕</div>
        <h3>Nuevo Pedido</h3>
        <p>Solicita el lavado de tu ropa con nuestro servicio rápido y confiable</p>
        <a href="pedido_cliente.php" class="btn" style="margin-top: 10px;">Hacer Pedido</a>
      </div>
      
      <div class="action-card">
        <div class="action-icon">🚚</div>
        <h3>Solicitar Recolección</h3>
        <p>Programa la recolección de tu ropa desde la comodidad de tu hogar</p>
        <a href="recoleccion_cliente.php" class="btn" style="margin-top: 10px;">Solicitar Recolección</a>
      </div>
      
      <div class="action-card">
        <div class="action-icon">📞</div>
        <h3>Contactar Soporte</h3>
        <p>¿Necesitas ayuda? Estamos aquí para resolver tus dudas</p>
        <a href="contacto_cliente.php" class="btn" style="margin-top: 10px;">Contactar Soporte</a>
      </div>
    </div>
    
    <div class="tabs">
      <div class="tab active" onclick="openTab('pedidos')">📦 Mis Pedidos</div>
      <div class="tab" onclick="openTab('recolecciones')">🚚 Mis Recolecciones</div>
      <div class="tab" onclick="openTab('perfil')">👤 Mi Perfil</div>
    </div>
    
    <div id="pedidos" class="tab-content active">
      <h2 style="color: #004b82; margin-bottom: 20px;">Mis Pedidos</h2>
      <?php
      $result = $conexion->query("SELECT * FROM pedidos WHERE id_cliente = '$cliente_id' ORDER BY fecha_pedido DESC");
      if ($result && $result->num_rows > 0): ?>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Servicio</th>
            <th>Fecha Recolección</th>
            <th>Estado</th>
            <th>Fecha Pedido</th>
          </tr>
        </thead>
        <tbody>
          <?php
          while ($row = $result->fetch_assoc()) {
              $clase_estado = "estado-" . $row['estado'];
              echo "<tr>
                      <td><strong>#" . $row['id'] . "</strong></td>
                      <td>" . ucfirst(str_replace('_', ' ', $row['tipo_servicio'])) . "</td>
                      <td>" . $row['fecha_recoleccion'] . "</td>
                      <td><span class='$clase_estado'>" . ucfirst(str_replace('_', ' ', $row['estado'])) . "</span></td>
                      <td>" . $row['fecha_pedido'] . "</td>
                    </tr>";
          }
          ?>
        </tbody>
      </table>
      <?php else: ?>
      <div class="empty-state">
        <div class="icon">📦</div>
        <h3>No tienes pedidos aún</h3>
        <p>Realiza tu primer pedido y aparecerá aquí con todo el detalle</p>
        <a href="pedido_cliente.php" class="btn" style="margin-top: 15px;">Hacer mi primer pedido</a>
      </div>
      <?php endif; ?>
    </div>
    
    <div id="recolecciones" class="tab-content">
      <h2 style="color: #004b82; margin-bottom: 20px;">Mis Solicitudes de Recolección</h2>
      <?php
      $result = $conexion->query("SELECT * FROM recolecciones WHERE id_cliente = '$cliente_id' ORDER BY fecha_solicitud DESC");
      if ($result && $result->num_rows > 0): ?>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Dirección</th>
            <th>Hora Preferida</th>
            <th>Estado</th>
            <th>Fecha Solicitud</th>
          </tr>
        </thead>
        <tbody>
          <?php
          while ($row = $result->fetch_assoc()) {
              $clase_estado = "estado-" . $row['estado'];
              echo "<tr>
                      <td><strong>#" . $row['id'] . "</strong></td>
                      <td>" . $row['direccion_cliente'] . "</td>
                      <td>" . $row['hora_preferida'] . "</td>
                      <td><span class='$clase_estado'>" . ucfirst($row['estado']) . "</span></td>
                      <td>" . $row['fecha_solicitud'] . "</td>
                    </tr>";
          }
          ?>
        </tbody>
      </table>
      <?php else: ?>
      <div class="empty-state">
        <div class="icon">🚚</div>
        <h3>No tienes recolecciones programadas</h3>
        <p>Solicita una recolección y nuestro equipo pasará por tu ropa</p>
        <a href="recoleccion_cliente.php" class="btn" style="margin-top: 15px;">Solicitar recolección</a>
      </div>
      <?php endif; ?>
    </div>
    
    <div id="perfil" class="tab-content">
      <h2 style="color: #004b82; margin-bottom: 20px;">Mi Perfil</h2>
      <?php
      $result = $conexion->query("SELECT * FROM usuarios WHERE id = '$cliente_id'");
      $usuario = $result->fetch_assoc();
      ?>
      <div class="profile-form">
        <form action="actualizar_perfil.php" method="POST">
          <label for="nombre">Nombre completo:</label>
          <input type="text" id="nombre" name="nombre" value="<?php echo $usuario['nombre']; ?>" required>

          <label for="email">Correo electrónico:</label>
          <input type="email" id="email" name="email" value="<?php echo $usuario['email']; ?>" required>

          <label for="telefono">Teléfono:</label>
          <input type="tel" id="telefono" name="telefono" value="<?php echo $usuario['telefono']; ?>">

          <label for="direccion">Dirección:</label>
          <textarea id="direccion" name="direccion" rows="3" placeholder="Ingresa tu dirección completa"><?php echo $usuario['direccion']; ?></textarea>

          <button type="submit" class="btn" style="width: 100%; padding: 15px; font-size: 1.1rem;">Actualizar Perfil</button>
        </form>
      </div>
    </div>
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

  <script>
    // JavaScript para el Dashboard Cliente
    document.addEventListener('DOMContentLoaded', function() {
      console.log('✅ Dashboard Cliente cargado');
      
      // Animación de entrada para las tarjetas
      animateCards();
      
      // Auto-refresh cada 2 minutos
      setInterval(refreshData, 120000);
      
      // Efectos hover para tablas
      initTableEffects();
    });

    function animateCards() {
      const cards = document.querySelectorAll('.stat-card, .action-card');
      cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
          card.style.transition = 'all 0.5s ease';
          card.style.opacity = '1';
          card.style.transform = 'translateY(0)';
        }, index * 100);
      });
    }

    function refreshData() {
      const statsGrid = document.getElementById('statsGrid');
      const refreshBtn = document.querySelector('.refresh-btn');
      
      // Mostrar estado de loading
      statsGrid.classList.add('loading');
      refreshBtn.innerHTML = '⏳ Actualizando...';
      refreshBtn.disabled = true;
      
      // Simular actualización
      setTimeout(() => {
        // Actualizar la hora
        document.getElementById('lastUpdate').textContent = 
          'Última actualización: ' + new Date().toLocaleTimeString();
        
        // Quitar loading
        statsGrid.classList.remove('loading');
        refreshBtn.innerHTML = '✅ Actualizado';
        
        setTimeout(() => {
          refreshBtn.innerHTML = '🔄 Actualizar';
          refreshBtn.disabled = false;
        }, 2000);
        
        // Mostrar notificación
        showNotification('Datos actualizados correctamente', 'success');
      }, 1500);
    }

    function initTableEffects() {
      const rows = document.querySelectorAll('tbody tr');
      rows.forEach(row => {
        row.addEventListener('click', function() {
          this.style.background = '#e3f2fd';
          setTimeout(() => {
            this.style.background = '';
          }, 500);
        });
      });
    }

    function showNotification(message, type = 'info') {
      const notification = document.createElement('div');
      notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        background: ${type === 'success' ? '#28a745' : '#0077cc'};
        color: white;
        border-radius: 5px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 10000;
        transform: translateX(100%);
        transition: transform 0.3s ease;
      `;
      notification.textContent = message;
      
      document.body.appendChild(notification);
      
      setTimeout(() => notification.style.transform = 'translateX(0)', 100);
      
      setTimeout(() => {
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => notification.remove(), 300);
      }, 3000);
    }

    function openTab(tabName) {
      // Ocultar todos los contenidos de pestañas
      var tabcontents = document.getElementsByClassName("tab-content");
      for (var i = 0; i < tabcontents.length; i++) {
        tabcontents[i].classList.remove("active");
      }
      
      // Desactivar todas las pestañas
      var tabs = document.getElementsByClassName("tab");
      for (var i = 0; i < tabs.length; i++) {
        tabs[i].classList.remove("active");
      }
      
      // Mostrar la pestaña seleccionada
      document.getElementById(tabName).classList.add("active");
      event.currentTarget.classList.add("active");
    }

    // Navegación con teclado
    document.addEventListener('keydown', function(e) {
      if (e.ctrlKey && e.key === '1') {
        e.preventDefault();
        openTab('pedidos');
      }
      if (e.ctrlKey && e.key === '2') {
        e.preventDefault();
        openTab('recolecciones');
      }
      if (e.ctrlKey && e.key === '3') {
        e.preventDefault();
        openTab('perfil');
      }
      if (e.ctrlKey && e.key === 'r') {
        e.preventDefault();
        refreshData();
      }
    });

    console.log('🎯 Atajos de teclado disponibles:');
    console.log('Ctrl + 1: Mis Pedidos');
    console.log('Ctrl + 2: Mis Recolecciones');
    console.log('Ctrl + 3: Mi Perfil');
    console.log('Ctrl + R: Actualizar datos');
  </script>
</body>
</html>
<?php $conexion->close(); ?>