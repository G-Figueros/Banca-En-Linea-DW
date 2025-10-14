<?php
session_start();
include('../conexionDB/conexion.php');

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../login/login_usuario.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$mensaje = "";

$sql = "CALL sp_listar_cuentas_terceros(?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();
$cuentas = $resultado->fetch_all(MYSQLI_ASSOC);
$stmt->close();
while ($conn->next_result()) {;} 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_tercero = $_POST['id_tercero'];
    $monto = $_POST['monto'];

    try {
        $sql = "CALL sp_transferir_tercero(?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iid", $id_usuario, $id_tercero, $monto);

        if ($stmt->execute()) {
            $mensaje = "Transferencia realizada exitosamente.";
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
  <title>Transferencia a Cuenta de Tercero</title>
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
        <li><a href="estado_cuenta.php">Estado de Cuenta</a></li>
        <li><a href="../logout/logout.php">Cerrar Sesión</a></li>
      </ul>
    </nav>
  </div>
</header>

<section class="section">
  <div class="container" style="max-width:600px;">
    <h1>Transferencia a Cuenta de Tercero</h1>
    <p>Selecciona una cuenta registrada y el monto que deseas transferir.</p>

    <?php if ($mensaje): ?>
      <div style="background: rgba(56,189,248,.12); border: 1px solid rgba(56,189,248,.25); padding: .8rem 1rem; border-radius: 10px; margin-bottom: 1rem;">
        <?php echo $mensaje; ?>
      </div>
    <?php endif; ?>

    <form method="POST" style="display: grid; gap: 1rem;">

      <label>
        <span>Cuenta de Tercero:</span><br>
        <select name="id_tercero" required
          style="width:100%; padding:.7rem; border-radius:10px; border:1px solid rgba(148,163,184,.25); background: var(--card); color: var(--text);">
          <option value="">Seleccione una cuenta</option>
          <?php foreach ($cuentas as $c): ?>
            <option value="<?php echo $c['id_tercero']; ?>">
              <?php echo htmlspecialchars($c['alias'] . " — " . $c['no_cuenta_tercero']); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>

      <label>
        <span>Monto a transferir (Q):</span><br>
        <input type="number" name="monto" step="0.01" min="1" required
          style="width:100%; padding:.7rem; border-radius:10px; border:1px solid rgba(148,163,184,.25); background: var(--card); color: var(--text);">
      </label>

      <button type="submit"
        style="background: var(--brand); border:none; padding:.7rem; border-radius:10px; color:white; cursor:pointer;">
        Realizar Transferencia
      </button>
    </form>
  </div>
</section>

<footer>
  <div class="container">
    <p>© 2025 Banca Virtual UMG — Transferencias</p>
  </div>
</footer>

</body>
</html>
