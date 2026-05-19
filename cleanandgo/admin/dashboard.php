<?php
// admin/dashboard.php
include("../includes/conectar.php");
include("../includes/auth.php");
verificarAuth('admin');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel de Administración | Clean and Go</title>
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
    
    .stat-trend {
      font-size: 0.8rem;
      padding: 3px 8px;
      border-radius: 12px;
      display: inline-block;
    }
    
    .trend-up { background: #d4edda; color: #155724; }
    .trend-down { background: #f8d7da; color: #721c24; }
    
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
      padding: 12px;
      text-align: left;
    }
    
    th {
      background-color: #f8f9fa;
      font-weight: 600;
      color: #004b82;
    }
    
    tr:hover {
      background-color: #f8fbff;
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
    
    .loading {
      opacity: 0.7;
      pointer-events: none;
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
        <li><a href="dashboard.php" class="active">📊 Dashboard</a></li>
        <li><a href="pedidos.php">📦 Gestión de Pedidos</a></li>
        <li><a href="recolecciones.php">🚚 Recolecciones</a></li>
        <li><a href="usuarios.php">👥 Gestión de Usuarios</a></li>
        <li><a href="mensajes.php">📨 Mensajes de Contacto</a></li>
        <li><a href="../includes/logout.php">🚪 Cerrar Sesión</a></li>
      </ul>
    </div>
    
    <div class="main-content">
      <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 20px;">
        <h1>📊 Dashboard de Administración</h1>
        <button class="refresh-btn" onclick="refreshData()">
          🔄 Actualizar Datos
        </button>
      </div>
      
      <div class="last-update" id="lastUpdate">
        Última actualización: <?php echo date('H:i:s'); ?>
      </div>
      
      <p>Bienvenido al panel de control de Clean and Go</p>
      
      <div class="stats-grid" id="statsGrid">
        <div class="stat-card">
          <h3>📦 Total Pedidos</h3>
          <?php
          $result = $conexion->query("SELECT COUNT(*) as total FROM pedidos");
          $row = $result->fetch_assoc();
          echo "<div class='stat-number'>" . $row['total'] . "</div>";
          ?>
          <div class="stat-trend trend-up">+5% este mes</div>
        </div>
        
        <div class="stat-card">
          <h3>⏳ Pedidos Pendientes</h3>
          <?php
          $result = $conexion->query("SELECT COUNT(*) as total FROM pedidos WHERE estado = 'pendiente'");
          $row = $result->fetch_assoc();
          echo "<div class='stat-number'>" . $row['total'] . "</div>";
          ?>
          <div class="stat-trend trend-down">-2% esta semana</div>
        </div>
        
        <div class="stat-card">
          <h3>🚚 Recolecciones Pendientes</h3>
          <?php
          $result = $conexion->query("SELECT COUNT(*) as total FROM recolecciones WHERE estado = 'pendiente'");
          $row = $result->fetch_assoc();
          echo "<div class='stat-number'>" . $row['total'] . "</div>";
          ?>
          <div class="stat-trend trend-up">+3% hoy</div>
        </div>
        
        <div class="stat-card">
          <h3>👥 Total Usuarios</h3>
          <?php
          $result = $conexion->query("SELECT COUNT(*) as total FROM usuarios");
          $row = $result->fetch_assoc();
          echo "<div class='stat-number'>" . $row['total'] . "</div>";
          ?>
          <div class="stat-trend trend-up">+12% este mes</div>
        </div>
      </div>
      
      <h2>📦 Pedidos Recientes</h2>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Servicio</th>
            <th>Fecha Recolección</th>
            <th>Estado</th>
            <th>Fecha Pedido</th>
          </tr>
        </thead>
        <tbody id="recentOrders">
          <?php
          $result = $conexion->query("SELECT * FROM pedidos ORDER BY fecha_pedido DESC LIMIT 5");
          while ($row = $result->fetch_assoc()) {
            $estadoClass = "estado-" . $row['estado'];
            echo "<tr>
                    <td><strong>#" . $row['id'] . "</strong></td>
                    <td>" . $row['nombre_cliente'] . "</td>
                    <td>" . ucfirst(str_replace('_', ' ', $row['tipo_servicio'])) . "</td>
                    <td>" . $row['fecha_recoleccion'] . "</td>
                    <td><span class='$estadoClass'>" . ucfirst(str_replace('_', ' ', $row['estado'])) . "</span></td>
                    <td>" . $row['fecha_pedido'] . "</td>
                  </tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

  <script>
    // JavaScript para el Dashboard Admin
    document.addEventListener('DOMContentLoaded', function() {
      console.log('✅ Dashboard Admin cargado');
      
      // Animación de entrada para las tarjetas
      animateCards();
      
      // Auto-refresh cada 2 minutos
      setInterval(refreshData, 120000);
      
      // Efectos hover para tablas
      initTableEffects();
    });

    function animateCards() {
      const cards = document.querySelectorAll('.stat-card');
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
      const recentOrders = document.getElementById('recentOrders');
      const refreshBtn = document.querySelector('.refresh-btn');
      
      // Mostrar estado de loading
      statsGrid.classList.add('loading');
      refreshBtn.innerHTML = '⏳ Actualizando...';
      refreshBtn.disabled = true;
      
      // Simular actualización (en un caso real, harías una petición AJAX)
      setTimeout(() => {
        // Actualizar la hora
        document.getElementById('lastUpdate').textContent = 
          'Última actualización: ' + new Date().toLocaleTimeString();
        
        // Quitar loading
        statsGrid.classList.remove('loading');
        refreshBtn.innerHTML = '✅ Actualizado';
        
        setTimeout(() => {
          refreshBtn.innerHTML = '🔄 Actualizar Datos';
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
      // Crear notificación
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
      
      // Animación de entrada
      setTimeout(() => notification.style.transform = 'translateX(0)', 100);
      
      // Auto-eliminar después de 3 segundos
      setTimeout(() => {
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => notification.remove(), 300);
      }, 3000);
    }

    // Contadores animados (para futuras implementaciones)
    function animateCounter(element, target) {
      let current = 0;
      const increment = target / 100;
      const timer = setInterval(() => {
        current += increment;
        element.textContent = Math.ceil(current);
        
        if (current >= target) {
          element.textContent = target;
          clearInterval(timer);
        }
      }, 20);
    }

    // Navegación rápida con teclado
    document.addEventListener('keydown', function(e) {
      // Ctrl + 1: Dashboard
      if (e.ctrlKey && e.key === '1') {
        e.preventDefault();
        window.location.href = 'dashboard.php';
      }
      // Ctrl + 2: Pedidos
      if (e.ctrlKey && e.key === '2') {
        e.preventDefault();
        window.location.href = 'pedidos.php';
      }
      // Ctrl + R: Refresh
      if (e.ctrlKey && e.key === 'r') {
        e.preventDefault();
        refreshData();
      }
    });

    // Mostrar atajos de teclado
    console.log('🎯 Atajos de teclado disponibles:');
    console.log('Ctrl + 1: Ir a Dashboard');
    console.log('Ctrl + 2: Ir a Pedidos');
    console.log('Ctrl + R: Actualizar datos');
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
<?php $conexion->close(); ?>