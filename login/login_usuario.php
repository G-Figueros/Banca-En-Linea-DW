<?php
session_start();
include('../conexionDB/conexion.php');

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = trim($_POST['correo']);
    $password = trim($_POST['password']);

    $sql = "CALL sp_login_usuario(?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $correo, $password);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();

        if ($usuario['password'] === $password) {
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['correo'] = $usuario['correo'];

            header("Location: ../panelUsuario/panel_usuario.php");
            exit();
        } else {
            $mensaje = "Contraseña incorrecta.";
        }
    } else {
        $mensaje = "No existe un usuario con ese correo.";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de Sesión - Usuario</title>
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
    <h1>Inicio de Sesión</h1>
    <p>Ingrese su correo electrónico y contraseña para acceder a su cuenta.</p>

    <?php if ($mensaje): ?>
      <div style="background: rgba(220,38,38,.15); border: 1px solid rgba(220,38,38,.25); padding: .8rem 1rem; border-radius: 10px; margin-bottom: 1rem;">
        <?php echo $mensaje; ?>
      </div>
    <?php endif; ?>

    <form method="POST" style="display: grid; gap: 1rem;">
      <label>
        <span>Correo electrónico:</span><br>
        <input type="email" name="correo" required
          style="width:100%; padding:.7rem; border-radius:10px; border:1px solid rgba(148,163,184,.25); background: var(--card); color: var(--text);">
      </label>

      <label>
        <span>Contraseña:</span><br>
        <input type="password" name="password" required
          style="width:100%; padding:.7rem; border-radius:10px; border:1px solid rgba(148,163,184,.25); background: var(--card); color: var(--text);">
      </label>

      <button type="submit" style="background: var(--brand); border:none; padding:.7rem; border-radius:10px; color:white; cursor:pointer;">
        Iniciar Sesión
      </button>
    </form>

    <p style="margin-top:1rem;">¿Aún no tienes cuenta? <a href="../register/registro_usuario.php" style="color: var(--accent);">Regístrate aquí</a>.</p>
  </div>
</section>

<footer>
  <div class="container">
    <p>© 2025 Banca Virtual UMG — Inicio de Sesión</p>
  </div>
</footer>

</body>
</html>
