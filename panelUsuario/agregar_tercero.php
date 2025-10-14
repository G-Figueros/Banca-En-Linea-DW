<?php
session_start();
include('../conexionDB/conexion.php');

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../login/login_usuario.php");
    exit();
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_usuario = $_SESSION['id_usuario'];
    $no_cuenta_tercero = trim($_POST['no_cuenta_tercero']);
    $monto_maximo = trim($_POST['monto_maximo']);
    $max_transacciones = trim($_POST['max_transacciones']);
    $alias = trim($_POST['alias']);

    $sql = "CALL sp_agregar_cuenta_tercero(?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isdss", $id_usuario, $no_cuenta_tercero, $monto_maximo, $max_transacciones, $alias);

    try {
      if ($stmt->execute()) {
          $mensaje = "Cuenta de tercero agregada exitosamente.";
      }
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
  <title>Agregar Cuenta de Tercero</title>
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
        <li><a href="transferencia.php">Transferencia</a></li>
        <li><a href="estado_cuenta.php">Estado de Cuenta</a></li>
        <li><a href="../logout/logout.php">Cerrar Sesión</a></li>
      </ul>
    </nav>
  </div>
</header>

<section class="section">
  <div class="container" style="max-width:600px;">
    <h1>Agregar Cuenta de Tercero</h1>
    <p>Registra una cuenta externa a la que podrás realizar transferencias.</p>

    <?php if ($mensaje): ?>
      <div style="background: rgba(56,189,248,.12); border: 1px solid rgba(56,189,248,.25); padding: .8rem 1rem; border-radius: 10px; margin-bottom: 1rem;">
        <?php echo $mensaje; ?>
      </div>
    <?php endif; ?>

    <form method="POST" style="display: grid; gap: 1rem;">

      <label>
        <span>No. de Cuenta del Tercero:</span><br>
        <input type="text" name="no_cuenta_tercero" required
          style="width:100%; padding:.7rem; border-radius:10px; border:1px solid rgba(148,163,184,.25); background: var(--card); color: var(--text);">
      </label>

      <label>
        <span>Monto máximo por transferencia (Q):</span><br>
        <input type="number" name="monto_maximo" required step="0.01" min="1"
          style="width:100%; padding:.7rem; border-radius:10px; border:1px solid rgba(148,163,184,.25); background: var(--card); color: var(--text);">
      </label>

      <label>
        <span>Cantidad máxima de transacciones diarias:</span><br>
        <input type="number" name="max_transacciones" required min="1"
          style="width:100%; padding:.7rem; border-radius:10px; border:1px solid rgba(148,163,184,.25); background: var(--card); color: var(--text);">
      </label>

      <label>
        <span>Alias para la cuenta:</span><br>
        <input type="text" name="alias" required
          style="width:100%; padding:.7rem; border-radius:10px; border:1px solid rgba(148,163,184,.25); background: var(--card); color: var(--text);">
      </label>

      <button type="submit"
        style="background: var(--brand); border:none; padding:.7rem; border-radius:10px; color:white; cursor:pointer;">
        Guardar Cuenta
      </button>
    </form>
  </div>
</section>

<footer>
  <div class="container">
    <p>© 2025 Banca Virtual UMG — Agregar Cuenta de Tercero</p>
  </div>
</footer>

</body>
</html>
