<?php
session_start();
include('../conexionDB/conexion.php');

if (!isset($_SESSION['id_cajero'])) {
    header("Location: ../login/login_cajero.php");
    exit();
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $no_cuenta = trim($_POST['no_cuenta']);
    $monto = trim($_POST['monto']);

    try {
        $sql = "CALL sp_deposito(?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sd", $no_cuenta, $monto);
        $stmt->execute();

        $mensaje = "Depósito realizado exitosamente.";
    } catch (mysqli_sql_exception $e) {
        $mensaje = $e->getMessage();
    }

    $stmt->close();
    while ($conn->next_result()) {;}
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Depósito Monetario - Cajero</title>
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
        <li><a href="panel_cajero.php">Inicio</a></li>
        <li><a href="crear_cuenta.php">Crear Cuenta</a></li>
        <li><a href="retiro.php">Retiro</a></li>
        <li><a href="../logout/logout.php">Cerrar Sesión</a></li>
      </ul>
    </nav>
  </div>
</header>

<section class="section">
  <div class="container" style="max-width:600px;">
    <h1>Depósito Monetario</h1>
    <p>Ingrese el número de cuenta y el monto a depositar.</p>

    <?php if ($mensaje): ?>
      <div style="background: rgba(56,189,248,.12); border: 1px solid rgba(56,189,248,.25); padding: .8rem 1rem; border-radius: 10px; margin-bottom: 1rem;">
        <?php echo $mensaje; ?>
      </div>
    <?php endif; ?>

    <form method="POST" style="display: grid; gap: 1rem;">
      <label>
        <span>No. de Cuenta:</span><br>
        <input type="text" name="no_cuenta" required maxlength="20"
          style="width:100%; padding:.7rem; border-radius:10px; border:1px solid rgba(148,163,184,.25); background: var(--card); color: var(--text);">
      </label>

      <label>
        <span>Monto a Depositar (Q):</span><br>
        <input type="number" step="0.01" name="monto" required min="0.01"
          style="width:100%; padding:.7rem; border-radius:10px; border:1px solid rgba(148,163,184,.25); background: var(--card); color: var(--text);">
      </label>

      <button type="submit"
        style="background: var(--brand); border:none; padding:.7rem; border-radius:10px; color:white; cursor:pointer;">
        Realizar Depósito
      </button>
    </form>
  </div>
</section>

<footer>
  <div class="container">
    <p>© 2025 Banca Virtual UMG — Depósito Monetario</p>
  </div>
</footer>

</body>
</html>
