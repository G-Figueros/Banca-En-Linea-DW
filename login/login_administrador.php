<?php
session_start();
include('../conexionDB/conexion.php');

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $password = trim($_POST['password']);

    try {
        $sql = "CALL sp_login_administrador(?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $nombre, $password);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            $administrador = $resultado->fetch_assoc();
            $_SESSION['id_administrador'] = $administrador['id_administrador'];
            $_SESSION['nombre_administrador'] = $administrador['nombre'];

            header("Location: ../panelAdministrador/panel_administrador.php");
            exit();
        } else {
            $mensaje = "Usuario o contraseña incorrectos, o cuenta bloqueada.";
        }
    } catch (mysqli_sql_exception $e) {
        $mensaje = "Error al intentar iniciar sesión: " . $e->getMessage();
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
  <title>Inicio de Sesión - Administrador</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>

<header>
  <div class="nav-wrap">
    <div class="brand">
      <img src="../assets/img/LOGO.png" alt="Logo Banca Virtual UMG" style="height:50px;">
      <strong>Banca Virtual UMG</strong>
    </div>
  </div>
</header>

<section class="section">
  <div class="container" style="max-width: 420px;">
    <h1>Inicio de Sesión - Administrador</h1>
    <p>Ingrese sus credenciales para acceder al panel de administrador.</p>

    <?php if ($mensaje): ?>
      <div style="background: rgba(220,38,38,.15); border: 1px solid rgba(220,38,38,.25); padding: .8rem 1rem; border-radius: 10px; margin-bottom: 1rem;">
        <?php echo $mensaje; ?>
      </div>
    <?php endif; ?>

    <form method="POST" style="display: grid; gap: 1rem;">
      <label>
        <span>Usuario:</span><br>
        <input type="text" name="nombre" required
          style="width:100%; padding:.7rem; border-radius:10px; border:1px solid rgba(148,163,184,.25); background: var(--card); color: var(--text);">
      </label>

      <label>
        <span>Contraseña:</span><br>
        <input type="password" name="password" required
          style="width:100%; padding:.7rem; border-radius:10px; border:1px solid rgba(148,163,184,.25); background: var(--card); color: var(--text);">
      </label>

      <button type="submit"
        style="background: var(--brand); border:none; padding:.7rem; border-radius:10px; color:white; cursor:pointer;">
        Iniciar Sesión
      </button>
    </form>

    <p style="margin-top:1rem;"><a href="../index.php" style="color: var(--accent);">← Volver al inicio</a></p>
  </div>
</section>

<footer>
  <div class="container">
    <p>© 2025 Banca Virtual UMG — Login de Administrador</p>
  </div>
</footer>

</body>
</html>
