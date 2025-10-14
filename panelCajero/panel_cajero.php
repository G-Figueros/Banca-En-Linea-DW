<?php
session_start();
include('../conexionDB/conexion.php');

if (!isset($_SESSION['id_cajero'])) {
    header("Location: ../login/login_cajero.php");
    exit();
}

$cajero_nombre = $_SESSION['nombre_cajero'] ?? 'Cajero';
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel de Cajero - Banca Virtual UMG</title>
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
        <li><a href="crear_cuenta.php">Crear Cuenta</a></li>
        <li><a href="deposito.php">Depósito</a></li>
        <li><a href="retiro.php">Retiro</a></li>
        <li><a href="../logout/logout.php">Cerrar Sesión</a></li>
      </ul>
    </nav>
  </div>
</header>

<section class="section">
  <div class="container">
    <h1>Bienvenido, <?php echo htmlspecialchars($cajero_nombre); ?> </h1>
    <p>Desde este panel puedes gestionar las operaciones bancarias de los clientes.</p>

    <div style="display: grid; gap: 1.5rem; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); margin-top: 2rem;">
      
      <a href="crear_cuenta.php" class="card" style="text-align:center; padding:2rem 1rem;">
        <h2>Crear Cuenta Monetaria</h2>
        <p>Registra nuevas cuentas bancarias para los clientes.</p>
      </a>

      <a href="deposito.php" class="card" style="text-align:center; padding:2rem 1rem;">
        <h2>Depósito Monetario</h2>
        <p>Realiza depósitos en las cuentas de los clientes.</p>
      </a>

      <a href="retiro.php" class="card" style="text-align:center; padding:2rem 1rem;">
        <h2>Retiro Monetario</h2>
        <p>Realiza retiros de fondos de las cuentas bancarias.</p>
      </a>

    </div>
  </div>
</section>

<footer>
  <div class="container">
    <p>© 2025 Banca Virtual UMG — Panel de Cajero</p>
  </div>
</footer>

</body>
</html>
