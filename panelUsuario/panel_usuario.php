<?php
session_start();
include('../conexionDB/conexion.php');

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../login/login_usuario.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$correo = $_SESSION['correo'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Usuario - Banca en Línea</title>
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
        <li><a href="agregar_tercero.php">Agregar Cuenta de Tercero</a></li>
        <li><a href="transferencia.php">Transferencia</a></li>
        <li><a href="estado_cuenta.php">Estado de Cuenta</a></li>
        <li><a href="../logout/logout.php">Cerrar Sesión</a></li>
      </ul>
    </nav>
  </div>
</header>

<section class="section">
  <div class="container">
    <h1>Bienvenido al Panel de Usuario</h1>
    <p>Hola <strong><?php echo htmlspecialchars($correo); ?></strong>, desde este panel puedes administrar tus cuentas y realizar tus operaciones bancarias.</p>

    <div style="display: grid; gap: 1.5rem; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); margin-top: 2rem;">
      <a href="agregar_tercero.php" class="card" style="text-align:center; padding:2rem 1rem;">
        <h2>Agregar Cuenta de Tercero</h2>
        <p>Registra nuevas cuentas externas a las que podrás transferir dinero.</p>
      </a>

      <a href="transferencia.php" class="card" style="text-align:center; padding:2rem 1rem;">
        <h2>Realizar Transferencia</h2>
        <p>Transfiere fondos a tus cuentas de terceros registradas.</p>
      </a>

      <a href="estado_cuenta.php" class="card" style="text-align:center; padding:2rem 1rem;">
        <h2>Estado de Cuenta</h2>
        <p>Consulta el historial de tus transferencias y movimientos.</p>
      </a>
    </div>
  </div>
</section>

<footer>
  <div class="container">
    <p>© 2025 Banca Virtual UMG — Panel de Usuario</p>
  </div>
</footer>

</body>
</html>
