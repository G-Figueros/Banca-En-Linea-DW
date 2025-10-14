<?php
session_start();
include('../conexionDB/conexion.php');

if (!isset($_SESSION['id_administrador'])) {
    header("Location: ../login/login_administrador.php");
    exit();
}

$administrador_nombre = $_SESSION['nombre_administrador'] ?? 'Administrador';
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel de Administrador - Banca Virtual UMG</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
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
        <li><a href="gestion_usuarios.php">Gestion Usuarios</a></li>
        <li><a href="monitor_transferencias.php">Monitor Transferencias</a></li>
        <li><a href="../logout/logout.php">Cerrar Sesión</a></li>
      </ul>
    </nav>
  </div>
</header>

<section class="section">
  <div class="container">
    <h1>Bienvenido, <?php echo htmlspecialchars($administrador_nombre); ?> </h1>
    <p>Desde este panel puedes gestionar las operaciones bancarias de los clientes.</p>

    <div style="display: grid; gap: 1.5rem; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); margin-top: 2rem;">
      
      <a href="gestion_usuarios.php" class="card" style="text-align:center; padding:2rem 1rem;">
        <h2>Gestion de Usuarios</h2>
        <p>Bloquea, Desbloquea o Agrega Usuarios de Cajeros.</p>
      </a>

      <a href="monitor_transferencias.php" class="card" style="text-align:center; padding:2rem 1rem;">
        <h2>Monitor de Transferencias</h2>
        <p>Ve el historial y grafica de movimientos.</p>
      </a>

    </div>
  </div>
</section>

<footer>
  <div class="container">
    <p>© 2025 Banca Virtual UMG — Panel de Administrador</p>
  </div>
</footer>

</body>
</html>
