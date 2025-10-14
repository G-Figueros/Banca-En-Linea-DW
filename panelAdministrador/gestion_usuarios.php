<?php
session_start();
include('../conexionDB/conexion.php');

if (!isset($_SESSION['id_administrador'])) {
    header("Location: ../login/login_administrador.php");
    exit();
}

$administrador_nombre = $_SESSION['nombre_administrador'] ?? 'Administrador';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['agregar'])) {
        $nombre = $_POST['nombre'];
        $usuario = $_POST['usuario'];
        $clave = $_POST['clave'];
        $confirmar = $_POST['confirmar'];
        if ($clave === $confirmar) {
            $query = "CALL sp_agregar_cajero(?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("sss", $nombre, $usuario, $clave);
            $stmt->execute();
        }
    } elseif (isset($_POST['accion']) && isset($_POST['id'])) {
        $id = $_POST['id'];
        $accion = $_POST['accion'];
        $query = "CALL sp_cambiar_estado_cajero(?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("is", $id, $accion);
        $stmt->execute();
    }
}
$result = $conn->query("CALL sp_listar_cajeros()");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión de Cajeros - Banca Virtual UMG</title>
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
        <li><a href="gestion_usuarios.php">Gestión Usuarios</a></li>
        <li><a href="monitor_transferencias.php">Monitor Transferencias</a></li>
        <li><a href="../logout/logout.php">Cerrar Sesión</a></li>
      </ul>
    </nav>
  </div>
</header>

<section class="section">
  <div class="container">

    <h1>Gestión de Cajeros</h1>
    <p>Agrega nuevos cajeros o bloquea/desbloquea usuarios existentes.</p>

    <div class="card" style="margin-top: 2rem; padding: 2rem;">
      <form method="POST" class="form-grid">
        <input type="text" name="nombre" placeholder="Nombre Completo" required>
        <input type="text" name="usuario" placeholder="Usuario" required>
        <input type="password" name="clave" placeholder="Clave" required>
        <input type="password" name="confirmar" placeholder="Confirmar Clave" required>
        <button type="submit" name="agregar" class="btn-primary">Agregar Cajero</button>
      </form>
    </div>

    <div class="card" style="margin-top: 2rem; overflow-x:auto;">
      <table class="styled-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Usuario</th>
            <th>Estado</th>
            <th>Acción</th>
          </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo $row['id_cajero']; ?></td>
            <td><?php echo $row['nombre']; ?></td>
            <td><?php echo $row['usuario']; ?></td>
            <td>
              <span class="<?php echo $row['estado'] == 'Activo' ? 'estado-activo' : 'estado-bloqueado'; ?>">
                <?php echo $row['estado']; ?>
              </span>
            </td>
            <td>
              <form method="POST" style="margin:0;">
                <input type="hidden" name="id" value="<?php echo $row['id_cajero']; ?>">
                <input type="hidden" name="accion" value="<?php echo $row['estado'] == 'Activo' ? 'Bloquear' : 'Desbloquear'; ?>">
                <button type="submit" class="<?php echo $row['estado'] == 'Activo' ? 'btn-danger' : 'btn-success'; ?>">
                  <?php echo $row['estado'] == 'Activo' ? 'Bloquear' : 'Desbloquear'; ?>
                </button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <div style="text-align:center; margin-top:2rem;">
      <a href="panel_administrador.php" class="btn-secondary">← Regresar</a>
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
