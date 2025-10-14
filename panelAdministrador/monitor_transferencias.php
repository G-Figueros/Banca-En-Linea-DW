<?php
session_start();
include('../conexionDB/conexion.php');

if (!isset($_SESSION['id_administrador'])) {
    header("Location: ../login/login_administrador.php");
    exit();
}

$resumen = $conn->query("CALL sp_resumen_transferencias()");
$row = $resumen->fetch_assoc();
$conn->next_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Monitor de Transferencias - Banca Virtual UMG</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    .summary-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 1.5rem;
      margin-top: 2rem;
    }

    .summary-card {
      background: #fff;
      border-radius: 10px;
      padding: 1.5rem;
      text-align: center;
      box-shadow: 0 3px 6px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }

    .summary-card:hover {
      transform: translateY(-5px);
    }

    .summary-card h3 {
      margin-bottom: .5rem;
      font-size: 1.1rem;
      color: #004aad;
    }

    .summary-card p {
      font-size: 1.8rem;
      font-weight: 600;
      color: #333;
    }

    .chart-container {
      margin-top: 3rem;
      background: #fff;
      border-radius: 10px;
      padding: 1.5rem;
      box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    }

    .btn-secondary {
      background-color: #6c757d;
      color: white;
      padding: 10px 20px;
      border-radius: 8px;
      text-decoration: none;
      transition: background 0.3s ease;
    }

    .btn-secondary:hover {
      background-color: #5a6268;
    }
  </style>
</head>
<body>

<header>
  <div class="nav-wrap">
    <div class="brand">
      <img src="../assets/img/LOGO.png" alt="Logo Banca Virtual UMG" style="height:50px;">
      <strong>Banca Virtual UMG</strong>
    </div>

    <nav id="site-nav">
      <ul>
        <li><a href="gestion_usuarios.php">Gestión Usuarios</a></li>
        <li><a href="monitor_transferencias.php">Monitor Transferencias</a></li>
        <li><a href="../logout/logout.php">Cerrar Sesión</a></li>
      </ul>
    </nav>
  </div>
</header>

<section class="section">
  <div class="container">
    <h1>Monitor de Actividad</h1>
    <p>Visualiza el resumen general de cuentas, usuarios y transacciones realizadas.</p>

    <div class="summary-grid">
      <div class="summary-card">
        <h3>Cuentas creadas hoy</h3>
        <p><?php echo $row['cuentas_hoy']; ?></p>
      </div>

      <div class="summary-card">
        <h3>Usuarios registrados hoy</h3>
        <p><?php echo $row['usuarios_hoy']; ?></p>
      </div>

      <div class="summary-card">
        <h3>Total de Transacciones</h3>
        <p><?php echo $row['transferencias']; ?></p>
      </div>
    </div>

    <div class="chart-container">
      <canvas id="grafica"></canvas>
    </div>

    <div style="text-align:center; margin-top:2rem;">
      <a href="panel_administrador.php" class="btn-secondary">← Regresar</a>
    </div>
  </div>
</section>

<footer>
  <div class="container">
    <p>© 2025 Banca Virtual UMG — Panel de Administrador</p>
  </div>
</footer>

<script>
  const ctx = document.getElementById('grafica').getContext('2d');
  new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: ['Cuentas creadas', 'Usuarios nuevos', 'Transferencias'],
      datasets: [{
        label: 'Resumen Diario',
        data: [
          <?php echo $row['cuentas_hoy']; ?>, 
          <?php echo $row['usuarios_hoy']; ?>, 
          <?php echo $row['transferencias']; ?>
        ],
        backgroundColor: ['#004aad', '#1e88e5', '#29b6f6']
      }]
    },
    options: {
      plugins: {
        legend: {
          position: 'bottom'
        }
      }
    }
  });
</script>

</body>
</html>
