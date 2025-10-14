<?php
session_start();
include('../conexionDB/conexion.php');

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../login/login_usuario.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$mensaje = "";

try {
    $sql = "CALL sp_estado_cuenta(?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $movimientos = $resultado->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    while ($conn->next_result()) {;}
} catch (mysqli_sql_exception $e) {
    $mensaje = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Estado de Cuenta</title>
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
        <li><a href="panel_usuario.php">Inicio</a></li>
        <li><a href="agregar_tercero.php">Agregar Tercero</a></li>
        <li><a href="transferencia.php">Transferencias</a></li>
        <li><a href="../logout/logout.php">Cerrar Sesión</a></li>
      </ul>
    </nav>
  </div>
</header>

<section class="section" id="historial">
  <div class="container">
    <h1>Estado de Cuenta</h1>
    <p>Consulta tus movimientos y transferencias realizadas.</p>

    <?php if ($mensaje): ?>
      <div style="background: rgba(220,38,38,.12); border: 1px solid rgba(220,38,38,.25); padding: .8rem 1rem; border-radius: 10px; margin-bottom: 1rem;">
        <?php echo $mensaje; ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($movimientos)): ?>
      <div class="cal-grid-scroll">
        <table border="1" cellpadding="8" cellspacing="0">
          <thead>
            <tr>
              <th>ID</th>
              <th>Alias</th>
              <th>No. Cuenta</th>
              <th>Monto (Q)</th>
              <th>Fecha</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($movimientos as $m): ?>
              <tr>
                <td><?php echo htmlspecialchars($m['id_transferencia']); ?></td>
                <td><?php echo htmlspecialchars($m['cuenta_tercero']); ?></td>
                <td><?php echo htmlspecialchars($m['no_cuenta_tercero']); ?></td>
                <td><?php echo number_format($m['monto'], 2); ?></td>
                <td><?php echo htmlspecialchars($m['fecha_transferencia']); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p style="margin-top: 1rem;">No se encontraron transferencias registradas.</p>
    <?php endif; ?>
  </div>
</section>

<footer>
  <div class="container">
    <p>© 2025 Banca Virtual UMG — Estado de Cuenta</p>
  </div>
</footer>

</body>
</html>
