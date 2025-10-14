<?php
session_start();
include('../conexionDB/conexion.php');

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $no_cuenta = trim($_POST['no_cuenta']);
    $correo = trim($_POST['correo']);
    $dpi = trim($_POST['dpi']);
    $password = trim($_POST['password']);
    $confirmar = trim($_POST['confirmar']);

    if ($password !== $confirmar) {
        $mensaje = "Las contraseñas no coinciden.";
    } else {
        try {
            $sql = "CALL sp_registrar_usuario(?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssss", $no_cuenta, $correo, $dpi, $password);
            $stmt->execute();

            $mensaje = "Usuario registrado correctamente. Ya puede iniciar sesión.";
        } catch (mysqli_sql_exception $e) {
            $mensaje = $e->getMessage();
        }

        $stmt->close();
        while ($conn->next_result()) {;}
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro de Usuario - Banca Virtual UMG</title>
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
        <li><a href="../index.php">Inicio</a></li>
        <li><a href="../login/login_usuario.php">Iniciar Sesión</a></li>
      </ul>
    </nav>
  </div>
</header>

<section class="section">
  <div class="container" style="max-width: 520px;">
    <h1>Registro de Nuevo Usuario</h1>
    <p>Complete el formulario para crear su usuario de banca en línea.</p>

    <?php if ($mensaje): ?>
      <div style="background: rgba(56,189,248,.12); border: 1px solid rgba(56,189,248,.25); padding: .8rem 1rem; border-radius: 10px; margin-bottom: 1rem;">
        <?php echo $mensaje; ?>
      </div>
    <?php endif; ?>

    <form method="POST" style="display: grid; gap: 1rem;">
      <label>
        <span>No. de Cuenta Bancaria:</span><br>
        <input type="text" name="no_cuenta" required
          style="width:100%; padding:.7rem; border-radius:10px; border:1px solid rgba(148,163,184,.25); background:var(--card); color:var(--text);">
      </label>

      <label>
        <span>DPI:</span><br>
        <input type="text" name="dpi" required maxlength="20"
          style="width:100%; padding:.7rem; border-radius:10px; border:1px solid rgba(148,163,184,.25); background:var(--card); color:var(--text);">
      </label>

      <label>
        <span>Correo Electrónico:</span><br>
        <input type="email" name="correo" required
          style="width:100%; padding:.7rem; border-radius:10px; border:1px solid rgba(148,163,184,.25); background:var(--card); color:var(--text);">
      </label>

      <label>
        <span>Contraseña:</span><br>
        <input type="password" name="password" required minlength="4"
          style="width:100%; padding:.7rem; border-radius:10px; border:1px solid rgba(148,163,184,.25); background:var(--card); color:var(--text);">
      </label>

      <label>
        <span>Confirmar Contraseña:</span><br>
        <input type="password" name="confirmar" required minlength="4"
          style="width:100%; padding:.7rem; border-radius:10px; border:1px solid rgba(148,163,184,.25); background:var(--card); color:var(--text);">
      </label>

      <button type="submit"
        style="background: var(--brand); border:none; padding:.7rem; border-radius:10px; color:white; cursor:pointer;">
        Crear Usuario
      </button>
    </form>
  </div>
</section>

<footer>
  <div class="container">
    <p>© 2025 Banca Virtual UMG — Registro de Usuario</p>
  </div>
</footer>

</body>
</html>
